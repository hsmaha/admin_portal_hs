<?php

namespace App\Http\Controllers\Admin;

use App\Asset;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssignAssetRequest;
use App\Http\Requests\ReturnAssetRequest;
use App\Http\Requests\TransferAssetRequest;
use App\Http\Resources\AssetAssignmentResource;
use App\Services\AssetAssignmentService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AssetAssignmentController extends Controller
{
    protected $assignmentService;

    public function __construct(AssetAssignmentService $assignmentService)
    {
        $this->assignmentService = $assignmentService;
    }

    public function assign(AssignAssetRequest $request, Asset $asset)
    {
        if (! $request->user()->can('asset.assign')) {
            abort(403);
        }

        try {
            $assignment = $this->assignmentService->assign($asset, $request->validated(), $request->user());
        } catch (ValidationException $e) {
            return response()->json(['status' => false, 'message' => $this->firstError($e)], 422);
        }

        return response()->json([
            'status' => true,
            'message' => 'Asset assigned successfully.',
            'data' => new AssetAssignmentResource($assignment),
        ]);
    }

    public function transfer(TransferAssetRequest $request, Asset $asset)
    {
        if (! $request->user()->can('asset.transfer')) {
            abort(403);
        }

        try {
            $assignment = $this->assignmentService->transfer($asset, $request->validated(), $request->user());
        } catch (ValidationException $e) {
            return response()->json(['status' => false, 'message' => $this->firstError($e)], 422);
        }

        return response()->json([
            'status' => true,
            'message' => 'Asset transferred successfully.',
            'data' => new AssetAssignmentResource($assignment),
        ]);
    }

    public function returnAsset(ReturnAssetRequest $request, Asset $asset)
    {
        if (! $request->user()->can('asset.return')) {
            abort(403);
        }

        try {
            $assignment = $this->assignmentService->returnAsset($asset, $request->validated(), $request->user());
        } catch (ValidationException $e) {
            return response()->json(['status' => false, 'message' => $this->firstError($e)], 422);
        }

        return response()->json([
            'status' => true,
            'message' => 'Asset returned successfully.',
            'data' => new AssetAssignmentResource($assignment),
        ]);
    }

    public function history(Request $request, Asset $asset)
    {
        if (! $request->user()->can('asset_view')) {
            abort(403);
        }

        $assignments = $asset->assignments()
            ->with(['hsEmployee', 'assignedBy', 'returnedBy'])
            ->get();

        return AssetAssignmentResource::collection($assignments);
    }

    protected function firstError(ValidationException $e)
    {
        return collect($e->errors())->flatten()->first() ?: $e->getMessage();
    }
}
