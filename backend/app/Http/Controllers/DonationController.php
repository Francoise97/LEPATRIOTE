<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function index()
    {
        return view('public.donations');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:200',
            'amount' => 'required|numeric|min:100',
            'message' => 'nullable|string|max:500',
            'is_anonymous' => 'boolean',
        ]);

        $donation = Donation::create([
            'name' => $validated['is_anonymous'] ? null : $validated['name'],
            'email' => $validated['is_anonymous'] ? null : $validated['email'],
            'amount' => $validated['amount'],
            'message' => $validated['message'],
            'is_anonymous' => $validated['is_anonymous'] ?? false,
            'status' => 'pending',
        ]);

        return redirect()->route('donations.index')
            ->with('success', 'Merci pour votre don ! Vous recevrez bientôt les instructions de paiement.');
    }

    // Admin methods
    public function adminIndex()
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $donations = Donation::latest()->paginate(50);

        return view('admin.donations.index', compact('donations'));
    }

    public function adminUpdateStatus(Request $request, Donation $donation)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'status' => 'required|in:pending,success,failed',
        ]);

        $donation->update(['status' => $validated['status']]);

        return back()->with('success', 'Statut du don mis à jour.');
    }
}
