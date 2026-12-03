@extends('layouts.app')
@section('title', 'Rivergate')
@section('meta_description', 'Rivergate keeps Professional Dashboard on one screen so a professional services team in London can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">London · Professional services</p>
<h1>Professional Dashboard</h1>
<p>Rivergate keeps Professional Dashboard on one screen so a professional services team in London can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Rivergate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Rivergate keeps</h2>
<p class="lede">These six books are the operating record for Professional Dashboard. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Dashboard</h3><p>Matter, Client, Handler, Tax</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Dashboard</h3><p>Account, Contact, Reference, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Rivergate</h3><p>Money record, Tax, Paid, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · London</h3><p>Person, Hours this week, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Dashboard</h3><p>Supplier, Preferred, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Rivergate</h3><p>Owner, Location, Closed, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Rivergate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-dashboard.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-dashboard.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
