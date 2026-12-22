<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap-main-pages.xml', [SitemapController::class, 'mainPages'])->name('sitemap.main-pages');
Route::get('/sitemap-services.xml', [SitemapController::class, 'services'])->name('sitemap.services');
Route::get('/sitemap-service-areas.xml', [SitemapController::class, 'serviceAreas'])->name('sitemap.service-areas');
Route::get('/sitemap-airports.xml', [SitemapController::class, 'airports'])->name('sitemap.airports');
Route::get('/sitemap-blogs.xml', [SitemapController::class, 'blogs'])->name('sitemap.blogs');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about-us', function () {
    return view('about-us');
})->name('about-us');

Route::get('/our-services', function () {
    return view('our-services');
})->name('our-services');

Route::get('/our-fleet', function () {
    return view('our-fleet');
})->name('our-fleet');

Route::get('/contact-us', function () {
    return view('contact-us');
})->name('contact-us');

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy-policy');

Route::get('/blog', function () {
    return view('blog');
})->name('blog');

Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');

Route::get('/free-quote', [QuoteController::class, 'create'])->name('free-quote');
Route::post('/free-quote', [QuoteController::class, 'store'])->name('quote.store');

Route::get('/book-online', function () {
    return view('book-online');
})->name('book-online');

// Services
Route::get('/services/airport-transportation', function () {
    return view('services.airport-transportation');
})->name('services.airport-transportation');

Route::get('/services/corporate-transportation', function () {
    return view('services.corporate-transportation');
})->name('services.corporate-transportation');

Route::get('/services/wedding-limo', function () {
    return view('services.wedding-limo');
})->name('services.wedding-limo');

Route::get('/services/prom-limo', function () {
    return view('services.prom-limo');
})->name('services.prom-limo');

Route::get('/services/sporting-events', function () {
    return view('services.sporting-events');
})->name('services.sporting-events');

Route::get('/services/group-transportation', function () {
    return view('services.group-transportation');
})->name('services.group-transportation');

Route::get('/services/concert-festival', function () {
    return view('services.concert-festival');
})->name('services.concert-festival');

Route::get('/services/party-bus', function () {
    return view('services.party-bus');
})->name('services.party-bus');

Route::get('/services/cruise-port-transfers', function () {
    return view('services.cruise-port-transfers');
})->name('services.cruise-port-transfers');

Route::get('/services/chauffeured-service', function () {
    return view('services.chauffeur-service');
})->name('services.chauffeured-service');

Route::get('/services/hourly-limo', function () {
    return view('services.hourly-limo');
})->name('services.hourly-limo');

// Service areas (states)
Route::get('/service-areas', function () {
    return view('service-areas.index');
})->name('service-areas.index');

Route::get('/service-areas/new-jersey', function () {
    return view('service-areas.new-jersey');
})->name('service-area.new-jersey');

Route::get('/service-areas/new-york', function () {
    return view('service-areas.new-york');
})->name('service-area.new-york');

Route::get('/service-areas/connecticut', function () {
    return view('service-areas.connecticut');
})->name('service-area.connecticut');

Route::get('/service-areas/pennsylvania', function () {
    return view('service-areas.pennsylvania');
})->name('service-area.pennsylvania');

Route::get('/service-areas/massachusetts', function () {
    return view('service-areas.massachusetts');
})->name('service-area.massachusetts');

Route::get('/service-areas/california', function () {
    return view('service-areas.california');
})->name('service-area.california');

Route::get('/service-areas/nevada', function () {
    return view('service-areas.nevada');
})->name('service-area.nevada');

Route::get('/service-areas/washington', function () {
    return view('service-areas.washington');
})->name('service-area.washington');

// Legacy city URLs → state hubs
Route::redirect('/service-areas/san-francisco', '/service-areas/california', 301);
Route::redirect('/service-areas/seattle', '/service-areas/washington', 301);

// Legacy / alternate paths still seen in Search Console
Route::redirect('/party-bus-service', '/services/party-bus', 301);
Route::redirect('/party-bus-rental', '/services/party-bus', 301);
Route::redirect('/states', '/service-areas', 301);
Route::redirect('/kansas-city', '/service-areas', 301);
Route::redirect('/reserve/tool', '/book-online', 301);
Route::redirect('/services/fifa-world-cup-2026-transportation', '/services/sporting-events', 301);
Route::redirect('/blog/luxury-chauffeur-service-for-fifa-2026-in-nyc-new-jersey', '/blog', 301);

// Airports
Route::get('/airports', function () {
    return view('airports.index');
})->name('airports.index');

Route::get('/airports/jfk', function () {
    return view('airports.jfk');
})->name('airports.jfk');

Route::get('/airports/lga', function () {
    return view('airports.lga');
})->name('airports.lga');

Route::get('/airports/ewr', function () {
    return view('airports.ewr');
})->name('airports.ewr');

Route::get('/airports/hpn', function () {
    return view('airports.hpn');
})->name('airports.hpn');

Route::get('/airports/teb', function () {
    return view('airports.teb');
})->name('airports.teb');

Route::get('/airports/phl', function () {
    return view('airports.phl');
})->name('airports.phl');

Route::get('/airports/bdl', function () {
    return view('airports.bdl');
})->name('airports.bdl');

Route::get('/airports/bos', function () {
    return view('airports.bos');
})->name('airports.bos');

Route::get('/airports/lax', function () {
    return view('airports.lax');
})->name('airports.lax');

Route::get('/airports/las', function () {
    return view('airports.las');
})->name('airports.las');

