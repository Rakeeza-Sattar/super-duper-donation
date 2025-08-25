<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pledge extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'monthly_amount', 'status', 'next_due_date',
        'last_reminder_sent', 'reminder_count'
    ];

    protected $casts = [
        'monthly_amount' => 'decimal:2',
        'next_due_date' => 'date',
        'last_reminder_sent' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeDueForReminder($query)
    {
        $today = Carbon::today();
        $reminderDate = $today->addDays(3); // 3 days before due date
        
        return $query->active()
                    ->where('next_due_date', '<=', $reminderDate)
                    ->where(function($q) use ($today) {
                        $q->whereNull('last_reminder_sent')
                          ->orWhere('last_reminder_sent', '<', $today);
                    });
    }

    // Methods
    public function updateNextDueDate()
    {
        $this->next_due_date = Carbon::parse($this->next_due_date)->addMonth();
        $this->save();
    }

    public function markReminderSent()
    {
        $this->last_reminder_sent = Carbon::today();
        $this->reminder_count++;
        $this->save();
    }
}