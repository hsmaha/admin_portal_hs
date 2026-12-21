<?php

namespace App\Http\Controllers\Admin;

use App\Asset;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAssetRequest;
use App\Http\Requests\UpdateAssetRequest;
use App\Http\Resources\AssetResource;
use App\Http\Resources\AssetsResource;
use App\Services\AssetCodeGenerator;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        if (! $request->user()->can('asset_view')) {
            abort(403);
        }

        $assets = Asset::query()
            ->with(['currentAssignment.hsEmployee'])
            ->when($request->asset_type, function ($q, $v) {
                $q->where('asset_type', $v);
            })
            ->when($request->status, function ($q, $v) {
                $q->where('status', $v);
            })
            ->when($request->brand, function ($q, $v) {
                $q->where('brand', $v);
            })
            ->when($request->vendor, function ($q, $v) {
                $q->where('vendor', $v);
            })
            ->when($request->search, function ($q, $search) {
                $q->where(function ($query) use ($search) {
                    $query->where('asset_code', 'like', "%{$search}%")
                        ->orWhere('serial_number', 'like', "%{$search}%")
                        ->orWhere('imei', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhereHas('currentAssignment', function ($aq) use ($search) {
                            $aq->where('employee_name', 'like', "%{$search}%")
                                ->orWhere('employee_email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->branch, function ($q, $branch) {
                $q->whereHas('currentAssignment', function ($aq) use ($branch) {
                    $aq->where('branch', $branch);
                });
            })
            ->when($request->department, function ($q, $department) {
                $q->whereHas('currentAssignment', function ($aq) use ($department) {
                    $aq->where('department', $department);
                });
            })
            ->latest()
            ->get();

        return new AssetsResource($assets);
    }

    public function store(StoreAssetRequest $request, AssetCodeGenerator $codeGenerator)
    {
        if (! $request->user()->can('asset_create')) {
            abort(403);
        }

        $data = $request->validated();
        $data['asset_code'] = $codeGenerator->generate();
        $data['created_by'] = $request->user()->id;
        $data['status'] = 'available';

        Asset::create($data);

        return response()->json(['status' => true, 'message' => 'Asset successfully saved.']);
    }

    public function show(Request $request, Asset $asset)
    {
        if (! $request->user()->can('asset_view')) {
            abort(403);
        }

        $asset->load([
            'currentAssignment.hsEmployee',
            'assignments.hsEmployee',
            'assignments.assignedBy',
            'assignments.returnedBy',
            'documents.uploadedBy',
            'emailLogs.sentBy',
        ]);

        return new AssetResource($asset);
    }

    public function update(UpdateAssetRequest $request, Asset $asset)
    {
        if (! $request->user()->can('asset.edit')) {
            abort(403);
        }

        $data = $request->validated();

        if (isset($data['status']) && $data['status'] === 'assigned' && $asset->status !== 'assigned') {
            return response()->json([
                'status' => false,
                'message' => 'Use the Assign action to mark an asset as Assigned.',
            ], 422);
        }

        $asset->update($data);

        return response()->json(['status' => true, 'message' => 'Asset successfully updated.']);
    }

    public function destroy(Request $request, Asset $asset)
    {
        if (! $request->user()->can('asset.delete')) {
            abort(403);
        }

        if ($asset->status === 'assigned') {
            return response()->json([
                'status' => false,
                'message' => 'Return the asset before deleting it.',
            ], 422);
        }

        $asset->delete();

        return response()->json(['status' => true, 'message' => 'Asset successfully deleted.']);
    }
}
