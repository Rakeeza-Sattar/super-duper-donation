<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;

class AdminDonationController extends Controller
{
    public function index(Request $request)
    {
        $query = Donation::with(['user', 'approvedBy']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('donation_id', 'like', "%{$search}%")
                  ->orWhere('donor_name', 'like', "%{$search}%")
                  ->orWhere('donor_email', 'like', "%{$search}%");
            });
        }

        $donations = $query->latest()->paginate(20);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'donations' => $donations,
            ]);
        }

        return view('admin.donations.index', compact('donations'));
    }

    public function show(Donation $donation)
    {
        $donation->load(['user', 'approvedBy']);
        
        return view('admin.donations.show', compact('donation'));
    }

    public function approve(Request $request, Donation $donation)
    {
        $donation->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
            'admin_notes' => $request->admin_notes,
        ]);

        return redirect()->back()->with('success', 'Donation approved successfully');
    }

    public function reject(Request $request, Donation $donation)
    {
        $request->validate([
            'admin_notes' => 'required|string',
        ]);

        $donation->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'admin_notes' => $request->admin_notes,
        ]);

        return redirect()->back()->with('success', 'Donation rejected successfully');
    }
}