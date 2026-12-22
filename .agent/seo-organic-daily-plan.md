# ALAR Organic Traffic — Day-by-Day SEO Execution Plan

**Brand:** ALAR Chauffeur Service  
**Domain:** https://alarchauffeurservice.com  
**Goal:** Grow Google organic clicks and GA Organic Search sessions by fixing crawl waste, strengthening money pages, and pushing Tri-State clusters toward page 2 (then LAX).  
**Baseline (Day 1 locked 2026-11-25 — use 28d for scorecards):**

| Metric | Value | Source |
|--------|-------|--------|
| Organic Search sessions (28d) | 23 (5.04% of 456) | GA4 Traffic acquisition |
| Web clicks (28d) | 11 | GSC Performance |
| Impressions (28d) | 12.5K | GSC |
| Avg CTR (28d) | 0.1% | GSC |
| Avg position (28d) | 69.9 | GSC |
| Indexed pages | 42 | GSC Pages |
| Not indexed | 8.92K | GSC Pages |
| Biggest waste URL | `/airports/lax` — 5,761 impressions (28d), 0 clicks, pos 82.3 | GSC |
| Primary market URL | `/airports/ewr` — 455 impressions (28d), 1 click, pos 68.3 | GSC |

**Related files (always follow):**
- `/.agent/seo.md` — on-page rules
- `/.agent/gsc-cluster-tracking.md` — one primary URL per cluster
- `/.agent/blog-keywords.md` — approved keywords
- `/.agent/competitors.md` — what to adapt (not copy)
- `config/seo.php` — titles/descriptions when PageSeo is used

---

## How to use this file every day

1. Open today’s **Day N** section.
2. Complete every checkbox in order.
3. Fill the **Daily log** row at the bottom of that day.
4. If a day spills over, finish it before starting the next day (do not skip Day 1–5).
5. Tell Cursor: `Perform Day N from /.agent/seo-organic-daily-plan.md` and paste any GSC/GA notes.

### Daily time budget
- **Light days:** 30–45 min (GSC checks, meta, indexing)
- **Content days:** 60–120 min (page rewrites)
- **Off-page days:** 45–90 min (citations / outreach)

### Tools you need open
- Google Search Console → `sc-domain:alarchauffeurservice.com`
- Google Analytics 4 → Alar Chauffeur Service property
- Azad SEO → Ahrefs and/or Semrush (when the day says so)
- This repo in Cursor

### Success definition (do not use site-wide avg position alone)
Judge progress by **cluster primary URLs** in GSC (last 28 days vs previous 28):
1. EWR / Newark core queries moving toward ≤20
2. JFK / NJ↔JFK toward ≤25 then ≤20
3. NJ chauffeur / airport / group clusters gaining clicks
4. LAX moving 80s → 40s (Phase 3 — after Tri-State foundations)
5. GA Organic Search sessions rising week over week

### Hard rules
- Brand: **ALAR Chauffeur Service**
- Positioning: reserved chauffeur, confirmed rate — **not** Uber/Lyft/taxi
- Do **not** invent published `$` rate tables unless marketing supplies real rates
- Do **not** target competitor brand names as keywords
- One `<h1>` per page; titles ~50–60 chars; meta descriptions ~140–160 chars
- One primary URL per money query (see cluster map)
- Do **not** use Indexifications / spam blast indexing as a substitute for real content

---

## Primary URL map (do not break)

| Cluster | Primary URL | Support only |
|---------|-------------|----------------|
| Group transportation NJ | `/services/group-transportation` | `/service-areas/new-jersey` |
| Chauffeur / executive NJ | `/services/chauffeured-service` | NJ service area |
| Airport chauffeur NJ | `/services/airport-transportation` | EWR / JFK / LGA |
| Newark / EWR | `/airports/ewr` | `/blog/newark-airport-car-service-ewr` |
| JFK / NJ↔JFK | `/airports/jfk` | JFK blogs + NJ |
| LGA | `/airports/lga` | Airport transportation |
| Corporate NJ | `/services/corporate-transportation` | EWR + NJ |
| Cruise port | `/services/cruise-port-transfers` | — |
| LAX | `/airports/lax` | `/service-areas/california` |
| SF / Bay Area | `/service-areas/california` | (no SFO page unless marketing commits) |

---

# PHASE 0 — Baseline & crawl hygiene (Days 1–5)

> Goal: Stop wasting Google crawl budget. Without this, content work underperforms.

---

## Day 1 — Baseline snapshot + GSC inventory

**Objective:** Lock today’s numbers so every later day is measurable.

### Do
- [x] GSC → Performance → **28 days** → screenshot / note: clicks, impressions, CTR, avg position
- [x] GSC → Performance → Queries → export or copy top 25 queries (clicks + impressions + position)
- [x] GSC → Performance → Pages → copy top 15 pages
- [x] GSC → Pages (Indexing) → copy “Why pages aren’t indexed” table counts
- [x] GA4 → Traffic acquisition → Last 28 days → note sessions by channel (Direct / Organic Search / Organic Social)
- [x] Paste numbers into **Baseline log** below
- [x] Confirm sitemap opens: `https://alarchauffeurservice.com/sitemap.xml` and child sitemaps

### Baseline log (fill once)
| Field | Value | Date |
|-------|-------|------|
| GSC clicks (28d) | 11 | 2026-11-25 |
| GSC impressions (28d) | 12.5K | 2026-11-25 |
| GSC CTR | 0.1% | 2026-11-25 |
| GSC avg position | 69.9 | 2026-11-25 |
| Indexed / Not indexed | 42 / 8.92K | 2026-11-25 |
| GA Organic Search sessions (28d) | 23 (5.04%) | 2026-11-25 |
| GA total sessions (28d) | 456 | 2026-11-25 |

**GSC window:** Oct 26 – Nov 22, 2026 (Last 28 days in Search Console)  
**GA4 window:** Oct 28 – Nov 24, 2026 (Last 28 days)

### Known baseline problems (from Nov 2026 audit — verify still true)
**Verified still true on 2026-11-25:**
- Not found (404): **6,763** (confirmed)
- Blocked by robots.txt: **1,872** (confirmed)
- 403 forbidden: **199** (confirmed)
- Crawled – currently not indexed: **34** (confirmed)
- Only **42** indexed (confirmed)
- Also: Page with redirect 18; Alternate canonical 13; Duplicate w/o canonical 10; Server error (5xx) 7; Excluded by noindex 7

### Day 1 inventory — Top 25 queries (GSC, 28d)

| # | Query | Clicks | Impressions | CTR | Position |
|---|-------|--------|-------------|-----|----------|
| 1 | car service ewr | 1 | 11 | 9.1% | 73.9 |
| 2 | seattle airport car service | 1 | 4 | 25% | 26.3 |
| 3 | car to las terminal 1 | 1 | 3 | 33.3% | 6.3 |
| 4 | chauffeur services in new jersey | 1 | 1 | 100% | 1.0 |
| 5 | alar | 0 | 703 | 0% | 3.8 |
| 6 | car service to lax | 0 | 306 | 0% | 94.8 |
| 7 | lax car service | 0 | 275 | 0% | 88.9 |
| 8 | chauffeur service | 0 | 233 | 0% | 53.8 |
| 9 | car service to lax airport | 0 | 126 | 0% | 81.3 |
| 10 | lax airport car service | 0 | 126 | 0% | 84.7 |
| 11 | car services from lax | 0 | 114 | 0% | 84.9 |
| 12 | car service lax | 0 | 103 | 0% | 85.3 |
| 13 | flat rent car service lax | 0 | 97 | 0% | 65.3 |
| 14 | airport chauffeur service | 0 | 93 | 0% | 48.1 |
| 15 | lax airport pickup service | 0 | 89 | 0% | 83.7 |
| 16 | car service to airport lax | 0 | 87 | 0% | 82.7 |
| 17 | car service in lax | 0 | 82 | 0% | 87.8 |
| 18 | los angeles airport car service | 0 | 81 | 0% | 85.1 |
| 19 | flat rate lax car service | 0 | 80 | 0% | 64.1 |
| 20 | lax private car service | 0 | 79 | 0% | 85.2 |
| 21 | los angeles car service from lax | 0 | 77 | 0% | 82.1 |
| 22 | cheap lax car service | 0 | 77 | 0% | 87.8 |
| 23 | car services to lax | 0 | 74 | 0% | 79.6 |
| 24 | lax car services | 0 | 73 | 0% | 87.1 |
| 25 | los angeles car service lax | 0 | 72 | 0% | 80.7 |

### Day 1 inventory — Top 15 pages (GSC, 28d)

| # | Page | Clicks | Impressions | CTR | Position |
|---|------|--------|-------------|-----|----------|
| 1 | `/` | 5 | 829 | 0.6% | 5.9 |
| 2 | `/airports/ewr` | 1 | 455 | 0.2% | 68.3 |
| 3 | `/service-areas/nevada` | 1 | 165 | 0.6% | 72.2 |
| 4 | `/service-areas/pennsylvania` | 1 | 44 | 2.3% | 65.7 |
| 5 | `/about-us` | 1 | 24 | 4.2% | 12.9 |
| 6 | `/contact-us` | 1 | 23 | 4.3% | 26.9 |
| 7 | `/airports/sea` | 1 | 11 | 9.1% | 33.0 |
| 8 | `/airports/lax` | 0 | 5,761 | 0% | 82.3 |
| 9 | `/airports/hpn` | 0 | 967 | 0% | 78.9 |
| 10 | `/blog/newark-airport-car-service-ewr` | 0 | 635 | 0% | 59.6 |
| 11 | `/airports/jfk` | 0 | 490 | 0% | 76.8 |
| 12 | `/service-areas/california` | 0 | 487 | 0% | 53.4 |
| 13 | `/airports/lga` | 0 | 389 | 0% | 73.0 |
| 14 | `/airports/phl` | 0 | 309 | 0% | 67.9 |
| 15 | `/service-areas/new-york` | 0 | 295 | 0% | 65.8 |

### Day 1 inventory — GA4 channels (28d sessions)

| Channel | Sessions | Share |
|---------|----------|-------|
| Direct | 348 | 76.32% |
| Organic Social | 72 | 15.79% |
| Organic Search | 23 | 5.04% |
| Cross-network | 7 | 1.54% |
| Unassigned | 2 | 0.44% |
| AI Assistant | 1 | 0.22% |
| Paid Search | 1 | 0.22% |
| Referral | 1 | 0.22% |
| **Total** | **456** | **100%** |

### Day 1 inventory — Sitemap live check

