<?php
namespace App\Mail;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DonationApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $donation;

    public function __construct(Donation $donation)
    {
        $this->donation = $donation;
    }

    public function build()
    {
        $subject = $this->donation->type === 'monthly' 
            ? 'Your monthly donation has been successfully received'
            : 'Your donation has been approved';

        return $this->view('emails.donation-approved')
                   ->subject('HARF - ' . $subject)
                   ->with([
                       'donation' => $this->donation,
                   ]);
    }
}