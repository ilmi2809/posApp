<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    // Code checks these roles by name (hasRole), so they can't be renamed or deleted
    private const BUILT_IN_ROLES = ['Superadmin', 'Admin Stock', 'Kasir'];

    private function groupedPermissions()
    {
        return Permission::all()->groupBy(fn ($perm) => explode('.', $perm->name)[0]);
    }

    public function index()
    {
        $roles = Role::with('permissions')->get();
        $allPermissions = $this->groupedPermissions();

        return view('roles.index', compact('roles', 'allPermissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        $role = Role::create(['name' => $request->input('name'), 'guard_name' => 'web']);
        if ($request->has('permissions')) {
            $role->syncPermissions($request->input('permissions'));
        }

        return redirect()->route('roles.index')
            ->with('success', "Role '{$role->name}' berhasil dibuat.");
    }

    public function edit(Role $role)
    {
        $allPermissions = $this->groupedPermissions();

        return view('roles.edit', compact('role', 'allPermissions'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:roles,name,'.$role->id],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        if (in_array($role->name, self::BUILT_IN_ROLES) && $request->input('name') !== $role->name) {
            return back()->withInput()->with('error', 'Nama role bawaan sistem tidak boleh diubah.');
        }

        $role->name = $request->input('name');
        $role->save();

        $role->syncPermissions($request->input('permissions', []));

        return redirect()->route('roles.index')
            ->with('success', "Hak akses / privilege role '{$role->name}' berhasil diperbarui.");
    }

    public function destroy(Role $role)
    {
        if (in_array($role->name, self::BUILT_IN_ROLES)) {
            return back()->with('error', 'Role bawaan sistem tidak boleh dihapus.');
        }

        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}