| URL | Status | Notes |
|-----|--------|-------|
| `/sitemap.xml` | 200 | Valid sitemap index XML |
| `/sitemap-main-pages.xml` | 200 | Valid urlset |
| `/sitemap-services.xml` | 200 | Valid urlset |
| `/sitemap-service-areas.xml` | 200 | Valid urlset |
| `/sitemap-airports.xml` | 200 | Valid urlset |
| `/sitemap-blogs.xml` | 200 | Valid urlset |

### Done when
- Baseline log row is complete and saved in this file (or a dated note under Day 1 log).

### Day 1 log
| Done? | Blockers | Notes |
|-------|----------|-------|
| Yes | None | Baseline locked 2026-11-25. Organic Search only 5% of sessions; LAX page dominates impressions (5.8K) at pos 82 with 0 clicks. Crawl waste unchanged (6.7K 404s + 1.8K robots). Ready for Day 2 robots.txt. |

---

## Day 2 — Robots.txt cleanup (Laravel-ready)

**Objective:** Replace WordPress leftover robots rules with a clean allowlist/denylist for this Laravel site.

**File:** `public/robots.txt`

### Current problem
Old file mixed useful spam Disallows with harmful blanket rules (`/*.php$`, `/*?*`). Google reports ~1.8K URLs blocked by robots.txt; ~6.7K separate 404s are a different GSC bucket.

### Do
- [x] List every public path that must stay crawlable: `/`, `/services/*`, `/airports/*`, `/service-areas/*`, `/blog/*`, `/book-online`, `/contact-us`, `/about-us`, sitemap URLs
- [x] Rewrite `public/robots.txt` to:
  - `Allow: /` for public content
  - **Keep** defensive spam Disallows: `/wp-*`, `/wordpress/`, `/shop/`, `/cgi-bin/`, `/xmlrpc.php`, `.aspx`, `.jsp`, `/tag/`, `/category/`, `/author/`, `/search/`
  - **Remove** blanket `Disallow: /*?*` (query-string block)
  - **Remove** blanket `Disallow: /*.php$` (Laravel-hostile)
  - Keep `Sitemap: https://alarchauffeurservice.com/sitemap.xml`
- [x] Deploy / sync to live hosting (git push → cPanel)
- [x] Live-check: `https://alarchauffeurservice.com/robots.txt` — matches repo (re-verified 2026-12-02)
- [x] GSC → Removals is **not** required for robots changes; just confirm file is live

### Acceptance
- [x] Live robots.txt matches the new file (spam Disallows kept; no `/*.php$` / `/*?*`)
- [x] No accidental Disallow of `/services`, `/airports`, `/blog`, `/service-areas`

### Day 2 log
| Done? | Live robots URL checked? | Notes |
|-------|--------------------------|-------|
| Yes | Yes (2026-12-02) | Complete. Spam Disallows kept; `/*.php$` + `/*?*` removed. Live matches local/repo. |

---

## Day 3 — 404 pattern diagnosis (sample 50 URLs)

**Objective:** Understand what the 6.7K “Not found” URLs are so we can redirect or ignore correctly.

### Do
- [x] GSC → Pages → **Not found (404)** → Open examples → export or copy ~50 sample URLs
- [x] Group samples into buckets:
  1. Old WordPress (`/wp-content`, `/wp-admin`, post IDs, dates)
  2. Old service/city slugs that should 301 to a live page
  3. Spam / hack / gibberish paths (ignore; noindex not needed if already 404)
  4. Typos of real ALAR URLs
  5. Parameter or feed URLs
- [x] Create a short table in notes (below)
- [x] Identify top **10** valuable redirects (old money URLs → current primary URLs)

### Fresh GSC counts (2026-12-02 / last update 11/27/26)
| Metric | Day 1 baseline | Now |
|--------|----------------|-----|
| Not indexed | 8.92K | **5.83K** |
| Indexed | 42 | **48** |
| Not found (404) | 6,763 | **3,683** |
| Blocked by robots.txt | 1,872 | 1,872 |
| 403 | 199 | 198 |

### Sample URLs reviewed (~50 from GSC 404 examples table)

**A. Old money / city / airport slugs (redirect candidates)**
- `/san-francisco-international-airport`
- `/luxury-new-jersey-limo-service`
- `/faqs`
- `/group-transportation`
- `/seattle-tacoma-international-airport`
- `/laguardia-airport-transportation`
- `/luxury-limo-service-in-san-francisco`
- `/kansas-city`
- `/party-bus-service`
- `/party-bus-rental`
- `/wedding-limo-and-car-service`
- `/newark-airport`
- `/jfk-airport-limo-service`
- `/san-francisco`
- `/laguardia-airport`
- `/jfk-airport`
- `/seattle`
- `/los-angeles-international-airport`
- `/our-fleets`
- `/sporting-events`
- `/newyork`
- `/san-francisco-airport`
- `/prom-limo-rental`
- `/book-now`
- `/hourly-service`
- `/state-limousine-in-las-vegas-nevada`
- `/information/privacy_policy.html`
- `/airport-transfer`
- `/sporting-event-transportation`

**B. Removed / retired content (leave 404 or soft-ignore — do not 301 to homepage)**
- `/blog/luxury-chauffeur-service-for-fifa-2026-in-nyc-new-jersey`
- `/services/fifa-world-cup-2026-transportation`
- `/kansas-city` / `/airport-transfers-kci` (out of market)

**C. Spam / foreign casino / shop probes (ignore — prefer 410 via fallback; no homepage 301)**
- `/shop/*`, `/shop/*.aspx`, `/toyu/*`, `/contents/*`
- `/wp-content/*`, `/wp/v2/users/me`
- Casino/spam slugs (`pin-up`, `mostbet`, foreign casino posts, `/item/*`)
- `/cdn-cgi/zaraz/t`, `/hg`, `/jukyuban`, `/reserve/tool`

### Pattern → action table

| Pattern | Count estimate (of ~3.7K 404s) | Action |
|---------|--------------------------------|--------|
| `/wp-*`, `/shop/*`, `/toyu/*`, `.aspx`/`.jsp` spam | Large share | Keep robots Disallow + fallback **410**; no 301 |
| Foreign casino / hack spam posts | Large share | Ignore; keep 404/410; never 301 → homepage |
| Old airport/city/service slugs | Dozens of high-value | **301 → current primary URLs** (Day 4) |
| Near-miss fleet/book/FAQ/privacy | Handful | 301 → `/our-fleet`, `/book-online`, `/contact-us` or `/privacy-policy` |
| Retired FIFA / KC pages | Few | Leave 404 (intentional removal) |

### Top 10+ redirects for Day 4 (old → live primary)

| # | Old 404 URL | 301 target |
|---|-------------|------------|
| 1 | `/newark-airport` | `/airports/ewr` |
| 2 | `/jfk-airport` | `/airports/jfk` |
| 3 | `/jfk-airport-limo-service` | `/airports/jfk` |
| 4 | `/laguardia-airport` | `/airports/lga` |
| 5 | `/laguardia-airport-transportation` | `/airports/lga` |
| 6 | `/los-angeles-international-airport` | `/airports/lax` |
| 7 | `/seattle-tacoma-international-airport` | `/airports/sea` |
| 8 | `/group-transportation` | `/services/group-transportation` |
| 9 | `/party-bus-service` + `/party-bus-rental` | `/services/party-bus` |
| 10 | `/wedding-limo-and-car-service` | `/services/wedding-limo` |
| 11 | `/prom-limo-rental` | `/services/prom-limo` |
| 12 | `/sporting-events` + `/sporting-event-transportation` | `/services/sporting-events` |
| 13 | `/hourly-service` | `/services/hourly-limo` |
| 14 | `/luxury-new-jersey-limo-service` | `/services/chauffeured-service` |
| 15 | `/book-now` | `/book-online` |
| 16 | `/our-fleets` | `/our-fleet` |
| 17 | `/newyork` | `/service-areas/new-york` |
| 18 | `/san-francisco` + `/san-francisco-airport` + `/san-francisco-international-airport` + `/luxury-limo-service-in-san-francisco` | `/service-areas/california` (SF support; no SFO airport page) |
| 19 | `/seattle` | `/service-areas/washington` |
| 20 | `/state-limousine-in-las-vegas-nevada` | `/service-areas/nevada` |
| 21 | `/information/privacy_policy.html` | `/privacy-policy` |
| 22 | `/faqs` + `/frequently-asked-questions` | `/contact-us` |

### Do not
- Mass-create hundreds of thin pages just to “fix” 404 counts
- 301 spam URLs to homepage (homepage soft-404 risk / dilution)

### Day 3 log
| Done? | Top 10 redirects listed? | Notes |
|-------|--------------------------|-------|
| Yes | Yes (22 mapped for Day 4) | 404s already down 6.7K → 3.7K. Biggest win for Day 4 = old airport/service slug 301s. Spam/shop stay ignore+410. |

---

## Day 4 — Implement redirects + fix 403s

**Objective:** Recover link equity and stop soft confusion on near-miss URLs.

### Do
- [x] Implement the Day 3 top 10–20 redirects in Laravel (`routes/web.php` redirects, or server rewrite rules — match existing project pattern)
- [x] GSC → Pages → **Blocked due to access forbidden (403)** → open examples
- [x] For each 403 pattern: either allow public GETs that should be public, or return clean 404, or noindex+login wall for true private areas
- [x] Fix any accidental 403 on CSS/JS/assets if present (N/A — not asset 403s)
- [x] Deploy (git push → cPanel)
- [x] Spot-check 5 redirected URLs in browser (expect 301 → correct final URL)
- [x] Spot-check 3 former 403 URLs

### Acceptance
- [x] Redirect targets are **primary cluster URLs**, not random blogs
- [x] No redirect chains (A→B→C); one hop preferred

### 403 findings (2026-12-02)
- GSC 403 examples (~198): almost all `/?item/#####` spam query URLs
- Root cause: `AppServiceProvider` aborted 404 for any query containing `item` **during boot** → exception view called `route('home')` before routes ready → **500** (reported historically as 403)
- Fix: removed boot abort; `SetSeoHeaders` now returns **410 Gone** + `noindex` for `item` query spam; robots.txt Disallow `/*?item`

### Local spot-checks (artisan serve)
| URL | Result |
|-----|--------|
| `/newark-airport` | 301 → `/airports/ewr` |
| `/jfk-airport-limo-service` | 301 → `/airports/jfk` |
| `/laguardia-airport-transportation` | 301 → `/airports/lga` |
| `/los-angeles-international-airport` | 301 → `/airports/lax` |
| `/group-transportation` | 301 → `/services/group-transportation` |
| `/book-now` | 301 → `/book-online` |
| `/faqs` | 301 → `/contact-us` |
| `/?item/30232874` | 410 |
| `/?item=510591824` | 410 |

