@extends('layouts.app')
@section('title','FAQ — Sasco')
@section('content')

<section><div class="wrap faq" style="max-width:820px"><p class="eyebrow">FAQ</p><h1>Questions, answered.</h1>
<details><summary>How much do riders really save?</summary><p class="muted">Two riders sharing save 25% each vs the solo fare. Three or more save up to 40%. The exact seat price is shown before you book.</p></details>
<details><summary>Why only 8% commission for drivers?</summary><p class="muted">Because shared seats mean more revenue per trip, Sasco can earn fairly without taking 15–20%. Drivers who gross over ₦123,750/week can switch to ₦9,900/week flat and pay 0% commission.</p></details>
<details><summary>Is everyone really verified?</summary><p class="muted">Yes. Riders and drivers submit identity verification and are reviewed before booking or driving. Drivers also need licence and vehicle approval.</p></details>
<details><summary>Where does Sasco operate?</summary><p class="muted">Abuja first, corridor by corridor — starting with Kubwa/Dutse → Berger/Wuse/Central, then Lugbe/Galadimawa and Nyanya/Mararaba routes.</p></details>
<details><summary>How do payments work?</summary><p class="muted">Riders pay in-app by card, transfer or wallet; drivers see a transparent earnings ledger. (This build ships with a simulated checkout ready to connect to Paystack or Flutterwave.)</p></details>
<details><summary>Can I cancel a booking?</summary><p class="muted">Yes, from My Bookings. Paid bookings are marked for refund and the seat is released.</p></details>
</div></section>

@endsection
