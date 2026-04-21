<?php

namespace App\Services;

use App\Enums\OTPChannels;
use App\Mail\Otp as MailOtp;
use App\Models\OTP;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class OTPService{
    public static function Send($user, $channel = OTPChannels::MAIL->value){
        OTPService::ClearUserOtps($user);

        $code = rand(10000, 99999);
        OTP::create([
            'user_id' => $user->id,
            'code' => $code
        ]);

        if($channel == OTPChannels::MAIL->value)
            Mail::to($user->email)->queue(new MailOtp($user, $code));
        elseif($channel == OTPChannels::SMS->value){
            SMSService::Send($user->phone, $code);
        }else{
            Mail::to($user->email)->queue(new MailOtp($user, $code));
            SMSService::Send($user->phone, $code);
        }
    }

    private static function ClearUserOtps($user){
        OTP::where('user_id', $user->id)->delete();
    }

    public static function Verify($user, $channel, $code){
        $code = OTP::where('code', $code)->where('user_id', $user->id)->where('channel', $channel)->whereNull('used_at')->first();
        if(!$code) return false;

        $user->update([
            $channel == OTPChannels::MAIL->value ? 'email_verified_at' : 'phone_verified_at' => Carbon::now(),
            'can_reset_password' => true
        ]);
        $code->update([
            'used_at' => Carbon::now()
        ]);

        return true;
    }
}