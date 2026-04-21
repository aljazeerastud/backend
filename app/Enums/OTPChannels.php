<?php

namespace App\Enums;

enum OTPChannels: string
{
    case MAIL = 'MAIL';
    case SMS = 'SMS';
    case MAIL_AND_SMS = 'MAIL_AND_SMS';
}