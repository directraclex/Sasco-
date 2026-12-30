<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use App\Models\Verification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function profile()
    {
        return view('account.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:80'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        unset($data['password_confirmation']);
        $user->update($data);
        return back()->with('success', 'Profile updated.');
    }

    public function verification()
    {
        return view('account.verification', [
            'user' => auth()->user(),
            'verifications' => auth()->user()->verifications()->latest()->get(),
        ]);
    }

    public function storeVerification(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:nin,drivers_license,selfie,vehicle_papers'],
            'reference' => ['nullable', 'string', 'max:60'],
            'document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);
        $path = $request->hasFile('document')
            ? $request->file('document')->store('verifications', 'local')
            : null;

        // Store only a masked reference (last 4) — never a full NIN/license number.
        $reference = $data['reference'] ?? null;
        if ($reference && strlen($reference) > 4) {
            $reference = '••••'.substr(preg_replace('/\s+/', '', $reference), -4);
        }

        Verification::create([
            'user_id' => auth()->id(),
            'type' => $data['type'],
            'reference' => $reference,
            'document_path' => $path,
            'status' => 'pending',
        ]);
        auth()->user()->update(['verification_status' => 'pending']);

        return back()->with('success', 'Verification submitted. Our team reviews within 24 hours.');
    }

    public function support()
    {
        return view('account.support', [
            'tickets' => auth()->user()->supportTickets()->latest()->get(),
        ]);
    }

    public function storeSupport(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:3000'],
        ]);
        SupportTicket::create($data + ['user_id' => auth()->id()]);
        return back()->with('success', 'Support ticket created. We reply here and by email.');
    }
}
