<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\SalaryInvoiceResource;
use App\Imports\SalaryInvoiceImport;
use App\SalaryInvoice;
use App\SalaryRecord;
use App\SalaryIncrement;
use App\TaxSlab;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\EmployeeSalary;
use Illuminate\Support\Facades\App;
use App\Mail\SalSlip;
use Illuminate\Support\Facades\Mail;

class SalaryInvociesController extends Controller
{

    public function fetchSalaryInvoices(Request $request)
    {
        $salaryInvoices = SalaryInvoice::query()
            ->with('user:id,name')
            ->applyFilters($request)
            ->latest()
            ->get();

        return SalaryInvoiceResource::collection($salaryInvoices);
    }

    public function salaryInvoicesSheetImport(Request $request)
    {
        if ($request->hasFile('file')) {
            $request->validate([
                'file' => ['required', 'mimes:xlsx, csv, xls'],
            ]);

            Excel::import(new SalaryInvoiceImport(), $request->file('file'), null, \Maatwebsite\Excel\Excel::XLSX);

            return response()->json([
                'status' => true,
                'message' => 'Salary Invoices successfully imported.',
            ]);
        }
    }

//    salary invoice details
    public function salaryInvoiceDetails(Request $request)
    {
        $salaryInvoice = SalaryInvoice::query()
            ->with('user:id,name,sur_name,nic_number,designation')
            ->where('id', $request->id)
            ->first();

        return new SalaryInvoiceResource($salaryInvoice);
    }
    public function AddSalary(Request $request){
        if($request->user_id != ""){

            // Tax is calculated from the slabs on (basic x 12); the values sent are used only if no slabs exist
            $annualTax = $request->filled('annual_tax')
                ? $this->num($request->annual_tax)
                : $this->num($request->income_tax_deduction) * 12;
            $monthlyTax = $this->num($request->income_tax_deduction);
            if (TaxSlab::exists()) {
                $annualTax = TaxSlab::calculate($this->num($request->basic_salary) * 12)['tax'];
                $monthlyTax = round($annualTax / 12);
            }

            EmployeeSalary::create([
                'emp_id'=>$request->user_id,
                'basic_salary'=>$request->basic_salary,
                'income_tax_deduction'=>$monthlyTax,
                'annual_tax'=>$annualTax,
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Record created successfully"
            ]);
        }

    }

    public function SalaryList(){
        $employeeSal=EmployeeSalary::query()
        ->with('user:emp_id,first_name,last_name,designation,user_id')
        ->orderByDesc('sal_id') // newest first
        ->get();

        // Columns for the list: annual salary, slab %, annual/monthly tax, net salary
        $slabs = TaxSlab::orderBy('min_income')->get();
        $employeeSal->each(function ($row) use ($slabs) {
            $basic = $this->num($row->basic_salary);
            $monthlyTax = $this->num($row->income_tax_deduction);
            $row->employee_name = $row->user ? trim($row->user->first_name . ' ' . $row->user->last_name) : '';
            $row->annual_salary = $basic * 12;
            $row->tax_slab = TaxSlab::calculate($basic * 12, $slabs)['rate'];
            $row->monthly_tax = $monthlyTax;
            $row->annual_tax = $this->num($row->annual_tax);
            $row->net_salary = $basic - $monthlyTax;
            $next = $this->scheduledIncrement($row->emp_id);
            $row->next_increment = $next
                ? number_format($this->num($next->new_salary)) . ' from ' . $this->monthName($next->effective_month)
                : '';
        });

        return response()->json([
            'status'=>200,
            "data"=>$employeeSal,
            'message'=>"Record created successfully"
        ]);
    }

    public function UpdateSalary(Request $request, $id){
        if($id != ""){

            EmployeeSalary::where('sal_id',$id)->update([
                'basic_salary'=>$request->updatedBasicSalary,
                'income_tax_deduction'=>$this->num($request->updatedIncomeTax),
                'annual_tax'=>$request->filled('updatedAnnualTax')
                    ? $this->num($request->updatedAnnualTax)
                    : $this->num($request->updatedIncomeTax) * 12,
            ]);
            return response()->json([
                'status'=>200,
                'message'=>"Record updated successfully"
            ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
            ]);
        }
    }

    public function DeleteSalary($id){
        if($id != ""){
            EmployeeSalary::where('sal_id',$id)->delete();
            return response()->json([
                'status'=>200,
                'message'=>"Record deleted successfully"
            ]);
        }else{
            return response()->json([
                'status'=>403,
                'message'=>"ID should be provided"
            ]);
        }
    }
    
