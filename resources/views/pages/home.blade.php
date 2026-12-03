@extends('layouts.app')
@section('title', 'Pebbleforge')
@section('meta_description', 'In Santiago, Pebbleforge runs Change Order Tracker as the daily book of the site, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Santiago · Construction</p>
<h1>Change Order Tracker</h1>
<p>In Santiago, Pebbleforge runs Change Order Tracker as the daily book of the site, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pebbleforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pebbleforge keeps</h2>
<p class="lede">These six books are the operating record for Change Order Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Change Order Tracker</h3><p>Job code, Site, Percent done, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Change Order Tracker</h3><p>Account, Contact, City, Window start</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pebbleforge</h3><p>Payer, Net, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Role title, Phone, Station, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Change Order Tracker</h3><p>Item, Lead days, Next delivery, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pebbleforge</h3><p>Next step, Extra note, Happened, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pebbleforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@change-order-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@change-order-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