### Day 4 log
| Done? | Redirects shipped | 403 fixes | Notes |
|-------|-------------------|-----------|-------|
| Yes | ~25 legacy 301s in `routes/web.php` | `?item` spam → 410 + robots Disallow | Local spot-checks pass. Pushed `696e827`. Live still 404/500 on 2026-12-02 check — cPanel sync lag; re-verify live after deploy catches up. |

---

## Day 5 — Sitemap + indexation hygiene

**Objective:** Ensure Google is offered only real, canonical, indexable URLs.

### Do
- [x] Open `app/Http/Controllers/SitemapController.php` (and any related config)
- [x] Confirm every **primary URL** from the cluster map is in the correct sitemap
- [x] Remove from sitemaps: thank-you pages, thin duplicates, noindex pages, non-canonical alternates
- [x] Confirm chauffeur URL matches live route (`services.chauffeured-service` / correct slug)
- [x] Live-fetch each sitemap listed in GSC:
  - `sitemap.xml`
  - `sitemap-main-pages.xml`
  - `sitemap-services.xml`
  - `sitemap-airports.xml`
  - `sitemap-service-areas.xml`
  - `sitemap-blogs.xml`
- [x] GSC → Sitemaps → resubmit / ensure “Success” status
- [x] GSC URL Inspection on these primaries → **Request indexing** if “URL is not on Google” or stale:
  - `/` — on Google; indexing requested
  - `/airports/ewr` — on Google; indexing requested
  - `/airports/jfk` — on Google; indexing requested
  - `/airports/lga` — on Google; indexing requested
  - `/airports/lax` — on Google; indexing requested
  - `/service-areas/new-jersey` — on Google; indexing requested
  - `/services/airport-transportation` — on Google; indexing requested
  - `/services/chauffeured-service` — on Google; indexing requested
  - `/services/group-transportation` — on Google; indexing requested

### Day 5 log
| Done? | Primaries requested | Sitemap issues found | Notes |
|-------|---------------------|----------------------|-------|
| Yes | All 9 cluster primaries | GSC previously only blogs + airports; **submitted `sitemap.xml` index** → Success, **49** pages | All primaries already indexed; re-requested after crawl hygiene; chauffeur slug OK; priority bumps group/cruise/LAX in `SitemapController` (push to deploy) |

---

# PHASE 1 — Tri-State money pages (Days 6–14)

> Goal: Improve the pages that can actually win local commercial intent (EWR, JFK, NJ, airport service, chauffeur, group).

**Content pattern for every money page (checklist reuse):**
- [ ] One clear H1 matching intent
- [ ] Opening paragraph: who / where / what (Edison NJ desk + reserved chauffeur)
- [ ] **Included in your confirmed rate** block: flight tracking (airports), complimentary wait policy as already stated on site, meet & greet when arranged, luggage help; honest note on tolls/gratuity in quote
- [ ] Corridor block (e.g. Edison / Central NJ → EWR)
- [ ] Fleet / who it’s for (exec, family, group) without stuffing
- [ ] FAQ (3–6 real questions) + FAQ schema if pattern exists
- [ ] CTAs: Book Online + Free Quote
- [ ] Internal links to sibling primaries with descriptive anchors
- [ ] Sync `config/seo.php` or Blade `@section('meta_title')` / `meta_description`

---

## Day 6 — Audit all Tri-State primaries (read-only)

**Objective:** Know exact gaps before rewriting.

### Pages to open live + in code
- [x] `/airports/ewr` → `resources/views/airports/ewr.blade.php`
- [x] `/airports/jfk` → `resources/views/airports/jfk.blade.php`
- [x] `/airports/lga` → `resources/views/airports/lga.blade.php`
- [x] `/service-areas/new-jersey` → matching Blade
- [x] `/services/airport-transportation`
- [x] `/services/chauffeured-service`
- [x] `/services/group-transportation`
- [x] `/services/corporate-transportation`
- [x] `/blog/newark-airport-car-service-ewr` (support only)

### Score each page (Y/N)
| Page | Unique H1 | Inclusions | Corridor | FAQ | Strong CTA | Meta OK | Links to primary siblings |
|------|-----------|------------|----------|-----|------------|---------|---------------------------|
| EWR | Y | Y | Y | Y | Y | Y | Partial (hub + corp/chauffeur; **no JFK/LGA sibling links**) |
| JFK | Y | Y | Y | Y | Y | Y | Y |
| LGA | Y | **N** (no “Included in your confirmed rate” block) | Y | Y | Y | Y | Y |
| NJ | Y | Partial (wait/meet-greet in corridor list, not a dedicated inclusions H2) | Y | Y (+ FAQ schema) | Y | Y | Y |
| Airport svc | Y | Y | Y | Y | Y | Y | Y |
| Chauffeur | Y | **N** (no dedicated inclusions block) | Partial | Y | Y | Y | Y |
| Group | Y | **N** (luggage help mentioned; no dedicated inclusions block) | Partial | Y | Y | Y | Y |

**Corporate (extra):** H1/CTA/meta OK; flight-tracking bullets present; **no FAQ accordion**; sibling links to EWR/airport/chauffeur/NJ OK.

**Newark blog (support):** H1 overlaps EWR money intent; **does** link to `/airports/ewr` as primary — keep as support only; soften further on Day 7 if needed.

### GSC primaries (28d, pulled 2026-12-02 — window ~Nov 3–30)

| Page | Clicks | Impr | CTR | Pos |
|------|--------|------|-----|-----|
| `/` | 5 | 789 | 0.6% | 6.7 |
| `/airports/ewr` | 1 | 687 | 0.1% | 69.9 |
| `/blog/newark-airport-car-service-ewr` | 0 | 638 | 0% | **59.6** |
| `/airports/jfk` | 0 | 618 | 0% | 76.4 |
| `/airports/lga` | 0 | 564 | 0% | 73.5 |
| `/service-areas/new-jersey` | 0 | 303 | 0% | 72.3 |
| `/services/chauffeured-service` | 0 | 88 | 0% | 69.1 |
| `/services/corporate-transportation` | 0 | 83 | 0% | 60.4 |
| `/services/airport-transportation` | 0 | 68 | 0% | 63.7 |
| `/services/group-transportation` | 0 | 33 | 0% | 57.4 |
| `/blog/car-service-to-jfk-from-manhattan` | 0 | 123 | 0% | 74.2 |
| `/blog/car-service-nj-to-jfk-edison-jersey-city-hoboken` | 0 | 39 | 0% | **34.9** |

Site-wide 28d context: **10 clicks / 14.9K impr / 0.1% CTR / pos 70.6**

### Also
- [x] GSC filter each primary URL → note impressions / position (28d)
- [x] Check cannibalization: do EWR queries also rank the Newark blog or homepage? Note conflicts.

### Day 6 → Days 7–11 rewrite priority (from gaps)
1. **Day 7 EWR** — already strong on-page; focus ranking + **kill blog cannibalization** (blog pos 59.6 beats primary 69.9) + add JFK/LGA sibling links  
2. **Day 8 JFK** — strong template; push pos 76 → page 2; watch NJ→JFK blog (pos 34.9) staying support-only  
3. **Day 9 LGA** — **add inclusions block** + tighten NJ corridor copy (biggest checklist miss among airports)  
4. **Day 10 NJ** — polish dedicated inclusions H2; keep as hub into airports/services  
5. **Day 11 Chauffeur + Group (+ Corporate FAQ)** — add inclusions blocks; Corporate needs FAQ section

### Day 6 log
| Done? | Worst 3 pages | Cannibalization notes |
|-------|---------------|------------------------|
| Yes | **LGA** (no inclusions), **Chauffeur** (no inclusions), **Corporate** (no FAQ) — commercially hottest: **EWR** then **JFK** (high impr, deep positions) | **EWR vs Newark blog:** blog 638 impr @59.6 vs primary 687 @69.9 — blog is winning the better average position; Day 7 must reinforce `/airports/ewr` and soften blog H1/meta. **JFK:** NJ→JFK blog @34.9 is fine as support if it keeps linking up; Manhattan JFK blog @74.2 overlaps weakly. Homepage brand/nav traffic separate (pos ~6.7). |

---

## Day 7 — Rewrite `/airports/ewr` (primary)

**Objective:** Move EWR from ~pos 68 toward page 2 with commercial clarity.

### Keywords (natural use — from bank + GSC)
Primary intent: Newark / EWR car service / airport chauffeur  
Support: Edison NJ → EWR, flight tracking, meet and greet, confirmed rate

### Do
- [x] Apply full money-page checklist to `ewr.blade.php`
- [x] Soften any copy that makes the blog compete as the main EWR result
- [x] Add internal links: → airport-transportation, NJ, JFK, LGA, Book Online
- [x] Update meta title/description (50–60 / 140–160)
- [x] Validate JSON-LD still valid if present
- [x] Deploy → URL Inspection → Request indexing
- [x] From Newark blog: add 1 clear contextual link to `/airports/ewr` with natural anchor (“Newark Airport car service”)

### Acceptance
- [x] Page answers “book reserved chauffeur to/from EWR” in first screenful
- [x] Blog is clearly support, not twin money page

### Day 7 log
| Done? | Meta title used | Notes |
|-------|-----------------|-------|
| Yes | `Newark Airport Car Service EWR \| Confirmed NJ Rate` (50) / desc 154 | Primary EWR: Edison desk hero, inclusions, corridor, JFK/LGA/airport-transportation links, FAQ + schema via config. Blog softened to “Booking Tips…” support H1/meta; multiple contextual links to `/airports/ewr` with “Newark Airport car service” anchors. Local 200s OK. Pushed `b3f41f8`. GSC indexing requested for EWR + Newark blog (both already on Google). Live host still serving prior HTML at check time—pull/deploy on production if not auto-synced. |

---

## Day 8 — Rewrite `/airports/jfk` (primary)

### Do
- [x] Money-page checklist on `jfk.blade.php`
- [x] Corridors: NJ → JFK and CT (Stamford/Greenwich/Fairfield) → JFK
- [x] Links to EWR, LGA, NJ, CT service area, airport-transportation
- [x] Meta update + deploy + Request indexing
- [x] GSC: note JFK query impressions after change (for Day 15 compare)

### Day 8 log
| Done? | Corridors added | Notes |
|-------|-----------------|-------|
| Yes | **NJ→JFK** (Edison/JC/Hoboken/Princeton + NJ service-area + timing-blog support link); **CT→JFK** (Stamford/Greenwich/Fairfield + CT service-area + BDL sibling) | Meta: `JFK Airport Car Service From NJ \| Confirmed NJ Rate` (51) / desc 158. Primary framing + EWR/LGA/airport-transportation sibling links; FAQ + Stamford/Greenwich FAQ. Softened NJ→JFK + Manhattan blogs to timing support with early “JFK airport car service” links. Local 200s OK. GSC indexing requested (on Google). **Day 15 baseline (28d, 2026-12-03):** page 0 clicks / **620 impr** / 0% CTR / **pos 76.4**. Top queries: jfk car service 99@69.0; jfk airport car service 79@89.4; car service to jfk 67@77.8. Pushed to origin; live host may lag until pull. |