    public function generateSalSlip(Request $request){
        
        $salSlipData=$request->input();
        $currentDate = \Carbon\Carbon::now();
        // NoOverflow: on e.g. 31 March, subMonth() would land on 3 March instead of February
        $previousMonth = $currentDate->subMonthNoOverflow(); // Get the previous month
        $salaryMonth = $previousMonth->format('Y-m');
        $year = $previousMonth->year;
        $month=$previousMonth->formatLocalized('%B');
        $month1 = mb_convert_case($previousMonth->formatLocalized('%B'), MB_CASE_UPPER, "UTF-8");
        $employeeName=$request->username['first_name']." ".$request->username['last_name'];
        $monthYear=$month." ".$year;
        $CmonthYear=$month1." ".$year;
        // return $request->email;
        // Income tax: monthly deduction on this slip + running total for the tax year (Jul-Jun)
        $monthlyTax = $this->num($request->incomeTax);
        $effective = $this->salaryForMonth($request->userID, $salaryMonth);
        // a scheduled increment starting this month (or earlier) is applied once this slip is saved
        $dueIncrement = $this->scheduledIncrement($request->userID);
        if ($dueIncrement && $dueIncrement->effective_month > $salaryMonth) {
            $dueIncrement = null;
        }
        $annualTax = $request->filled('annualTax')
            ? $this->num($request->annualTax)
            : ($effective ? $effective['annual_tax'] : $monthlyTax * 12);
        $taxYtd = $this->taxPaidBefore($request->userID, $salaryMonth) + $monthlyTax;
        $salSlipData['annualTax'] = $annualTax;
        $salSlipData['taxYtd'] = $taxYtd;
        $salSlipData['taxRemaining'] = max(0, $annualTax - $taxYtd);
        $salSlipData['taxYear'] = $this->fiscalYear($salaryMonth)['label'];

        if(isset($salSlipData)){
            // One record per employee per month: re-generating a slip replaces that month's record
            $dataCreate=SalaryRecord::updateOrCreate([
                'u_id'=>$request->userID,
                'salary_month'=>$salaryMonth,
            ], [
                'uname'=>$employeeName,
                'uemail'=>$request->email,
                'udesig'=>$request->desig,
                'bank_acc'=>$request->bankTitle,
                'bank_name'=>$request->BankName,
                'month_days'=>$request->monthDays,
                'present_days'=>$request->presentDays,
                'lates'=>$request->lates,
                'half_days'=>$request->halfDays,
                'pay_days'=>$request->payDays,
                'sal_status'=>$request->ustatus,
                'leaves_taken'=>$request->leavesTaken,
                'leaves_allow'=>$request->allowLeave,
                'extra_leave'=>$request->exleavesTaken,
                'balance_leave'=>$request->balanceLeave,
                'basic_sal'=>$request->uSalary,
                'med_allownce'=>$request->medicalAllowance,
                'spec_allownce'=>$request->specialAllowance,
                'incent'=>$request->uIncentive,
                'comm'=>$request->Usercommission,
                'annual_bonus'=>$request->annualBonus,
                'misc'=>$request->misc,
                'income_tax'=>$monthlyTax,
                'annual_tax'=>$annualTax,
                'tax_ytd'=>$taxYtd,
                'loan_Recov'=>$request->loanRecovery,
                'late_arriv'=>$request->lateArival,
                'leaves_deduc'=>$request->totalLeavesD,
                'regis_refund'=>$request->regisRefund,
                'gros_sal'=>$request->grossSalary,
                'total_earn'=>$request->totalEarnings,
                'total_deduc'=>$request->totalDeduct,
                'loan_period'=>$request->loanPeriod,
                'loan_amount'=>$request->loanAmmount,
                'loan_recovered'=>$request->loanRecover,
                'balance_loan'=>$request->balanceLoan,
                'net_sal'=>$request->netSalary, 
            ]);

            if(isset($dataCreate)){
                if ($dueIncrement) {
                    $this->applyIncrement($dueIncrement);
                }

                $pdf = App::make('dompdf.wrapper');
                $view = view('pages.salary_slip_invoice', compact(
                'salSlipData',
                'CmonthYear',
                ))->render();
                $pdf->loadHTML($view);
                $pdfData = $pdf->output();
                $pdfsData[0]['pdf'] = $pdfData;
                $pdfsData[0]['name'] = $employeeName;
                Mail::to($request->email)->cc([
                'hs.mahakhan@gmail.com','vjhasnain@gmail.com'])->send(new SalSlip($employeeName,$pdfsData,$monthYear));
                return response()->json([
                    "status"=>200,
                    "message"=>"Email Sent"
                ]);
            }
        }
       
    }

