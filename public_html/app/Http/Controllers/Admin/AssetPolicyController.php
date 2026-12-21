<?php

namespace App\Http\Controllers\Admin;

use App\AssetAssignment;
use App\AssetDocument;
use App\Http\Controllers\Controller;
use App\Http\Requests\AcceptAssetPolicyRequest;
use App\Http\Resources\AssetAssignmentResource;
use Illuminate\Support\Facades\Storage;

class AssetPolicyController extends Controller
{
    public function accept(AcceptAssetPolicyRequest $request, AssetAssignment $assetAssignment)
    {
        if (! $request->user()->can('asset.assign')) {
            abort(403);
        }

        $assetAssignment->update([
            'policy_accepted' => true,
            'policy_accepted_at' => now(),
            'policy_accepted_by' => $request->user()->id,
            'policy_accepted_ip' => $request->ip(),
            'policy_accepted_user_agent' => $request->userAgent(),
        ]);

        if ($request->hasFile('signed_file')) {
            $file = $request->file('signed_file');
            $fileName = time().'_'.$file->getClientOriginalName();
            Storage::disk('public')->put('assets/documents/'.$fileName, file_get_contents($file));

            AssetDocument::create([
                'asset_id' => $assetAssignment->asset_id,
                'assignment_id' => $assetAssignment->id,
                'document_type' => 'signed_agreement',
                'file_path' => 'assets/documents/'.$fileName,
                'original_filename' => $file->getClientOriginalName(),
                'uploaded_by' => $request->user()->id,
                'remarks' => $request->remarks,
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Policy acceptance recorded.',
            'data' => new AssetAssignmentResource($assetAssignment->fresh()),
        ]);
    }
}
