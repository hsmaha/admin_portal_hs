<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;
use App\Http\Resources\PermissionResource;
use App\Http\Resources\PermissionsResources;

class PermissionsController extends Controller
{
    /**
     * Display a listing of Permission.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // if (! Gate::allows('users_manage')) {
        //     return abort(401);
        // }

        $permissions = Permission::all();
        return new PermissionsResources($permissions);
    }

   

    /**
     * Store a newly created Permission in storage.
     *
     * @param  \App\Http\Requests\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // if (! Gate::allows('users_manage')) {
        //     return abort(401);
        // }

        $request->validate(
            [
                'name' => 'required|max:100|unique:permissions',
            ]
        );
        $request->request->add(['guard_name' => 'sanctum']);
        Permission::create($request->all());

        return response()->json(['status' => true, 'message' => 'Permission successfully saved.']);
    }


    /**
     * Show the form for editing Permission.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Permission $permission)
    {
        // if (! Gate::allows('users_manage')) {
        //     return abort(401);
        // }

        return view('admin.permissions.edit', compact('permission'));
    }

    /**
     * Update Permission in storage.
     *
     * @param  \App\Http\Requests\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Permission $permission)
    {
        // if (! Gate::allows('users_manage')) {
        //     return abort(401);
        // }
        $request->validate(
            [
                'name' => 'required|max:100|unique:permissions,name,'. $permission->id,
            ]
        );
        $request->request->add(['guard_name' => 'sanctum']);
        $permission->update($request->all());

        return response()->json(['status' => true, 'message' => 'Permission successfully updated.']);
    }


    /**
     * Remove Permission from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Permission $permission)
    {
        // if (! Gate::allows('users_manage')) {
        //     return abort(401);
        // }

        $permission->delete();

        return response()->json(['status' => true, 'message' => 'Permission successfully deleted.']);
    }

    public function show(Permission $permission)
    {
        // if (! Gate::allows('users_manage')) {
        //     return abort(401);
        // }

        return new PermissionResource($permission);
    }

    /**
     * Delete all selected Permission at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        Permission::whereIn('id', request('ids'))->delete();

        return response()->noContent();
    }

    public function userPermissions()
    {
        return auth()->user()->getAllPermissions()->pluck('name');
    }
}
