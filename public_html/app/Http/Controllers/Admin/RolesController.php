<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use App\Http\Resources\RoleResource;
use Illuminate\Support\Facades\Gate;
use App\Http\Resources\RolesResources;
use Spatie\Permission\Models\Permission;

class RolesController extends Controller
{
    /**
     * Display a listing of Role.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // if (! Gate::allows('users_manage')) {
        //     return abort(401);
        // }

        $roles = Role::latest()->get();
        return new RolesResources($roles);
    }

    /**
     * Show the form for creating new Role.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // if (! Gate::allows('users_manage')) {
        //     return abort(401);
        // }
        $permissions = Permission::get()->pluck('name', 'name');
        return new PermissionsResources($permissions);
    }

    /**
     * Store a newly created Role in storage.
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
                'name' => 'required|max:100|unique:roles',
            ]
        );
        $request->request->add(['guard_name' => 'sanctum']);
        $role = Role::create($request->except('permissions'));
        $permissions = $request->input('permissions') ? $request->input('permissions') : [];
        $permissions_list = array_map(function ($array) {
            return $array['name'];
        }, $permissions);
        $role->givePermissionTo($permissions_list);

        return response()->json(['status' => true, 'message' => 'Role successfully saved.']);
    }


    /**
     * Show the form for editing Role.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Role $role)
    {
        // if (! Gate::allows('users_manage')) {
        //     return abort(401);
        // }
        $permissions = Permission::get()->pluck('name', 'name');
        return [
            'role' => new RoleResource($role),
            'permissions' => new PermissionsResources($permissions)
        ];
    }

    /**
     * Update Role in storage.
     *
     * @param  \App\Http\Requests\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Role $role)
    {
        // dd($role);
        // if (! Gate::allows('users_manage')) {
        //     return abort(401);
        // }
        $request->validate(
            [
                'name' => 'required|unique:roles,name,'. $role->id,
            ]
        );
        $request->request->add(['guard_name' => 'sanctum']);

        $role->update($request->except('permissions'));
        $permissions = $request->input('permissions') ? $request->input('permissions') : [];

        $permissions_list = array_map(function ($array) {
            return $array['name'];
        }, $permissions);
        $role->syncPermissions($permissions_list);

        return response()->json(['status' => true, 'message' => 'Role successfully updated.']);
    }

    public function show(Role $role)
    {
        // if (! Gate::allows('users_manage')) {
        //     return abort(401);
        // }

        $role->load('permissions');
        return new RoleResource($role);
    }


    /**
     * Remove Role from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Role $role)
    {
        // if (! Gate::allows('users_manage')) {
        //     return abort(401);
        // }

        $role->delete();

        return response()->json(['status' => true, 'message' => 'Role successfully deleted.']);
    }

    /**
     * Delete all selected Role at once.
     *
     * @param Request $request
     */
    public function massDestroy(Request $request)
    {
        Role::whereIn('id', request('ids'))->delete();

        return response()->noContent();
    }

    public function userRoles()
    {
        return auth()->user()->getRoleNames();
    }
}
