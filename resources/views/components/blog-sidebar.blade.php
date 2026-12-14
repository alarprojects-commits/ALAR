<aside class="ve-sidebar">

    <!-- Recent Blogs Widget -->
    <div class="ve-sidebar-widget">
        <h4 class="ve-widget-title">Recent Blogs</h4>
        <ul class="ve-service-list">
            <li class="{{ Request::is('blog/corporate-transportation-newark-nj-roadshows') ? 'active' : '' }}">
                <a href="{{ route('blog.corporate-transportation-newark-nj-roadshows') }}">
                    Corporate NJ Roadshows
                </a>
            </li>
            <li class="{{ Request::is('blog/edison-to-jfk-car-service-leave-time') ? 'active' : '' }}">
                <a href="{{ route('blog.edison-to-jfk-car-service-leave-time') }}">
                    Edison to JFK Timing
                </a>
            </li>
            <li class="{{ Request::is('blog/jersey-city-to-ewr-car-service-timing') ? 'active' : '' }}">
                <a href="{{ route('blog.jersey-city-to-ewr-car-service-timing') }}">
                    Jersey City to EWR Timing
                </a>
            </li>
            <li class="{{ Request::is('blog/group-transportation-nj-sprinters-companies-families') ? 'active' : '' }}">
                <a href="{{ route('blog.group-transportation-nj-sprinters-companies-families') }}">
                    Group Transportation NJ Sprinters
                </a>
            </li>
            <li class="{{ Request::is('blog/car-service-nj-to-jfk-edison-jersey-city-hoboken') ? 'active' : '' }}">
                <a href="{{ route('blog.car-service-nj-to-jfk-edison-jersey-city-hoboken') }}">
                    Car Service NJ to JFK
                </a>
            </li>
            <li class="{{ Request::is('blog/hire-executive-chauffeur-nj-rates-vehicles-booking') ? 'active' : '' }}">
                <a href="{{ route('blog.hire-executive-chauffeur-nj-rates-vehicles-booking') }}">
                    Hire Executive Chauffeur NJ
                </a>
            </li>
            <li class="{{ Request::is('blog/car-service-to-jfk-from-manhattan') ? 'active' : '' }}">
                <a href="{{ route('blog.car-service-to-jfk-from-manhattan') }}">
                    Car Service to JFK Manhattan
                </a>
            </li>
            <li class="{{ Request::is('blog/newark-airport-car-service-ewr') ? 'active' : '' }}">
                <a href="{{ route('blog.newark-airport-car-service-ewr') }}">
                    Newark Airport Car Service
                </a>
            </li>
            <li class="{{ Request::is('blog/black-car-service-nyc-vs-uber-taxi') ? 'active' : '' }}">
                <a href="{{ route('blog.black-car-service-nyc-vs-uber-taxi') }}">
                    Black Car vs Uber Taxi
                </a>
            </li>
            <li class="{{ Request::is('blog/new-york-car-service-jfk-lga-ewr-tri-state') ? 'active' : '' }}">
                <a href="{{ route('blog.new-york-car-service-jfk-lga-ewr-tri-state') }}">
                    JFK vs LGA vs EWR Guide
                </a>
            </li>
            <li class="{{ Request::is('blog/chauffeur-service-nyc-nj-to-pennsylvania-virginia-washington-dc') ? 'active' : '' }}">
                <a href="{{ route('blog.chauffeur-service-nyc-nj-to-pennsylvania-virginia-washington-dc') }}">
                    NYC NJ to PA Virginia DC
                </a>
            </li>
        </ul>
    </div>

    <!-- Contact Widget -->
    <div class="ve-sidebar-widget ve-contact-widget text-center"
        style="background-image: url('{{ asset('assets/img/banner/cta-bg.webp') }}');">
        <div class="ve-contact-widget-overlay"></div>
        <div class="ve-contact-widget-content">
            <i class="fa fa-phone"></i>
            <h4>Need a Ride?</h4>
            <p>Ready to experience the Alar difference? Call us today for a quick quote.</p>
            <a href="tel:{{ config('contact.phone_tel') }}"
                class="ve-btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                Call Now
            </a>
        </div>
    </div>

    <!-- Booking Widget -->
    <div class="ve-sidebar-widget ve-book-widget">
        <h4 class="ve-widget-title">Book With Us</h4>
        <p>Save time by booking online, requesting a free quote, or calling our desk.</p>
        @include('components.cta-buttons', ['variant' => 'sidebar-light'])
    </div>
</aside>

<style>
/* Sidebar Search Box Styling to match theme */
.ve-search-box {
    display: flex;
    border: 1px solid var(--ve-border, #e2e8f0);
    border-radius: 8px;
    overflow: hidden;
}
.ve-search-box input {
    flex: 1;
    border: none;
    padding: 12px 14px;
    font-size: 14px;
    outline: none;
    font-family: "DM Sans", sans-serif;
}
.ve-search-box button {
    background: var(--ve-gold, #ad8b24);
    border: none;
    padding: 0 18px;
    cursor: pointer;
    color: #fff;
    font-size: 14px;
    transition: all 0.3s ease;
}
.ve-search-box button:hover {
    background: var(--ve-dark, #0d1b2a);
}

/* Ensure blog list items are clean without icons */
.ve-sidebar .ve-service-list li a {
    padding-left: 20px; /* Consistent padding without icons */
}
/* Fix for the active state text color shown in user's screenshot */
.ve-sidebar .ve-service-list li.active a {
    color: #fff !important;
}
</style>
