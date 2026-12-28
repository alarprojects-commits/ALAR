@extends('main')
@section('meta_title', 'LGA Airport Transportation NJ — Confirmed Rate | ALAR')
@section('meta_description', 'Airport transportation LGA from Hudson, Bergen & Edison. Named terminal staging, flight tracking, confirmed rate into Queens & Manhattan. Book online.')
@section('og_image', asset('assets/img/airports/lga.webp'))
@section('og_type', 'website')

@section('content')
    <section class="ve-page-hero-simple">
        <div class="container">
            <div class="ve-hero-simple-content">
                <span class="ve-section-tag">Airport Guides</span>
                <h1>LaGuardia Airport Car Service From Our Edison Desk</h1>
                <p>Reserve a chauffeur for LGA arrivals and departures-named terminal staging, flight tracking, and a confirmed rate before dispatch.</p>
                <div class="ve-hero-ctas">
                    <a href="{{ route('book-online') }}" class="ve-btn-primary">Book Online</a>
                    <a href="{{ route('free-quote') }}" class="ve-btn-outline">Free Quote</a>
                    <a href="tel:{{ config('contact.phone_tel') }}" class="ve-btn-outline">{{ config('contact.phone_display') }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="ve-section bg-white">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-8">
                    <div class="ve-service-area-detail">
                        <div class="mb-30">
                            <img src="{{ asset('assets/img/airports/lga.webp') }}" alt="LaGuardia Airport (LGA) car service by Alar Chauffeur Service" class="img-fluid rounded-12 shadow-sm w-100" style="max-height: 380px; object-fit: cover;">
                        </div>

                        <div class="ve-area-intro mb-50">
                            <h2>Reserved chauffeur transfers for <span>LGA</span></h2>
                            <p class="ve-lead">Alar Chauffeur Service is the primary booking page for <b>LaGuardia airport car service</b> from our Edison, NJ desk. We arrange reserved chauffeur pickups at LaGuardia Airport (LGA) with a confirmed rate before dispatch-not an on-demand rideshare curb queue.</p>
                            <p>Share your flight number, airline, and terminal so we stage at the correct curb-not a generic “LGA” pin. Start from this guide, then <a href="{{ route('book-online') }}" style="color: var(--ve-gold);"><b>Book Online</b></a> or request a <a href="{{ route('free-quote') }}" style="color: var(--ve-gold);"><b>Free Quote</b></a>.</p>
                            <p>Flying a different Tri-State hub instead? Compare <a href="{{ route('airports.jfk') }}" style="color: var(--ve-gold);"><b>JFK airport car service</b></a> and <a href="{{ route('airports.ewr') }}" style="color: var(--ve-gold);"><b>Newark Airport car service (EWR)</b></a>, or open the full <a href="{{ route('services.airport-transportation') }}" style="color: var(--ve-gold);"><b>airport transportation</b></a> hub.</p>
                        </div>

                        <div class="ve-area-description">
                            <h2>Included in your <span>confirmed rate</span></h2>
                            <p>We confirm what bridges, tunnels, tolls, and gratuity cover on your quote. Every LGA booking includes the items below when the flight number is on the reservation.</p>
                            <div class="ve-amenities-list">
                                <ul>
                                    <li><i class="fa fa-check"></i> Live flight tracking with dispatch adjustments for delays</li>
                                    <li><i class="fa fa-check"></i> 60 minutes complimentary wait after landing</li>
                                    <li><i class="fa fa-check"></i> Meet-and-greet or curbside pickup as arranged</li>
                                    <li><i class="fa fa-check"></i> Luggage assistance from terminal to vehicle</li>
                                    <li><i class="fa fa-check"></i> No surge-rate locked when you confirm the trip</li>
                                </ul>
                            </div>
                            <p class="mt-20"><a href="{{ route('book-online') }}" style="color: var(--ve-gold);"><b>Book Online</b></a> or get a <a href="{{ route('free-quote') }}" style="color: var(--ve-gold);"><b>Free Quote</b></a> for your LGA transfer.</p>

                            <h2>LaGuardia car service and airport transportation <span>LGA</span></h2>
                            <p>This is the primary page for <b>LaGuardia car service</b>, <b>LGA car service</b>, and <b>airport transportation LGA</b>. Multi-airport comparisons stay on the <a href="{{ route('services.airport-transportation') }}" style="color: var(--ve-gold);"><b>airport transportation</b></a> hub; named LaGuardia terminal staging lives here.</p>

                            <h2>New Jersey &amp; Tri-State pickups to <span>LGA</span></h2>
                            <p>Hudson, Bergen, Essex, and Middlesex travelers book <b>LaGuardia car service</b>, <b>LGA car service</b>, and <b>airport transportation LGA</b> when LaGuardia is the right ticket and they want a confirmed vehicle instead of bridge-and-tunnel guesswork. Edison and Central Jersey guests often compare LGA with EWR on the same itinerary.</p>
                            <p>Share pickup ZIP, airline, flight number, and terminal so we price the real drive and stage at the right door. Statewide coverage sits on our <a href="{{ route('service-area.new-jersey') }}" style="color: var(--ve-gold);"><b>New Jersey car service</b></a> page. Corporate itineraries often pair LGA with <a href="{{ route('services.corporate-transportation') }}" style="color: var(--ve-gold);"><b>corporate transportation New Jersey</b></a>; solo executives use <a href="{{ route('services.chauffeured-service') }}" style="color: var(--ve-gold);"><b>chauffeur service NJ</b></a>.</p>

                            <h2>Airport pickup and meet points at <span>LGA</span></h2>
                            <h3>Terminal meet points</h3>
                            <p>LaGuardia’s rebuilt campus still needs a named terminal and a reachable mobile number. Tell us your airline so the chauffeur is not circling the wrong curb during peak banks.</p>
                            <h3>Flight tracking</h3>
                            <p>When the flight number is on the booking, we follow live arrival changes so the chauffeur adjusts for delays or early wheels-down.</p>
                            <h3>Luggage and headcount</h3>
                            <p>Share bag count early so we assign a sedan or SUV that fits without a last-minute upgrade.</p>

                            <h2>Where we drive from <span>LGA</span></h2>
                            <p>We regularly run transfers between LGA and the states below. Open a state guide for counties and related airports.</p>
                            <div class="ve-amenities-list">
                                <ul>
                            <li><i class="fa fa-check"></i> <a href="{{ route('service-area.new-jersey') }}" style="color: var(--ve-gold);"><b>New Jersey car service</b></a></li>
                            <li><i class="fa fa-check"></i> <a href="{{ route('service-area.new-york') }}" style="color: var(--ve-gold);"><b>New York car service</b></a></li>
                            <li><i class="fa fa-check"></i> <a href="{{ route('service-area.connecticut') }}" style="color: var(--ve-gold);"><b>Connecticut car service</b></a></li>
                            <li><i class="fa fa-check"></i> <a href="{{ route('service-area.pennsylvania') }}" style="color: var(--ve-gold);"><b>Pennsylvania car service</b></a></li>
                                </ul>
                            </div>

                            <h3>Common destinations and corridors</h3>
                            <div class="ve-amenities-list">
                                <ul>
                                    <li><i class="fa fa-check"></i> Manhattan and Queens hotel corridors</li>
                                    <li><i class="fa fa-check"></i> Brooklyn and Bronx addresses</li>
                                    <li><i class="fa fa-check"></i> Hoboken, Jersey City, and North Jersey</li>
                                    <li><i class="fa fa-check"></i> Edison and Central Jersey business pickups</li>
                                    <li><i class="fa fa-check"></i> Connecticut and Pennsylvania connections on request</li>
                                </ul>
                            </div>

                            <h2>Vehicles for <span>LGA</span> transfers</h2>
                            <p>Choose the cabin that matches headcount and luggage. See <a href="{{ route('our-fleet') }}" style="color: var(--ve-gold);"><b>our fleet</b></a> for sedans, SUVs, Sprinters, and larger group vehicles. Corporate travelers often book <a href="{{ route('services.corporate-transportation') }}" style="color: var(--ve-gold);"><b>corporate transportation</b></a>; flexible days fit <a href="{{ route('services.hourly-limo') }}" style="color: var(--ve-gold);"><b>hourly limo</b></a> service.</p>

                            <h3>Sedans and executive SUVs</h3>
                            <p>Best for one to three passengers with standard luggage on most LGA runs.</p>
                            <h3>Sprinters and group vehicles</h3>
                            <p>Need room for a larger party? Book <a href="{{ route('services.group-transportation') }}" style="color: var(--ve-gold);"><b>group transportation NJ</b></a> or see Sprinter options on <a href="{{ route('our-fleet') }}" style="color: var(--ve-gold);"><b>our fleet</b></a>.</p>

                            <h2>How to book your <span>LGA</span> transfer</h2>
                            <p>Send date, pickup or drop-off address, passenger count, airline, flight number, and terminal through <a href="{{ route('book-online') }}" style="color: var(--ve-gold);"><b>Book Online</b></a> or <a href="{{ route('contact-us') }}" style="color: var(--ve-gold);"><b>Contact Us</b></a>. We confirm the rate and vehicle before the chauffeur is dispatched.</p>
                            <div class="ve-amenities-list">
                                <ul>
                                    <li><i class="fa fa-check"></i> Flight tracking when the flight number is on the reservation</li>
                                    <li><i class="fa fa-check"></i> Meet-and-greet or curbside pickup as arranged</li>
                                    <li><i class="fa fa-check"></i> Professional chauffeurs-not street-hail taxi service</li>
                                    <li><i class="fa fa-check"></i> 24/7 dispatch desk in Edison, New Jersey</li>
                                </ul>
                            </div>

                            @include('components.related-airport-guides', ['current' => 'lga'])

                            <div class="ve-area-faq mt-50">
                                <span class="ve-section-tag">FAQs</span>
                                <h2 class="mb-30">Frequently asked questions about <span>LGA</span></h2>
                                <div id="lgaFaq" class="accordion ve-faq-accordion">
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header">
                                            <button class="btn ve-faq-toggle btn-block text-left px-4 py-3" type="button" data-toggle="collapse" data-target="#lgaFaq1" aria-expanded="true">
                                                <h3 class="m-0" style="font-size: 1.2rem; color: inherit; font-weight: 700;">Do you track flights into LGA?</h3>
                                            </button>
                                        </div>
                                        <div id="lgaFaq1" class="collapse show" data-parent="#lgaFaq">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                <p>Yes. When the flight number is on the booking, dispatch follows the live arrival-including delays-so the chauffeur is staged for your terminal, not a generic airport pin.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header">
                                            <button class="btn ve-faq-toggle btn-block text-left collapsed px-4 py-3" type="button" data-toggle="collapse" data-target="#lgaFaq2">
                                                <h3 class="m-0" style="font-size: 1.2rem; color: inherit; font-weight: 700;">What should I send for an accurate quote?</h3>
                                            </button>
                                        </div>
                                        <div id="lgaFaq2" class="collapse" data-parent="#lgaFaq">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                <p>Date, door-to-door addresses, passenger and bag count, airline, flight number, and terminal. That is enough to price a real LGA transfer.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header">
                                            <button class="btn ve-faq-toggle btn-block text-left collapsed px-4 py-3" type="button" data-toggle="collapse" data-target="#lgaFaq3">
                                                <h3 class="m-0" style="font-size: 1.2rem; color: inherit; font-weight: 700;">Is this the same as a taxi or rideshare?</h3>
                                            </button>
                                        </div>
                                        <div id="lgaFaq3" class="collapse" data-parent="#lgaFaq">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                <p>No. Alar provides prearranged chauffeur and airport shuttle-style transfers with a confirmed rate-aligned with chauffeur service and airport shuttle service, not metered taxi or self-drive van rental.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header">
                                            <button class="btn ve-faq-toggle btn-block text-left collapsed px-4 py-3" type="button" data-toggle="collapse" data-target="#lgaFaq4">
                                                <h3 class="m-0" style="font-size: 1.2rem; color: inherit; font-weight: 700;">When should I choose LGA instead of JFK or EWR?</h3>
                                            </button>
                                        </div>
                                        <div id="lgaFaq4" class="collapse" data-parent="#lgaFaq">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                <p>Choose LGA when your ticket lands there and the drive from your door beats the other hubs. Compare terminal and corridor details on our <a href="{{ route('airports.jfk') }}">JFK</a> and <a href="{{ route('airports.ewr') }}">EWR</a> guides, then book the airport on the ticket.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header">
                                            <button class="btn ve-faq-toggle btn-block text-left collapsed px-4 py-3" type="button" data-toggle="collapse" data-target="#lgaFaq5">
                                                <h3 class="m-0" style="font-size: 1.2rem; color: inherit; font-weight: 700;">Do you offer LaGuardia car service from New Jersey?</h3>
                                            </button>
                                        </div>
                                        <div id="lgaFaq5" class="collapse" data-parent="#lgaFaq">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                <p>Yes. LaGuardia car service, LGA car service, and airport transportation LGA from Hudson, Bergen, Essex, and Edison are reserved chauffeur trips with named terminal staging and a confirmed rate.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header">
                                            <button class="btn ve-faq-toggle btn-block text-left collapsed px-4 py-3" type="button" data-toggle="collapse" data-target="#lgaFaq6">
                                                <h3 class="m-0" style="font-size: 1.2rem; color: inherit; font-weight: 700;">Can I book airport transportation LGA into Manhattan or Queens?</h3>
                                            </button>
                                        </div>
                                        <div id="lgaFaq6" class="collapse" data-parent="#lgaFaq">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                <p>Yes. Arrivals can book airport transportation LGA to Manhattan or Queens hotels, and departures from those doors back to LaGuardia. Share the terminal, flight number, and door address.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4 mt-50 mt-lg-0">
                    <x-airport-sidebar />
                </div>
            </div>
        </div>
    </section>

    @include('components.cta')
@endsection
