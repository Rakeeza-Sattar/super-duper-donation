<?php
namespace App\Mail;

use App\Models\User;
use App\Models\Pledge;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MonthlyReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $pledge;

    public function __construct(User $user, Pledge $pledge)
    {
        $this->user = $user;
        $this->pledge = $pledge;
    }

    public function build()
    {
        return $this->view('emails.monthly-reminder')
                   ->subject('HARF - Monthly Donation Reminder')
                   ->with([
                       'user' => $this->user,
                       'pledge' => $this->pledge,
                   ]);
    }
}