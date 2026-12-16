@extends('main')
@section('meta_title', 'Corporate Transportation NJ | Edison & Newark Desk')
@section('meta_description', 'Corporate car service from Edison and Newark. Priority dispatch, EWR/JFK/LGA airport links, and confirmed business rates. Request a corporate quote.')

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [

    {
      "@@type": "WebPage",
      "@@id": "https://alarchauffeurservice.com/services/corporate-transportation/#webpage",
      "url": "https://alarchauffeurservice.com/services/corporate-transportation",
      "name": "Corporate Transportation Service | ALAR Chauffeur Service",
      "description": "Professional corporate transportation service for executives, meetings, roadshows, business travel, and VIP transfers.",
      "isPartOf": {
        "@@id": "https://alarchauffeurservice.com/#website"
      },
      "breadcrumb": {
        "@@id": "https://alarchauffeurservice.com/services/corporate-transportation/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@@id": "https://alarchauffeurservice.com/#logo"
      },
      "about": {
        "@@id": "https://alarchauffeurservice.com/services/corporate-transportation/#service"
      }
    },

    {
      "@@type": "BreadcrumbList",
      "@@id": "https://alarchauffeurservice.com/services/corporate-transportation/#breadcrumb",
      "itemListElement": [
        {
          "@@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "https://alarchauffeurservice.com/"
        },
        {
          "@@type": "ListItem",
          "position": 2,
          "name": "Services",
          "item": "https://alarchauffeurservice.com/services/"
        },
        {
          "@@type": "ListItem",
          "position": 3,
          "name": "Corporate Transportation",
          "item": "https://alarchauffeurservice.com/services/corporate-transportation"
        }
      ]
    },

    {
      "@@type": "ImageObject",
      "@@id": "https://alarchauffeurservice.com/#logo",
      "url": "https://alarchauffeurservice.com/assets/img/logo/logo.png",
      "contentUrl": "https://alarchauffeurservice.com/assets/img/logo/logo.png",
      "caption": "ALAR Chauffeur Service Logo"
    },

    {
      "@@type": "LocalBusiness",
      "@@id": "https://alarchauffeurservice.com/#localbusiness",
      "name": "ALAR Chauffeur Service",
      "url": "https://alarchauffeurservice.com",
      "telephone": {!! config('contact.phones_schema_json') !!},
      "email": "limo@alarchauffeurservice.com",
      "image": "https://alarchauffeurservice.com/assets/img/logo/logo.png",
      "priceRange": "$150 - $3000",
      "address": {
        "@@type": "PostalAddress",
        "streetAddress": "10 Fairmount Ave",
        "addressLocality": "Edison",
        "addressRegion": "NJ",
        "postalCode": "08820",
        "addressCountry": "US"
      },
      "sameAs": [
        "https://maps.app.goo.gl/fKaPB2j36gVbcbcq9",
        "https://www.facebook.com/profile.php?id=61581788001748",
        "https://www.instagram.com/alar_chauffeur_service/"
]
    },

    {
      "@@type": "Service",
      "@@id": "https://alarchauffeurservice.com/services/corporate-transportation/#service",
      "name": "Corporate Transportation Service",
      "serviceType": "Corporate Travel",
      "description": "Executive corporate transportation service for business meetings, roadshows, conferences, airport transfers, and VIP clients.",
      "provider": {
        "@@id": "https://alarchauffeurservice.com/#localbusiness"
      },
      "areaServed": [
        "New Jersey",
        "New York",
        "Connecticut",
        "Pennsylvania",
        "Massachusetts",
        "California",
        "Nevada",
        "Washington"
      ],
      "offers": {
        "@@type": "AggregateOffer",
        "lowPrice": "150",
        "highPrice": "3000",
        "priceCurrency": "USD",
        "availability": "https://schema.org/InStock"
      }
    }

  ]
}
</script>
@endpush

@section('content')

