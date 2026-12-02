@extends('layouts.app')
@section('title', 'Timberdesk')
@section('meta_description', 'In Mexico City, Timberdesk runs Restaurant File Sharing as the daily book of the kitchen, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mexico City · Restaurant</p>
<h1>Restaurant File Sharing</h1>
<p>In Mexico City, Timberdesk runs Restaurant File Sharing as the daily book of the kitchen, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Timberdesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Timberdesk keeps</h2>
<p class="lede">These six books are the operating record for Restaurant File Sharing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Restaurant File Sharing</h3><p>Ticket, Table, Course, Bill</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Restaurant File Sharing</h3><p>Guest, Favourite dish, Usual covers, Contact</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Timberdesk</h3><p>Money record, Tax, Reference, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mexico City</h3><p>Person, Hours this week, Skill, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Restaurant File Sharing</h3><p>Supplier, Minimum order, Contract until, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Timberdesk</h3><p>Owner, Closed, Witness, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Timberdesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@restaurant-file-sharing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@restaurant-file-sharing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