    /**
     * Salary + tax of an employee for a salary month (default: previous month).
     * Respects increment history, so a slip for a month before an increment's
     * effective month still uses the old salary/tax.
     */
    public function getEmpSal(Request $request, $id){
        $month = $this->validMonth($request->month) ?: Carbon::now()->subMonthNoOverflow()->format('Y-m');
        $EmpSal=EmployeeSalary::where('emp_id',$id)->orderBy('sal_id')->get();

        if ($EmpSal->isNotEmpty()) {
            $effective = $this->salaryForMonth($id, $month);
            $fy = $this->fiscalYear($month);
            $EmpSal[0]->basic_salary = $effective['basic_salary'];
            $EmpSal[0]->income_tax_deduction = $effective['monthly_tax'];
            $EmpSal[0]->annual_tax = $effective['annual_tax'];
            $EmpSal[0]->salary_month = $month;
            $EmpSal[0]->tax_year = $fy['label'];
            $EmpSal[0]->tax_paid_before = $this->taxPaidBefore($id, $month);
        }

        return response()->json([
                "status"=>200,
                "data"=>$EmpSal
            ]
            );
    }

    /* ------------------------------------------------------------------
     | Tax slabs
     * ------------------------------------------------------------------ */

    public function taxSlabs()
    {
        return response()->json(['status' => 200, 'data' => TaxSlab::orderBy('min_income')->get()]);
    }

