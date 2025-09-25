<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    /**
     * __construct
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['permission:permissions.index']);
    }

    /**
     * function index
     *
     * @return void
     */
    public function index()
    {
        $permission = Permission::latest()->when(request()->q, function ($permissions) {
            $permissions = $permissions->where('name', 'like', '%' . request()->q . '%');
        })->paginate(5);

        $roles = Role::latest()->when(request()->q, function ($roles) {
            $roles->where('name', 'like', '%' . request()->q . '%');
        })->paginate(5);

        $permissions = Permission::all()->groupBy(function ($permission) {
            return explode('.', $permission->name)[0]; // Ambil bagian awal sebelum titik (users, roles, etc.)
        });

        // Tambahkan rolePermissions untuk setiap role
        $roles->each(function ($role) {
            $role->rolePermissions = $role->permissions->pluck('name')->toArray();
        });

        return view('admin.permission.index', compact('roles', 'permissions', 'permission'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'permission_name' => 'required|string',
            'actions' => 'required|array',
            'actions.*' => 'string'  
        ]);

        try {
            $menuName = strtolower($request->permission_name);

            foreach ($request->actions as $action) {
                $action = strtolower($action);
                Permission::create([
                    'name' => $menuName . '.' . $action,
                    'guard_name' => 'web'
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Akses Menu Berhasil di tambahkan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal Menambahkan Akses menu: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $menuName
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $menuName)
    {
        $request->validate([
            'new_name' => 'required|string',
            'actions' => 'required|array',
        ]);

        try {
            // Hapus permissions lama untuk menu ini
            Permission::where('name', 'like', $menuName . '.%')->delete();

            // Buat permissions baru
            foreach ($request->actions as $action) {
                Permission::create([
                    'name' => $request->new_name . '.' . $action,
                    'guard_name' => 'web'
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Permissions updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update permissions'
            ]);
        }
    }
}
