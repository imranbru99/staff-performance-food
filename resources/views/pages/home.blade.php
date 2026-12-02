@extends('layouts.app')
@section('title', 'Sabledesk')
@section('meta_description', 'Staff Performance Food is the operating desk Sabledesk uses in Toronto for restaurant work: customers, stock, money, and the people on the kitchen.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Toronto · Restaurant</p>
<h1>Staff Performance Food</h1>
<p>Staff Performance Food is the operating desk Sabledesk uses in Toronto for restaurant work: customers, stock, money, and the people on the kitchen.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Sabledesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Sabledesk keeps</h2>
<p class="lede">These six books are the operating record for Staff Performance Food. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Staff Performance Food</h3><p>Ticket, Table, Course, Bill</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Staff Performance Food</h3><p>Guest, Favourite dish, Usual covers, Contact</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Sabledesk</h3><p>Money record, Tax, Money state, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Toronto</h3><p>Person, Hours this week, Station, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Staff Performance Food</h3><p>Supplier, Supplier contact, Contract until, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Sabledesk</h3><p>Owner, Closed, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Sabledesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@staff-performance-food.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@staff-performance-food.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
