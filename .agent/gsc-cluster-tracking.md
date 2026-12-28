# GSC Cluster Tracking (Page-2 Plan)

Use this every **14 days** in Google Search Console. Do **not** judge success by site-wide average position.

## Filters
- Search type: Web
- Date: Last 28 days (compare vs previous 28)
- Ignore brand queries (`alar*`) and junk (`*twitter*`, competitor domains)

## Primary URL map (one URL per cluster)

| Cluster | Primary URL | Support only |
|--------|-------------|--------------|
| Group transportation NJ | `/services/group-transportation` | `/service-areas/new-jersey` |
| Chauffeur / executive / premium NJ | `/services/chauffeured-service` | NJ service area |
| Airport chauffeur NJ | `/services/airport-transportation` | EWR / JFK / LGA |
| Newark / EWR | `/airports/ewr` | `/blog/newark-airport-car-service-ewr` |
| JFK / NJ↔JFK | `/airports/jfk` | `/blog/car-service-to-jfk-from-manhattan`, NJ |
| LGA | `/airports/lga` | Airport transportation |
| HPN / Westchester | `/airports/hpn` | NY service area |
| TEB | `/airports/teb` | — |
| Corporate NJ / Newark | `/services/corporate-transportation` | EWR + NJ |
| Cruise port | `/services/cruise-port-transfers` | — |
| LAX | `/airports/lax` | `/service-areas/california` |
| SF / Bay Area | `/service-areas/california` | No `/airports/sfo` (unless marketing commits) |

## Biweekly checklist

1. **Group NJ** — Top variants average position ≤20; clicks > 0
2. **Chauffeur NJ** — Keep top-10 where strong; CTR on `chauffeur service` rising
3. **EWR / Newark** — Core queries ≤20
4. **JFK / NJ↔JFK** — Core queries ≤25, then ≤20
5. **LAX** — Phase 3: move 80s → 40s first, then page 2

## Pages tab cannibalization check
For each money query, confirm one dominant URL. If two URLs share impressions, strengthen internal links to the primary URL above and soften competing H1/meta on the secondary page.

## Indexation hygiene
- Sitemap: `/sitemap.xml` (chauffeur loc uses route `services.chauffeured-service`)
- GSC → Pages: confirm primary URLs are Indexed
- After content updates, use URL Inspection → Request indexing on changed primaries (optional)

## Log (fill each review)

| Date | Cluster | Avg pos (sample) | Clicks | Notes |
|------|---------|------------------|--------|-------|
| 2026-12-10 | EWR | 69.9 | 1 | Primary 675 impr; blog `/blog/newark-airport-car-service-ewr` 645@59.7 still better avg pos |
| 2026-12-10 | JFK | 76.9 | 0 | 541 impr; ≤25 target not met |
| 2026-12-10 | LGA | 73.6 | 0 | 569 impr |
| 2026-12-10 | NJ chauffeur | NJ 69.8 / chauffeured 71.0 | 0 / 0 | NJ 277 impr; `/services/chauffeured-service` 131 impr |
| 2026-12-10 | Group NJ | 53.8 | 0 | 53 impr; best Tri-State service avg pos but clicks=0 / ≤20 miss |
| 2026-12-10 | Airport svc | 66.3 | 0 | Hub 80 impr |
| 2026-12-10 | LAX (watch) | 81.0 | 0 | 7,895 impr — still Phase-3 waste, not Tri-State focus |
| 2026-12-16 | EWR | 71.0 | 1 | Primary 541 impr; blog 188@34.3 (impr down vs 645; pos still better — Day 21 soft keywords) |
| 2026-12-16 | JFK | 75.9 | 0 | 462 impr; ≤25 miss |
| 2026-12-16 | LGA | 72.8 | 0 | 563 impr |
| 2026-12-16 | NJ chauffeur | NJ 70.9 / chauffeured 70.7 | 0 / 0 | NJ 215; chauffeured 157; `/our-services` 110@53.3 cannibal on exact query — hub softened |
| 2026-12-16 | Group NJ | 58.5 | 0 | 48 impr; ≤20 miss |
| 2026-12-16 | Airport svc | 67.7 | 0 | 107 impr |
| 2026-12-16 | CA support | 71.3 | 0 | 98 impr (Day 1 was 487@53.4 ≈ −80%) |
| 2026-12-16 | LAX (watch) | 80.9 | 0 | 8,273 impr — Phase 3 next (Day 22) |
| 2026-12-19 | EWR | 70.9 | 1 | Primary 539 impr; `newark airport car service` EWR 68@68.1 vs blog 16@28.1 — primary owns volume, blog still better pos |
| 2026-12-19 | JFK | 75.7 | 0 | 446 impr; `jfk car service` primary 50@71.5; ≤25 miss |
| 2026-12-19 | LGA | 72.6 | 0 | 574 impr |
| 2026-12-19 | NJ chauffeur | NJ 71.0 / chauffeured 70.7 | 0 / 0 | NJ 210; chauffeured 157 |
| 2026-12-19 | Group NJ | 59.1 | 0 | 47 impr; ≤20 miss |
| 2026-12-19 | Airport svc | 68.0 | 0 | Hub 109 impr |
| 2026-12-19 | CA support | 70.4 | 0 | 98 impr (Day 1 was 487@53.4) |
| 2026-12-19 | LAX (watch) | 80.7 | 0 | 8,373 impr — Phase 3 still deferred until Tri-State moves |

