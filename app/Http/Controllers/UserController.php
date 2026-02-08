<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        $roles = Role::where('is_active', true)->get();

        return view('user.index', compact('roles'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'user_fullname'     => 'required',
                'user_username'     => 'required|unique:users,username',
                'user_email'        => 'required|email|unique:users,email',
                'user_phone'        => 'required',
                'user_gender'       => 'required',
                'user_birthdate'    => 'required',
                'user_address'      => 'required',
                'user_role'         => 'required|exists:roles,name',
                'user_avatar'       => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'errors' => $e->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $user = User::create([
                'username'      => $request->user_username,
                'email'         => $request->user_email,
                'password'      => date('Ymd', strtotime($request->user_birthdate)),
                'is_active'     => 1,
            ]);

            $user->assignRole($request->user_role);

            $filename = null;
            if ($request->hasFile('user_avatar')) {
                $avatar = $request->file('user_avatar');
                $filename = time().'_'.$avatar->getClientOriginalName();
                $avatar->move(public_path('uploads/avatars'), $filename);
            }

            UserDetail::create([
                'user_id'   => $user->id,
                'full_name' => $request->user_fullname,
                'phone'     => $request->user_phone,
                'gender'    => $request->user_gender,
                'birthdate' => $request->user_birthdate,
                'address'   => $request->user_address,
                'avatar'    => $filename,
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'User created successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function datatable()
    {
        $users = User::with('roles', 'detail')->get();

        return DataTables()->of($users)
            ->addColumn('avatar', function ($user){
                $avatar = $user->detail?->avatar ?? 'default.jpg';
                $url = asset('uploads/avatars/' . $avatar);

                return '<img src="'.$url.'" class="w-35px h-35px rounded-circle" />';
            })

            ->addColumn('name_email', function ($user){
                return '
                        <div class="d-flex flex-column">
                        <strong>'.$user->detail?->full_name.'</strong>
                        <span>'.$user->email.'</span>
                        </div>';
            })

            ->addColumn('role', function ($user){
                return $user->roles->pluck('name')->implode(', ');
            })

            ->addColumn('last_login', function ($user){
                return $user->last_login ? date('d M Y H:s', strtotime($user->last_login)): '-';
            })

            ->addColumn('joined', function ($user){
                return $user->created_at->format('d M Y');
            })

            ->addColumn('status', function ($user) {
                return $user->is_active
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-secondary">Inactive</span>';
            })

            ->addColumn('actions', function ($user) {
                $isAdmin = $user->roles->contains('name', 'admin'); // cek role admin

                $actionBtn = $isAdmin ? '' : '
                    <td class="text-end">
                        <a href="#" class="btn btn-light btn-active-light-primary btn-flex btn-center btn-sm" 
                           data-kt-menu-trigger="click" 
                           data-kt-menu-placement="bottom-end">
                            Actions
                            <i class="ki-duotone ki-down fs-5 ms-1"></i>
                        </a>
            
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 
                                    menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">
            
                            <div class="menu-item px-3">
                                <a href="javascript:void(0)" class="menu-link px-3 editUser" data-id="'.$user->id.'">Detail</a>
                            </div>
            
                            <div class="menu-item px-3">
                                <a href="javascript:void(0)" class="menu-link px-3 deleteUser" data-id="'.$user->id.'">
                                    Delete
                                </a>
                            </div>
            
                        </div>
                    </td>
                ';
                return $user->is_active ?'
                    '.$actionBtn.'
                ': null;
            })
            
    
            ->rawColumns(['avatar', 'name_email', 'actions', 'status'])
            ->make(true);


    }

    public function detail($id)
    {
        $user = User::with(['detail', 'roles'])->findorfail($id);

        return view('user.view', compact('user'));
    }


}
