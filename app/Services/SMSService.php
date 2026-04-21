<?php

namespace App\Services;

class SMSService{
    public static function Send($phone, $message){
        /*
            \SMSGlobal\Credentials::set('37604a405218de8e99c49d5fbf67031a', 'e9cd612ec99a43d90ffb1d37673c2322');

            $sms = new \SMSGlobal\Resource\Sms();

            try {
                $response = $sms->sendToOne($phone, 'Your AWA Code is: ' . $code);
                print_r($response);
            } catch (\Exception $e) {
                echo $e->getMessage();
            }
        */
    }
}