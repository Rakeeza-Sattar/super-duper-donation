<?php
namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Pledge;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\FileUploadService;
use App\Mail\DonationApprovedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class DonationController extends Controller
{
    protected $notificationService;
    protected $fileUploadService;

    public function __construct(
        NotificationService $notificationService,
        FileUploadService $fileUploadService
    ) {
        $this->notificationService = $notificationService;
        $this->fileUploadService = $fileUploadService;
    }

    // API: Get user donations
    public function index(Request $request)
    {
        $user = Auth::guard('api')->user();
        
        $query = $user->donations()->with('approvedBy');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Apply search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('donation_id', 'like', "%{$search}%")
                  ->orWhere('amount', 'like', "%{$search}%");
            });
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $donations = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'donations' => $donations,
        ]);
    }

    // API: Create monthly user donation
    public function storeMonthly(Request $request)
    {
        $request->validate([
            'donor_name' => 'required|string|max:255',
            'donor_email' => 'required|email',
            'donor_phone' => 'nullable|string|max:20',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:paypal,bank_transfer',
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'is_anonymous' => 'boolean',
        ]);

        $user = Auth::guard('api')->user();

        DB::beginTransaction();
        try {
            // Upload payment screenshot
            $screenshotPath = $this->fileUploadService->upload(
                $request->file('payment_screenshot'),
                'donations/screenshots'
            );

            // Create donation
            $donation = Donation::create([
                'user_id' => $user->id,
                'donor_name' => $request->donor_name,
                'donor_email' => $request->donor_email,
                'donor_phone' => $request->donor_phone,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'payment_screenshot' => $screenshotPath,
                'is_anonymous' => $request->boolean('is_anonymous'),
                'type' => 'monthly',
                'status' => 'pending',
            ]);

            // Create or update pledge
            $pledge = Pledge::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'monthly_amount' => $request->amount,
                    'status' => 'active',
                    'next_due_date' => now()->addMonth(),
                ]
            );

            // Notify admin
            $this->notificationService->notifyAdmin(
                'New Monthly Donation Submitted',
                "A new monthly donation of $" . number_format($request->amount, 2) . " has been submitted by {$request->donor_name}",
                ['donation_id' => $donation->id, 'type' => 'monthly']
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Monthly donation submitted successfully. Waiting for admin approval.',
                'donation' => $donation,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit donation',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // API: Create one-time guest donation
    public function storeOneTime(Request $request)
    {
        $request->validate([
            'donor_name' => 'required|string|max:255',
            'donor_email' => 'required|email',
            'donor_phone' => 'nullable|string|max:20',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:paypal,bank_transfer',
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'is_anonymous' => 'boolean',
        ]);

        try {
            // Upload payment screenshot
            $screenshotPath = $this->fileUploadService->upload(
                $request->file('payment_screenshot'),
                'donations/screenshots'
            );

            // Create donation
            $donation = Donation::create([
                'user_id' => null, // Guest donation
                'donor_name' => $request->donor_name,
                'donor_email' => $request->donor_email,
                'donor_phone' => $request->donor_phone,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'payment_screenshot' => $screenshotPath,
                'is_anonymous' => $request->boolean('is_anonymous'),
                'type' => 'one_time',
                'status' => 'pending',
            ]);

            // Notify admin
            $this->notificationService->notifyAdmin(
                'New One-time Donation Submitted',
                "A new one-time donation of $" . number_format($request->amount, 2) . " has been submitted by {$request->donor_name}",
                ['donation_id' => $donation->id, 'type' => 'one_time']
            );

            return response()->json([
                'success' => true,
                'message' => 'Donation submitted successfully. You will receive an email confirmation once approved.',
                'donation' => $donation,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit donation',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Admin: Approve donation
    public function approve(Request $request, Donation $donation)
    {
        $request->validate([
            'admin_notes' => 'nullable|string',
        ]);

        $admin = Auth::user();

        $donation->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $admin->id,
            'admin_notes' => $request->admin_notes,
        ]);

        // Send approval email
        Mail::to($donation->donor_email)->send(new DonationApprovedMail($donation));

        // Notify user if it's a monthly donation
        if ($donation->user_id) {
            $this->notificationService->notifyUser(
                $donation->user_id,
                'Donation Approved',
                "Your {$donation->type} donation of {$donation->formatted_amount} has been approved.",
                ['donation_id' => $donation->id]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Donation approved successfully',
            'donation' => $donation->load('approvedBy'),
        ]);
    }

    // Admin: Reject donation
    public function reject(Request $request, Donation $donation)
    {
        $request->validate([
            'admin_notes' => 'required|string',
        ]);

        $admin = Auth::user();

        $donation->update([
            'status' => 'rejected',
            'approved_by' => $admin->id,
            'admin_notes' => $request->admin_notes,
        ]);

        // Notify user if it's a monthly donation
        if ($donation->user_id) {
            $this->notificationService->notifyUser(
                $donation->user_id,
                'Donation Rejected',
                "Your {$donation->type} donation of {$donation->formatted_amount} has been rejected. Reason: {$request->admin_notes}",
                ['donation_id' => $donation->id]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Donation rejected successfully',
            'donation' => $donation->load('approvedBy'),
        ]);
    }
}