# Sasco — Verified Shared Commuting for Abuja

**Same route. Verified people. Up to 40% cheaper.**

Sasco is a market-fit ride-sharing platform built with **Laravel + Blade**: public
marketing pages, a rider app, a driver app, and a full admin backend in one codebase.

## The model

| Who | Pain today | Sasco |
|---|---|---|
| Drivers | 15–20% commission to incumbents | **8% commission**, or **₦9,900/week flat** (0% commission) once demand is proven |
| Riders | Pay solo fares for half-empty cars | **Shared same-route seats, up to 40% off** (25% with 2 riders, 40% with 3+) |
| Everyone | Anonymous strangers in the car | **Identity verification** for every rider and driver before the first trip |

Weekly-plan break-even: ₦9,900 ÷ 8% = **₦123,750/week gross**. Above that, flat wins.

Launch strategy: one dense corridor first (**Kubwa/Dutse → Berger/Wuse/Central**),
then Lugbe/Galadimawa → Garki and Nyanya/Mararaba → Area 1/Wuse.
See [`docs/MARKET_FIT.md`](docs/MARKET_FIT.md) and [`docs/ROADMAP.md`](docs/ROADMAP.md).

## What's inside

- **Public Blade pages** — Home (live trips, corridors, economics), How it works,
  For riders (fare calculator), For drivers, Pricing (earnings calculator), Safety,
  Routes, About, FAQ, Contact, waitlist/lead capture.
- **Rider backend** — Dashboard (savings tracker), search & book shared trips,
  pay (demo checkout), cancel/refund, rate drivers, ride requests, payment history.
- **Driver backend** — Dashboard (weekly gross/net, plan check), publish trips
  (auto seat pricing), trip status, passengers, transparent earnings ledger,
  plan switching (8% ⇄ ₦9,900/week), vehicle profile.
- **Admin backend** — Marketplace stats (GMV, commission, verified users), user
  management, driver approval, verification review, corridor CRUD,
  trips/bookings/payments, leads & waitlist, support, **live pricing settings**,
  bookings CSV export.
- **Shared account** — Profile, identity verification (masked references only —
  never full NIN), support tickets.

## Quick start

Requirements: PHP 8.2+, Composer. SQLite works out of the box.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000

### Demo accounts (password: `password`)

| Role | Email |
|---|---|
| Admin | `admin@sasco.ng` |
| Driver | `driver@sasco.ng` |
| Rider | `rider@sasco.ng` |

Seed data: 6 Abuja corridors, 3 approved drivers, 4 verified riders, 12 upcoming
trips, sample bookings/payments/earnings, leads and a support ticket.

## Tests

```bash
php artisan test
```

Feature tests cover public pages, the pricing engine (40%/25% shared discounts,
8% commission, ₦123,750 break-even, 0% on weekly plan), booking + payment,
unverified-rider blocking, role boundaries, driver publishing/plan switching,
and waitlist capture.

## Architecture notes

- `app/Services/PricingService.php` — single source of truth for commission,
  weekly fee, shared discounts and break-even; admin-configurable via `settings`.
- Role middleware (`role:rider|driver|admin`) guards each backend.
- Booking uses a DB transaction with row locking so seats can't oversell.
- Payments are a **simulated checkout** (`RiderController::payBooking`,
  `DriverController::switchPlan`) — swap in Paystack/Flutterwave at those two
  points; payment/earning records already model the real flow.
- Blade + hand-written CSS/JS in `public/css`, `public/js` (no build step needed).

## Production checklist

- [ ] Paystack/Flutterwave + webhooks
- [ ] Real NIN/selfie verification provider + S3 document storage
- [ ] SMS/WhatsApp notifications
- [ ] MySQL/PostgreSQL, queue worker, scheduler, HTTPS, `APP_ENV=production`
- [ ] Change demo passwords; driver payout bank details + payout runs

## License

Proprietary — © Sasco.
