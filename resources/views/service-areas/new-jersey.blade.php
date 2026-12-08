@extends('main')
@section('meta_title', 'New Jersey Chauffeur & Black Car Service | ALAR Desk')
@section('meta_description', 'ALAR New Jersey chauffeur and black car from 10 Fairmount Ave, Edison. Corridors to EWR, JFK, LGA & TEB with confirmed rates. Book your ride online.')
@section('og_image', asset('assets/img/service-areas/new-jersey.webp'))
@section('og_type', 'website')

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "WebPage",
      "@@id": "https://alarchauffeurservice.com/service-areas/new-jersey/#webpage",
      "url": "https://alarchauffeurservice.com/service-areas/new-jersey",
      "name": "New Jersey Chauffeur & Black Car Service | ALAR Desk",
      "description": "ALAR New Jersey chauffeur and black car from Edison. Corridors to EWR, JFK, LGA, and TEB with confirmed rates.",
      "breadcrumb": { "@@id": "https://alarchauffeurservice.com/service-areas/new-jersey/#breadcrumb" }
    },
    {
      "@@type": "Service",
      "@@id": "https://alarchauffeurservice.com/service-areas/new-jersey/#service",
      "name": "New Jersey Car Service & Chauffeur",
      "serviceType": "Chauffeur service",
      "url": "https://alarchauffeurservice.com/service-areas/new-jersey",
      "areaServed": { "@@type": "State", "name": "New Jersey" },
      "provider": {
        "@@type": "LocalBusiness",
        "name": "ALAR Chauffeur Service",
        "url": "https://alarchauffeurservice.com",
        "telephone": {!! config('contact.phones_schema_json') !!},
        "address": {
          "@@type": "PostalAddress",
          "streetAddress": "10 Fairmount Ave",
          "addressLocality": "Edison",
          "addressRegion": "NJ",
          "postalCode": "08820",
          "addressCountry": "US"
        }
      },
      "description": "New Jersey chauffeur and airport car service from Edison covering EWR, JFK, LGA, TEB, and Tri-State corridors."
    },
    {
      "@@type": "FAQPage",
      "@@id": "https://alarchauffeurservice.com/service-areas/new-jersey/#faq",
      "mainEntity": [
        {
          "@@type": "Question",
          "name": "Where is the Alar dispatch desk in New Jersey?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Our desk is at 10 Fairmount Ave, Edison, NJ 08820. We dispatch reserved chauffeurs statewide and into the Tri-State."
          }
        },
        {
          "@@type": "Question",
          "name": "Which airports do you cover from New Jersey?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Primary guides cover Newark (EWR), JFK, LaGuardia (LGA), and Teterboro (TEB), plus HPN and other Tri-State airports on request."
          }
        },
        {
          "@@type": "Question",
          "name": "Do you serve Middlesex and Central Jersey?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes. Edison, Metuchen, Woodbridge, New Brunswick, Piscataway, and nearby Middlesex addresses are among our most booked corridors to EWR, JFK, and LGA."
          }
        },
        {
          "@@type": "Question",
          "name": "Is the rate confirmed before dispatch?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes. Share addresses, passenger count, and flight details when relevant. We confirm the vehicle and rate before the chauffeur is dispatched."
          }
        },
        {
          "@@type": "Question",
          "name": "Do you offer group or corporate transportation in NJ?",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "Yes. Book corporate transportation, chauffeur service, or group transportation Sprinters for meetings, airports, and events across New Jersey."
          }
        }
      ]
    },
    {
      "@@type": "BreadcrumbList",
      "@@id": "https://alarchauffeurservice.com/service-areas/new-jersey/#breadcrumb",
      "itemListElement": [
        { "@@type": "ListItem", "position": 1, "name": "Home", "item": "https://alarchauffeurservice.com/" },
        { "@@type": "ListItem", "position": 2, "name": "Service Areas", "item": "https://alarchauffeurservice.com/service-areas" },
        { "@@type": "ListItem", "position": 3, "name": "New Jersey", "item": "https://alarchauffeurservice.com/service-areas/new-jersey" }
      ]
    }
  ]
}
</script>
@endpush

