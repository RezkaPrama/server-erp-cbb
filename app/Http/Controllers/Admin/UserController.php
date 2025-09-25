<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Master\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * __construct
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['permission:users.index|users.create|users.edit|users.delete']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::latest()->when(request()->q, function ($users) {
            $users = $users->where('name', 'like', '%' . request()->q . '%');
        })->paginate(10);
        $roles = Role::latest()->get();
        $employees = Employee::orderBy('nama')->get();
        return view('admin.user.index', compact('users', 'roles', 'employees'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::latest()->get();
        $employees = Employee::orderBy('nama')->get();
        return view('admin.user.create', compact('roles', 'employees'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Request $request)
    // {
    //     // Validasi input
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|unique:users,email',
    //         'username' => 'required|string|max:255|unique:users,username',
    //         'password' => 'required|string|min:6|confirmed',
    //         'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    //         'role' => 'required|array',
    //         'role.*' => 'exists:roles,name',
    //     ]);

    //     // Handle file upload
    //     $imagePath = null;
    //     if ($request->hasFile('image')) {
    //         $image = $request->file('image');
    //         $imageName = time() . '.' . $image->getClientOriginalExtension();
    //         $image->storeAs('public/users/profile_images', $imageName); // Simpan di storage/app/public/profile_images
    //         $imagePath = 'profile_images/' . $imageName; // Simpan path yang benar di database
    //     }


    //     // Simpan user
    //     $user = User::create([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'username' => $request->username,
    //         'password' => Hash::make($request->password),
    //         'image' => $imagePath, // Bisa null jika tidak ada gambar
    //     ]);

    //     // Assign role ke user
    //     $user->syncRoles($request->role);


    //     if ($user) {
    //         return redirect()->route('admin.user.index')->with(['success' => 'Data Berhasil Disimpan!']);
    //     } else {
    //         return redirect()->route('admin.user.index')->with(['error' => 'Data Gagal Disimpan!']);
    //     }
    // }

    public function store(Request $request)
    {
        // Add id_employee to validation
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'role' => 'required|array',
            'role.*' => 'exists:roles,name',
            'id_employee' => 'nullable|exists:m_employee,id', // Add validation for employee
        ]);

        // Handle file upload (unchanged)
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/users/profile_images', $imageName);
            $imagePath = 'profile_images/' . $imageName;
        }

        // Simpan user (add id_employee)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'image' => $imagePath,
            'id_employee' => $request->id_employee,
        ]);

        // Assign role ke user
        $user->syncRoles($request->role);

        if ($user) {
            return redirect()->route('admin.user.index')->with(['success' => 'Data Berhasil Disimpan!']);
        } else {
            return redirect()->route('admin.user.index')->with(['error' => 'Data Gagal Disimpan!']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::latest()->get();
        $employees = Employee::orderBy('nama')->get();
        $userRole = $user->roles->pluck('name')->toArray();

        return view('admin.user.edit', compact('user', 'roles', 'userRole', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function update(Request $request, User $user)
    // {
    //     $this->validate($request, [
    //         'name'      => 'required',
    //         'email'     => 'required|email|unique:users,email,' . $user->id
    //     ]);

    //     $user = User::findOrFail($user->id);

    //     if ($request->input('password') == "") {
    //         $user->update([
    //             'name'      => $request->input('name'),
    //             'email'     => $request->input('email')
    //         ]);
    //     } else {
    //         $user->update([
    //             'name'      => $request->input('name'),
    //             'email'     => $request->input('email'),
    //             'password'  => bcrypt($request->input('password'))
    //         ]);
    //     }

    //     //assign role
    //     $user->syncRoles($request->input('role'));

    //     if ($user) {
    //         //redirect dengan pesan sukses
    //         return redirect()->route('admin.user.index')->with(['success' => 'Data Berhasil Diupdate!']);
    //     } else {
    //         //redirect dengan pesan error
    //         return redirect()->route('admin.user.index')->with(['error' => 'Data Gagal Diupdate!']);
    //     }
    // }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validation rules - note email and username uniqueness except for current user
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'password' => 'nullable|string|min:6|confirmed', // Optional password change
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'role' => 'required|array',
            'role.*' => 'exists:roles,name',
            'id_employee' => 'nullable|exists:m_employee,id',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($user->image) {
                Storage::delete('public/users/' . $user->image);
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/users/profile_images', $imageName);
            $imagePath = 'profile_images/' . $imageName;
        } else {
            $imagePath = $user->image; // Keep existing image
        }

        // Update user data
        $user->name = $request->name;
        $user->email = $request->email;
        $user->username = $request->username;
        $user->id_employee = $request->id_employee;
        $user->image = $imagePath;

        // Update password if provided
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Update roles
        $user->syncRoles($request->role);

        if ($user) {
            return redirect()->route('admin.user.index')->with(['success' => 'Data Berhasil Diupdate!']);
        } else {
            return redirect()->route('admin.user.index')->with(['error' => 'Data Gagal Diupdate!']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();


        if ($user) {
            return response()->json([
                'status' => 'success'
            ]);
        } else {
            return response()->json([
                'status' => 'error'
            ]);
        }
    }

    /**
     * Get PIC Penagihan users based on jenis
     */
    // public function getPicPenagihan(Request $request)
    // {
    //     try {
    //         // Log untuk debugging
    //         Log::info('getPicPenagihan called', [
    //             'request_data' => $request->all(),
    //             'content_type' => $request->header('Content-Type'),
    //             'method' => $request->method()
    //         ]);

    //         $jenis = $request->input('jenis');
    //         $rayon = $request->input('rayon');

    //         // Log jenis yang diterima
    //         Log::info('Jenis PIC received: ' . $jenis);
    //         Log::info('Rayon received: ' . $rayon);

    //         // Validasi jenis PIC
    //         if (!$jenis) {
    //             Log::warning('Jenis PIC tidak ditemukan dalam request');
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Jenis PIC tidak valid'
    //             ], 400);
    //         }

    //         // Check if User model exists dan dapat diakses
    //         if (!class_exists('App\Models\User')) {
    //             Log::error('User model tidak ditemukan');
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Model User tidak ditemukan'
    //             ], 500);
    //         }

    //         // Inisialisasi query builder
    //         $query = User::query();

    //         // Check apakah tabel users memiliki kolom yang dibutuhkan
    //         $tableColumns = Schema::getColumnListing('users');
    //         Log::info('Available columns in users table:', $tableColumns);

    //         // Join dengan tabel m_rayon jika filter rayon diperlukan atau jika ingin menampilkan nama rayon
    //         $hasRayonJoin = false;
    //         if (in_array('id_rayon', $tableColumns)) {
    //             if ($rayon && $jenis === 'SALES') {
    //                 // Inner join untuk SALES dengan filter rayon
    //                 $query->join('m_rayon', 'users.id_rayon', '=', 'm_rayon.id')
    //                     ->where('m_rayon.name', $rayon);
    //                 $hasRayonJoin = true;
    //                 Log::info('Inner join with m_rayon applied for SALES rayon: ' . $rayon);
    //             } else {
    //                 // Left join untuk mendapatkan nama rayon tanpa filter atau untuk ASUP
    //                 $query->leftJoin('m_rayon', 'users.id_rayon', '=', 'm_rayon.id');
    //                 $hasRayonJoin = true;
    //                 Log::info('Left join with m_rayon applied to get rayon names');
    //             }
    //         }

    //         // Apply filter status active jika kolom status tersedia
    //         if (in_array('status', $tableColumns)) {
    //             $query->where('users.status', 'active');
    //         }

    //         // Filter berdasarkan jenis PIC
    //         if ($jenis === 'SALES') {
    //             if (in_array('iddept', $tableColumns) && in_array('idjab', $tableColumns)) {
    //                 $query->where('users.iddept', 'D-006')
    //                     ->where('users.idjab', 'O-025');

    //                 // Tambahkan filter rayon hanya jika $rayon tidak kosong
    //                 // (sudah ditangani di bagian join di atas)

    //             } else {
    //                 Log::error('Kolom iddept atau idjab tidak ditemukan di tabel users');
    //                 return response()->json([
    //                     'success' => false,
    //                     'message' => 'Struktur database tidak sesuai untuk SALES'
    //                 ], 500);
    //             }
    //         } elseif ($jenis === 'ASUP') {
    //             if (in_array('iddept', $tableColumns) && in_array('idjab', $tableColumns)) {
    //                 $query->where('users.iddept', 'D-006')
    //                     ->where('users.idjab', 'O-041');
    //             } else {
    //                 Log::error('Kolom iddept atau idjab tidak ditemukan di tabel users');
    //                 return response()->json([
    //                     'success' => false,
    //                     'message' => 'Struktur database tidak sesuai untuk ASUP'
    //                 ], 500);
    //             }
    //         } else {
    //             Log::warning('Jenis PIC tidak valid: ' . $jenis);
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Jenis PIC tidak valid. Pilihan yang tersedia: SALES, ASUP'
    //             ], 400);
    //         }

    //         // Tentukan kolom yang akan di-select berdasarkan ketersediaan kolom
    //         $selectColumns = ['users.id', 'users.name'];

    //         if (in_array('nip', $tableColumns)) {
    //             $selectColumns[] = 'users.nip';
    //         }
    //         if (in_array('iddept', $tableColumns)) {
    //             $selectColumns[] = 'users.iddept';
    //         }
    //         if (in_array('idjab', $tableColumns)) {
    //             $selectColumns[] = 'users.idjab';
    //         }
    //         if (in_array('id_rayon', $tableColumns)) {
    //             $selectColumns[] = 'users.id_rayon';
    //         }
    //         if (in_array('username', $tableColumns)) {
    //             $selectColumns[] = 'users.username';
    //         }

    //         // Tambahkan nama rayon jika ada join dengan m_rayon
    //         if ($hasRayonJoin) {
    //             $selectColumns[] = 'm_rayon.name as rayon_name';
    //         }

    //         Log::info('Query akan select kolom:', $selectColumns);
    //         Log::info('Query conditions applied for jenis: ' . $jenis . ($rayon ? ' with rayon: ' . $rayon : ''));

    //         // Eksekusi query
    //         $users = $query->select($selectColumns)
    //             ->orderBy('users.name', 'asc')
    //             ->get();

    //         Log::info('Users found: ' . $users->count());

    //         // Log warning jika tidak ada user yang ditemukan
    //         if ($users->isEmpty()) {
    //             $logMessage = 'No users found for jenis: ' . $jenis;
    //             if ($rayon) {
    //                 $logMessage .= ' and rayon: ' . $rayon;
    //             }
    //             Log::warning($logMessage);
    //         }

    //         // Return successful response
    //         return response()->json([
    //             'success' => true,
    //             'data' => $users,
    //             'rayon' => $rayon,
    //             'message' => 'Data berhasil diambil',
    //             'count' => $users->count(),
    //             'filters' => [
    //                 'jenis' => $jenis,
    //                 'rayon' => $rayon
    //             ]
    //         ]);
    //     } catch (\Exception $e) {
    //         // Log error dengan detail lengkap
    //         Log::error('Error getting PIC Penagihan: ' . $e->getMessage(), [
    //             'exception' => $e,
    //             'file' => $e->getFile(),
    //             'line' => $e->getLine(),
    //             'trace' => $e->getTraceAsString(),
    //             'request_data' => $request->all()
    //         ]);

    //         // Return error response
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage(),
    //             'error_code' => 'INTERNAL_SERVER_ERROR'
    //         ], 500);
    //     }
    // }
    public function getPicPenagihan(Request $request)
    {
        try {
            // Log untuk debugging
            Log::info('getPicPenagihan called', [
                'request_data' => $request->all(),
                'content_type' => $request->header('Content-Type'),
                'method' => $request->method()
            ]);

            $jenis = $request->input('jenis');
            $rayon = $request->input('rayon');

            // Log jenis yang diterima
            Log::info('Jenis PIC received: ' . $jenis);
            Log::info('Rayon received: ' . $rayon);

            // Validasi jenis PIC
            if (!$jenis) {
                Log::warning('Jenis PIC tidak ditemukan dalam request');
                return response()->json([
                    'success' => false,
                    'message' => 'Jenis PIC tidak valid'
                ], 400);
            }

            // Check if User model exists dan dapat diakses
            if (!class_exists('App\Models\User')) {
                Log::error('User model tidak ditemukan');
                return response()->json([
                    'success' => false,
                    'message' => 'Model User tidak ditemukan'
                ], 500);
            }

            // Inisialisasi query builder
            $query = User::query();

            // Check apakah tabel users memiliki kolom yang dibutuhkan
            $tableColumns = Schema::getColumnListing('users');
            Log::info('Available columns in users table:', $tableColumns);

            // Join dengan tabel m_rayon jika filter rayon diperlukan atau jika ingin menampilkan nama rayon
            $hasRayonJoin = false;
            if (in_array('id_rayon', $tableColumns)) {
                if ($rayon && $jenis === 'SALES') {
                    // Inner join untuk SALES dengan filter rayon
                    $query->join('m_rayon', 'users.id_rayon', '=', 'm_rayon.id');
                    $hasRayonJoin = true;
                    Log::info('Inner join with m_rayon applied for SALES rayon: ' . $rayon);
                } else {
                    // Left join untuk mendapatkan nama rayon tanpa filter atau untuk ASUP
                    $query->leftJoin('m_rayon', 'users.id_rayon', '=', 'm_rayon.id');
                    $hasRayonJoin = true;
                    Log::info('Left join with m_rayon applied to get rayon names');
                }
            }

            // Apply filter status active jika kolom status tersedia
            if (in_array('status', $tableColumns)) {
                $query->where('users.status', 'active');
            }

            // Filter berdasarkan jenis PIC
            if ($jenis === 'SALES') {
                if (in_array('iddept', $tableColumns) && in_array('idjab', $tableColumns)) {
                    $query->where('users.iddept', 'D-006')
                        ->where('users.idjab', 'O-025');

                    // Tambahkan filter rayon hanya jika $rayon tidak kosong
                    // (sudah ditangani di bagian join di atas)

                } else {
                    Log::error('Kolom iddept atau idjab tidak ditemukan di tabel users');
                    return response()->json([
                        'success' => false,
                        'message' => 'Struktur database tidak sesuai untuk SALES'
                    ], 500);
                }
            } elseif ($jenis === 'ASUP') {
                if (in_array('iddept', $tableColumns) && in_array('idjab', $tableColumns)) {
                    $query->where('users.iddept', 'D-006')
                        ->where('users.idjab', 'O-041');
                } else {
                    Log::error('Kolom iddept atau idjab tidak ditemukan di tabel users');
                    return response()->json([
                        'success' => false,
                        'message' => 'Struktur database tidak sesuai untuk ASUP'
                    ], 500);
                }
            } else {
                Log::warning('Jenis PIC tidak valid: ' . $jenis);
                return response()->json([
                    'success' => false,
                    'message' => 'Jenis PIC tidak valid. Pilihan yang tersedia: SALES, ASUP'
                ], 400);
            }

            // Tentukan kolom yang akan di-select berdasarkan ketersediaan kolom
            $selectColumns = ['users.id', 'users.name'];

            if (in_array('nip', $tableColumns)) {
                $selectColumns[] = 'users.nip';
            }
            if (in_array('iddept', $tableColumns)) {
                $selectColumns[] = 'users.iddept';
            }
            if (in_array('idjab', $tableColumns)) {
                $selectColumns[] = 'users.idjab';
            }
            if (in_array('id_rayon', $tableColumns)) {
                $selectColumns[] = 'users.id_rayon';
            }
            if (in_array('username', $tableColumns)) {
                $selectColumns[] = 'users.username';
            }

            // Tambahkan nama rayon jika ada join dengan m_rayon
            if ($hasRayonJoin) {
                $selectColumns[] = 'm_rayon.name as rayon_name';
            }

            Log::info('Query akan select kolom:', $selectColumns);
            Log::info('Query conditions applied for jenis: ' . $jenis . ($rayon ? ' with rayon: ' . $rayon : ''));

            // Eksekusi query
            $users = $query->select($selectColumns)
                ->orderBy('users.name', 'asc')
                ->get();

            Log::info('Users found: ' . $users->count());

            // Log warning jika tidak ada user yang ditemukan
            if ($users->isEmpty()) {
                $logMessage = 'No users found for jenis: ' . $jenis;
                if ($rayon) {
                    $logMessage .= ' and rayon: ' . $rayon;
                }
                Log::warning($logMessage);
            }

            // Return successful response
            return response()->json([
                'success' => true,
                'data' => $users,
                'rayon' => $rayon,
                'message' => 'Data berhasil diambil',
                'count' => $users->count(),
                'filters' => [
                    'jenis' => $jenis,
                    'rayon' => $rayon
                ]
            ]);
        } catch (\Exception $e) {
            // Log error dengan detail lengkap
            Log::error('Error getting PIC Penagihan: ' . $e->getMessage(), [
                'exception' => $e,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            // Return error response
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage(),
                'error_code' => 'INTERNAL_SERVER_ERROR'
            ], 500);
        }
    }
}