Route::get('/airports/sea', function () {
    return view('airports.sea');
})->name('airports.sea');

// Blogs
Route::get('/blog/new-york-car-service-jfk-lga-ewr-tri-state', function () {
    return view('blogs.new-york-car-service-jfk-lga-ewr-tri-state');
})->name('blog.new-york-car-service-jfk-lga-ewr-tri-state');

Route::get('/blog/chauffeur-service-nyc-nj-to-pennsylvania-virginia-washington-dc', function () {
    return view('blogs.chauffeur-service-nyc-nj-to-pennsylvania-virginia-washington-dc');
})->name('blog.chauffeur-service-nyc-nj-to-pennsylvania-virginia-washington-dc');

Route::get('/blog/car-service-to-jfk-from-manhattan', function () {
    return view('blogs.car-service-to-jfk-from-manhattan');
})->name('blog.car-service-to-jfk-from-manhattan');

Route::get('/blog/newark-airport-car-service-ewr', function () {
    return view('blogs.newark-airport-car-service-ewr');
})->name('blog.newark-airport-car-service-ewr');

Route::get('/blog/black-car-service-nyc-vs-uber-taxi', function () {
    return view('blogs.black-car-service-nyc-vs-uber-taxi');
})->name('blog.black-car-service-nyc-vs-uber-taxi');

Route::get('/blog/group-transportation-nj-sprinters-companies-families', function () {
    return view('blogs.group-transportation-nj-sprinters-companies-families');
})->name('blog.group-transportation-nj-sprinters-companies-families');

Route::get('/blog/car-service-nj-to-jfk-edison-jersey-city-hoboken', function () {
    return view('blogs.car-service-nj-to-jfk-edison-jersey-city-hoboken');
})->name('blog.car-service-nj-to-jfk-edison-jersey-city-hoboken');

Route::get('/blog/hire-executive-chauffeur-nj-rates-vehicles-booking', function () {
    return view('blogs.hire-executive-chauffeur-nj-rates-vehicles-booking');
})->name('blog.hire-executive-chauffeur-nj-rates-vehicles-booking');

Route::get('/blog/jersey-city-to-ewr-car-service-timing', function () {
    return view('blogs.jersey-city-to-ewr-car-service-timing');
})->name('blog.jersey-city-to-ewr-car-service-timing');

Route::get('/blog/edison-to-jfk-car-service-leave-time', function () {
    return view('blogs.edison-to-jfk-car-service-leave-time');
})->name('blog.edison-to-jfk-car-service-leave-time');

Route::get('/blog/corporate-transportation-newark-nj-roadshows', function () {
    return view('blogs.corporate-transportation-newark-nj-roadshows');
})->name('blog.corporate-transportation-newark-nj-roadshows');

// Legacy WordPress / old slug 301s (Day 4 SEO) → current primary URLs only.
$legacyRedirects = [
    '/newark-airport' => '/airports/ewr',
    '/jfk-airport' => '/airports/jfk',
    '/jfk-airport-limo-service' => '/airports/jfk',
    '/laguardia-airport' => '/airports/lga',
    '/laguardia-airport-transportation' => '/airports/lga',
    '/los-angeles-international-airport' => '/airports/lax',
    '/seattle-tacoma-international-airport' => '/airports/sea',
    '/group-transportation' => '/services/group-transportation',
    // party-bus-service / party-bus-rental already redirected above
    '/wedding-limo-and-car-service' => '/services/wedding-limo',
    '/prom-limo-rental' => '/services/prom-limo',
    '/sporting-events' => '/services/sporting-events',
    '/sporting-event-transportation' => '/services/sporting-events',
    '/hourly-service' => '/services/hourly-limo',
    '/luxury-new-jersey-limo-service' => '/services/chauffeured-service',
    '/book-now' => '/book-online',
    '/our-fleets' => '/our-fleet',
    '/newyork' => '/service-areas/new-york',
    '/san-francisco' => '/service-areas/california',
    '/san-francisco-airport' => '/service-areas/california',
    '/san-francisco-international-airport' => '/service-areas/california',
    '/luxury-limo-service-in-san-francisco' => '/service-areas/california',
    '/seattle' => '/service-areas/washington',
    '/state-limousine-in-las-vegas-nevada' => '/service-areas/nevada',
    '/information/privacy_policy.html' => '/privacy-policy',
    '/faqs' => '/contact-us',
    '/frequently-asked-questions' => '/contact-us',
    '/airport-transfer' => '/services/airport-transportation',
];

foreach ($legacyRedirects as $from => $to) {
    Route::permanentRedirect($from, $to);
    Route::permanentRedirect(rtrim($from, '/').'/', $to);
}

Route::fallback(function () {
    $path = '/'.ltrim(request()->path(), '/');

    // Bot / legacy CMS probes - never real Alar pages. 410 helps Google drop them faster than 404.
    $spam = [
        '#^/shop(/|$)#i',
        '#^/wp-(admin|content|includes|json|login|v2)(/|$|\\.php$)#i',
        '#^/wordpress(/|$)#i',
        '#^/wp(/|$)#i',
        '#\\.aspx$#i',
        '#\\.jsp$#i',
        '#^/cgi-bin(/|$)#i',
        '#^/xmlrpc\\.php$#i',
        '#^/contents(/|$)#i',
        '#^/toyu(/|$)#i',
        '#^/reserve(/|$)#i',
        '#^/item(/|$)#i',
    ];

    foreach ($spam as $pattern) {
        if (preg_match($pattern, $path)) {
            return response('Gone', 410);
        }
    }

    return response()->view('errors.404', [], 404);
});
