<?php

namespace App\Http\Controllers\Admin;

use App\Asset;
use App\AssetEmailLog;
use App\Http\Controllers\Controller;
use App\Http\Resources\AssetEmailLogResource;
use App\Mail\AssetAssignedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AssetEmailLogController extends Controller
{
    public function index(Request $request, Asset $asset)
    {
        if (! $request->user()->can('asset_view')) {
            abort(403);
        }

        return AssetEmailLogResource::collection($asset->emailLogs()->with('sentBy')->get());
    }

    public function resend(Request $request, Asset $asset)
    {
        if (! $request->user()->can('asset.send-email')) {
            abort(403);
        }

        $assignment = $asset->currentAssignment;

        if (! $assignment) {
            return response()->json([
                'status' => false,
                'message' => 'This asset has no current assignment to email.',
            ], 422);
        }

        $log = AssetEmailLog::create([
            'asset_id' => $asset->id,
            'assignment_id' => $assignment->id,
            'employee_email' => $assignment->employee_email,
            'type' => 'resend',
            'status' => 'pending',
            'sent_by' => $request->user()->id,
        ]);

        if (! $assignment->employee_email) {
            $log->update(['status' => 'failed', 'error_message' => 'Employee has no email on file.']);

            return response()->json(['status' => false, 'message' => 'Employee has no email on file.'], 422);
        }

        try {
            Mail::to($assignment->employee_email)->queue(new AssetAssignedMail($asset, $assignment));
            $log->update(['status' => 'sent', 'sent_at' => now()]);
        } catch (\Throwable $e) {
            $log->update(['status' => 'failed', 'error_message' => $e->getMessage()]);

            return response()->json(['status' => false, 'message' => 'Failed to send email.'], 500);
        }

        return response()->json(['status' => true, 'message' => 'Policy email resent successfully.']);
    }
}