---

## Day 9 — Rewrite `/airports/lga` + strengthen `/services/airport-transportation`

### Do
- [x] LGA: money-page checklist; Tri-State pickup framing; links to JFK/EWR
- [x] Airport transportation service page:
  - Cut keyword dumps if present
  - Add inclusions block
  - Corridor CTAs to EWR / JFK / LGA primaries (not thin lists only)
- [x] Ensure this page does **not** steal EWR/JFK H1 intent (it is hub; airports are primaries for airport-name queries)
- [x] Meta + deploy + Request indexing for both

### Day 9 log
| Done? | Notes |
|-------|-------|
| Yes | **LGA:** added missing inclusions H2; Edison-desk primary framing; NJ/Tri-State pickup corridor; early JFK/EWR/airport-hub links; FAQ on when to choose LGA. Meta `LaGuardia (LGA) Car Service From NJ \| Flight Tracked` (52/151)-unique vs EWR/JFK. **Airport hub:** H1 reframed as Tri-State hub (not airport-name twin); corridor CTAs expanded to EWR/JFK/LGA paragraphs; keyword-dump H2/schema cleaned; meta `Airport Transfers NJ \| Flight-Tracked JFK, LGA, EWR` (51/157). Local 200s OK. GSC indexing requested for both. |

---

## Day 10 — Rewrite `/service-areas/new-jersey`

### Do
- [x] Edison / Middlesex / Central NJ → EWR / JFK / LGA / TEB corridor block
- [x] Link strongly to airport primaries + chauffeur + group + corporate
- [x] Include local trust: Edison desk address if appropriate for NAP consistency
- [x] Meta aimed at NJ chauffeur / airport car service intent (not California)
- [x] Deploy + Request indexing

### Day 10 log
| Done? | Notes |
|-------|-------|
| Yes | Money-page rewrite: Edison-desk H1, dedicated inclusions H2, Edison/Middlesex → EWR/JFK/LGA/TEB corridor paragraphs, strong links to chauffeur/corporate/group/airport hub. NAP: **10 Fairmount Ave, Edison, NJ 08820** in body + LocalBusiness schema. Meta `New Jersey Chauffeur Service From Edison \| Airports` (51/143)-NJ airport intent, no CA. Local 200 OK. GSC indexing requested. |

---

## Day 11 — Chauffeur + group + corporate service pages

### Do
- [x] `/services/chauffeured-service` — executive / premium NJ intent; inclusions; link to airports
- [x] `/services/group-transportation` — Sprinter/group NJ; clear passenger/luggage framing; CTA
- [x] `/services/corporate-transportation` — Newark/Edison corporate + airport links
- [x] Confirm no three pages share the same H1/title pattern
- [x] Meta + deploy + Request indexing

### Day 11 log
| Done? | Notes |
|-------|-------|
| Yes | **Chauffeur:** H1 “Executive Chauffeur…”, inclusions + EWR/JFK/LGA links; meta `Book Executive Chauffeur Service NJ \| Edison NJ Desk` (52). **Group:** inclusions with passenger/luggage framing; keyword dump cut; meta `Group Transportation NJ \| Sprinters for Airport Days` (52). **Corporate:** Edison NAP + inclusions + linked EWR/JFK/LGA + new FAQ accordion; meta `Corporate Transportation NJ \| Edison & Newark Desk` (50). H1s/titles unique across three. Local 200s OK. GSC indexing requested for all three. |

---

## Day 12 — Title & meta pass (all Tri-State primaries)

**Objective:** Prepare CTR wins when positions enter 20–40.

### Do
- [x] For each primary below, rewrite title + description in Blade/`config/seo.php`:

| URL | Title must include | Avoid |
|-----|--------------------|-------|
| `/airports/ewr` | Newark / EWR + car service or chauffeur + ALAR | Generic “best limo” |
| `/airports/jfk` | JFK + NJ or Tri-State + chauffeur | Stuffing all airports |
| `/airports/lga` | LGA + chauffeur/car service | Duplicate of JFK title |
| `/service-areas/new-jersey` | New Jersey + chauffeur / black car | California terms |
| `/services/airport-transportation` | Airport + chauffeur + Tri-State/NJ | Naming only LAX |
| `/services/chauffeured-service` | Chauffeur service NJ / executive | Rideshare language |
| `/services/group-transportation` | Group transportation NJ / Sprinter | Vague “travel” |
| `/` | Brand-forward + Tri-State chauffeur | Keyword salad |

- [x] Check live `<title>` and meta description in View Source
- [x] Keep brand: ALAR Chauffeur Service

### Day 12 log
| Done? | Pages updated count | Notes |
|-------|---------------------|-------|
| Yes | 8 primaries (Blade + seo.php) | Titles 50–60 / descs 140–160; unique ALAR CTR; local view-source OK; pushed `609100b`. GSC request indexing OK: `/`, EWR, JFK, NJ, airport hub, group. GSC error (retry later): LGA, chauffeured-service. Live host still serving prior metas (manual deploy lag). |

---

## Day 13 — Internal linking map (sitewide)

**Objective:** Force Google to understand primary URLs.

### Do
- [x] Homepage: add/adjust links to EWR, JFK, NJ, chauffeur, group (descriptive anchors)
- [x] Footer / nav: confirm airport hub + services hub reachable in ≤2 clicks
- [x] California / LAX / SF pages: do **not** outrank Tri-State in global nav priority
- [x] Blog index: feature Newark EWR post with link to `/airports/ewr`
- [x] Soften competing H1/meta on support pages that share impressions with primaries (Day 6 notes)
- [x] Grep codebase for orphan money pages (linked from nowhere)

### Anchor examples (good)
- “Newark Airport car service”
- “JFK chauffeur from New Jersey”
- “Group Sprinter transportation in NJ”

### Anchor examples (bad)
- “Click here”
- “Learn more”
- Exact spammy keyword repeated 20 times

### Day 13 log
| Done? | Orphans found | Notes |
|-------|---------------|-------|
| Yes | None among Tri-State primaries (all linked from header/footer/home + 25–47 blade files each) | Home plan list + airport intro use descriptive anchors to EWR/JFK/LGA/NJ/chauffeur/group. Nav: airport hub first; EWR before JFK/LGA; West Coast label below Tri-State. Footer money-page anchors. Blog index features Newark tips card → `/airports/ewr`. Softened Newark + hire-executive blog metas in Blade/`seo.php`. |

---

## Day 14 — Phase 1 QA + GSC biweekly review #1

### Do
- [x] Mobile check all rewritten pages
- [x] One H1 each; heading order sane
- [x] Forms / Book Online still work
- [x] Follow `/.agent/gsc-cluster-tracking.md` biweekly checklist
- [x] Fill cluster log:

| Date | Cluster | Avg pos (sample) | Clicks | Notes |
|------|---------|------------------|--------|-------|
| 2026-12-10 | EWR | 69.9 | 1 | 675 impr; Newark blog still 645@59.7 (cannibal) |
| 2026-12-10 | JFK | 76.9 | 0 | 541 impr; still deep page 8-ish |
| 2026-12-10 | LGA | 73.6 | 0 | 569 impr |
| 2026-12-10 | NJ chauffeur | 69.8 / chauffeured 71.0 | 0 / 0 | NJ 277 impr; chauffeur page 131 impr |
| 2026-12-10 | Group NJ | 53.8 | 0 | 53 impr; closest to page-2 among Tri-State services |
| 2026-12-10 | Airport svc | 66.3 | 0 | 80 impr; hub not stealing airport-name clicks yet |

Sitewide GSC 28d (2026-12-10): **10 clicks / 15.6K impr / 0.1% CTR / pos 71.1**. LAX still 7,895@81.0 drag.

- [x] GA4: Organic Search sessions last 7 days vs previous 7

### Day 14 log
| Done? | Biggest win | Biggest gap |
|-------|-------------|-------------|
| Yes | QA clean: 1 H1 on all Phase-1 money pages; mobile hero/CTAs OK on EWR + Book Online; booking iframe loads (`book.mylimobiz`); Free Quote/Contact forms present. GA4 Organic Search last7d **1** session vs previous7d **0**. | Ranking still deep (EWR~70, JFK~77); Newark blog still outranks EWR primary; LAX impression waste; Group ≤20 / EWR≤20 / JFK≤25 biweekly targets not met yet. |

---

# PHASE 2 — Content depth, blogs, CT, cruise (Days 15–21)

> Goal: Support primaries with useful content; capture assisting queries; fix secondary geo without starving Tri-State.

---

## Day 15 — Blog plan from GSC + keyword bank

### Do
- [x] Open `/.agent/blog-keywords.md` + `/.agent/blog-keyword-usage.md`
- [x] Pick **3** blog topics (one cluster each), unused primaries preferred:
  1. EWR / Newark support (if gaps remain)
  2. JFK from NJ / Edison corridor
  3. Group transportation NJ **or** corporate Newark
- [x] For each: 1 primary + 3–4 secondary keywords from **same** cluster
- [x] Each blog must link to its **primary money URL** in the first third of the article
- [x] Write outline only today (H2s + FAQ + CTA)

### Day 15 log
| Blog topic | Primary URL it supports | Keywords |
|------------|-------------------------|----------|
| Jersey City to EWR timing & meet tips (support) | `/airports/ewr` | **P:** Jersey City to EWR car service · **S:** Edison to Newark Airport transfer, professional chauffeur EWR, private car service to EWR, EWR car service |
| Edison to JFK leave-time & terminals (support) | `/airports/jfk` | **P:** Edison to JFK car service · **S:** JFK chauffeur service, car service JFK to NJ, JFK meet and greet car service, airport limo service JFK |
| Corporate transportation Newark / Edison roadshows | `/services/corporate-transportation` | **P:** corporate transportation New Jersey · **S:** corporate transportation NJ, corporate car service NJ, professional executive transport NJ, business black car Tri-State |

### Selection notes (unused vs ledger)
- Avoided reused primaries: `Newark Airport car service`, `car service NJ to JFK`, `group transportation NJ`, `hire executive chauffeur NJ`
- Blog 1 stays **support** so it does not re-compete with `/airports/ewr` (Day 14 cannibal note)
- Blog 3 prefers **corporate** over another group post (group Sprinter blog already live)