    /** Replace the whole slab table with the rows sent from the Tax Slabs dialog. */
    public function saveTaxSlabs(Request $request)
    {
        $request->validate([
            'slabs' => ['required', 'array', 'min:1'],
            'slabs.*.min_income' => ['required', 'numeric', 'min:0'],
            'slabs.*.max_income' => ['nullable', 'numeric', 'min:0'],
            'slabs.*.fixed_tax' => ['required', 'numeric', 'min:0'],
            'slabs.*.rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $slabs = collect($request->slabs)->sortBy('min_income')->values();
        foreach ($slabs as $i => $slab) {
            $max = $slab['max_income'] ?? null;
            if ($max !== null && $max !== '' && $max <= $slab['min_income']) {
                return response()->json(['status' => 422, 'message' => 'Row ' . ($i + 1) . ': "To" must be greater than "From".'], 422);
            }
        }

        DB::transaction(function () use ($slabs) {
            TaxSlab::query()->delete();
            foreach ($slabs as $slab) {
                TaxSlab::create([
                    'min_income' => $slab['min_income'],
                    'max_income' => ($slab['max_income'] ?? '') === '' ? null : $slab['max_income'],
                    'fixed_tax' => $slab['fixed_tax'],
                    'rate' => $slab['rate'],
                ]);
            }
        });

        return response()->json(['status' => 200, 'message' => 'Tax slabs saved.', 'data' => TaxSlab::orderBy('min_income')->get()]);
    }

    /**
     * Recalculate every employee's annual and monthly tax from the slabs.
     * Income = basic already paid on this tax year's slips + current basic for the months left;
     * monthly tax = (annual tax - tax already deducted) / months left.
     * Scheduled increments are recalculated too.
     */
    public function applyTaxSlabs()
    {
        $slabs = TaxSlab::orderBy('min_income')->get();
        if ($slabs->isEmpty()) {
            return response()->json(['status' => 422, 'message' => 'Add tax slabs first.'], 422);
        }

        $count = 0;
        DB::transaction(function () use ($slabs, &$count) {
            foreach (EmployeeSalary::all() as $row) {
                $basic = $this->num($row->basic_salary);
                $plan = $this->projectTax($row->emp_id, $basic, 0, $this->currentPlanMonth($row->emp_id), $basic, $slabs);
                EmployeeSalary::where('sal_id', $row->sal_id)->update([
                    'annual_tax' => $plan['annual_tax'],
                    'income_tax_deduction' => $plan['monthly_tax'],
                ]);

                $scheduled = $this->scheduledIncrement($row->emp_id);
                if ($scheduled) {
                    $new = $this->projectTax($row->emp_id, $basic, $plan['monthly_tax'], $scheduled->effective_month, $this->num($scheduled->new_salary), $slabs);
                    $scheduled->update([
                        'previous_salary' => $basic,
                        'previous_monthly_tax' => $plan['monthly_tax'],
                        'previous_annual_tax' => $plan['annual_tax'],
                        'new_monthly_tax' => $new['monthly_tax'],
                        'new_annual_tax' => $new['annual_tax'],
                    ]);
                }
                $count++;
            }
        });

        return response()->json(['status' => 200, 'message' => "Tax recalculated for {$count} employees."]);
    }

    /* ------------------------------------------------------------------
     | Increments
     * ------------------------------------------------------------------ */

    /**
     * Data needed to fill the increment form: current salary/tax, and the salary and tax that will
     * already be counted for this tax year by the time the increment starts.
     * ?exclude=<id> when editing that increment.
     */
    public function incrementContext(Request $request, $empId)
    {
        $month = $this->validMonth($request->month) ?: Carbon::now()->format('Y-m');
        $salary = EmployeeSalary::where('emp_id', $empId)->orderBy('sal_id')->first();
        if (!$salary) {
            return response()->json(['status' => 422, 'message' => 'Add a salary for this employee first.'], 422);
        }
        $error = $this->incrementError($empId, $month, $request->exclude);
        if ($error) {
            return response()->json(['status' => 422, 'message' => $error], 422);
        }

        $basic = $this->num($salary->basic_salary);
        $monthly = $this->num($salary->income_tax_deduction);
        $base = $this->taxBase($empId, $basic, $monthly, $month);

        return response()->json([
            'status' => 200,
            'data' => [
                'emp_id' => (int) $empId,
                'effective_month' => $month,
                'current_salary' => $basic,
                'current_monthly_tax' => $monthly,
                'current_annual_tax' => $this->num($salary->annual_tax),
                'tax_year' => $this->fiscalYear($month)['label'],
                'income_before' => $base['income_before'],
                'tax_paid_before' => $base['tax_before'],
                'months_remaining' => $base['months_left'],
                'last_slip_month' => $this->lastSlipMonth($empId),
            ],
        ]);
    }

    public function incrementHistory(Request $request)
    {
        $increments = SalaryIncrement::query()
            ->with('employee:emp_id,first_name,last_name,designation')
            ->when($request->emp_id, function ($q, $empId) {
                $q->where('emp_id', $empId);
            })
            ->orderByDesc('effective_month')
            ->orderByDesc('id')
            ->get();

        $lastSlips = SalaryRecord::selectRaw('u_id, MAX(salary_month) as last_month')
            ->whereIn('u_id', $increments->pluck('emp_id')->unique())
            ->groupBy('u_id')
            ->pluck('last_month', 'u_id');
        $latestIds = SalaryIncrement::selectRaw('MAX(id) as id')->groupBy('emp_id')->pluck('id')->all();

        $increments->each(function ($inc) use ($lastSlips, $latestIds) {
            $inc->employee_name = $inc->employee
                ? trim($inc->employee->first_name . ' ' . $inc->employee->last_name)
                : '';
            $last = $lastSlips->get($inc->emp_id);
            // Applied once a salary slip has been generated for the effective month (or later)
            $inc->status = ($last && $last >= $inc->effective_month) ? 'applied' : 'scheduled';
            $inc->can_edit = $inc->status === 'scheduled';
            $inc->can_delete = $inc->status === 'scheduled' || in_array($inc->id, $latestIds);
        });

        return response()->json(['status' => 200, 'data' => $increments]);
    }

    /**
     * Schedule an increment. The employee's salary and tax do not change now: the new values
     * start on the salary slip of the effective month (see generateSalSlip).
     */
    public function addIncrement(Request $request)
    {
        $request->validate($this->incrementRules());

        $salary = EmployeeSalary::where('emp_id', $request->emp_id)->orderBy('sal_id')->first();
        if (!$salary) {
            return response()->json(['status' => 422, 'message' => 'Add a salary for this employee first.'], 422);
        }
        $error = $this->incrementError($request->emp_id, $request->effective_month);
        if ($error) {
            return response()->json(['status' => 422, 'message' => $error], 422);
        }

        $increment = SalaryIncrement::create(array_merge(
            ['emp_id' => $request->emp_id, 'created_by' => optional($request->user())->id],
            $this->incrementValues($request, $salary)
        ));

        return response()->json([
            'status' => 200,
            'message' => 'Increment scheduled from ' . $this->monthName($request->effective_month)
                . '. Salary and tax change when that month\'s slip is generated.',
            'data' => $increment,
        ]);
    }

    /** Edit an increment that has not been applied to a salary slip yet. */
    public function updateIncrement(Request $request, $id)
    {
        $increment = SalaryIncrement::findOrFail($id);
        $request->merge(['emp_id' => $increment->emp_id]);
        $request->validate($this->incrementRules());

        if (!$this->isScheduled($increment)) {
            return response()->json([
                'status' => 422,
                'message' => 'This increment is already used on a salary slip and cannot be edited.',
            ], 422);
        }
        $error = $this->incrementError($increment->emp_id, $request->effective_month, $increment->id);
        if ($error) {
            return response()->json(['status' => 422, 'message' => $error], 422);
        }

        $salary = EmployeeSalary::where('emp_id', $increment->emp_id)->orderBy('sal_id')->first();
        $increment->update($this->incrementValues($request, $salary));

        return response()->json(['status' => 200, 'message' => 'Increment updated.', 'data' => $increment]);
    }

    /**
     * Scheduled increment: just removed (salary was never changed).
     * Applied increment: only the latest one, and salary/tax go back to the old values.
     */
    public function deleteIncrement($id)
    {
        $increment = SalaryIncrement::findOrFail($id);

        if ($this->isScheduled($increment)) {
            $increment->delete();
            return response()->json(['status' => 200, 'message' => 'Scheduled increment deleted. Salary is unchanged.']);
        }

        $latestId = SalaryIncrement::where('emp_id', $increment->emp_id)->max('id');
        if ((int) $latestId !== (int) $increment->id) {
            return response()->json([
                'status' => 422,
                'message' => 'Only the latest increment of an employee can be deleted.',
            ], 422);
        }

        DB::transaction(function () use ($increment) {
            $salary = EmployeeSalary::where('emp_id', $increment->emp_id)->orderBy('sal_id')->first();
            if ($salary) {
                EmployeeSalary::where('sal_id', $salary->sal_id)->update([
                    'basic_salary' => $increment->previous_salary,
                    'income_tax_deduction' => $increment->previous_monthly_tax,
                    'annual_tax' => $increment->previous_annual_tax,
                ]);
            }
            $increment->delete();
        });

        return response()->json(['status' => 200, 'message' => 'Increment deleted and salary reverted.']);
    }

    /* ------------------------------------------------------------------
     | Report: salary & tax history
     * ------------------------------------------------------------------ */

    /** Simple report: one row per employee with saved salary/tax and tax deducted on slips this tax year. */
    public function taxOverview()
    {
        $fy = $this->fiscalYear(Carbon::now()->format('Y-m'));

        $deducted = SalaryRecord::whereBetween('salary_month', [$fy['start'], $fy['end']])
            ->orderBy('rec_id')
            ->get(['rec_id', 'u_id', 'salary_month', 'income_tax'])
            ->groupBy('u_id')
            ->map(function ($rows) {
                return $rows->keyBy('salary_month')->sum(function ($r) {
                    return $this->num($r->income_tax);
                });
            });

        $rows = EmployeeSalary::with('user:emp_id,first_name,last_name,designation')
            ->orderBy('sal_id')
            ->get()
            ->unique('emp_id')
            ->map(function ($s) use ($deducted) {
                $basic = $this->num($s->basic_salary);
                $monthlyTax = $this->num($s->income_tax_deduction);
                $annualTax = $this->num($s->annual_tax);
                $paid = $deducted->get($s->emp_id, 0);

                return [
                    'sal_id' => (int) $s->sal_id,
                    'emp_id' => (int) $s->emp_id,
                    'name' => $s->user
                        ? trim($s->user->first_name . ' ' . $s->user->last_name)
                        : 'Employee #' . $s->emp_id,
                    'designation' => $s->user ? trim($s->user->designation) : '',
                    'basic_salary' => $basic,
                    'monthly_tax' => $monthlyTax,
                    'net_salary' => $basic - $monthlyTax,
                    'annual_tax' => $annualTax,
                    'tax_deducted' => $paid,
                    'tax_remaining' => max(0, $annualTax - $paid),
                ];
            })
            ->sortByDesc('sal_id') // newest first, same order as the salary list
            ->values();

        $totals = [];
        foreach (['basic_salary', 'monthly_tax', 'net_salary', 'annual_tax', 'tax_deducted', 'tax_remaining'] as $key) {
            $totals[$key] = $rows->sum($key);
        }

        return response()->json([
            'status' => 200,
            'data' => ['tax_year' => $fy['label'], 'rows' => $rows, 'totals' => $totals],
        ]);
    }

    public function taxReport(Request $request)
    {
        $from = $this->validMonth($request->from) ?: $this->fiscalYear(Carbon::now()->format('Y-m'))['start'];
        $to = $this->validMonth($request->to) ?: Carbon::now()->format('Y-m');
        $empId = $request->emp_id;

        $records = SalaryRecord::query()
            ->whereBetween('salary_month', [$from, $to])
            ->when($empId, function ($q) use ($empId) {
                $q->where('u_id', $empId);
            })
            ->orderBy('rec_id')
            ->get()
            // Older data has re-generated slips saved twice: keep only the latest per employee per month
            ->keyBy(function ($r) {
                return $r->u_id . '|' . $r->salary_month;
            })
            ->sortBy(function ($r) {
                return $r->salary_month . '|' . $r->uname;
            })
            ->values()
            ->map(function ($r) {
                return [
                    'rec_id' => $r->rec_id,
                    'emp_id' => (int) $r->u_id,
                    'name' => $r->uname,
                    'designation' => $r->udesig,
                    'salary_month' => $r->salary_month,
                    'tax_year' => $this->fiscalYear($r->salary_month)['label'],
                    'basic_salary' => $this->num($r->basic_sal),
                    'gross_salary' => $this->num($r->gros_sal),
                    'other_earnings' => $this->num($r->total_earn),
                    'total_pay' => $this->num($r->gros_sal) + $this->num($r->total_earn),
                    'income_tax' => $this->num($r->income_tax),
                    'annual_tax' => $r->annual_tax === null ? null : $this->num($r->annual_tax),
                    'tax_ytd' => $r->tax_ytd === null ? null : $this->num($r->tax_ytd),
                    'total_deductions' => $this->num($r->total_deduc),
                    'net_salary' => $this->num($r->net_sal),
                ];
            });

        $summary = $records->groupBy('emp_id')->map(function ($rows, $id) {
            return [
                'emp_id' => (int) $id,
                'name' => $rows->last()['name'],
                'designation' => $rows->last()['designation'],
                'months' => $rows->count(),
                'basic_salary' => $rows->sum('basic_salary'),
                'total_pay' => $rows->sum('total_pay'),
                'income_tax' => $rows->sum('income_tax'),
                'total_deductions' => $rows->sum('total_deductions'),
                'net_salary' => $rows->sum('net_salary'),
                'last_basic_salary' => $rows->last()['basic_salary'],
            ];
        })->sortBy('name')->values();

        $current = null;
        if ($empId) {
            $salary = EmployeeSalary::where('emp_id', $empId)->orderBy('sal_id')->first();
            $currentMonth = Carbon::now()->format('Y-m');
            $current = $salary ? [
                'basic_salary' => $this->num($salary->basic_salary),
                'monthly_tax' => $this->num($salary->income_tax_deduction),
                'annual_tax' => $this->num($salary->annual_tax),
                'tax_year' => $this->fiscalYear($currentMonth)['label'],
                'tax_paid_this_year' => $this->taxPaidBefore($empId, $currentMonth),
            ] : null;
        }

        return response()->json([
            'status' => 200,
            'data' => [
                'from' => $from,
                'to' => $to,
                // newest month first, names A-Z within a month
                'records' => $records->sort(function ($a, $b) {
                    return strcmp($b['salary_month'], $a['salary_month']) ?: strcasecmp($a['name'], $b['name']);
                })->values(),
                'summary' => $summary,
                'current' => $current,
                'totals' => [
                    'total_pay' => $records->sum('total_pay'),
                    'income_tax' => $records->sum('income_tax'),
                    'total_deductions' => $records->sum('total_deductions'),
                    'net_salary' => $records->sum('net_salary'),
                ],
            ],
        ]);
    }

    /* ------------------------------------------------------------------
     | Helpers
     * ------------------------------------------------------------------ */

    private function num($value)
    {
        return is_numeric($value) ? (float) $value : 0.0;
    }

    private function validMonth($month)
    {
        return is_string($month) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) ? $month : null;
    }

    /** Pakistan tax year: July to June. Tax Year 2027 = Jul 2026 - Jun 2027. */
    private function fiscalYear($month)
    {
        [$y, $m] = array_map('intval', explode('-', $month ?: Carbon::now()->format('Y-m')));
        $startYear = $m >= 7 ? $y : $y - 1;

        return [
            'start' => sprintf('%04d-07', $startYear),
            'end' => sprintf('%04d-06', $startYear + 1),
            'label' => 'Tax Year ' . ($startYear + 1) . ' (Jul ' . $startYear . ' - Jun ' . ($startYear + 1) . ')',
        ];
    }

    /** Months left in the tax year, counting $month itself. */
    private function monthsRemaining($month)
    {
        [$y, $m] = array_map('intval', explode('-', $month));
        [$ey, $em] = array_map('intval', explode('-', $this->fiscalYear($month)['end']));

        return ($ey * 12 + $em) - ($y * 12 + $m) + 1;
    }

    /** Income tax already deducted on slips this tax year, before $month. */
    private function taxPaidBefore($empId, $month)
    {
        return SalaryRecord::where('u_id', $empId)
            ->where('salary_month', '>=', $this->fiscalYear($month)['start'])
            ->where('salary_month', '<', $month)
            ->orderBy('rec_id')
            ->pluck('income_tax', 'salary_month') // keyed by month: the latest slip of a month wins
            ->sum(function ($v) {
                return $this->num($v);
            });
    }

    /** Basic salary already paid on slips this tax year, before $month. */
    private function basicPaidBefore($empId, $month)
    {
        return SalaryRecord::where('u_id', $empId)
            ->where('salary_month', '>=', $this->fiscalYear($month)['start'])
            ->where('salary_month', '<', $month)
            ->orderBy('rec_id')
            ->pluck('basic_sal', 'salary_month') // keyed by month: the latest slip of a month wins
            ->sum(function ($v) {
                return $this->num($v);
            });
    }

    /**
     * Salary and tax that apply in $month:
     * - a scheduled increment that starts on or before $month -> its new values
     * - an applied increment that starts after $month (re-generating an old slip) -> its old values
     * - otherwise the employee's current salary and tax
     */
    private function salaryForMonth($empId, $month)
    {
        $salary = EmployeeSalary::where('emp_id', $empId)->orderBy('sal_id')->first();
        if (!$salary) {
            return null;
        }

        $scheduled = $this->scheduledIncrement($empId);
        if ($scheduled && $month >= $scheduled->effective_month) {
            return [
                'basic_salary' => $this->num($scheduled->new_salary),
                'monthly_tax' => $this->num($scheduled->new_monthly_tax),
                'annual_tax' => $this->num($scheduled->new_annual_tax),
            ];
        }

        $laterIncrement = SalaryIncrement::where('emp_id', $empId)
            ->where('effective_month', '>', $month)
            ->orderBy('effective_month')
            ->orderBy('id')
            ->first();

        if ($laterIncrement && !$this->isScheduled($laterIncrement)) {
            return [
                'basic_salary' => $laterIncrement->previous_salary,
                'monthly_tax' => $laterIncrement->previous_monthly_tax,
                'annual_tax' => $laterIncrement->previous_annual_tax,
            ];
        }

        return [
            'basic_salary' => $this->num($salary->basic_salary),
            'monthly_tax' => $this->num($salary->income_tax_deduction),
            'annual_tax' => $this->num($salary->annual_tax),
        ];
    }

    /* ---------------- increment helpers ---------------- */

    private function incrementRules()
    {
        return [
            'emp_id' => ['required', 'integer'],
            'effective_month' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'new_salary' => ['required', 'numeric', 'min:1'],
            'new_monthly_tax' => ['required', 'numeric', 'min:0'],
            'new_annual_tax' => ['required', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /** Values saved on an increment row; "previous" = the employee's current salary and tax. */
    private function incrementValues(Request $request, $salary)
    {
        $previousSalary = $this->num($salary->basic_salary);
        $newSalary = $this->num($request->new_salary);

        return [
            'effective_month' => $request->effective_month,
            'previous_salary' => $previousSalary,
            'new_salary' => $newSalary,
            'increment_amount' => $newSalary - $previousSalary,
            'increment_percent' => $previousSalary > 0
                ? round(($newSalary - $previousSalary) / $previousSalary * 100, 2)
                : 0,
            'previous_monthly_tax' => $this->num($salary->income_tax_deduction),
            'new_monthly_tax' => $this->num($request->new_monthly_tax),
            'previous_annual_tax' => $this->num($salary->annual_tax),
            'new_annual_tax' => $this->num($request->new_annual_tax),
            'remarks' => $request->remarks,
        ];
    }

    /** Why an increment cannot start in $month (null when it can). $excludeId = increment being edited. */
    private function incrementError($empId, $month, $excludeId = null)
    {
        $lastSlip = $this->lastSlipMonth($empId);
        if ($lastSlip && $month <= $lastSlip) {
            return 'The salary slip for ' . $this->monthName($lastSlip) . ' is already generated. '
                . 'The increment must start from ' . $this->monthName($this->addMonths($lastSlip, 1)) . ' or later.';
        }

        $scheduled = $this->scheduledIncrement($empId);
        if ($scheduled && (int) $scheduled->id !== (int) $excludeId) {
            return 'This employee already has a scheduled increment from '
                . $this->monthName($scheduled->effective_month) . '. Edit or delete that one instead.';
        }

        return null;
    }

    private function lastSlipMonth($empId)
    {
        return SalaryRecord::where('u_id', $empId)->max('salary_month');
    }

    /** Not applied yet = no salary slip generated for its effective month or later. */
    private function isScheduled($increment)
    {
        $lastSlip = $this->lastSlipMonth($increment->emp_id);
        return !$lastSlip || $lastSlip < $increment->effective_month;
    }

    private function scheduledIncrement($empId)
    {
        $lastSlip = $this->lastSlipMonth($empId);

        return SalaryIncrement::where('emp_id', $empId)
            ->when($lastSlip, function ($q) use ($lastSlip) {
                $q->where('effective_month', '>', $lastSlip);
            })
            ->orderByDesc('effective_month')
            ->orderByDesc('id')
            ->first();
    }

    /** The scheduled increment becomes the employee's current salary and tax. */
    private function applyIncrement($increment)
    {
        $salary = EmployeeSalary::where('emp_id', $increment->emp_id)->orderBy('sal_id')->first();
        if ($salary) {
            EmployeeSalary::where('sal_id', $salary->sal_id)->update([
                'basic_salary' => $increment->new_salary,
                'income_tax_deduction' => $increment->new_monthly_tax,
                'annual_tax' => $increment->new_annual_tax,
            ]);
        }
    }

    /* ---------------- tax projection ---------------- */

    /**
     * The month a salary change would start from today: the month after the last slip,
     * but never earlier than last month (slips are made for the previous month).
     */
    private function currentPlanMonth($empId)
    {
        $lastSlip = $this->lastSlipMonth($empId);
        $next = $lastSlip ? $this->addMonths($lastSlip, 1) : null;
        $previous = Carbon::now()->subMonthNoOverflow()->format('Y-m');

        return ($next && $next > $previous) ? $next : $previous;
    }

    /**
     * Salary and tax counted for the tax year before $month: slips already generated, plus months
     * between the last slip and $month (no slip yet) at the current salary and monthly tax.
     */
    private function taxBase($empId, $currentBasic, $currentMonthly, $month)
    {
        $fy = $this->fiscalYear($month);
        $income = $this->basicPaidBefore($empId, $month);
        $tax = $this->taxPaidBefore($empId, $month);

        $gapStart = max($fy['start'], $this->currentPlanMonth($empId));
        $gap = max(0, $this->monthIndex($month) - $this->monthIndex($gapStart));

        return [
            'income_before' => $income + $currentBasic * $gap,
            'tax_before' => $tax + $currentMonthly * $gap,
            'months_left' => $this->monthsRemaining($month),
        ];
    }

    /** Annual and monthly tax if $newBasic is paid from $month to the end of the tax year. */
    private function projectTax($empId, $currentBasic, $currentMonthly, $month, $newBasic, $slabs)
    {
        $base = $this->taxBase($empId, $currentBasic, $currentMonthly, $month);
        $annual = TaxSlab::calculate($base['income_before'] + $newBasic * $base['months_left'], $slabs)['tax'];

        return [
            'annual_tax' => $annual,
            'monthly_tax' => max(0, round(($annual - $base['tax_before']) / $base['months_left'])),
        ];
    }

    private function monthIndex($month)
    {
        [$y, $m] = array_map('intval', explode('-', $month));
        return $y * 12 + $m - 1;
    }

    private function addMonths($month, $n)
    {
        $i = $this->monthIndex($month) + $n;
        return intdiv($i, 12) . '-' . str_pad($i % 12 + 1, 2, '0', STR_PAD_LEFT);
    }

    private function monthName($month)
    {
        return Carbon::createFromFormat('Y-m-d', $month . '-01')->format('M Y');
    }
}
