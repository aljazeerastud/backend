<?php

namespace App\Services\User;

use App\Enums\OTPChannels;
use App\Events\UserRegistered;
use App\Models\User;
use App\Services\OTPService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService{
    public static function Register($req){
        $user = User::create($req->all());
        UserRegistered::dispatch($user);

        $user->access_token = $user->createToken('API')->plainTextToken;
        return $user;
    }

    public static function Login($req){
        $user = User::where('email', $req->handler)->first();
        if(!$user) $user = User::where('phone', $req->handler)->first();
        if(!$user) return false;

        if(Auth::attempt([
            'email' => $req->handler,
            'password' => $req->password
        ])){
            $user->access_token = $user->createToken('API')->plainTextToken;
            return $user;
        }

        if(Auth::attempt([
            'phone' => $req->handler,
            'password' => $req->password
        ])){
            $user->access_token = $user->createToken('API')->plainTextToken;
            return $user;
        }

        return false;
    }

    public static function Logout(){
        auth('sanctum')->user()->tokens()->delete();
    }

    public static function RequestResetPassword($req){
        $user = User::where('email', $req->handler)->first();
        if(!$user) $user = User::where('phone', $req->handler)->first();
        if(!$user) return false;

        OTPService::Send($user);
        return true;
    }

    public static function ResetPassword($req){
        $user = User::where('email', $req->handler)->first();
        if(!$user) $user = User::where('phone', $req->handler)->first();
        if(!$user) return false;

        return $user->update([
            'password' => Hash::make($req->password)
        ]);
    }

    public static function UpdateProfile($req){
        $data = $req->validated();
        $user = auth('sanctum')->user();

        if ($req->has('password')) {
            $data['password'] = Hash::make($req->password);
        }
        $user->update($data);

        if ($req->has('phone') && $data['phone'] !== $user->phone) {
            $data['phone_verified_at'] = null;
            OTPService::Send($user, OTPChannels::SMS->value);
        }

        if ($req->has('email') && $data['email'] !== $user->email) {
            $data['email_verified_at'] = null;
            OTPService::Send($user);
        }

        return $user;
    }

    public static function DeleteProfile($req){
        $user = auth('sanctum')->user();
        $user->update(['delete_account_reason' => $req->delete_account_reason]);
        return $user->delete();
    }
}