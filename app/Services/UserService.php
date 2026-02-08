<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public static function createUser(array $data): User
    {
        try{
            return DB::transaction(function () use ($data){

                $user = User::create([
                    'username'  => $data['username'],
                    'email'     => $data['email'],
                    'password'  => $data['password'],
                    'is_active' => true,
                ]);
    
                // assign role doctor
                if (!empty($data['role'])) {
                    $user->assignRole($data['role']);
                }
    
                UserDetail::create([
                    'user_id'   => $user->id,
                    'full_name' => $data['full_name'],
                    'phone'     => $data['phone'],
                    'gender'    => $data['gender'],
                    'birthdate' => $data['birthdate'],
                    'address'   => $data['address'],
                    'avatar'    => $data['avatar'],
                ]);
                return $user;
            });
        }catch (\Throwable $e) {
            throw $e;
        }
    }

    public static function updateUserDetail(array $data): UserDetail
    {
        try{
            $userDetail = UserDetail::where('user_id', $data['user_id'])->firstOrFail();

            $userDetail->update([
                'full_name' => $data['full_name'],
                'phone'     => $data['phone'],
                'gender'    => $data['gender'],
                'birthdate' => $data['birthdate'],
                'address'   => $data['address'],
                'avatar'    => $data['avatar'] ?? $userDetail->avatar,
            ]);

            return $userDetail;
        }catch(\Throwable $e){
            throw $e;
        }
    }

}
