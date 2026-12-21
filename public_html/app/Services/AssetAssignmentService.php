<?php

namespace App\Services;

use App\Asset;
use App\AssetAssignment;
use App\AssetEmailLog;
use App\Branch;
use App\HsEmployee;
use App\Mail\AssetAssignedMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class AssetAssignmentService
{
    public function assign(Asset $asset, array $data, $actingUser): AssetAssignment
    {
        if ($asset->status !== 'available') {
            throw ValidationException::withMessages([
                'asset' => ['Only assets with Available status can be assigned.'],
            ]);
        }

        return DB::transaction(function () use ($asset, $data, $actingUser) {
            $employee = HsEmployee::findOrFail($data['hs_employee_id']);

            $assignment = AssetAssignment::create(array_merge(
                $this->employeeSnapshot($employee),
                [
                    'asset_id' => $asset->id,
                    'hs_employee_id' => $employee->emp_id,
                    'assigned_date' => $data['assigned_date'],
                    'expected_return_date' => $data['expected_return_date'] ?? null,
                    'accessories_issued' => $data['accessories_issued'] ?? [],
                    'remarks' => $data['remarks'] ?? null,
                    'assigned_by' => $actingUser->id,
                ]
            ));

            $asset->update(['status' => 'assigned']);

            $this->sendAssignmentEmail($asset, $assignment, $actingUser);

            return $assignment->fresh();
        });
    }

    public function transfer(Asset $asset, array $data, $actingUser): AssetAssignment
    {
        if ($asset->status !== 'assigned') {
            throw ValidationException::withMessages([
                'asset' => ['Only currently assigned assets can be transferred.'],
            ]);
        }

        return DB::transaction(function () use ($asset, $data, $actingUser) {
            $current = $asset->currentAssignment()->lockForUpdate()->first();

            if (! $current) {
                throw ValidationException::withMessages([
                    'asset' => ['This asset has no open assignment to transfer.'],
                ]);
            }

            $current->update([
                'returned_at' => now(),
                'returned_condition' => $data['returned_condition'] ?? null,
                'accessories_returned' => $data['accessories_returned'] ?? null,
                'missing_accessories' => $data['missing_accessories'] ?? null,
                'returned_by' => $actingUser->id,
            ]);

            $employee = HsEmployee::findOrFail($data['hs_employee_id']);

            $assignment = AssetAssignment::create(array_merge(
                $this->employeeSnapshot($employee),
                [
                    'asset_id' => $asset->id,
                    'hs_employee_id' => $employee->emp_id,
                    'assigned_date' => $data['assigned_date'],
                    'expected_return_date' => $data['expected_return_date'] ?? null,
                    'accessories_issued' => $data['accessories_issued'] ?? [],
                    'remarks' => $data['remarks'] ?? null,
                    'assigned_by' => $actingUser->id,
                ]
            ));

            $this->sendAssignmentEmail($asset, $assignment, $actingUser);

            return $assignment->fresh();
        });
    }

    public function returnAsset(Asset $asset, array $data, $actingUser): AssetAssignment
    {
        return DB::transaction(function () use ($asset, $data, $actingUser) {
            $current = $asset->currentAssignment()->lockForUpdate()->first();

            if (! $current) {
                throw ValidationException::withMessages([
                    'asset' => ['This asset has no open assignment to return.'],
                ]);
            }

            $current->update([
                'returned_at' => $data['return_date'] ?? now(),
                'returned_condition' => $data['returned_condition'] ?? null,
                'accessories_returned' => $data['accessories_returned'] ?? null,
                'missing_accessories' => $data['missing_accessories'] ?? null,
                'remarks' => $data['remarks'] ?? $current->remarks,
                'returned_by' => $actingUser->id,
            ]);

            $asset->update(['status' => 'available']);

            return $current->fresh();
        });
    }

    protected function employeeSnapshot(HsEmployee $employee): array
    {
        $user = $employee->user_id ? $employee->user()->first() : null;
        $branch = $user && $user->branch_id ? Branch::find($user->branch_id) : null;

        return [
            'employee_name' => trim($employee->first_name.' '.$employee->last_name),
            'employee_email' => $employee->email,
            'designation' => $employee->designation,
            'department' => $user->department ?? null,
            'branch' => $branch->title ?? null,
        ];
    }

    protected function sendAssignmentEmail(Asset $asset, AssetAssignment $assignment, $actingUser): void
    {
        $log = AssetEmailLog::create([
            'asset_id' => $asset->id,
            'assignment_id' => $assignment->id,
            'employee_email' => $assignment->employee_email,
            'type' => 'assignment_notification',
            'status' => 'pending',
            'sent_by' => $actingUser->id,
        ]);

        if (! $assignment->employee_email) {
            $log->update(['status' => 'failed', 'error_message' => 'Employee has no email on file.']);

            return;
        }

        try {
            Mail::to($assignment->employee_email)->queue(new AssetAssignedMail($asset, $assignment));
            $log->update(['status' => 'sent', 'sent_at' => now()]);
        } catch (\Throwable $e) {
            $log->update(['status' => 'failed', 'error_message' => $e->getMessage()]);
        }
    }
}
