<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otp;
    public string $fullName;

    public function __construct(string $otp, string $fullName)
    {
        $this->otp = $otp;
        $this->fullName = $fullName;
    }

    public function build()
    {
        return $this->subject('Your ADSSU Voting System Verification Code')
                    ->view('emails.otp');
    }
}