@section('content')

    <section class="ve-page-hero-simple">
        <div class="container">
            <div class="ve-hero-simple-content">
                <span class="ve-section-tag">Service Areas</span>
                <h1>New Jersey Car Service From Our Edison Desk</h1>
                <p>Reserved chauffeur for airports, corporate days, and statewide transfers-confirmed rate before dispatch from 10 Fairmount Ave, Edison, NJ.</p>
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
                            <img src="{{ asset('assets/img/service-areas/new-jersey.webp') }}" alt="New Jersey car service from Alar Chauffeur Service Edison desk" class="img-fluid rounded-12 shadow-sm w-100" style="max-height: 380px; object-fit: cover;">
                        </div>

                        <div class="ve-area-intro mb-50">
                            <h2>Reserved chauffeur across <span>New Jersey</span></h2>
                            <p class="ve-lead"><a href="{{ route('home') }}" style="color: var(--ve-gold);"><b>ALAR Chauffeur Service</b></a> runs <b>New Jersey car service</b> from our Edison desk at <b>10 Fairmount Ave, Edison, NJ 08820</b>. We arrange reserved black car and Sprinter transfers with a confirmed rate before dispatch-not a curb rideshare queue.</p>
                            <p>Share pickup ZIP, passenger count, and flight details when you need an airport. Start here for statewide coverage, then open the airport or service primary that matches the trip and <a href="{{ route('book-online') }}" style="color: var(--ve-gold);"><b>Book Online</b></a> or request a <a href="{{ route('free-quote') }}" style="color: var(--ve-gold);"><b>Free Quote</b></a>.</p>
                        </div>

                        <div class="ve-area-description">
                            <h2>Included in your <span>confirmed rate</span></h2>
                            <p>We confirm what tolls and gratuity cover on your quote. Airport bookings include the items below when the flight number is on the reservation.</p>
                            <div class="ve-amenities-list">
                                <ul>
                                    <li><i class="fa fa-check"></i> Live flight tracking with dispatch adjustments for delays</li>
                                    <li><i class="fa fa-check"></i> 60 minutes complimentary wait after landing</li>
                                    <li><i class="fa fa-check"></i> Meet-and-greet or curbside pickup as arranged</li>
                                    <li><i class="fa fa-check"></i> Luggage assistance from door or terminal to vehicle</li>
                                    <li><i class="fa fa-check"></i> No surge-rate locked when you confirm the trip</li>
                                </ul>
                            </div>
                            <p class="mt-20"><a href="{{ route('book-online') }}" style="color: var(--ve-gold);"><b>Book Online</b></a> or get a <a href="{{ route('free-quote') }}" style="color: var(--ve-gold);"><b>Free Quote</b></a> for your NJ transfer.</p>

                            <h2>Edison, Middlesex &amp; Central NJ → <span>EWR, JFK, LGA, TEB</span></h2>
                            <p>From Edison, Metuchen, Woodbridge, New Brunswick, Piscataway, and nearby Middlesex addresses, guests most often book reserved transfers to the Tri-State airports below. Open the primary guide for terminals and booking detail-this page is the statewide hub.</p>

                            <h3>Edison / Central NJ → EWR</h3>
                            <p>Shortest core corridor from our desk. Use the primary <a href="{{ route('airports.ewr') }}" style="color: var(--ve-gold);"><b>Newark Airport car service</b></a> page for Terminals A, B, and C.</p>

                            <h3>NJ → JFK</h3>
                            <p>International banks and long-haul luggage. Book through <a href="{{ route('airports.jfk') }}" style="color: var(--ve-gold);"><b>JFK airport car service</b></a> for NJ corridors and leave-time context.</p>

                            <h3>NJ → LGA</h3>
                            <p>Domestic and short-haul tickets into Queens. Start on <a href="{{ route('airports.lga') }}" style="color: var(--ve-gold);"><b>LaGuardia airport car service</b></a> for named terminal staging.</p>

                            <h3>North Jersey → TEB</h3>
                            <p>Private aviation FBOs at Teterboro. Coordinate on our <a href="{{ route('airports.teb') }}" style="color: var(--ve-gold);"><b>Teterboro (TEB) car service</b></a> guide. Compare all hubs on the <a href="{{ route('services.airport-transportation') }}" style="color: var(--ve-gold);"><b>airport transportation</b></a> page.</p>

                            <h2>Airports we serve from <span>New Jersey</span></h2>
                            <div class="ve-amenities-list">
                                <ul>
                                    <li><i class="fa fa-check"></i> <a href="{{ route('airports.ewr') }}" style="color: var(--ve-gold);"><b>Newark Liberty (EWR)</b></a></li>
                                    <li><i class="fa fa-check"></i> <a href="{{ route('airports.jfk') }}" style="color: var(--ve-gold);"><b>JFK</b></a></li>
                                    <li><i class="fa fa-check"></i> <a href="{{ route('airports.lga') }}" style="color: var(--ve-gold);"><b>LaGuardia (LGA)</b></a></li>
                                    <li><i class="fa fa-check"></i> <a href="{{ route('airports.teb') }}" style="color: var(--ve-gold);"><b>Teterboro (TEB)</b></a></li>
                                    <li><i class="fa fa-check"></i> <a href="{{ route('airports.hpn') }}" style="color: var(--ve-gold);"><b>Westchester (HPN)</b></a></li>
                                    <li><i class="fa fa-check"></i> Nearby: <a href="{{ route('airports.phl') }}" style="color: var(--ve-gold);"><b>PHL</b></a> · <a href="{{ route('airports.bdl') }}" style="color: var(--ve-gold);"><b>BDL</b></a> · <a href="{{ route('airports.index') }}" style="color: var(--ve-gold);"><b>all airport guides</b></a></li>
                                </ul>
                            </div>

                            <h2>Counties &amp; cities we cover in <span>New Jersey</span></h2>
                            <p>We regularly book Hudson, Bergen, Essex, Middlesex, Union, and Passaic corridors-plus Princeton, Short Hills, Jersey City, Hoboken, and Central Jersey residential and corporate addresses.</p>
                            <div class="ve-amenities-list">
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul>
                                            <li><i class="fa fa-check"></i> Bergen County</li>
                                            <li><i class="fa fa-check"></i> Hudson County</li>
                                            <li><i class="fa fa-check"></i> Essex County</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul>
                                            <li><i class="fa fa-check"></i> Middlesex County</li>
                                            <li><i class="fa fa-check"></i> Union County</li>
                                            <li><i class="fa fa-check"></i> Passaic County</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <h2>Services paired with <span>NJ car service</span></h2>
                            <p>Open the service primary that matches the trip, then reserve with a confirmed rate.</p>
                            <div class="ve-amenities-list">
                                <ul>
                                    <li><i class="fa fa-check"></i> <a href="{{ route('services.chauffeured-service') }}" style="color: var(--ve-gold);"><b>Chauffeur service NJ</b></a> for executive and hotel days</li>
                                    <li><i class="fa fa-check"></i> <a href="{{ route('services.corporate-transportation') }}" style="color: var(--ve-gold);"><b>Corporate transportation New Jersey</b></a> for meetings and roadshows</li>
                                    <li><i class="fa fa-check"></i> <a href="{{ route('services.group-transportation') }}" style="color: var(--ve-gold);"><b>Group transportation NJ</b></a> for Sprinters and larger parties</li>
                                    <li><i class="fa fa-check"></i> <a href="{{ route('services.airport-transportation') }}" style="color: var(--ve-gold);"><b>Airport transportation</b></a> hub into EWR, JFK, and LGA</li>
                                    <li><i class="fa fa-check"></i> <a href="{{ route('services.hourly-limo') }}" style="color: var(--ve-gold);"><b>Hourly limo</b></a> and <a href="{{ route('our-fleet') }}" style="color: var(--ve-gold);"><b>our fleet</b></a></li>
                                </ul>
                            </div>

                            <h2>Tri-State &amp; interstate from <span>New Jersey</span></h2>
                            <p>Common links include Manhattan and the boroughs, Fairfield County, Philadelphia corridors, and longer road trips on request. Neighbor hubs: <a href="{{ route('service-area.new-york') }}" style="color: var(--ve-gold);"><b>New York</b></a>, <a href="{{ route('service-area.connecticut') }}" style="color: var(--ve-gold);"><b>Connecticut</b></a>, and <a href="{{ route('service-area.pennsylvania') }}" style="color: var(--ve-gold);"><b>Pennsylvania</b></a>.</p>

                            <h2>How to book from the <span>Edison desk</span></h2>
                            <p>Send date, door-to-door addresses, passenger and bag count, and flight/terminal details when relevant through <a href="{{ route('book-online') }}" style="color: var(--ve-gold);"><b>Book Online</b></a> or <a href="{{ route('contact-us') }}" style="color: var(--ve-gold);"><b>Contact Us</b></a>. Dispatch confirms the vehicle and rate before the chauffeur rolls from Edison, New Jersey.</p>

                            <div class="ve-area-faq mt-50">
                                <span class="ve-section-tag">FAQs</span>
                                <h2 class="mb-30">Frequently asked questions about <span>NJ car service</span></h2>
                                <div id="njFaqAccordion" class="accordion ve-faq-accordion">
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header" id="njFaqHeadingOne">
                                            <button class="btn ve-faq-toggle btn-block text-left px-4 py-3" type="button" data-toggle="collapse" data-target="#njFaqOne" aria-expanded="true" aria-controls="njFaqOne">
                                                <h3 class="m-0" style="font-size: 1.2rem; color: inherit; font-weight: 700;">Where is the Alar desk in New Jersey?</h3>
                                            </button>
                                        </div>
                                        <div id="njFaqOne" class="collapse show" aria-labelledby="njFaqHeadingOne" data-parent="#njFaqAccordion">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                <p>10 Fairmount Ave, Edison, NJ 08820. We dispatch reserved chauffeurs statewide and into the Tri-State from this desk.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header" id="njFaqHeadingTwo">
                                            <button class="btn ve-faq-toggle btn-block text-left collapsed px-4 py-3" type="button" data-toggle="collapse" data-target="#njFaqTwo" aria-expanded="false" aria-controls="njFaqTwo">
                                                <h3 class="m-0" style="font-size: 1.2rem; color: inherit; font-weight: 700;">Which airports do you cover from NJ?</h3>
                                            </button>
                                        </div>
                                        <div id="njFaqTwo" class="collapse" aria-labelledby="njFaqHeadingTwo" data-parent="#njFaqAccordion">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                <p>Primary guides cover <a href="{{ route('airports.ewr') }}">EWR</a>, <a href="{{ route('airports.jfk') }}">JFK</a>, <a href="{{ route('airports.lga') }}">LGA</a>, and <a href="{{ route('airports.teb') }}">TEB</a>, plus HPN and other Tri-State airports on request.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header" id="njFaqHeadingThree">
                                            <button class="btn ve-faq-toggle btn-block text-left collapsed px-4 py-3" type="button" data-toggle="collapse" data-target="#njFaqThree" aria-expanded="false" aria-controls="njFaqThree">
                                                <h3 class="m-0" style="font-size: 1.2rem; color: inherit; font-weight: 700;">Do you serve Middlesex and Central Jersey?</h3>
                                            </button>
                                        </div>
                                        <div id="njFaqThree" class="collapse" aria-labelledby="njFaqHeadingThree" data-parent="#njFaqAccordion">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                <p>Yes. Edison, Metuchen, Woodbridge, New Brunswick, Piscataway, and nearby Middlesex addresses are among our most booked corridors to the airports above.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header" id="njFaqHeadingFour">
                                            <button class="btn ve-faq-toggle btn-block text-left collapsed px-4 py-3" type="button" data-toggle="collapse" data-target="#njFaqFour" aria-expanded="false" aria-controls="njFaqFour">
                                                <h3 class="m-0" style="font-size: 1.2rem; color: inherit; font-weight: 700;">Is the rate confirmed before dispatch?</h3>
                                            </button>
                                        </div>
                                        <div id="njFaqFour" class="collapse" aria-labelledby="njFaqHeadingFour" data-parent="#njFaqAccordion">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                <p>Yes. Share addresses, passenger count, and flight details when relevant. We confirm the vehicle and rate before the chauffeur is dispatched.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header" id="njFaqHeadingFive">
                                            <button class="btn ve-faq-toggle btn-block text-left collapsed px-4 py-3" type="button" data-toggle="collapse" data-target="#njFaqFive" aria-expanded="false" aria-controls="njFaqFive">
                                                <h3 class="m-0" style="font-size: 1.2rem; color: inherit; font-weight: 700;">Do you offer group or corporate rides in NJ?</h3>
                                            </button>
                                        </div>
                                        <div id="njFaqFive" class="collapse" aria-labelledby="njFaqHeadingFive" data-parent="#njFaqAccordion">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                <p>Yes. See <a href="{{ route('services.corporate-transportation') }}">corporate transportation</a>, <a href="{{ route('services.chauffeured-service') }}">chauffeur service NJ</a>, and <a href="{{ route('services.group-transportation') }}">group transportation NJ</a>.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4 mt-50 mt-lg-0">
                    <x-service-area-sidebar />
                </div>
            </div>
        </div>
    </section>

    @include('components.cta')

@endsection
