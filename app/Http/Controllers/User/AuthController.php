<?php

namespace App\Http\Controllers\User;

use App\Enums\OTPChannels;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\DeleteProfileRequest;
use App\Http\Requests\User\LoginRequest;
use App\Http\Requests\User\RegisterRequest;
use App\Http\Requests\User\RequestResetPasswordRequest;
use App\Http\Requests\User\ResendOtpRequest;
use App\Http\Requests\User\ResetPasswordRequest;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Http\Requests\User\VerifyOtpRequest;
use App\Http\Responses\Response;
use App\Models\User;
use App\Services\OTPService;
use App\Services\User\AuthService;

class AuthController extends Controller
{
    public function register(RegisterRequest $request){
        return Response::Success(AuthService::Register($request), __('messages.user_registered'));
    }

    public function send_otp(ResendOtpRequest $request){
        $user = '';
        if($request->channel == OTPChannels::MAIL->value) $user = User::where('email', $request->email)->first();
        if($request->channel == OTPChannels::SMS->value) $user = User::where('phone', $request->phone)->first();

        if(!$user) return Response::Error([], __('messages.user_not_found'), 404);
        OTPService::Send($user, $request->channel);

        return Response::Success([], __('messages.otp_sent'));
    }

    public function verify_otp(VerifyOtpRequest $request){
        $user = '';
        if($request->channel == OTPChannels::MAIL->value) $user = User::where('email', $request->email)->first();
        if($request->channel == OTPChannels::SMS->value) $user = User::where('phone', $request->phone)->first();

        if(!$user) return Response::Error([], __('messages.user_not_found'), 404);

        if(OTPService::Verify($user, $request->channel, $request->code)) return Response::Success([], __('messages.otp_verified'));
        else return Response::Error([], __('messages.invalid_otp'), 400);
    }

    public function login(LoginRequest $request){
        $res = AuthService::Login($request);
        if($res == false) return Response::Error([], __('messages.invalid_credentials'), 400);
        else return Response::Success($res, __('messages.logged_in'));
    }

    public function logout(){
        AuthService::Logout();
        return Response::Success([], __('messages.logged_out'));
    }

    public function request_reset_password(RequestResetPasswordRequest $request){
        if(AuthService::RequestResetPassword($request)) return Response::Success([], __('messages.otp_sent'));
        else return Response::Error([], __('messages.user_not_found'), 404);
    }

    public function reset_password(ResetPasswordRequest $request){
        if(AuthService::ResetPassword($request)) return Response::Success([], __('messages.password_reseted'));
        else return Response::Error([], __('messages.error'));
    }

    public function update_profile(UpdateProfileRequest $request){
        return Response::Success(AuthService::UpdateProfile($request), __('messages.profile_updated'));
    }

    public function delete_profile(DeleteProfileRequest $request){
        return Response::Success(AuthService::DeleteProfile($request), __('messages.profile_deleted'));
    }
}