<!-- ===== PAGE HERO ===== -->
<section class="ve-page-hero-simple">
    <div class="container">
        <div class="ve-hero-simple-content">
            <span class="ve-section-tag">Executive Service</span>
            <h1>Corporate Transportation NJ From Our Edison Desk</h1>
            <p>Meetings, Newark/EWR airport runs, and client events across New Jersey. Priority dispatch and confirmed business rates from Edison.</p>
            <div class="ve-hero-ctas">
                <a href="{{ route('book-online') }}#booking-form" class="ve-btn-primary" data-engage="start_booking">Book Online</a>
                <a href="{{ route('free-quote') }}" class="ve-btn-outline" data-engage="click_free_quote">Free Quote</a>
                <a href="tel:{{ config('contact.phone_tel') }}" class="ve-btn-outline" data-engage="click_to_call">{{ config('contact.phone_display') }}</a>
            </div>
        </div>
    </div>
</section>

@include('components.commercial-path-chooser')
@include('components.commercial-trust-strip')
@include('components.reviews-compact', [
    'reviews' => $reviews ?? ['rating' => null, 'total' => 0, 'reviews' => []],
    'googleReviewsUrl' => $googleReviewsUrl ?? config('business.gbp_url')
])

<!-- ===== SERVICE DETAIL SECTION ===== -->
<section class="ve-section bg-light">
    <div class="container">
        <div class="row">
            <!-- Sidebar Column -->
            <div class="col-12 col-lg-4 mb-5 mb-lg-0 order-2 order-lg-1">
                @include('components.service-sidebar')
            </div>

            <!-- Content Column -->
            <div class="col-12 col-lg-8 order-1 order-lg-2">
                <div class="ve-service-detail-content">
                    <div class="ve-detail-main-img mb-40 wow fadeIn" data-wow-delay="100ms">
                        <img src="{{
                                asset(
                                    'assets/img/our-services/corporate-limo/1.webp'
                                )
                            }}" alt="Corporate transportation New Jersey chauffeur from ALAR Edison desk" class="img-fluid rounded-12 shadow-sm" width="800" height="500" />
                    </div>

                    <div class="ve-detail-text wow fadeInUp" data-wow-delay="200ms">
                        <span class="ve-section-tag">Business Excellence</span>
                        <h2>
                            Corporate limo <span>service in New Jersey</span>
                        </h2>
                        <p class="ve-lead">
                            Book <b>corporate transportation New Jersey</b> from
                            <a href="{{ route('home') }}" style="color: var(--ve-gold)"><b>ALAR Chauffeur Service</b></a>
                            at 10 Fairmount Ave, Edison. Reserved chauffeurs for
                            executive meetings,
                            <a href="{{ route('services.airport-transportation') }}" style="color: var(--ve-gold)"><b>airport transfers</b></a>,
                            client hosting, and roadshows-with a confirmed business rate before dispatch.
                        </p>

                        <p>
                            Pair account travel with
                            <a href="{{ route('services.chauffeured-service') }}" style="color: var(--ve-gold)"><b>chauffeur service NJ</b></a>
                            for solo executives, or
                            <a href="{{ route('services.group-transportation') }}" style="color: var(--ve-gold)"><b>group transportation NJ</b></a>
                            when the team needs one Sprinter.
                        </p>

                        <h2 class="mt-40">Included in your <span>confirmed rate</span></h2>
                        <p>We confirm what tolls and gratuity cover on your quote. Airport bookings include flight tracking when the flight number is on the reservation.</p>
                        <div class="ve-amenities-list mt-20 mb-30">
                            <ul>
                                <li><i class="fa fa-check"></i> Priority dispatch for business itineraries</li>
                                <li><i class="fa fa-check"></i> Professional chauffeurs and late-model sedans or SUVs</li>
                                <li><i class="fa fa-check"></i> Flight tracking and meet-and-greet when arranged</li>
                                <li><i class="fa fa-check"></i> Quiet cabin for calls between meetings</li>
                                <li><i class="fa fa-check"></i> No surge-rate locked when you confirm the trip</li>
                            </ul>
                        </div>
                        <p class="mb-30">Edison and Newark corridors often run to
                            <a href="{{ route('airports.ewr') }}" style="color: var(--ve-gold)"><b>EWR</b></a>,
                            <a href="{{ route('airports.jfk') }}" style="color: var(--ve-gold)"><b>JFK</b></a>, and
                            <a href="{{ route('airports.lga') }}" style="color: var(--ve-gold)"><b>LGA</b></a>.
                        </p>

                        <div class="row mt-40 mb-40">
                            <div class="col-md-6 mb-30">
                                <div class="ve-feature-box">
                                    <i class="fa fa-briefcase"></i>
                                    <h5>Executive Chauffeurs</h5>
                                    <p>
                                        Our drivers are highly trained in
                                        executive protocol, ensuring complete
                                        discretion and professionalism.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-30">
                                <div class="ve-feature-box">
                                    <i class="fa fa-calendar-check-o"></i>
                                    <h5>Priority Dispatch</h5>
                                    <p>
                                        Corporate account holders receive
                                        priority vehicle assignment even during
                                        peak seasonal periods.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-30">
                                <div class="ve-feature-box">
                                    <i class="fa fa-line-chart"></i>
                                    <h5>Flexible Billing</h5>
                                    <p>
                                        Simplified monthly invoicing and digital
                                        receipts for easy expense tracking and
                                        management.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-30">
                                <div class="ve-feature-box">
                                    <i class="fa fa-shield"></i>
                                    <h5>Confidentiality</h5>
                                    <p>
                                        Strict non-disclosure standards
                                        maintained by all staff to protect your
                                        business conversations.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <h3>
                            Professional Transportation for
                            <span>Meetings and Executive Travel</span>
                        </h3>
                        <p>
                            Time matters during business travel. Our corporate
                            limo service in New Jersey helps professionals
                            move efficiently between offices, hotels, airports,
                            and event venues.
                        </p>
                        <p>
                            Instead of dealing with traffic, parking, or ride
                            availability, business travelers can focus on work
                            while our chauffeurs handle the transportation.
                        </p>

                        <h3>Benefits of Executive Chauffeur Service</h3>
                        <div class="ve-amenities-list mt-30 wow fadeInUp" data-wow-delay="300ms">
                            <div class="row">
                                <div class="col-md-6">
                                    <ul>
                                        <li>
                                            <i class="fa fa-check"></i> On time
                                            pickups and drop offs
                                        </li>
                                        <li>
                                            <i class="fa fa-check"></i> Private
                                            and quiet travel environment
                                        </li>
                                        <li>
                                            <i class="fa fa-check"></i>
                                            Professional chauffeurs with
                                            business travel experience
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul>
                                        <li>
                                            <i class="fa fa-check"></i>
                                            <a href="{{ route('our-fleet') }}" style="color: var(--ve-gold)"><b>Luxury
                                                    vehicles for
                                                    comfortable
                                                    transportation</b></a>
                                        </li>
                                        <li>
                                            <i class="fa fa-check"></i> Flexible
                                            scheduling for changing business
                                            plans
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <h2 class="mt-40">Corporate Chauffeur Services in <span>Newark NJ</span></h2>
                            <p>
                                Companies booking corporate chauffeur services Newark NJ use Alar for airport days at
                                <a href="{{ route('airports.ewr') }}" style="color: var(--ve-gold)"><b>Newark Liberty (EWR)</b></a>,
                                downtown meetings, and hotel transfers across Essex, Hudson, and Middlesex Counties.
                                Professional executive transport NJ stays on a confirmed business rate-ideal for roadshows and client hosting from our Edison desk.
                            </p>
                            <div class="ve-amenities-list mt-30">
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul>
                                            <li><i class="fa fa-check"></i> Corporate transportation NJ for meetings and airports</li>
                                            <li><i class="fa fa-check"></i> Links to <a href="{{ route('service-area.new-jersey') }}" style="color: var(--ve-gold)"><b>New Jersey coverage</b></a></li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul>
                                            <li><i class="fa fa-check"></i> Pair with <a href="{{ route('services.chauffeured-service') }}" style="color: var(--ve-gold)"><b>executive chauffeur service NJ</b></a></li>
                                            <li><i class="fa fa-check"></i> Groups: <a href="{{ route('services.group-transportation') }}" style="color: var(--ve-gold)"><b>group transportation NJ</b></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="ve-detail-extra-content mt-50">
                            <div class="row align-items-center">
                                <div class="col-md-6 mb-30 wow fadeInLeft" data-wow-delay="100ms">
                                    <img src="{{
                                            asset(
                                                'assets/img/about-us/excellence-and-discretion-2.webp'
                                            )
                                        }}" alt="Executive meeting day with reserved corporate black car in New Jersey" class="img-fluid rounded-12 shadow-sm" loading="lazy" width="800" height="500" />
                                </div>
                                <div class="col-md-6 mb-30 wow fadeInRight" data-wow-delay="200ms">
                                    <h2>
                                        Corporate Limo Service for
                                        <span>Airports and Business Events</span>
                                    </h2>
                                    <p>
                                        Airport travel is one of the most
                                        important parts of business
                                        transportation. Delays, scheduling
                                        issues, and unreliable rides can affect
                                        important meetings and events.
                                    </p>
                                    <p>
                                        Our corporate limo service in New Jersey
                                        City provides dependable airport
                                        transportation for executives,
                                        employees, and corporate guests.
                                    </p>
                                </div>
                            </div>
                            <div class="mt-40 wow fadeInUp" data-wow-delay="100ms">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h3>Airports We Serve</h3>
                                        <div class="ve-amenities-list">
                                            <ul>
                                                <li>
                                                    <i class="fa fa-check"></i>
                                                    <a href="{{ route('airports.ewr') }}" style="color: var(--ve-gold)"><b>Newark Liberty (EWR)</b></a>
                                                </li>
                                                <li>
                                                    <i class="fa fa-check"></i>
                                                    <a href="{{ route('airports.jfk') }}" style="color: var(--ve-gold)"><b>JFK</b></a>
                                                </li>
                                                <li>
                                                    <i class="fa fa-check"></i>
                                                    <a href="{{ route('airports.lga') }}" style="color: var(--ve-gold)"><b>LaGuardia (LGA)</b></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h3>Airport Service Features</h3>
                                        <div class="ve-amenities-list">
                                            <ul>
                                                <li>
                                                    <i class="fa fa-check"></i>
                                                    Flight tracking for accurate
                                                    pickup timing
                                                </li>
                                                <li>
                                                    <i class="fa fa-check"></i>
                                                    Meet and greet service
                                                </li>
                                                <li>
                                                    <i class="fa fa-check"></i>
                                                    Direct transportation to
                                                    hotels or offices
                                                </li>
                                                <li>
                                                    <i class="fa fa-check"></i>
                                                    Comfortable vehicles for
                                                    long travel days
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <p class="mt-20">
                                    Whether you need airport transportation for
                                    executives or reliable chauffeur service for
                                    corporate guests, our team ensures smooth
                                    travel from arrival to destination.
                                </p>
                            </div>
                            <div class="row align-items-center mt-50 mb-30">
                                <div class="col-md-6 order-2 order-md-1 wow fadeInLeft" data-wow-delay="100ms">
                                    <h2>
                                        Serving Businesses Across
                                        <span>New Jersey Counties</span>
                                    </h2>
                                    <p>
                                        Our executive transportation service
                                        covers major business districts,
                                        corporate centers, and counties
                                        throughout New Jersey.
                                    </p>
                                    <h3>Areas We Cover</h3>
                                    <div class="ve-amenities-list">
                                        <ul>
                                            <li>
                                                <i class="fa fa-check"></i>
                                                Bergen County
                                            </li>
                                            <li>
                                                <i class="fa fa-check"></i>
                                                Hudson County
                                            </li>
                                            <li>
                                                <i class="fa fa-check"></i>
                                                Essex County
                                            </li>
                                            <li>
                                                <i class="fa fa-check"></i>
                                                Middlesex County
                                            </li>
                                            <li>
                                                <i class="fa fa-check"></i>
                                                Union County
                                            </li>
                                            <li>
                                                <i class="fa fa-check"></i>
                                                Passaic County
                                            </li>
                                        </ul>
                                    </div>
                                    <p>
                                        Whether your meetings are in Jersey
                                        City, Newark, or surrounding business
                                        areas, our chauffeurs provide dependable
                                        transportation throughout the region.
                                    </p>
                                    <p>
                                        For airport travel and executive
                                        pickups, travelers can also explore our:
                                    </p>
                                    <div class="ve-amenities-list">
                                        <ul>
                                            <li>
                                                <i class="fa fa-check"></i>
                                                <a href="{{ route('airports.ewr') }}" style="color: var(--ve-gold);"><b>Newark (EWR) corporate airport transfers</b></a>
                                            </li>
                                            <li>
                                                <i class="fa fa-check"></i>
                                                <a href="{{ route('services.airport-transportation') }}" style="color: var(--ve-gold);"><b>Airport chauffeur service NJ &amp; Tri-State</b></a>
                                            </li>
                                            <li>
                                                <i class="fa fa-check"></i>
                                                <a href="{{ route('services.chauffeured-service') }}" style="color: var(--ve-gold);"><b>Executive chauffeur service New Jersey</b></a>
                                            </li>
                                            <li>
                                                <i class="fa fa-check"></i>
                                                <a href="{{ route('service-area.new-jersey') }}" style="color: var(--ve-gold);"><b>New Jersey corporate coverage</b></a>
                                            </li>
                                        </ul>
                                    </div>
                                    <p>
                                        Request a corporate rate for recurring airport runs, roadshows, and executive days from our Edison desk.
                                    </p>
                                </div>
                                <div class="col-md-6 order-1 order-md-2 mb-30 wow fadeInRight" data-wow-delay="200ms">
                                    <img src="{{
                                            asset(
                                                'assets/img/our-services/corporate-limo/serving-businesses-across-new-jersey.webp'
                                            )
                                        }}" alt="ALAR corporate car service serving businesses across New Jersey" class="img-fluid rounded-12 shadow-sm" loading="lazy" width="800" height="500" />
                                </div>
                            </div>

                            <div class="row align-items-center mt-50 mb-30">
                                <div class="col-12 wow fadeInLeft" data-wow-delay="100ms">
                                    <h2>
                                        Luxury Vehicles Designed for
                                        <span>Corporate Comfort</span>
                                    </h2>
                                    <p>
                                        Professional transportation should
                                        provide more than just a ride. Comfort,
                                        presentation, and reliability all matter
                                        during executive travel.
                                    </p>
                                    <p>
                                        Our fleet includes luxury sedans,
                                        executive SUVs, and premium vehicles
                                        maintained to high standards for
                                        corporate transportation needs.
                                    </p>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <h3>
                                                What Business Travelers Expect
                                            </h3>
                                            <div class="ve-amenities-list">
                                                <ul>
                                                    <li>
                                                        <i class="fa fa-check"></i>
                                                        Clean and professionally
                                                        maintained vehicles
                                                    </li>
                                                    <li>
                                                        <i class="fa fa-check"></i>
                                                        Quiet space for calls or
                                                        work during travel
                                                    </li>
                                                    <li>
                                                        <i class="fa fa-check"></i>
                                                        Experienced chauffeurs
                                                        with professional
                                                        appearance
                                                    </li>
                                                    <li>
                                                        <i class="fa fa-check"></i>
                                                        Reliable scheduling for
                                                        meetings and airport
                                                        runs
                                                    </li>
                                                    <li>
                                                        <i class="fa fa-check"></i>
                                                        Comfortable rides across
                                                        short and long distances
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h3>Quick Connections</h3>
                                            <div class="ve-amenities-list">
                                                <ul>
                                                    <li>
                                                        <i class="fa fa-check"></i>
                                                        <a href="{{ route('book-online') }}" style="color: var(--ve-gold);"><b>Book corporate transportation online</b></a>
                                                    </li>
                                                    <li>
                                                        <i class="fa fa-check"></i>
                                                        <a href="{{ route('free-quote') }}" style="color: var(--ve-gold);"><b>Request a corporate rate</b></a>
                                                    </li>
                                                    <li>
                                                        <i class="fa fa-check"></i>
                                                        <a href="{{ route('services.airport-transportation') }}" style="color: var(--ve-gold);"><b>Corporate airport car service</b></a>
                                                    </li>
                                                    <li>
                                                        <i class="fa fa-check"></i>
                                                        <a href="{{ route('airports.ewr') }}" style="color: var(--ve-gold);"><b>Newark (EWR) executive transfers</b></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <p>
                                        Business travelers get a confirmed rate, priority dispatch, and a professional chauffeur from pickup to destination.
                                    </p>
                                </div>
                            </div>

                            <div class="row align-items-center mt-50 mb-30">
                                <div class="col-12 wow fadeInLeft" data-wow-delay="100ms">
                                    <h2>
                                        Reliable Corporate Transportation for
                                        <span>Modern Business Travel</span>
                                    </h2>
                                    <p>
                                        Professional travel requires
                                        consistency, flexibility, and dependable
                                        service. Our chauffeurs focus on
                                        delivering smooth transportation
                                        experiences for executives, teams, and
                                        business guests throughout New Jersey.
                                    </p>
                                    <p>
                                        With
                                        <a href="{{ route('home') }}" style="color: var(--ve-gold)"><b>Alar Chauffeur Service</b></a>, every corporate limo booking in New Jersey-Edison, Jersey City, Newark, and Tri-State corridors-is handled with a confirmed rate, punctual dispatch, and attention to detail. <a href="{{ route('book-online') }}" style="color: var(--ve-gold);"><b>Book Online</b></a> or <a href="{{ route('free-quote') }}" style="color: var(--ve-gold);"><b>request a corporate quote</b></a>.
                                    </p>
                                </div>
                            </div>

                            <div class="mt-50 wow fadeInUp" data-wow-delay="150ms">
                                <span class="ve-section-tag">FAQs</span>
                                <h2>Corporate transportation <span>frequently asked questions</span></h2>
                                <div id="corpFaqAccordion" class="accordion ve-faq-accordion mt-30">
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header">
                                            <button class="btn ve-faq-toggle btn-block text-left px-4 py-3" type="button" data-toggle="collapse" data-target="#corpFaq1" aria-expanded="true">
                                                Do you cover Newark and Edison corporate corridors?
                                            </button>
                                        </div>
                                        <div id="corpFaq1" class="collapse show" data-parent="#corpFaqAccordion">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                Yes. We dispatch from 10 Fairmount Ave, Edison, and regularly run corporate transfers through Newark, Jersey City, and Central Jersey-including <a href="{{ route('airports.ewr') }}">EWR</a> airport days.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header">
                                            <button class="btn ve-faq-toggle btn-block text-left collapsed px-4 py-3" type="button" data-toggle="collapse" data-target="#corpFaq2">
                                                Can we set a recurring corporate rate?
                                            </button>
                                        </div>
                                        <div id="corpFaq2" class="collapse" data-parent="#corpFaqAccordion">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                Share typical routes, passenger counts, and frequency. We confirm business rates before dispatch and can discuss recurring itineraries with our Edison desk.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header">
                                            <button class="btn ve-faq-toggle btn-block text-left collapsed px-4 py-3" type="button" data-toggle="collapse" data-target="#corpFaq3">
                                                Do corporate airport transfers include flight tracking?
                                            </button>
                                        </div>
                                        <div id="corpFaq3" class="collapse" data-parent="#corpFaqAccordion">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                Yes, when the flight number is on the reservation. Use the primary guides for <a href="{{ route('airports.ewr') }}">EWR</a>, <a href="{{ route('airports.jfk') }}">JFK</a>, and <a href="{{ route('airports.lga') }}">LGA</a>.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card ve-faq-card">
                                        <div class="card-header ve-faq-card-header">
                                            <button class="btn ve-faq-toggle btn-block text-left collapsed px-4 py-3" type="button" data-toggle="collapse" data-target="#corpFaq4">
                                                What if our team needs a Sprinter?
                                            </button>
                                        </div>
                                        <div id="corpFaq4" class="collapse" data-parent="#corpFaqAccordion">
                                            <div class="card-body ve-faq-card-body pt-0 px-4 pb-4">
                                                Book <a href="{{ route('services.group-transportation') }}">group transportation NJ</a> for Sprinters and larger parties. Solo executives stay on this page or <a href="{{ route('services.chauffeured-service') }}">chauffeur service NJ</a>.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('components.related-service-links', ['cluster' => 'corporate'])
@include('components.cta') @endsection