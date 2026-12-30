<?php

namespace App\Http\Controllers;

use App\Models\Corridor;
use App\Models\Lead;
use App\Models\Trip;
use App\Services\PricingService;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function __construct(private PricingService $pricing) {}

    public function home()
    {
        return view('public.home', [
            'corridors' => Corridor::active()->take(6)->get(),
            'trips' => Trip::bookable()->with(['corridor', 'driver.driverProfile'])->orderBy('departure_at')->take(3)->get(),
            'pricing' => $this->pricing,
        ]);
    }

    public function page(string $page)
    {
        abort_unless(in_array($page, ['how', 'riders', 'drivers', 'pricing', 'safety', 'about', 'faq'], true), 404);
        return view('public.'.$page, [
            'corridors' => Corridor::active()->get(),
            'pricing' => $this->pricing,
        ]);
    }

    public function corridors()
    {
        return view('public.corridors', [
            'corridors' => Corridor::active()->withCount(['trips' => fn ($q) => $q->bookable()])->get(),
            'pricing' => $this->pricing,
        ]);
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function storeLead(Request $request)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:30'],
            'type' => ['nullable', 'in:waitlist,contact,driver_interest,rider_interest'],
            'city' => ['nullable', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);
        $data['type'] = $data['type'] ?? 'waitlist';
        Lead::create($data);

        return back()->with('success', $data['type'] === 'waitlist'
            ? 'You are on the Sasco pilot waitlist. We will email you before launch.'
            : 'Thanks — we have your message and will reply soon.');
    }
}
