@extends('layouts.app')
@section('title', 'Fieldpost')
@section('meta_description', 'Farm Accounting at Fieldpost is how a Mumbai farm opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mumbai · Agriculture</p>
<h1>Farm Accounting</h1>
<p>Farm Accounting at Fieldpost is how a Mumbai farm opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fieldpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fieldpost keeps</h2>
<p class="lede">These six books are the operating record for Farm Accounting. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm Accounting</h3><p>Field, Crop or herd, Irrigated, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm Accounting</h3><p>Account, Contact, Credit ok, Amount</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fieldpost</h3><p>Money record, Payer, Paid, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mumbai</h3><p>Person, Shift, Hourly rate, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm Accounting</h3><p>Supplier, Supplier SKU, Pack quantity, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fieldpost</h3><p>Entry, Time, Location, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fieldpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@farm-accounting.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@farm-accounting.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