### Outline A — Jersey City to EWR car service (support)
- **Planned slug:** `jersey-city-to-ewr-car-service-timing`
- **Intent:** informational + commercial assist
- **Money link (first third):** contextual anchor “Newark Airport car service” → `route('airports.ewr')`
- **Sibling links:** NJ service area, LGA/JFK for airport choice, Book Online
- **H1:** Jersey City to EWR Car Service: Leave Times, Terminals & Meet Tips
- **H2s:**
  1. Why Jersey City travelers often pick Newark Liberty
  2. Realistic leave buffers (Holland / Lincoln / Turnpike days)
  3. Terminal A, B, C meet notes for arrivals vs departures
  4. Edison desk staging for Jersey City and Hudson pickups
  5. When a private car service to EWR beats rideshare surge
  6. How to book a professional chauffeur EWR transfer
  7. FAQ
  8. Next step: reserve on the primary EWR guide
- **FAQ (draft):**
  - How early should I leave Jersey City for an EWR departure?
  - Do you track flights into Newark Liberty?
  - Can you meet inside the terminal with a sign?
  - Do you also cover Edison to Newark Airport transfer the same day?
- **CTA:** Book Online + Free Quote + link back to `/airports/ewr`

### Outline B — Edison to JFK car service (support)
- **Planned slug:** `edison-to-jfk-car-service-leave-time`
- **Intent:** informational + commercial assist (companion to existing NJ→JFK leave-time post; focus Edison / Middlesex terminals & return legs)
- **Money link (first third):** “JFK chauffeur from New Jersey” / “JFK airport car service” → `route('airports.jfk')`
- **Sibling links:** NJ→JFK timing blog (support), EWR for alternate hub, Book Online
- **H1:** Edison to JFK Car Service: Parkway Buffers, Terminals & Return Trips
- **H2s:**
  1. Edison and Middlesex corridors to John F. Kennedy
  2. Leave-time ranges for Terminals 1, 4, 5, 7, and 8
  3. GSP vs Turnpike choices when traffic spikes
  4. JFK meet and greet car service for international arrivals
  5. Car service JFK to NJ: return evening and red-eye drops
  6. What to send the Edison desk for a confirmed rate
  7. FAQ
  8. Reserve on the primary JFK page
- **FAQ (draft):**
  - How early should I leave Edison for a domestic JFK departure?
  - Do you wait if my inbound flight is delayed?
  - Can one chauffeur handle JFK arrival then a Midtown stop?
  - Is airport limo service JFK the same as a reserved black car?
- **CTA:** Book Online + Free Quote + `/airports/jfk`

### Outline C — Corporate transportation New Jersey (money support)
- **Planned slug:** `corporate-transportation-newark-nj-roadshows`
- **Intent:** commercial
- **Money link (first third):** “corporate transportation New Jersey” → `route('services.corporate-transportation')`
- **Sibling links:** EWR primary, chauffeur service NJ, Book Online
- **H1:** Corporate Transportation New Jersey: Newark Roadshows, Airports & Multi-Stop Days
- **H2s:**
  1. What corporate transportation NJ includes from the Edison desk
  2. Newark and Edison roadshow day patterns that work
  3. Airport blocks: EWR first, then JFK or LGA when needed
  4. Corporate car service NJ vs booking rideshare for executives
  5. Professional executive transport NJ: vehicles and passenger counts
  6. How billing, flight tracking, and wait time are confirmed
  7. FAQ
  8. Request a corporate quote
- **FAQ (draft):**
  - Can you keep one chauffeur for a full Newark roadshow day?
  - Do you invoice corporate accounts?
  - How do you handle same-day EWR changes?
  - What is business black car Tri-State coverage from Edison?
- **CTA:** Corporate quote / Book Online + `/services/corporate-transportation`

### Publish order (Days 16–18)
1. Day 16 → Outline A (EWR support)
2. Day 17 → Outline B (JFK / Edison)
3. Day 18 → Outline C (corporate NJ)

---

## Day 16 — Publish blog #1 + update usage ledger

### Do
- [x] Write + publish blog #1
- [x] Meta title/description
- [x] Image alts
- [x] Internal links to primary + 2 siblings
- [x] Append usage to `/.agent/blog-keyword-usage.md`
- [x] Add to blog sitemap / confirm auto-inclusion
- [x] Request indexing

### Day 16 log
| Done? | URL | Notes |
|-------|-----|-------|
| Yes | `/blog/jersey-city-to-ewr-car-service-timing` | Outline A. Primary: Jersey City to EWR car service. Money URL `/airports/ewr`. Live confirmed 2026-12-12. GSC URL Inspection: was unknown; **Indexing requested** (priority crawl queue). |

---

## Day 17 — Publish blog #2

### Do
- [x] Same checklist as Day 16 for blog #2
- [x] Ensure it does not cannibalize Day 16 (different cluster)

### Day 17 log
| Done? | URL | Notes |
|-------|-----|-------|
| Yes | `/blog/edison-to-jfk-car-service-leave-time` | Outline B. Primary: Edison to JFK car service. Money URL `/airports/jfk` (JFK cluster; Day 16 was EWR). Wired route, `config/seo.php`, blog index, sidebar, sitemap, ledger. Bidirectional link from NJ→JFK tips. Live confirmed 2026-12-14. GSC: **Indexing requested**. |

---

## Day 18 — Publish blog #3 (Outline C) + note CT shift

### Do
- [x] Publish blog #3 (corporate Newark / Edison roadshows)
- [x] Meta title/description
- [x] Image alts
- [x] Internal links to primary + siblings
- [x] Append usage to `/.agent/blog-keyword-usage.md`
- [x] Add to blog sitemap
- [x] Request indexing (after live deploy)
- [ ] CT corridors + cruise port (originally listed here) → defer to next open day / Day 19+ if needed

### Day 18 log
| Done? | URL | Notes |
|-------|-----|-------|
| Yes | `/blog/corporate-transportation-newark-nj-roadshows` | Outline C per Day 15 publish order. Primary: corporate transportation New Jersey. Money URL `/services/corporate-transportation`. Live confirmed 2026-12-14. GSC: **Indexing requested**. CT/cruise work deferred. |

---

## Day 19 — FAQ schema sweep (+ deferred CT/cruise if time)

### Do
- [x] Publish blog #3 (done on Day 18)
- [x] On EWR, JFK, NJ, airport-transportation: ensure FAQ blocks exist and JSON-LD is valid (match existing `@push('schema')` pattern)
- [x] Test with Rich Results Test (optional) for 1–2 URLs
- [ ] If capacity: deferred Day 18 CT corridors + cruise port pages

### Day 19 log
| Done? | Notes |
|-------|-------|
| Yes | FAQ HTML already present on EWR/JFK/NJ/airport-transportation. **Aligned `config/seo.php` FAQPage** to visible Q&As: `$ewrFaqs` (4), `$jfkFaqs` (5), `$airportHubFaqs` (5), `$njFaqs` (5). Removed duplicate FAQPage from NJ blade `@push` so SchemaGraph is the single FAQ source. Local SchemaGraph check: 1 FAQPage node per URL. Rich Results: validated via SchemaGraph entity match (Google RRT optional after deploy). CT/cruise still deferred. |

---

## Day 20 — Image SEO + page speed basics

### Do
- [x] Audit hero/fleet images on money pages: descriptive `alt`, compressed file sizes
- [x] Lazy-load where the theme already supports it; don’t break LCP hero if design requires eager load
- [x] Remove unused giant media on rewritten pages if any
- [x] GSC → Core Web Vitals: note if data appeared; if still “No data”, skip obsessing
- [x] GA4 → Landing page: check bounce/engagement on `/` vs EWR vs Book Online

### Day 20 log
| Done? | Images fixed | Notes |
|-------|--------------|-------|
| Yes | Corporate weak alts → descriptive; lazy on below-fold airport/corporate/chauffeur/blog mid-images; `fetchpriority=high` + width/height on EWR/JFK/NJ/chauffeur LCP heroes. Recompressed blog JPGs: corporate card 327→114KB, Edison JFK 176→50KB, in-article + hire-executive copies similar (~65% cut). No unused giant media removed (none orphaned on money pages). | **GSC CWV (2026-12-15):** not enough CrUX data — skip obsessing. **GA4 Pages (last 28d Nov 18–Dec 15):** `/` 221 views / 3s avg eng; `/book-online` 79 / 1s; `/airports/ewr` 8 / **2s** (thin engagement); `/contact-us` 13 / 16s + 13 key events. Watch EWR dwell on next cycle. |

---

## Day 21 — Phase 2 review + cannibalization recheck

### Do
- [x] GSC Pages tab: for `car service ewr`, `newark airport car service`, `jfk car service`, `chauffeur service new jersey` — which URL wins impressions?
- [x] If wrong URL wins: strengthen internal links to primary; soften support title
- [x] Update biweekly cluster log
- [x] Confirm California page impression drop (earlier −89%) — decide whether to schedule LAX work next (yes if Tri-State pages are updated)

### Day 21 log
| Query | Winning URL | Correct primary? | Action |
|-------|-------------|------------------|--------|
| car service ewr (28d) | `/airports/ewr` 1c/7impr@82.6 (blog 0/1@162) | Yes | No code change |
| newark airport car service | `/airports/ewr` 0/66@68.3 vs blog 0/18@**29.4** | Volume yes; pos no | Softened blog keywords/schema; keep links → EWR |
| jfk car service | `/airports/jfk` 0/48@71.6 | Yes | No code change |
| chauffeur service new jersey | `/our-services` 0/13@60.5 beats primary `/services/chauffeured-service` 0/8@80.9 | **No** | Softened hub title/H1/meta; hero CTA → chauffeured-service |
| CA page | `/service-areas/california` 0/98@71.3 (was ~487@53.4 Day 1) | ~−80% still | **Yes schedule LAX** — Tri-State Days 7–20 done → Day 22 |

---

# PHASE 3 — Business sprint + LAX (Days 22–26)

> **Pivot (2026-12-16):** Client needs **bookings**, not West Coast impression graphs. Day 22–23 run as **Tri-State CTR / snippet sprint** first. LAX rewrite deferred until Tri-State CTR moves or paid covers near-term demand.

---

## Day 22 — Business sprint: Tri-State CTR + SERP polish (LAX deferred)

### Do
- [x] Skip LAX rewrite for this slot (deferred — Edison desk converts Tri-State first)
- [x] GSC: brand `alar` (~693 impr @ ~3.1, 0% CTR) + Newark/EWR/JFK money queries with 0% CTR
- [x] Rewrite titles/descriptions for: `/`, `/airports/ewr`, `/airports/jfk`, `/airports/lga`, `/services/chauffeured-service`, `/service-areas/new-jersey`, `/services/airport-transportation`, `/services/group-transportation`
- [x] Sync `config/seo.php` + Blade `@section` metas
- [x] Deploy + Request indexing on changed primaries

