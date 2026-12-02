@extends('layouts.app')
@section('title', 'Fablelane')
@section('meta_description', 'For retail in Accra, Fablelane uses Retail Training Tracker instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Accra · Retail</p>
<h1>Retail Training Tracker</h1>
<p>For retail in Accra, Fablelane uses Retail Training Tracker instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fablelane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fablelane keeps</h2>
<p class="lede">These six books are the operating record for Retail Training Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Training Tracker</h3><p>Counter, SKU, Aisle, Shelf price</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Training Tracker</h3><p>Shopper, Loyalty code, Visits, Preferred aisle</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fablelane</h3><p>Money record, Payer, Tax, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Accra</h3><p>Person, Role title, Active, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Training Tracker</h3><p>Supplier, Supplier SKU, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fablelane</h3><p>Entry, Time, Owner, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fablelane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-training-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-training-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
