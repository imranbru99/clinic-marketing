@extends('layouts.app')
@section('title', 'Elmandco')
@section('meta_description', 'Elmandco keeps Clinic Marketing on one screen so a healthcare team in Sao Paulo can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sao Paulo · Healthcare</p>
<h1>Clinic Marketing</h1>
<p>Elmandco keeps Clinic Marketing on one screen so a healthcare team in Sao Paulo can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Elmandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Elmandco keeps</h2>
<p class="lede">These six books are the operating record for Clinic Marketing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Clinic Marketing</h3><p>Chart, Clinician, Fee, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Clinic Marketing</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Elmandco</h3><p>Reference, Chase on, Receipt sent, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Station, Badge, Emergency contact, Language</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Clinic Marketing</h3><p>Supplier SKU, Next delivery, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Elmandco</h3><p>File reference, Visible to the team, Next step, Extra note</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Elmandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@clinic-marketing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@clinic-marketing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
