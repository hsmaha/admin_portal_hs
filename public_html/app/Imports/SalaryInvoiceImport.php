<?php

namespace App\Imports;

use App\User;
use App\SalaryInvoice;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class SalaryInvoiceImport implements ToModel, WithHeadingRow,WithCalculatedFormulas
{
    // use Importable;
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        $user = User::query()
            ->select('id', 'name', 'hs_mobile')
            ->where('attendance_machine_id', $row['ac_no'])
            ->first();

        if (!empty($user)) {
            // return response()->json([
            //     'message' => 'User not found',
            //     'status' => 'error',
            // ]);

        return new SalaryInvoice([
            'user_id' => $user->id,
            'salary_month' => \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['salary_month_of'])->format('M Y'),
            'date' => \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date'])->format('Y-m-d'),
            'basic_salary' => $row['basic'],
            'extra_duty' => $row['extra_duty'],
            'incentive' => $row['incentive'],
            'late_deduction' => $row['late_dedution'],
            'less_deduction' => $row['less_deduction'],
            'additional_amount' => $row['additional_amount'],
            'commission' => $row['additional_amount'],
            'gross_payable' => $row['gross_payable'],
            'income_tax_deduction' => $row['income_tax_deduction'],
            'total_amount' => $row['total_amount'],
        ]);
    }
    }
}
