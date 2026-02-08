<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorSpecialization;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\DataTables;
use Spatie\Permission\Models\Role;

class DoctorController extends Controller
{   
    public function index()
    {
        $specialization = DoctorSpecialization::where('is_active', true)->get();

        return view('doctors.index', compact('specialization'));
    }

    public function add()
    {
        return view('doctors.form');
    }

    public function store(Request $request)
    {
        try{
            DB::beginTransaction();

            $filename = null;
            if ($request->hasFile('user_avatar')) {
                $avatar = $request->file('user_avatar');
                $filename = time().'_'.$avatar->getClientOriginalName();
                $avatar->move(public_path('uploads/avatars'), $filename);
            }

            $user = UserService::createUser([
                'username'      => $request->user_username,
                'email'         => $request->user_email,
                'password'      => date('Ymd', strtotime($request->user_birthdate)),
                'role'          => 'doctor',

                'full_name'     => $request->user_fullname,
                'phone'         => $request->user_phone,
                'gender'        => $request->user_gender,
                'birthdate'     => $request->user_birthdate,
                'address'       => $request->user_address,
                'avatar'        => $filename,
            ]);

            $doctor = Doctor::create([
                'user_id'               => $user->id,
                'sip_number'            => $request->user_sipnumber,
                'specialization_id'     => $request->user_specialization,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Doctor created successfully!'
            ]);

        } catch (ValidationException $e) {

            DB::rollBack();

            Log::error('Create failed!', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'errors' => $e->errors()
            ], 422);

            } catch (\Throwable $e) {

                return response()->json([
                    'message' => 'Failed to create doctor',
                    'error'   => $e->getMessage()
                ], 500);
            }
    }

    public function update(Request $request, Doctor $doctor)
    {
        try{
            DB::beginTransaction();

            $filename = $doctor->user->detail->avatar ?? null;
            if ($request->hasFile('user_avatar')) {
                $avatar = $request->file('user_avatar');
                $filename = time().'_'.$avatar->getClientOriginalName();
                $avatar->move(public_path('uploads/avatars'), $filename);
            }

            $userDetail = UserService::updateUserDetail([
                'user_id'   => $doctor->user_id,
                'full_name' => $request->user_fullname,
                'phone'     => $request->user_phone,
                'gender'    => $request->user_gender,
                'birthdate' => $request->user_birthdate,
                'address'   => $request->user_address,
                'avatar'    => $filename,
            ]);

            $doctor->update([
                'specialization_id' => $request->specialization_id,
                'is_active'         => $request->is_active ?? true,
                'sip_number'        => $request->sip_number,
            ]);

            $doctor->polies()->sync(
                collect($request->polies)->mapWithKeys(fn ($poliId) => [
                    $poliId => ['is_active' => true]
                ])
            );

            DB::commit();
            return response()->json([
                'message' => 'Doctor updated successfully'
            ]);
    
        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;
    
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error($e);
            dd($e);
            return response()->json([
                'message' => 'Failed to update doctor'
            ], 500);
        }
    }

    public function datatable()
    {
        $doctors = Doctor::with([
            'user',
            'user.detail',
            'specialization',
            'polies'
        ]);
        
        return DataTables::of($doctors)
            ->addColumn('doctor', function ($doctor) {
            return '
                <div class="d-flex flex-column">
                    <span class="fw-bold">'.strtoupper($doctor->full_name).'</span>
                    <span class="text-muted">'.$doctor->doctor_code.'</span>
                </div>
            ';
        })

        ->addColumn('email', fn ($doctor) => $doctor->user?->email ?? '-')

        ->addColumn('specialization', fn ($doctor) =>
            $doctor->specialization?->name ?? '-'
        )

        ->addColumn('poli', function ($doctor) {
            if ($doctor->polies->isEmpty()) {
                return '-';
            }

            return $doctor->polies
                ->pluck('name')
                ->implode(', ');
        })

        ->addColumn('status', function ($doctor) {
            return $doctor->is_active
                ? '<span class="badge badge-light-success">Active</span>'
                : '<span class="badge badge-light-danger">Inactive</span>';
        })

        ->addColumn('actions', function ($doctor) {
            return '
                <a href="#" class="btn btn-light btn-sm"
                   data-kt-menu-trigger="click"
                   data-kt-menu-placement="bottom-end">
                    Actions
                    <i class="ki-duotone ki-down fs-5 ms-1"></i>
                </a>

                <div class="menu menu-sub menu-sub-dropdown w-125px py-4" data-kt-menu="true">
                    <div class="menu-item px-3">
                        <a href="'.route('doctors.show', $doctor->user_id).'" class="menu-link px-3">
                            Detail
                        </a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="javascript:void(0)"
                           class="menu-link px-3 deleteDoctor"
                           data-id="'.$doctor->id.'">
                            Delete
                        </a>
                    </div>
                </div>
            ';
        })

        ->rawColumns(['doctor', 'status', 'actions'])
        ->make(true);
    }

    public function show($id)
    {
        $user = User::with(['detail', 'roles', 'doctor'])->findorfail($id);
        $specialization = DoctorSpecialization::where('is_active', true)->get();

        return view('doctors.detail', compact('user', 'specialization'));
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->update(['is_active' => false]);
        $doctor->user->update(['is_active' => false]);
    
        return response()->json([
            'message' => 'Doctor deactivated'
        ]);
    }

    public function restore(Doctor $doctor)
    {
        $doctor->update(['is_active' => true]);
        $doctor->user->update(['is_active' => true]);
    
        return response()->json([
            'message' => 'Doctor activated'
        ]);
    }
}
