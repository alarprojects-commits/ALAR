    <!-- Preloader -->
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="lds-ellipsis">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    <!-- ===== NAVBAR (single dark bar, logo left, nav center, CTA right) ===== -->
    <header class="ve-header" id="ve-sticky">
        <div class="container-fluid ve-nav-wrap">
            <!-- Logo -->
            <div class="ve-logo">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('assets/img/logo/logo.png') }}" alt="Alar Chauffeur Service Logo">
                </a>
            </div>
            <!-- Nav Links -->
            <nav class="ve-nav">
                <ul>
                    <li class="{{ request()->routeIs('home') ? 'active' : '' }}"><a href="{{ route('home') }}">Home</a></li>
                    <li class="{{ request()->routeIs('book-online') ? 'active' : '' }}"><a href="{{ route('book-online') }}">Book Online</a></li>
                    <li class="{{ request()->routeIs('free-quote') ? 'active' : '' }}"><a href="{{ route('free-quote') }}">Free Quote</a></li>
                    <li class="{{ request()->routeIs('about-us') ? 'active' : '' }}"><a href="{{ route('about-us') }}">About us</a></li>
                    <li class="{{ request()->routeIs('our-services') ? 'active' : '' }}"><a href="{{ route('our-services') }}">Our Services</a></li>
                    <li class="{{ request()->routeIs('our-fleet') ? 'active' : '' }}"><a href="{{ route('our-fleet') }}">Our Fleet</a></li>
                    <li class="has-drop {{ request()->routeIs('service-area.*') || request()->routeIs('service-areas.*') ? 'active' : '' }}">
                        <a href="{{ route('service-areas.index') }}">Service Areas <i class="fa fa-angle-down"></i></a>
                        <ul class="ve-dropdown">
                            <li><a href="{{ route('service-areas.index') }}">All Service Areas</a></li>
                            <li><a href="{{ route('service-area.new-jersey') }}">New Jersey</a></li>
                            <li><a href="{{ route('service-area.new-york') }}">New York</a></li>
                            <li><a href="{{ route('service-area.connecticut') }}">Connecticut</a></li>
                            <li><a href="{{ route('service-area.pennsylvania') }}">Pennsylvania</a></li>
                            <li><a href="{{ route('service-area.massachusetts') }}">Massachusetts</a></li>
                            <li><span class="ve-nav-label">West Coast</span></li>
                            <li><a href="{{ route('service-area.california') }}">California</a></li>
                            <li><a href="{{ route('service-area.nevada') }}">Nevada</a></li>
                            <li><a href="{{ route('service-area.washington') }}">Washington</a></li>
                        </ul>
                    </li>
                    <li class="has-drop {{ request()->routeIs('airports.*') ? 'active' : '' }}">
                        <a href="{{ route('airports.index') }}">Airports <i class="fa fa-angle-down"></i></a>
                        <ul class="ve-dropdown">
                            <li><a href="{{ route('services.airport-transportation') }}">Airport Chauffeur Hub (NJ)</a></li>
                            <li><a href="{{ route('airports.index') }}">All Airports</a></li>
                            <li><a href="{{ route('airports.ewr') }}">Newark (EWR)</a></li>
                            <li><a href="{{ route('airports.jfk') }}">JFK</a></li>
                            <li><a href="{{ route('airports.lga') }}">LaGuardia (LGA)</a></li>
                            <li><a href="{{ route('airports.hpn') }}">Westchester (HPN)</a></li>
                            <li><a href="{{ route('airports.teb') }}">Teterboro (TEB)</a></li>
                            <li><a href="{{ route('airports.phl') }}">Philadelphia (PHL)</a></li>
                            <li><a href="{{ route('airports.bdl') }}">Bradley (BDL)</a></li>
                            <li><a href="{{ route('airports.bos') }}">Boston (BOS)</a></li>
                            <li><span class="ve-nav-label">West Coast</span></li>
                            <li><a href="{{ route('airports.lax') }}">Los Angeles (LAX)</a></li>
                            <li><a href="{{ route('airports.las') }}">Las Vegas (LAS)</a></li>
                            <li><a href="{{ route('airports.sea') }}">Seattle (SEA)</a></li>
                        </ul>
                    </li>
                    <li class="{{ request()->routeIs('blog') || request()->routeIs('blog.*') ? 'active' : '' }}"><a href="{{ route('blog') }}">Blog</a></li>
                    <li class="{{ request()->routeIs('contact-us') ? 'active' : '' }}"><a href="{{ route('contact-us') }}">Contact us</a></li>
                </ul>
            </nav>
            <!-- CTA -->
            <div class="ve-nav-cta">
                <a href="tel:{{ config('contact.phone_tel') }}" class="ve-nav-phone">
                    <i class="fa fa-phone"></i> {{ config('contact.phone_display') }}
                </a>
                <a href="{{ route('book-online') }}" class="ve-cta-btn">Book Online</a>
                <a href="{{ route('free-quote') }}" class="ve-cta-btn"><i class="fa fa-quote-right"></i> Free Quote</a>
            </div>
            <!-- Mobile Toggle -->
            <button class="ve-toggler" id="ve-toggle" type="button" aria-label="Open menu" aria-controls="ve-mobile-menu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
        <div class="ve-mobile-menu" id="ve-mobile-menu">
            <div class="ve-mobile-menu-header">
                <a href="{{ route('home') }}" class="ve-mobile-logo">
                    <img src="{{ asset('assets/img/logo/logo.png') }}" alt="Alar Chauffeur Service">
                </a>
                <button class="ve-mobile-close" id="ve-mobile-close" type="button" aria-label="Close menu">&times;</button>
            </div>
            <ul>
                <li class="{{ request()->routeIs('home') ? 'active' : '' }}"><a href="{{ route('home') }}">Home</a></li>
                <li class="{{ request()->routeIs('book-online') ? 'active' : '' }}"><a href="{{ route('book-online') }}">Book Online</a></li>
                <li class="{{ request()->routeIs('free-quote') ? 'active' : '' }}"><a href="{{ route('free-quote') }}">Free Quote</a></li>
                <li class="{{ request()->routeIs('about-us') ? 'active' : '' }}"><a href="{{ route('about-us') }}">About us</a></li>
                <li class="{{ request()->routeIs('our-services') || request()->routeIs('services.*') ? 'active' : '' }}"><a href="{{ route('our-services') }}">Our Services</a></li>
                <li class="{{ request()->routeIs('our-fleet') ? 'active' : '' }}"><a href="{{ route('our-fleet') }}">Our Fleet</a></li>
                <li class="ve-mobile-accordion {{ request()->routeIs('service-area.*') || request()->routeIs('service-areas.*') ? 'active' : '' }}">
                    <button class="ve-mobile-accordion-toggle" type="button" aria-expanded="false">
                        <span>Service Areas</span>
                        <i class="fa fa-angle-down"></i>
                    </button>
                    <ul class="ve-mobile-dropdown">
                        <li><a href="{{ route('service-areas.index') }}">All Service Areas</a></li>
                        <li><a href="{{ route('service-area.new-jersey') }}">New Jersey</a></li>
                        <li><a href="{{ route('service-area.new-york') }}">New York</a></li>
                        <li><a href="{{ route('service-area.connecticut') }}">Connecticut</a></li>
                        <li><a href="{{ route('service-area.pennsylvania') }}">Pennsylvania</a></li>
                        <li><a href="{{ route('service-area.massachusetts') }}">Massachusetts</a></li>
                        <li><span class="ve-nav-label">West Coast</span></li>
                        <li><a href="{{ route('service-area.california') }}">California</a></li>
                        <li><a href="{{ route('service-area.nevada') }}">Nevada</a></li>
                        <li><a href="{{ route('service-area.washington') }}">Washington</a></li>
                    </ul>
                </li>
                <li class="ve-mobile-accordion {{ request()->routeIs('airports.*') ? 'active' : '' }}">
                    <button class="ve-mobile-accordion-toggle" type="button" aria-expanded="false">
                        <span>Airports</span>
                        <i class="fa fa-angle-down"></i>
                    </button>
                    <ul class="ve-mobile-dropdown">
                        <li><a href="{{ route('services.airport-transportation') }}">Airport Chauffeur Hub (NJ)</a></li>
                        <li><a href="{{ route('airports.index') }}">All Airports</a></li>
                        <li><a href="{{ route('airports.ewr') }}">Newark (EWR)</a></li>
                        <li><a href="{{ route('airports.jfk') }}">JFK</a></li>
                        <li><a href="{{ route('airports.lga') }}">LaGuardia (LGA)</a></li>
                        <li><a href="{{ route('airports.hpn') }}">Westchester (HPN)</a></li>
                        <li><a href="{{ route('airports.teb') }}">Teterboro (TEB)</a></li>
                        <li><a href="{{ route('airports.phl') }}">Philadelphia (PHL)</a></li>
                        <li><a href="{{ route('airports.bdl') }}">Bradley (BDL)</a></li>
                        <li><a href="{{ route('airports.bos') }}">Boston (BOS)</a></li>
                        <li><span class="ve-nav-label">West Coast</span></li>
                        <li><a href="{{ route('airports.lax') }}">Los Angeles (LAX)</a></li>
                        <li><a href="{{ route('airports.las') }}">Las Vegas (LAS)</a></li>
                        <li><a href="{{ route('airports.sea') }}">Seattle (SEA)</a></li>
                    </ul>
                </li>
                <li class="{{ request()->routeIs('blog') || request()->routeIs('blog.*') ? 'active' : '' }}"><a href="{{ route('blog') }}">Blog</a></li>
                <li class="{{ request()->routeIs('contact-us') ? 'active' : '' }}"><a href="{{ route('contact-us') }}">Contact us</a></li>
            </ul>
            <div class="ve-mobile-contact">
                <p><a href="tel:{{ config('contact.phone_tel') }}"><i class="fa fa-phone"></i> {{ config('contact.phone_display') }}</a></p>
                <p><a href="mailto:{{ config('contact.email') }}"><i class="fa fa-envelope"></i> {{ config('contact.email') }}</a></p>
                <div class="ve-mobile-social">
                    <a href="https://www.facebook.com/profile.php?id=61581788001748" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                    <a href="https://www.instagram.com/alar_chauffeur_service/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </header>