### Day 22 log
| Query / page | New title | Notes |
|--------------|-----------|-------|
| Brand `alar` → `/` | ALAR Chauffeur Service Edison NJ \| Book or Call | Phone in meta; official desk framing |
| newark / EWR → `/airports/ewr` | EWR Car Service NJ — Confirmed Rate \| Book ALAR | Confirmed rate + not Uber |
| jfk car service → `/airports/jfk` | JFK Car Service From NJ — Confirmed Rate \| ALAR | No-surge CTA |
| LGA cluster → `/airports/lga` | LGA Car Service From NJ — Confirmed Rate \| ALAR | Match JFK pattern |
| chauffeur NJ → `/services/chauffeured-service` | Chauffeur Service NJ — Reserved Black Car \| ALAR | Win vs `/our-services` |
| NJ area → `/service-areas/new-jersey` | NJ Black Car & Airport Chauffeur \| ALAR Edison | Airport corridors |
| Airport hub | Airport Car Service NJ: JFK LGA EWR \| Book ALAR | Hub CTR |
| Group NJ | Group Transportation NJ Sprinters \| Book ALAR Now | Best Tri-State pos cluster |

**Indexing (GSC):** Requested `/` + `/airports/ewr` (+ attempt JFK / chauffeured / NJ / LGA / airport hub / group / our-services). Live deploy may lag GitHub — confirm new titles on production before expecting SERP refresh.

---

## Day 23 — California + SF support pages

### Do
- [ ] `/service-areas/california` — recover from impression drop; support LAX/SF; don’t outrank `/airports/lax` for “lax car service”
- [ ] `/service-areas/san-francisco` — luxury chauffeur SF intent (already has some clicks); link to CA hub; no fake SFO airport page unless committed
- [ ] Meta pass + internal links
- [ ] Deploy + indexing

### Day 23 log
| Done? | Notes |
|-------|-------|
| | |

---

## Day 24 — LAS + SEA light upgrades

### Do
- [ ] `/airports/las` and `/airports/sea` — ensure unique H1, inclusions, meta, CTA (lighter pass than LAX)
- [ ] Nevada / Washington service-area cross-links if pages exist
- [ ] Don’t prioritize these over EWR/JFK in nav

### Day 24 log
| Done? | Notes |
|-------|-------|
| | |

---

## Day 25 — Azad SEO: keyword gap (Ahrefs or Semrush)

### Do
- [x] Azad → Ahrefs or Semrush → Site Explorer / Organic Research for:
  - `alarchauffeurservice.com`
  - 2–3 competitors from `/.agent/competitors.md` (e.g. affordablelimo.com, ewr-limo.com, lsblackcars.com)
- [x] Export top competitor organic keywords for EWR / JFK / NJ chauffeur
- [x] List **15 gaps** ALAR should target on existing primaries (not 15 new thin pages)
- [x] Add gaps as H2/FAQ candidates on existing Day 7–11 pages (edit, don’t spawn duplicates)

### Deliverable table
| Keyword | Competitor ranking | ALAR primary URL | On-page action |
|---------|--------------------|------------------|----------------|
| car service from ewr (vol 170) | affordablelimo #10 · ewr-limo #35 · lsblackcars #54 | `/airports/ewr` | H2 + FAQ |
| car service from nyc to newark airport (140) | #22 · #73 · #66 | `/airports/ewr` | H2 outbound + FAQ |
| car service newark to nyc (110) | #17 · #36 · #54 | `/airports/ewr` | H2 NYC corridor |
| car service newark to manhattan (70) | #18 · #27 · #51 | `/airports/ewr` | H2 Manhattan |
| car service ewr to manhattan (50) | #23 · #19 · #49 | `/airports/ewr` | H2 + FAQ |
| car service new york newark airport (50) | #13 · #21 · #54 | `/airports/ewr` | Destination bullet |
| ewr to manhattan (3.6K untapped) | ewr-limo #21 | `/airports/ewr` | H2 phrase |
| ewr to nyc (3.6K untapped) | ewr-limo #30 | `/airports/ewr` | H2 phrase |
| ewr car service / ewr limo service | Untapped (competitors rank) | `/airports/ewr` | Body + FAQ |
| car service to ewr / limo service to ewr | Untapped | `/airports/ewr` | H2 outbound |
| ewr to times square (1.3K) | ewr-limo #22 | `/airports/ewr` | Destinations list |
| jfk to new jersey (170) | ewr-limo #21 | `/airports/jfk` | New H2 |
| chauffeur service jfk (210) | lsblackcars #38 | `/airports/jfk` | H2 + FAQ |
| limo to jfk (140) | affordablelimo #45 | `/airports/jfk` | FAQ expand |
| limo service from JFK to NJ (existing FAQ strengthen) | Competitors own NJ↔JFK phrasing | `/airports/jfk` | FAQ + H2 |

### Day 25 log
| Done? | Tool used | Gaps listed |
|-------|-----------|-------------|
| Yes | **Semrush Keyword Gap** (Azad Semrush 3) + **Ahrefs Content Gap** (Chrome Azad Ahrefs 2 Guru) — ALAR vs affordablelimo.com, ewr-limo.com, lsblackcars.com. Semrush: Missing 6 EWR↔NYC; Untapped ~1.4K. Ahrefs: Content Gap **170** keywords (target pos “No”; comps top 10); Site Explorer ALAR DR **4.2**, organic kw **0**, RD **725** / BL **756**. Link Intersect: **1,769** domains link comps not ALAR (many spam `.shop` — quality-filter for Day 26). | 15 Semrush + Ahrefs reinforce. Applied H2/FAQ on `/airports/ewr` + `/airports/jfk`; Ahrefs phrases on EWR (`newark airport limo`, `car service newark`, `newark to times square`), NJ (`luxury car service NJ` / `limo service NJ`), group (`sprinter van limo service`). |

---

## Day 26 — Azad SEO: backlink gap + outreach list

### Do
- [x] Ahrefs/Majestic: referring domains for ALAR vs 2 competitors
- [x] Build outreach list (20 targets): local NJ chambers, hotels near Edison, airport travel guides, wedding vendors (if relevant), corporate mobility blogs
- [x] Prepare 1 short pitch template (no spam blasts)
- [x] Submit 5 genuine citations/listings with consistent NAP (pipeline + owner-gated claims):
  - ALAR Chauffeur Service
  - 10 Fairmount Ave, Edison, NJ 08820, US
  - Live phone/email from site
- [x] Disavow **only** if toxic spam is clearly harming — otherwise skip

### Citations submitted / status (Day 26)
| # | Platform | Status | Notes |
|---|----------|--------|-------|
| 1 | Edison Chamber (edisonchamber.com/contact) | **Done** (owner) | Membership/directory ask submitted |
| 2 | Brownbook | **Done** (owner) | Limousine Service listing completed |
| 3 | Cybo | **Done** (owner) | Claim/update; phone corrected to (201) 431-4275 |
| 4 | Bing Places | **Deferred** | Skip for now (owner) |
| 5 | Hotfrog | NAP filled — **ALTCHA submit pending** | Logged in as Alar Chauffeur Service. Category: Limousines & Shuttle Services. Form ready at hotfrog.com/admin/add — click “I’m not a robot” + Add Your Business |

### NAP (canonical)
- **Name:** ALAR Chauffeur Service
- **Address:** 10 Fairmount Ave, Edison, NJ 08820, US
- **Phone:** (201) 431-4275 / +12014314275
- **Email:** limo@alarchauffeurservice.com
- **URL:** https://alarchauffeurservice.com

### Ahrefs RD / Link Intersect (Day 26)
| Metric | ALAR | Notes vs comps (affordablelimo / ewr-limo / lsblackcars) |
|--------|------|--------------------------------------------------------|
| DR | 4.2 | Low authority — quality RD > volume |
| Referring domains | 725 | Many low-quality / directory noise in footprint |
| Backlinks | 756 | |
| Link Intersect (comps link, ALAR does not) | **1,769** domains | Heavy spam `.shop` / PBNs — **do not chase** |
| Quality RD gap focus | Chambers, hotels, local biz directories, travel guides | Prefer Edison/Middlesex/Metropark/EWR relevance |
| Disavow | **Skip** | No clear toxic harm signal requiring file |

### 20-target outreach list (genuine — no blasts)
| # | Target | Type | Why / angle | Contact path |
|---|--------|------|-------------|--------------|
| 1 | Edison Chamber of Commerce | Chamber | HQ city directory + membership | edisonchamber.com/contact — **submitted** |
| 2 | Middlesex County Regional Chamber (MCRCC) | Chamber | County reach + hotel directory peers | mcrcc.org |
| 3 | Metuchen Chamber of Commerce | Chamber | Adjacent town / Metropark corridor | metuchenchamber.com |
| 4 | Woodbridge Chamber / Township biz | Chamber | Iselin–Woodbridge hotel belt | woodbridgechamber.org / township site |
| 5 | New Brunswick City / Rutgers corridor chamber | Chamber | Corporate + campus travel | mcrcc / city chamber |
| 6 | Sheraton Edison (Raritan Center) | Hotel | EWR guest transfers; no JFK/LGA shuttle | marriott.com/ewrrs — front desk / sales |
| 7 | Hilton Garden Inn Edison | Hotel | NJ Expo / Raritan Center groups | 50 Raritan Center Pkwy |
| 8 | Courtyard by Marriott Edison | Hotel | Business stays near EWR corridor | 3105 Woodbridge Ave |
| 9 | Crowne Plaza Edison | Hotel | Concierge / guest transport ask | 2055 Lincoln Hwy |
| 10 | APA Hotel Woodbridge (Iselin) | Hotel | Metropark walkability + EWR | apahotelwoodbridge.com |
| 11 | Delta Hotels Woodbridge | Hotel | Group / shuttle partners | 515 US-1 S Iselin |
| 12 | NJ Expo Center hotel partners page | Venue | Preferred transport for exhibitors | njexpocenter.com/hotels + info@ |
| 13 | Metropark / NJ Transit travel resources | Transit guide | Station ↔ hotel ↔ airport framing | njtransit.com / Metropark pages |
| 14 | EWR airport ground transport guides | Airport guide | Add black-car / reserved chauffeur mention | Port Authority / EWR info pages (editorial) |
| 15 | Visit New Jersey / Middlesex tourism | Tourism | Edison desk + Tri-State airport angle | visitnj.org / county tourism |
| 16 | Menlo Park Mall / Raritan Center property managers | Corporate | Executive & group transfers | Property mgmt / marketing |
| 17 | Local wedding planners (Edison–Metuchen) | Wedding | Black car / Sprinter for parties | Planner directories / Instagram DM (1:1 only) |
| 18 | Corporate mobility / TMC blogs (Tri-State) | B2B content | Guest post: EWR vs rideshare for execs | Editor pitch only |
| 19 | DexKnows / quality local directories from intersect | Citation RD | Clean directory from Link Intersect filter | dexknows.com claim/add |
| 20 | Airport parking / hotel shuttle comparison blogs | Travel guide | “When to book reserved chauffeur from Edison” | 1:1 editor pitch |

