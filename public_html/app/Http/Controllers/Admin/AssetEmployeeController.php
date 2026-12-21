<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\AssetAssignmentResource;
use App\Http\Resources\AssetEmployeeResource;
use App\HsEmployee;
use Illuminate\Http\Request;

class AssetEmployeeController extends Controller
{
    public function search(Request $request)
    {
        if (! $request->user()->can('asset_view')) {
            abort(403);
        }

        $q = $request->get('q');

        $employees = HsEmployee::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('emp_id', 'like', "%{$q}%")
                        ->orWhere('first_name', 'like', "%{$q}%")
                        ->orWhere('last_name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('designation', 'like', "%{$q}%");
                });
            })
            ->orderBy('first_name')
            ->get();

        return AssetEmployeeResource::collection($employees);
    }

    public function assetHistory(Request $request, HsEmployee $hsEmployee)
    {
        if (! $request->user()->can('asset_view')) {
            abort(403);
        }

        $assignments = $hsEmployee->assetAssignments()->with('asset')->get();

        return response()->json([
            'employee' => new AssetEmployeeResource($hsEmployee),
            'current' => AssetAssignmentResource::collection($assignments->whereNull('returned_at')->values()),
            'previous' => AssetAssignmentResource::collection($assignments->whereNotNull('returned_at')->values()),
        ]);
    }
}
