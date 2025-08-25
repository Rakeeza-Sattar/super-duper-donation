<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pledge;
use App\Mail\MonthlyReminderMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PledgeController extends Controller
{
    public function index(Request $request)
    {
        $query = Pledge::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $pledges = $query->latest()->paginate(20);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'pledges' => $pledges,
            ]);
        }

        return view('admin.pledges.index', compact('pledges'));
    }

    public function sendReminder(Pledge $pledge)
    {
        try {
            Mail::to($pledge->user->email)->send(new MonthlyReminderMail($pledge->user, $pledge));
            $pledge->markReminderSent();

            return response()->json([
                'success' => true,
                'message' => 'Reminder sent successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send reminder: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function sendBulkReminders(Request $request)
    {
        $pledgeIds = $request->pledge_ids;
        $pledges = Pledge::with('user')->whereIn('id', $pledgeIds)->get();

        $successful = 0;
        $failed = 0;

        foreach ($pledges as $pledge) {
            try {
                Mail::to($pledge->user->email)->send(new MonthlyReminderMail($pledge->user, $pledge));
                $pledge->markReminderSent();
                $successful++;
            } catch (\Exception $e) {
                $failed++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Reminders sent: {$successful} successful, {$failed} failed",
        ]);
    }
}