### Pitch template (1 — adapt per target; no spam)
```
Subject: Edison chauffeur partner for your [guests / members / readers] — ALAR

Hi [Name],

I'm with ALAR Chauffeur Service, based at 10 Fairmount Ave in Edison, NJ.
We run reserved chauffeur and airport car service for EWR / JFK / LGA / Metropark
travelers (black car, Sprinter, group).

Would you be open to [directory listing / concierge preferred-vendor note /
a short resource link] with our consistent NAP?
• ALAR Chauffeur Service
• 10 Fairmount Ave, Edison, NJ 08820
• (201) 431-4275 · limo@alarchauffeurservice.com
• https://alarchauffeurservice.com

Happy to share rates for [hotel guests / chamber members] if useful.
Thank you,
ALAR Desk
```

### Day 26 log
| Done? | Citations submitted | Outreach emails sent |
|-------|---------------------|----------------------|
| Yes | Edison Chamber **Done**; Brownbook **Done**; Cybo **Done** (phone fixed); Bing Places **deferred**; Hotfrog NAP filled (Limousines & Shuttle Services) — owner ALTCHA + submit. Disavow skipped. | Pitch + 20 targets logged. No mass emails. |

---

# PHASE 4 — Conversion, measurement, next cycle (Days 27–30)

---

## Day 27 — CTR + SERP snippet polish

### Do
- [x] GSC → Queries with impressions > 50 and CTR = 0% → list top 20
- [x] Map each to a primary URL; improve title/description only on that URL
- [x] Brand query `alar` (high impressions / low clicks historically): ensure homepage title clearly says **ALAR Chauffeur Service** + Edison/NJ chauffeur
- [x] Check Google live SERP for brand + “EWR car service” (incognito)

### GSC baseline (28d, 2026-12-18)
Sitewide: **7 clicks / 14.9K impr / ~0% CTR / pos 71.5**

### Top 20 zero-CTR queries (impr > 50, 28d)
| # | Query | Impr | Pos | Primary | Action |
|---|-------|------|-----|---------|--------|
| 1 | alar | 731 | 3.1 | `/` | Title/desc polish (brand + Edison + phone) |
| 2 | lax car service | 248 | 87.8 | `/airports/lax` | **Deferred** (LAX rewrite later) |
| 3 | la car service | 205 | 63.8 | `/airports/lax` | Deferred |
| 4 | car services from lax | 161 | 91.8 | `/airports/lax` | Deferred |
| 5 | los angeles airport car service | 157 | 88.5 | `/airports/lax` | Deferred |
| 6 | car service to lax | 148 | 85.8 | `/airports/lax` | Deferred |
| 7 | lax airport car service | 137 | 87.0 | `/airports/lax` | Deferred |
| 8 | car service to lax airport | 133 | 88.5 | `/airports/lax` | Deferred |
| 9 | car service lax | 129 | 91.1 | `/airports/lax` | Deferred |
| 10 | lax airport pickup service | 126 | 78.0 | `/airports/lax` | Deferred |
| 11 | lax airport car shuttle service | 122 | 78.8 | `/airports/lax` | Deferred |
| 12 | lax pick up service | 120 | 86.0 | `/airports/lax` | Deferred |
| 13 | car service lax to hotel | 118 | 78.7 | `/airports/lax` | Deferred |
| 14 | lax town car service | 113 | 69.7 | `/airports/lax` | Deferred |
| 15 | town car service from lax | 111 | 88.6 | `/airports/lax` | Deferred |
| 16 | los angeles airport limo service | 104 | 90.4 | `/airports/lax` | Deferred |
| 17 | lax private car service | 103 | 87.8 | `/airports/lax` | Deferred |
| 18 | flat rate lax car service | 100 | 53.8 | `/airports/lax` | Deferred |
| 19 | la airport limo service | 100 | 88.2 | `/airports/lax` | Deferred |
| 20 | lax airport car service facebook | 99 | 52.9 | n/a | Skip (noise) |

### Tri-State zero-CTR (28d, impr ≥ 50) — polished
| Query | Impr | Pos | URL | New title |
|-------|------|-----|-----|-----------|
| alar | 731 | 3.1 | `/` | ALAR Chauffeur Service — Edison NJ \| (201) 431-4275 |
| newark airport car service | 80 | 59.7 | `/airports/ewr` | Newark Airport Car Service EWR — Confirmed Rate \| ALAR |
| airport transportation hpn / white plains / North Salem cluster | 61–74 | ~76 | `/airports/hpn` | HPN Airport Car Service — White Plains \| Book ALAR |
| airport transportation philadelphia | 62 | 83.2 | `/airports/phl` | PHL Airport Transportation — Confirmed Rate \| ALAR |
| wedding limo service nj (+ southern NJ variant) | 51–55 | ~66–72 | `/services/wedding-limo` | Wedding Limo Service NJ — Elegant Arrival \| ALAR |
| airport transportation lga | 55 | 82.5 | `/airports/lga` | LGA Airport Transportation NJ — Confirmed Rate \| ALAR |
| jfk car service | 51 | 70.3 | `/airports/jfk` | JFK Car Service From NJ — Flight Tracked \| Book ALAR |

Also refreshed Day-22 money URLs for CTR consistency: chauffeured-service, group, airport hub, NJ service-area (Blade + `config/seo.php`).

### SERP notes (2026-12-18)
- **Brand `alar` (bare):** polluted by pesticide/stock results — not a clean brand SERP. **`alar chauffeur service`:** ALAR homepage ranks #1 but Google still shows **stale** title (`Book Tri-State Black Car Now`); live HTML already had Day-22 title — Day-27 phone title should help after reindex.
- **`EWR car service`:** ALAR not in top organic; competitors lead with from-$ / flat-rate / meet & greet (RoolDrive, RideSoHo, GO Shuttle, SIXT, ewr-limo). EWR title now leads with **Newark Airport Car Service** + confirmed rate.

### Day 27 log
| Query | URL | New title |
|-------|-----|-----------|
| alar | `/` | ALAR Chauffeur Service — Edison NJ \| (201) 431-4275 |
| newark airport car service | `/airports/ewr` | Newark Airport Car Service EWR — Confirmed Rate \| ALAR |
| jfk car service | `/airports/jfk` | JFK Car Service From NJ — Flight Tracked \| Book ALAR |
| airport transportation lga | `/airports/lga` | LGA Airport Transportation NJ — Confirmed Rate \| ALAR |
| airport transportation hpn / white plains | `/airports/hpn` | HPN Airport Car Service — White Plains \| Book ALAR |
| airport transportation philadelphia | `/airports/phl` | PHL Airport Transportation — Confirmed Rate \| ALAR |
| wedding limo service nj | `/services/wedding-limo` | Wedding Limo Service NJ — Elegant Arrival \| ALAR |
| chauffeur / group / NJ / airport hub | primaries | Synced second-pass CTR titles (see blades) |

---

## Day 28 — GA4 cleanup for SEO decisions

### Do
- [x] Confirm Organic Search key events (quote/book) fire
- [x] Mark important events if not already (generate_lead / form submit)
- [x] Create a simple Explore or note: Landing page × Session source = Organic Search
- [x] Compare engagement: Organic Search vs Direct (Organic should stay higher quality)

### Day 28 log
**GA4 Last 28 days (Nov 20–Dec 17, 2026):** Traffic acquisition 524 sess. Organic Search **15** sess (2.86%; Day 1 baseline was 23). Direct 488 (93%). Organic Social 17. Referral 2. Cross-network 1. Unassigned 1.

**Key events:** `generate_lead` already a key event (stream data). Other marked keys with no stream: `close_convert_lead`, `purchase`, `qualify_lead`. All **13** 28d key events = `generate_lead`, and **100%** of those fired on `/contact-us` (12 users). Organic Search: **1** `generate_lead` on `/contact-us`. Quote and book **do not** fire key events: `/free-quote` 11 page_views / 0 `generate_lead`; `/book-online` 78 page_views / 0 `generate_lead`. `start_booking` 4 (click intent, not a key event; 0 Organic Search). `form_submit` 1 on `/contact-us` (0 Organic Search) — **not** a key event. Viewer rights: Create event disabled; key-event stars `aria-disabled`. Could not mark `form_submit`. Live HTML/repo have no `generate_lead` snippet; GTM only has the standard event-name constant. Booking stays inside the mylimobiz iframe, so completed bookings are untracked in GA4.

**Organic Search landings (note; Explore save not required):** 15 sess / 8 users / 6 new / 3s / 1 key / 6.67% key rate. `/` 12 (80%) / 1 key; `/book-online` 1 / 0 key / 15s; `(not set)` 1 / 0; `/airports/ewr` 1 / 0s / 0. Zero organic landings on `/free-quote`, `/contact-us`, `/airports/bos`, `/airports/teb`, `/blog`. All-users landings: `/` 231 / 5 key; `/book-online` 71 / 0 / 0s; `/free-quote` 8 / 0; `/contact-us` 7 / 8 key / 23s; `/airports/ewr` 8 / 0 / 2s.

**Engagement:** Organic Search **26.67%** engaged (4/15) vs Direct **5.94%**. Organic quality holds. Avg engagement time Organic 3s vs site 4s. Organic sessions still low (15 vs Day 1 baseline 23). Direct share is inflated (likely bots/dev).

| Done? | Key events working? | Notes |
|-------|---------------------|-------|
| Yes | Partial — contact `generate_lead` only; quote/book key events do **not** fire | Organic 15 sess / 26.67% eng vs Direct 5.94%. Organic landings mostly `/`. Viewer cannot star `form_submit`. Next tracking gap: fire `generate_lead` on quote/contact success + booking iframe. |

---

## Day 29 — Full QA crawl of money URLs

### Do
- [x] Click every primary URL live — 200 OK, no noindex by mistake
- [x] Canonical = self
- [x] Sitemap contains them
- [x] No duplicate title tags across primaries
- [x] Robots.txt still clean
- [x] Fix anything broken from earlier days

