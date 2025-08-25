<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $purpose;

    public function __construct($otp, $purpose = 'Verification')
    {
        $this->otp = $otp;
        $this->purpose = $purpose;
    }

    public function build()
    {
        return $this->view('emails.otp')
                   ->subject('HARF - ' . $this->purpose . ' OTP')
                   ->with([
                       'otp' => $this->otp,
                       'purpose' => $this->purpose,
                   ]);
    }
}