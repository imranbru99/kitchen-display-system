@extends('layouts.app')
@section('title', 'Hearthworks')
@section('meta_description', 'Kitchen Display System at Hearthworks is how a Taipei kitchen opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Taipei · Restaurant</p>
<h1>Kitchen Display System</h1>
<p>Kitchen Display System at Hearthworks is how a Taipei kitchen opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Hearthworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Hearthworks keeps</h2>
<p class="lede">These six books are the operating record for Kitchen Display System. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Kitchen Display System</h3><p>Ticket, Course, Fired at, Table</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Kitchen Display System</h3><p>Guest, Favourite dish, Usual covers, House account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Hearthworks</h3><p>Money record, Issued, Money state, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Taipei</h3><p>Person, Hourly rate, Phone, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Kitchen Display System</h3><p>Supplier, Pack quantity, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Hearthworks</h3><p>Entry, Owner, Closed, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Hearthworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@kitchen-display-system.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@kitchen-display-system.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
