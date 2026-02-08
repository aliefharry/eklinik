<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(){
        $roles = Role::with('permissions')->get();

        return view('roles.index', compact('roles'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|unique:roles,name'
            ]);

            Role::create([
                'name' => $request->name,
                'guard_name' => 'web',
                'is_active' => true
            ]);

            return back()->with('success', 'Role created successfully');

        } catch (\Illuminate\Validation\ValidationException $e) {

            return back()
                ->withErrors($e->validator)
                ->with('error', $e->validator->errors()->first());

        } catch (\Exception $e) {

            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }


    public function update(Request $request, Role $role){

        if($role->name === 'admin'){
            return back()->with('error', 'Admin role cannot be edited');
        }

        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id
        ]);

        $role->update([
            'name' => $request->name
        ]);

        return back ()->with('success', 'Role Updated');
    }

    public function toggle(Role $role){

        if($role->name === 'admin'){
            return back()->with('error', 'Admin role cannot be disabled');
        }

        $role->update([
            'is_active' => ! $role->is_active
        ]);

        return back()->with('success', 'Role status updated');
    }
}
