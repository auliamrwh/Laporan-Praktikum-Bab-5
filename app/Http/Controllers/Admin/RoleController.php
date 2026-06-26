<?php
// File: app/Http/Controllers/Admin/RoleController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Tampilkan daftar semua role beserta jumlah permission
     */
    public function index()
    {
        $roles = Role::withCount('permissions')->get();
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Tampilkan form tambah role baru
     */
    public function create()
    {
        // Kelompokkan permission berdasarkan suffix (misal: users, roles, dashboard)
        $permissions = Permission::all()->groupBy(function ($permission) {
            $parts = explode('-', $permission->name);
            return strtoupper(end($parts));
        });

        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * Simpan role baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255|unique:roles,name',
            'permissions'   => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role = Role::create(['name' => $request->name]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('admin.roles.index')
                         ->with('success', 'Role berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit role
     */
    public function edit(Role $role)
    {
        $permissions = Permission::all()->groupBy(function ($permission) {
            $parts = explode('-', $permission->name);
            return strtoupper(end($parts));
        });

        // Ambil nama permission yang sudah dimiliki role ini
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update role dan sync permission
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name'          => 'required|string|max:255|unique:roles,name,' . $role->id,
            'permissions'   => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role->update(['name' => $request->name]);

        // syncPermissions() = hapus permission lama, ganti dengan yang baru
        $role->syncPermissions($request->permissions ?? []);

        return redirect()->route('admin.roles.index')
                         ->with('success', 'Role berhasil diperbarui.');
    }

    /**
     * Hapus role
     */
    public function destroy(Role $role)
    {
        // Proteksi: role admin tidak boleh dihapus
        if ($role->name === 'admin') {
            return redirect()->route('admin.roles.index')
                             ->with('error', 'Role admin tidak dapat dihapus.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')
                         ->with('success', 'Role berhasil dihapus.');
    }
}