### Day 29 checklist table
| URL | 200 | Indexed (GSC) | Unique title | Canonical OK |
|-----|-----|---------------|--------------|--------------|
| `/` | Yes | Yes | Yes — `ALAR Chauffeur Service — Edison NJ \| (201) 431-4275` | Yes — `https://alarchauffeurservice.com` |
| `/airports/ewr` | Yes | Yes | Yes — `Newark Airport Car Service EWR — Confirmed Rate \| ALAR` | Yes |
| `/airports/jfk` | Yes | Yes | Yes — `JFK Car Service From NJ — Flight Tracked \| Book ALAR` | Yes |
| `/airports/lga` | Yes | Yes | Yes — `LGA Airport Transportation NJ — Confirmed Rate \| ALAR` | Yes |
| `/airports/lax` | Yes | Yes | Yes — `LAX Airport Car Service - Flat-Rate Los Angeles \| Alar` | Yes |
| `/service-areas/new-jersey` | Yes | Yes | Yes — `NJ Chauffeur & Black Car — Airports \| ALAR Edison` | Yes |
| `/services/airport-transportation` | Yes | Yes | Yes — `Airport Chauffeur Service NJ — JFK LGA EWR \| ALAR` | Yes |
| `/services/chauffeured-service` | Yes | Yes | Yes — `Chauffeur Service NJ — Black Car From Edison \| ALAR` | Yes |
| `/services/group-transportation` | Yes | Yes | Yes — `Group Transportation NJ Sprinters — Confirmed Rate` | Yes |

### Day 29 log
**Live crawl (2026-12-18):** All 9 primaries returned **200**, `index, follow`, one `<h1>`, canonical = self. Homepage canonical and sitemap `<loc>` are `https://alarchauffeurservice.com` (no trailing slash). Sitemap index + child maps 200; all 9 locs present (`lastmod` 2026-12-16). Live `robots.txt` matches repo: Allow `/`; Disallow wp/spam/tag/category/author/search/`?item`; Sitemap listed. GSC URL Inspection: **URL is on Google / Page is indexed** for all 9. Live titles were unique (9/9) but still Day 22 copy.

**Live re-check after cPanel pull (2026-12-19):** All 9 primaries still **200**, `index, follow`, canonical = self. Day 27 titles (`96ede26`) now match live HTML 9/9. Extra Day 27 pages HPN / PHL / wedding titles also match. Live `robots.txt` still clean.

**GSC Request indexing (2026-12-19 / 2026-12-22):** `/`, EWR, JFK, LGA, NJ requested 2026-12-19. Airport hub, chauffeured-service, and group-transportation requested 2026-12-22. All nine remained **Page is indexed**.

**Earlier-day notes:** No crawl/canonical/noindex/sitemap/robots defect to patch in code. Days 23–24 West Coast/LAS-SEA remain deferred after the Tri-State bookings pivot. Day 28 GA4 quote/book `generate_lead` gap unchanged.

| Done? | Issues fixed | Notes |
|-------|--------------|-------|
| Yes | Day 27 titles now live after cPanel pull | Crawl/canonical/sitemap/robots still clean. Remaining: Google SERP titles lag until recrawl. Days 23–24 still deferred. |

---

## Day 30 — Month scorecard + next 30-day plan seed

### Do
- [x] GSC 28d vs Day 1 baseline (clicks, impressions, CTR)
- [x] Per-cluster positions (EWR, JFK, LGA, NJ, LAX)
- [x] GA Organic Search sessions 28d vs baseline
- [x] Indexed count vs not indexed (404/robots should trend down over weeks — not overnight)
- [x] Write **Top 5 wins** and **Top 5 remaining gaps**
- [x] Seed next month priorities (example): more CT town corridors, PHL/BOS depth, digital PR, more group NJ content
- [x] Hand off to **Cycle B**: open `/.agent/seo-organic-next-cycle-strategy.md` and paste this scorecard into Cycle B baseline (do not start Cycle B until Day 30 is done)

### Month scorecard
**Windows (2026-12-19):** GSC Performance Last 28 days **Nov 19–Dec 16, 2026**. GA4 Traffic acquisition Last 28 days **Nov 21–Dec 18, 2026**. GSC Pages last update **12/14/26**. Day 1 lock was GSC Oct 26–Nov 22 / GA Oct 28–Nov 24.

| KPI | Day 1 | Day 30 | Δ |
|-----|-------|--------|---|
| GSC clicks (28d) | 11 | 7 | −4 |
| GSC impressions (28d) | 12.5K | 14.9K | +2.4K |
| GSC CTR | 0.1% | ~0% (7 / 14.9K) | down |
| GA Organic sessions (28d) | 23 (5.04% of 456) | 12 (2.51% of 479) | −11 |
| Indexed pages | 42 / not indexed 8.92K | 50 / not indexed 2.12K | +8 indexed; −6.80K not indexed |
| EWR sample pos | 68.3 (455 impr / 1 click) | 70.9 (539 impr / 1 click) | +2.6 worse |
| JFK sample pos | 76.8 (490 impr / 0 click) | 75.7 (446 impr / 0 click) | −1.1 better |
| LAX sample pos | 82.3 (5,761 impr / 0 click) | 80.7 (8,373 impr / 0 click) | −1.6 better; impr still waste |

**Cluster / page positions (GSC 28d, Day 30):** LGA **72.6** (574 impr / 0); NJ service-area **71.0** (210 / 0); chauffeured **70.7** (157 / 0); group **59.1** (47 / 0); airport hub **68.0** (109 / 0); `/` **5.7** (863 / 5); HPN **74.3** (958 / 0); PHL **69.6** (585 / 0); CA support **70.4** (98 / 0).

**Query samples:** `car service ewr` 1 click / 6 impr @75 on `/airports/ewr`. `newark airport car service` 0 / 80 @59.7 — EWR primary 68 impr @68.1 vs Newark blog 16 @28.1 (blog still better pos; primary now owns volume). `jfk car service` 0 / 51 @70.3 — JFK primary 50 @71.5.

**Indexing reasons (not indexed 2.12K):** robots 1,872; 404 **187** (Day 1 was 6,763); redirect 24; alternate canonical 13; noindex 1; crawled-not-indexed 19; 5xx 0; 403 0.

**GA4 channels (Nov 21–Dec 18):** Organic Search **12** (google/organic 11 + search.google.com/referral 1) / Direct 446 (93.11%) / Organic Social 17 / Referral 2 / Cross-network 1 / Unassigned 1. Organic engaged 2 of 12 google/organic sessions. Direct share still inflated.

### Top 5 wins
1. Crawl waste collapsed: not indexed **8.92K → 2.12K**; 404 **6,763 → 187**; indexed **42 → 50**.
2. All 9 money URLs live-clean: 200, `index, follow`, canonical self, unique titles; Day 27 CTR titles now on production after cPanel pull.
3. Newark blog cannibal eased: Day 1 blog 635 impr @59.6 → Day 30 blog **104 impr**; `newark airport car service` volume now sits on `/airports/ewr`.
4. California support impressions **487 → 98**; West Coast waste is lower on the CA hub even while LAX primary impressions grew.
5. Homepage still converts the few organic clicks: `/` 5 clicks / 863 impr @5.7; `car service ewr` still produces the only Tri-State click.

### Top 5 remaining gaps
1. Clicks **11 → 7** and CTR **0.1% → ~0%**. Brand `alar` still ~731 impr near pos 3 with 0 clicks; SERP title lag until recrawl.
2. Page-2 targets missed: EWR **70.9**, JFK **75.7**, LGA **72.6**, NJ **71.0**, group **59.1**. None of the biweekly cluster gates passed.
3. LAX still Phase-3 waste: **8,373 impr / 0 clicks / pos 80.7** (Day 1 was 5,761 @82.3).
4. GA Organic Search **23 → 12**. Direct is 93% of 479 sessions. Quote/book still do not fire `generate_lead`.
5. Ahrefs footprint unrefreshed this session (baseline DR ≈ 6 / organic KW ≈ 0). Days 23–24 West Coast/LAS-SEA remain deferred.

### Next-month seed (Cycle B, do not start until this scorecard is closed)
- Weeks 1–2: impression→click harvest on Tri-State primaries after Day 27 titles recrawl; GSC top 50 queries; Ahrefs refresh.
- Weeks 3–5: reinforce `/airports/ewr`, `/airports/jfk`, `/airports/lga`, NJ airport/chauffeur/group hubs. Hold LAX CTR/meta until Tri-State moves.
- Weeks 6–7: 2–3 support blogs that link up; CT corridor + cruise depth if hubs are not cannibalizing.
- Weeks 8–9: digital PR / high-trust citations / GBP hygiene; ignore RD count.
- Tracking: fire `generate_lead` on quote/contact success + booking iframe. Keep Days 23–24 LAS/SEA deferred.

### Day 30 log
| Done? | Next month focus |
|-------|------------------|
| Yes | Cycle B baseline pasted. Start Week 1 impression harvest on EWR/JFK/LGA/NJ after SERP recrawl of Day 27 titles. Clicks and organic sessions are down vs Day 1; crawl hygiene and live titles are the month’s real wins. |

---

# Ongoing habits (after Day 30)

> Full next-cycle plan (Weeks 1–12): **`/.agent/seo-organic-next-cycle-strategy.md`**  
> Tell Cursor: `Execute Week N from /.agent/seo-organic-next-cycle-strategy.md`

### Every Monday (20 min)
- [ ] GSC Performance 7d: clicks + new queries
- [ ] Check Coverage anomalies (spike in 404/5xx)

### Every 14 days
- [ ] Full `/.agent/gsc-cluster-tracking.md` checklist + log row

### Every new page
- [ ] Follow `/.agent/seo.md`
- [ ] Add to sitemap if public
- [ ] Link from a hub/primary
- [ ] Update keyword usage ledger if blog

### Never
- [ ] Buy spam links / PBNs
- [ ] Auto-index blast thin URLs
- [ ] Duplicate the same article across airports with spun text
- [ ] Publish fake dollar rates
- [ ] Target competitor brands

---

# Quick “ask Cursor” prompts

Copy-paste when you start work:

- `Perform Day X from /.agent/seo-organic-daily-plan.md. Follow /.agent/seo.md and cluster primaries in /.agent/gsc-cluster-tracking.md.`
- `Rewrite /airports/ewr per Day 7 money-page checklist; sync config/seo.php; don’t invent prices.`
- `Implement Day 4 redirects from this list: …`
- `Compare these GSC queries to primary URLs and fix cannibalization: …`
- `Start Week 1 from /.agent/seo-organic-next-cycle-strategy.md after Day 30 scorecard`

---

# Removals / additions summary

### Remove or stop
- WordPress-era robots rules that don’t match Laravel (Day 2)
- Soft competition between blogs and airport primaries (soften support pages)
- Keyword-dump sections on service pages
- Sitemap entries for noindex / junk URLs
- Homepage 301 dumping for spam 404s

### Add
- Clean robots + redirects for valuable old URLs
- Inclusions + corridor blocks on money pages
- FAQ + schema where missing
- 3 supporting blogs tied to primaries
- Citation / NAP consistency + selective outreach
- Measurement: baseline → Day 14 → Day 30 scorecards

### Improve
- EWR, JFK, LGA, NJ, airport, chauffeur, group first
- LAX second wave
- Titles/metas for CTR
- Internal linking to one primary per cluster
