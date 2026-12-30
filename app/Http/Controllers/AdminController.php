<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Corridor;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\SupportTicket;
use App\Models\Trip;
use App\Models\User;
use App\Models\Verification;
use App\Services\PricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function __construct(private PricingService $pricing) {}

    public function dashboard()
    {
        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'riders' => User::where('role', 'rider')->count(),
                'drivers' => User::where('role', 'driver')->count(),
                'verified' => User::where('verification_status', 'verified')->count(),
                'trips' => Trip::count(),
                'bookings' => Booking::where('status', '!=', 'cancelled')->count(),
                'gmv' => Payment::where('status', 'paid')->sum('amount'),
                'commission' => Booking::where('status', '!=', 'cancelled')->sum('commission_amount'),
                'pendingVerifications' => Verification::where('status', 'pending')->count(),
                'openTickets' => SupportTicket::where('status', 'open')->count(),
                'leads' => Lead::count(),
            ],
            'recentBookings' => Booking::with(['rider', 'trip.corridor', 'trip.driver'])->latest()->take(8)->get(),
            'recentLeads' => Lead::latest()->take(5)->get(),
            'pricing' => $this->pricing,
        ]);
    }

    public function users(Request $request)
    {
        $query = User::with('driverProfile')->latest();
        if ($request->filled('role')) $query->where('role', $request->role);
        if ($request->filled('q')) {
            $query->where(fn ($q) => $q->where('name', 'like', '%'.$request->q.'%')
                ->orWhere('email', 'like', '%'.$request->q.'%'));
        }
        return view('admin.users', ['users' => $query->paginate(20)->withQueryString()]);
    }

    public function updateUser(Request $request, User $user)
    {
        abort_if($user->id === auth()->id() && $request->input('is_active') === '0', 422, 'You cannot deactivate yourself.');
        $data = $request->validate([
            'role' => ['required', 'in:admin,rider,driver'],
            'verification_status' => ['required', 'in:unverified,pending,verified,rejected'],
            'is_active' => ['required', 'boolean'],
        ]);
        $user->update($data);
        return back()->with('success', $user->name.' updated.');
    }

    public function drivers()
    {
        return view('admin.drivers', [
            'drivers' => User::where('role', 'driver')->with('driverProfile')
                ->withCount('tripsAsDriver')->latest()->paginate(20),
        ]);
    }

    public function approveDriver(Request $request, User $user)
    {
        abort_unless($user->isDriver(), 404);
        $approved = $request->boolean('is_approved');
        $user->driverProfile()->updateOrCreate(['user_id' => $user->id], ['is_approved' => $approved]);
        if ($approved) $user->update(['verification_status' => 'verified']);
        return back()->with('success', $user->name.($approved ? ' approved to drive.' : ' driver approval removed.'));
    }

    public function verifications()
    {
        return view('admin.verifications', [
            'verifications' => Verification::with('user')->latest()->paginate(20),
        ]);
    }

    public function reviewVerification(Request $request, Verification $verification)
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'reviewer_note' => ['nullable', 'string', 'max:500'],
        ]);
        DB::transaction(function () use ($verification, $data) {
            $verification->update($data);
            $verification->user->update([
                'verification_status' => $data['status'] === 'approved' ? 'verified' : 'rejected',
            ]);
        });
        return back()->with('success', 'Verification '.$data['status'].'.');
    }

    public function corridors()
    {
        return view('admin.corridors', ['corridors' => Corridor::withCount('trips')->latest()->get()]);
    }

    public function storeCorridor(Request $request)
    {
        Corridor::create($this->corridorData($request));
        return back()->with('success', 'Corridor created.');
    }

    public function updateCorridor(Request $request, Corridor $corridor)
    {
        $corridor->update($this->corridorData($request));
        return back()->with('success', 'Corridor updated.');
    }

    public function deleteCorridor(Corridor $corridor)
    {
        $corridor->delete();
        return back()->with('success', 'Corridor deleted.');
    }

    private function corridorData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'origin' => ['required', 'string', 'max:120'],
            'destination' => ['required', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:80'],
            'distance_km' => ['nullable', 'numeric', 'min:0'],
            'solo_fare' => ['required', 'integer', 'min:100'],
            'peak_window' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['city'] = $data['city'] ?? 'Abuja';
        return $data;
    }

    public function trips()
    {
        return view('admin.trips', [
            'trips' => Trip::with(['corridor', 'driver'])->latest('departure_at')->paginate(20),
        ]);
    }

    public function bookings()
    {
        return view('admin.bookings', [
            'bookings' => Booking::with(['rider', 'trip.corridor', 'trip.driver', 'payment'])->latest()->paginate(20),
        ]);
    }

    public function updateBooking(Request $request, Booking $booking)
    {
        $data = $request->validate(['status' => ['required', 'in:confirmed,cancelled,completed,no_show']]);
        if ($data['status'] === 'cancelled' && $booking->status !== 'cancelled') {
            $booking->trip->decrement('seats_booked', $booking->seats);
        }
        $booking->update($data);
        return back()->with('success', 'Booking '.$booking->reference.' updated.');
    }

    public function payments()
    {
        return view('admin.payments', [
            'payments' => Payment::with(['user', 'booking'])->latest()->paginate(20),
            'paidTotal' => Payment::where('status', 'paid')->sum('amount'),
            'pendingTotal' => Payment::where('status', 'pending')->sum('amount'),
        ]);
    }

    public function leads()
    {
        return view('admin.leads', ['leads' => Lead::latest()->paginate(25)]);
    }

    public function updateLead(Request $request, Lead $lead)
    {
        $lead->update($request->validate(['status' => ['required', 'in:new,contacted,converted,closed']]));
        return back()->with('success', 'Lead updated.');
    }

    public function support()
    {
        return view('admin.support', ['tickets' => SupportTicket::with('user')->latest()->paginate(20)]);
    }

    public function replySupport(Request $request, SupportTicket $ticket)
    {
        $data = $request->validate([
            'admin_reply' => ['required', 'string', 'max:3000'],
            'status' => ['required', 'in:answered,closed'],
        ]);
        $ticket->update($data);
        return back()->with('success', 'Reply sent to '.$ticket->user->name.'.');
    }

    public function settings()
    {
        return view('admin.settings', ['pricing' => $this->pricing]);
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'commission_rate' => ['required', 'numeric', 'min:0', 'max:50'],
            'weekly_fee' => ['required', 'integer', 'min:0'],
            'shared_discount_max' => ['required', 'integer', 'min:0', 'max:90'],
        ]);
        foreach ($data as $key => $value) {
            Setting::setValue($key, $value);
        }
        return back()->with('success', 'Pricing updated across the platform.');
    }

    public function exportBookings()
    {
        $rows = Booking::with(['rider', 'trip.corridor', 'trip.driver'])->latest()->get();
        $csv = "reference,rider,driver,route,seats,total_ngn,commission_ngn,driver_ngn,status,created_at\n";
        foreach ($rows as $b) {
            $csv .= implode(',', [
                $b->reference, '"'.$b->rider->name.'"', '"'.$b->trip->driver->name.'"',
                '"'.$b->trip->corridor->label().'"', $b->seats, $b->total_amount,
                $b->commission_amount, $b->driver_amount, $b->status, $b->created_at,
            ])."\n";
        }
        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="sasco-bookings.csv"',
        ]);
    }
}
