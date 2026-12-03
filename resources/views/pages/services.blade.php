@extends('layouts.app')
@section('title', 'Professional Dashboard')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Rivergate keeps Professional Dashboard on one screen so a professional services team in London can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Dashboard</h3><p>Matter, Client, Handler, Tax</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Dashboard</h3><p>Account, Contact, Reference, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Rivergate</h3><p>Money record, Tax, Paid, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · London</h3><p>Person, Hours this week, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Dashboard</h3><p>Supplier, Preferred, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Rivergate</h3><p>Owner, Location, Closed, Minutes</p></div></a></div>
</div></section>
@endsection
