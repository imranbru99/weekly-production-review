@extends('layouts.app')
@section('title', 'Ridgehouse')
@section('meta_description', 'In Medellin, Ridgehouse runs Weekly Production Review as the daily book of the plant, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Medellin · Manufacturing</p>
<h1>Weekly Production Review</h1>
<p>In Medellin, Ridgehouse runs Weekly Production Review as the daily book of the plant, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ridgehouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ridgehouse keeps</h2>
<p class="lede">These six books are the operating record for Weekly Production Review. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Weekly Production Review</h3><p>Work order, Batch, Good quantity, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Weekly Production Review</h3><p>Account, Contact, City, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ridgehouse</h3><p>Payer, Issued, Paid, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Medellin</h3><p>Role title, Shift, Station, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Weekly Production Review</h3><p>Item, Pack quantity, Last cost, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ridgehouse</h3><p>Owner, Follow up, What happened, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ridgehouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@weekly-production-review.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@weekly-production-review.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