**Biweekly checklist (2026-12-10):** Group NJ ≤20 ❌ · Chauffeur top-10/CTR ❌ · EWR ≤20 ❌ · JFK ≤25 ❌ · LAX 80s→40s ❌ (still ~81)

**Biweekly checklist (2026-12-16):** Group NJ ≤20 ❌ · Chauffeur top-10/CTR ❌ · EWR ≤20 ❌ · JFK ≤25 ❌ · LAX 80s→40s ❌ (~80.9) · CA drop confirmed → proceed Phase 3

**Day 30 cluster check (2026-12-19):** Group NJ ≤20 ❌ · Chauffeur top-10/CTR ❌ · EWR ≤20 ❌ · JFK ≤25 ❌ · LAX 80s→40s ❌ (~80.7)

**Week 1 refresh (2026-12-22, GSC Nov 23–Dec 20):** EWR 456@70.4 / 0 clicks · JFK 366@74.5 / 0 · LGA 505@72.2 / 0 · NJ 168@69.3 / chauffeured 127@71.1 · Group 45@54.3 · Airport hub 76@72.4 · LAX 7,400@80.3. Gates still missed. Top 20 queue lives in `seo-organic-next-cycle-strategy.md`.

| Date | Cluster | Avg pos (sample) | Clicks | Notes |
|------|---------|------------------|--------|-------|
| 2026-12-28 | EWR | 69.4 | 0 | 28d Nov 29–Dec 26: primary 298 impr. 7d collapsed to 1 impr @6.0. newark queries 214@69.8 / 0. |
| 2026-12-28 | JFK | 70.8 | 0 | 28d primary 231 impr. 7d 17@57.5. jfk queries 278@68.6 / 0. SERP title currently H1, not Day 27 meta. |
| 2026-12-28 | LGA | 71.2 | 0 | 28d primary 339 impr. 7d 18@62.4. lga queries 135@71.7 / 0. |
| 2026-12-28 | NJ chauffeur | NJ 61.5 / chauffeured 70.4 | 0 / 0 | NJ 102 impr; chauffeured 87. |
| 2026-12-28 | Group NJ | 51.7 | 0 | 44 impr; ≤20 miss. |
| 2026-12-28 | Airport svc | 73.7 | 0 | Hub 56 impr @73.7. |
| 2026-12-28 | LAX (watch) | 79.0 | 0 | 5,854 impr — still deferred. |

**Monday cluster check (2026-12-28, GSC Nov 29–Dec 26):** Group NJ ≤20 ❌ · Chauffeur top-10/CTR ❌ · EWR ≤20 ❌ · JFK ≤25 ❌ · LAX 80s→40s ❌ (~79.0). Weeks 3–5 started because EWR/JFK/LGA still 0 clicks.
