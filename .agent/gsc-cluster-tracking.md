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

**Biweekly checklist (2026-12-10):** Group NJ ≤20 ❌ · Chauffeur top-10/CTR ❌ · EWR ≤20 ❌ · JFK ≤25 ❌ · LAX 80s→40s ❌ (still ~81)
