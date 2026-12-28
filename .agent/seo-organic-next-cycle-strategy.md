# ALAR Organic — Next-Cycle Strategy (After Day 30)

**Start when:** Current `/.agent/seo-organic-daily-plan.md` Day 30 scorecard is filled.  
**Do not start early** unless Day 1–5 crawl hygiene + Phase 1 money pages are done.  
**Brand:** ALAR Chauffeur Service · https://alarchauffeurservice.com · Edison, NJ  
**Horizon:** ~60–90 days after the first 30-day cycle (weekly cadence, not day-by-day grind)

---

## Why this cycle exists

First 30 days fix **crawl waste** and rebuild **Tri-State money pages**.  
Ahrefs (Azad SEO / Site Explorer, Dec 2026 snapshot) showed the next bottleneck clearly:

| Signal | Reading | Implication |
|--------|---------|-------------|
| Organic keywords ≈ **0** / traffic ≈ **0** (Ahrefs) | Almost no tracked SERP footprint yet | Rankings come from depth + relevance, not more thin URLs |
| DR ≈ **6**, homepage UR ≈ **0** | Weak authority | Need quality local signals, not link volume |
| Backlinks ≈ **751** / referring domains ≈ **722** (~1:1) | Quantity without strength | Treat most links as **noise**; do not chase more spam RDs |
| RD chart spike + organic flat | Links not converting to rankings | Stop PBN/directory thinking; build topical + local trust |
| GSC still has impressions (baseline ~12.5K / 28d) with tiny CTR | Demand exists; pages not winning the click/rank | Double down on primaries already getting impressions |

**Verdict for this cycle:** Win **impressions → clicks → bookings** on Tri-State primaries. Ignore vanity RD counts. Expand corridors only after primaries hold page 2+.

---

## Related files (always follow)

- `/.agent/seo-organic-daily-plan.md` — first 30 days (finish first)
- `/.agent/seo.md` — on-page rules
- `/.agent/gsc-cluster-tracking.md` — one primary URL per cluster
- `/.agent/blog-keywords.md` + `blog-keyword-usage.md`
- `/.agent/competitors.md` — patterns to adapt, not copy
- `config/seo.php` — titles/descriptions when PageSeo is used

---

## Goals (measure these, not site-wide avg position)

Compare **28d vs previous 28d** after each biweekly review.

### Primary goals (must move)
1. **EWR / Newark** core queries → stable ≤20, then toward ≤15  
2. **JFK / NJ↔JFK** → ≤25, then ≤20  
3. **NJ chauffeur / airport / group** primaries → clicks > 0 and rising CTR  
4. **GA Organic Search sessions** rising week over week (quality > Direct spam)

### Secondary goals (after primaries move)
5. **LAX** impressions → better CTR + position 80s → 40s (continue Phase 3 work)  
6. **PHL / BOS / CT corridors** — only if Tri-State hubs are not cannibalizing  
7. **Ahrefs organic keywords > 0** with real traffic estimate (lagging indicator)

### Non-goals (explicitly skip)
- Buying links, PBNs, mass guest-post networks  
- Auto-index / Indexification blasts  
- New thin city pages that steal from existing primaries  
- Competitor brand keywords  
- Fake `$` rate tables unless marketing supplies real rates  
- Chasing RD count to “match” competitors on Ahrefs

---

## Strategy pillars (in priority order)

### 1. Rank the pages that already get impressions
- GSC → Queries/Pages with impressions and near-zero CTR or pos 30–70  
- Map every query to **one** primary URL (`gsc-cluster-tracking.md`)  
- Improve title, meta, H1/H2, FAQ, and internal links on that URL only  
- Soften support pages that steal impressions from the primary

### 2. Topical depth on money hubs (not new site sprawl)
Each primary should earn the query with:
- Clear inclusions (wait time, flight tracking, meet & greet, confirmed rate framing)  
- Corridor / city blocks that match search intent  
- FAQ + valid FAQ schema where useful  
- 2–4 supporting blogs that **link up** to the primary (never compete on the same H1 intent)

### 3. Authority the right way
- Consistent NAP: ALAR Chauffeur Service · 10 Fairmount Ave, Edison, NJ 08820  
- Google Business Profile hygiene (categories, services, photos, posts) if marketing owns it  
- Selective citations + digital PR (hotels, venues, chambers, travel guides)  
- Earn 1–2 relevant referring domains / month > 50 junk directories  
- Disavow **only** if clear toxic spam is harming; otherwise ignore low-DR noise

### 4. Conversion from organic landings
- Quote / book CTAs above the fold on every money page  
- Trust blocks (fleet, coverage, how booking works) without cluttering hero  
- GA4: Organic Search → key events (quote/book) tracked and reviewed weekly

### 5. Controlled expansion
Only after EWR/JFK/NJ hubs show movement:
- CT town / corridor pages that support existing CT/NY coverage  
- PHL and BOS airport depth  
- Group / Sprinter / corporate long-tail content  
- West Coast (LAX → LAS/SEA) as a second wave, not a distraction

---

## Cycle structure (Weeks 1–12 after Day 30)

> Use **weeks**, not 30 micro-days. Tell Cursor:  
> `Execute Week N from /.agent/seo-organic-next-cycle-strategy.md`

### Weeks 1–2 — Scorecard lock + impression harvest
**Objective:** Turn Day 30 data into a ranked work queue.

| # | Action |
|---|--------|
| 1 | Paste Day 30 scorecard into **Cycle B baseline** below |
| 2 | Ahrefs Site Explorer refresh (Azad): DR, organic KW, top pages, RD sample quality |
| 3 | GSC export: top 50 queries + top 30 pages (28d) |
| 4 | Build **Top 20 impression→click gaps** table (query → primary URL → action) |
| 5 | Fix any crawl regressions (404 spike, robots, sitemap, 410 spam still working) |
| 6 | Biweekly fill of `/.agent/gsc-cluster-tracking.md` |

**Deliverable:** Prioritized queue of 20 on-page edits (no new domains of content yet).

---

### Weeks 3–5 — Primary reinforcement sprint
**Objective:** Push EWR, JFK, LGA, NJ airport/chauffeur/group pages toward page 2+.

| Focus URL | Work |
|-----------|------|
| `/airports/ewr` | Gap keywords from Day 25 + new GSC queries as H2/FAQ; strengthen Edison/NJ corridors |
| `/airports/jfk` | NJ↔JFK intent; Manhattan/NJ pickup clarity; inclusions |
| `/airports/lga` | Same pattern; avoid cannibalizing airport-transportation |
| `/services/airport-transportation` | Hub for multi-airport; link out to EWR/JFK/LGA primaries |
| `/services/chauffeured-service` | Executive / reserved positioning; Tri-State coverage |
| `/services/group-transportation` | Sprinter/group intent; event/airport group angles |
| `/service-areas/new-jersey` | Support hub only — link into services + airports |

**Rules**
- Edit existing pages first; new URL only if intent cannot live on a primary  
- Update `config/seo.php` + schema with every rewrite  
- Request indexing only on changed primaries after meaningful updates

---

### Weeks 6–7 — Content support + CT / cruise depth
**Objective:** Feed primaries with blogs and corridor depth.

| # | Action |
|---|--------|
| 1 | Publish **2–3** blogs from unused bank keywords (`blog-keywords.md`) |
| 2 | Each blog: one primary money URL in first third + footer CTA |
| 3 | Update `blog-keyword-usage.md` |
| 4 | Strengthen CT corridors + cruise port if Day 18 left gaps |
| 5 | Cannibalization recheck: one URL wins each money query |

---

### Weeks 8–9 — Local authority + selective links
**Objective:** Raise trust without spam RDs.

| # | Action |
|---|--------|
| 1 | Ahrefs: sample 30 referring domains — tag `useful` / `noise` / `toxic?` |
| 2 | Outreach list refresh (20): Edison/NJ hotels, venues, chambers, airport guides, corporate mobility |
| 3 | Send **5–10** real pitches (personalized; no blast) |
| 4 | Submit/verify **5** high-trust citations (NAP exact) |
| 5 | GBP posts / Q&A if access exists (marketing) |
| 6 | Skip disavow unless toxic pattern is obvious and GSC shows issues |

**Success metric:** A few relevant links or citations — **not** higher RD count.

---

### Weeks 10–11 — Expansion wave (only if hubs moved)
**Gate:** EWR or JFK sample queries improved vs Cycle B baseline **or** organic clicks up meaningfully.

| If gate passed | Do |
|----------------|-----|
| Yes | PHL page depth + BOS light upgrade; 1–2 CT/NJ town supports; LAX CTR/meta pass |
| No | Extra 2 weeks on Weeks 3–5 primaries; do not expand |

Also:
- Competitor content-gap refresh (Ahrefs/Semrush) → add gaps to **existing** pages  
- Image SEO / speed pass on top landing pages if Core Web Vitals or GSC UX flags appear

---

### Week 12 — Cycle B scorecard + Cycle C seed
| # | Action |
|---|--------|
| 1 | Fill Cycle B scorecard (below) |
| 2 | Top 5 wins / Top 5 gaps |
| 3 | Decide Cycle C theme: deeper local, West Coast push, or conversion CRO |
| 4 | Update this file’s **Cycle C seed** notes |

---

## Weekly operating rhythm

### Every Monday (20–30 min)
- [ ] GSC Performance 7d: clicks, new queries, CTR outliers  
- [ ] Indexing: 404 / 5xx / robots spikes  
- [ ] GA Organic Search sessions + key events  

### Every 14 days
- [ ] Full `/.agent/gsc-cluster-tracking.md` log row  
- [ ] Cannibalization check on money queries  

### Once per month (Azad SEO / Ahrefs)
- [ ] Site Explorer overview: DR, organic KW, traffic, top pages  
- [ ] Referring domains sample (quality, not count)  
- [ ] 1 competitor keyword gap pass → edit primaries  

### Never
- [ ] Buy spam links / PBNs  
- [ ] Mass thin location pages  
- [ ] Duplicate spun airport articles  
- [ ] Fake rates / Uber-Lyft positioning  
- [ ] Competitor brand targeting  

---

## Cycle B baseline (fill on Week 1 from Day 30)

Filled **2026-12-19** from Day 30 scorecard. Cycle B Week 1 started **2026-12-22**.

| KPI | Day 30 / Cycle B start | Date |
|-----|------------------------|------|
| GSC clicks (28d) | 7 | 2026-12-19 (GSC Nov 19–Dec 16) |
| GSC impressions (28d) | 14.9K | 2026-12-19 |
| GSC CTR | ~0% (7 / 14.9K) | 2026-12-19 |
| GSC avg position (context only) | 71.5 | 2026-12-19 |
| GA Organic Search sessions (28d) | 12 (2.51% of 479) | 2026-12-19 (GA Nov 21–Dec 18) |
| Indexed / Not indexed | 50 / 2.12K | 2026-12-19 (GSC Pages last update 12/14) |
| EWR sample pos | 70.9 (539 impr / 1 click) | 2026-12-19 |
| JFK sample pos | 75.7 (446 impr / 0 click) | 2026-12-19 |
| LGA sample pos | 72.6 (574 impr / 0 click) | 2026-12-19 |
| LAX sample pos | 80.7 (8,373 impr / 0 click) | 2026-12-19 |
| Ahrefs DR | not refreshed this session (Dec snapshot ≈ 6) | — |
| Ahrefs organic keywords | not refreshed this session (Dec snapshot ≈ 0) | — |
| Ahrefs referring domains | not refreshed this session (Dec snapshot ≈ 722) | — |

### Top 20 impression→click gaps (Week 1)

**GSC window 2026-12-22:** Last 28 days **Nov 23–Dec 20, 2026**. Sitewide **6 clicks / 13.1K impr / 0% CTR / pos 70.9**. Day 30 lock stays the Cycle B baseline; this table is the Week 1 work queue. Sitewide top 50 queries are almost all LAX + brand `alar` (762 impr @3.2). Tri-State rows below come from primary-URL query filters. LAX stays deferred.

| # | Query / page | Impr | Clicks | Pos | Primary URL | Action |
|---|--------------|------|--------|-----|-------------|--------|
| 1 | alar | 762 | 0 | 3.2 | `/` | Day 27 phone title is live; wait recrawl. Do not chase pesticide/stock SERP noise. |
| 2 | airport transportation hpn | 83 | 0 | 76.3 | `/airports/hpn` | Deepen HPN/White Plains coverage on the existing page after EWR/JFK/LGA. Skip `hpn taxi`. |
| 3 | newark airport car service | 62 | 0 | 67.8 | `/airports/ewr` | Weeks 3–5: H2/FAQ + Edison/NJ corridors. Keep Newark blog as support. |
| 4 | pleasantville, ny airport transportation | 61 | 0 | 60.4 | `/airports/hpn` | Add Westchester corridor copy on HPN; no new town URL. |
| 5 | airport transportation north salem | 60 | 0 | 75.8 | `/airports/hpn` | Same HPN corridor block. |
| 6 | airport transportation lga | 54 | 0 | 82.3 | `/airports/lga` | Weeks 3–5: NJ pickup + inclusions. Do not let airport-transportation hub steal this query. |
| 7 | airport car service white plains | 54 | 0 | 80.6 | `/airports/hpn` | White Plains block + confirmed-rate framing. |
| 8 | jfk car service | 44 | 0 | 72.3 | `/airports/jfk` | Weeks 3–5: NJ↔JFK intent, flight tracking, meet & greet. |
| 9 | laguardia car service | 40 | 0 | 70.0 | `/airports/lga` | Match LGA / LaGuardia naming in H2/FAQ. Skip cab/taxi variants. |
| 10 | westchester airport car service | 36 | 0 | 70.7 | `/airports/hpn` | Cover Westchester synonym on HPN. |
| 11 | laguardia airport car service | 33 | 0 | 67.5 | `/airports/lga` | Same LGA primary. |
| 12 | ewr car service | 29 | 0 | 65.9 | `/airports/ewr` | Keep EWR code + Newark naming; Day 27 title already live. |
| 13 | jfk airport car service | 26 | 0 | 88.2 | `/airports/jfk` | Same JFK primary; still page 8+. |
| 14 | lga car service | 25 | 0 | 69.6 | `/airports/lga` | Same LGA primary. |
| 15 | car service to jfk airport | 24 | 0 | 84.5 | `/airports/jfk` | Pickup-to-JFK copy on JFK page. |
| 16 | `/services/wedding-limo` | 210 | 0 | 60.7 | `/services/wedding-limo` | Day 27 title live; wait recrawl before another rewrite. |
| 17 | `/airports/phl` | 527 | 0 | 68.9 | `/airports/phl` | Watch only until Tri-State hubs move. |
| 18 | `/service-areas/new-jersey` | 168 | 0 | 69.3 | `/service-areas/new-jersey` | Support hub: stronger links into EWR/JFK/LGA + chauffeur/group. |
| 19 | lax car service | 207 | 0 | 87.7 | `/airports/lax` | **Deferred** Phase 3. Do not expand LAX while Tri-State CTR is 0. |
| 20 | la car service | 188 | 0 | 63.5 | `/airports/lax` | **Deferred**. |

### Week 1 log (2026-12-22)
- Cycle B baseline remains Day 30 lock (2026-12-19).
- Fresh GSC 28d (Nov 23–Dec 20): 6 clicks / 13.1K impr / 0% / pos 70.9. Homepage 5 clicks / 895 impr @5.2. `/book-online` 2 / 60 @35.2. EWR 0 / 456 @70.4 (the Day 30 EWR click dropped out of this window).
- Top pages: LAX 7,400 @80.3; HPN 829 @74.4; PHL 527 @68.9; LGA 505 @72.2; JFK 366 @74.5; wedding 210 @60.7; NJ 168 @69.3; chauffeured 127 @71.1; airport hub 76 @72.4; group 45 @54.3.
- Indexing last update **12/18/26**: Indexed **50**, not indexed **1.62K**. 404 **128** (Day 30 was 187); robots **1,450** (was 1,872); crawled-not-indexed **3**; 5xx 0; 403 0. No crawl regression.
- Live crawl: robots + sitemap index/child maps 200; 9 primaries still 200 / `index, follow` / Day 27 titles. `/wp-admin`, `/shop`, `/xmlrpc.php` return 410. `/wp-login.php` was 404 because the spam regex missed the `.php` suffix — regex updated in `routes/web.php`. **Live re-check 2026-12-22 after cPanel pull:** `/wp-login.php` returns **410 Gone**.
- Ahrefs: MCP unavailable this session. DR/KW/RD stay at the December snapshot.
- GSC Request indexing completed for remaining Day 27 primaries: airport hub, chauffeured-service, group-transportation.
- **Next:** Weeks 3–5 primary reinforcement. Do not start new blogs or LAX rewrite yet.

### Monday check + Weeks 3–5 start (2026-12-28)
- GSC 7d **Dec 20–26**: **2 clicks / 1.13K impr / 0.2% CTR / pos 60.2**. Clicks: homepage 1 / 165 @3.4 and `/book-online` 1 / 2 @12.0. Days: Dec 21 and Dec 25.
- GSC 28d **Nov 29–Dec 26**: **5 clicks / 10.3K / 0% / pos 68.5**. Homepage 4 / 864 @4.4. `/book-online` 2 / 50.
- Gate URLs still **0 clicks**. 7d pages: EWR **0 / 1 @6.0**; JFK **0 / 17 @57.5**; LGA **0 / 18 @62.4**. 28d pages: EWR **0 / 298 @69.4**; JFK **0 / 231 @70.8**; LGA **0 / 339 @71.2**. Query clusters 28d: newark **0 / 214 @69.8**; ewr **0 / 95 @65.9**; jfk **0 / 278 @68.6**; lga **0 / 135 @71.7**. 7d newark queries collapsed to **0 / 2**.
- Indexing last update **12/25/26**: Indexed **50**, not indexed **1.11K**. 404 **117**; robots **953**; 5xx **0**; crawled-not-indexed **3**.
- URL Inspection: EWR / JFK / LGA indexed. Last crawl still **Dec 19, 2026**. SERP titles: EWR and LGA Day 27 titles live; JFK SERP is showing the H1, not the Day 27 meta title.
- GA **Dec 21–27**: Organic Search **4** sessions / **0** key events. GA **Nov 30–Dec 27**: Organic Search **10** / 543 sessions / **0** key events.
- Weeks 3–5 started on local primaries: EWR/JFK/LGA H2+FAQ, JFK H1 aligned to NJ intent, hub/NJ/chauffeur/group anchors including remaining corridor/list links. Live pull still required before Request indexing. LAX, new blogs, ads, and GMB unchanged.

---

## Cycle B scorecard (Week 12)

| KPI | Cycle B start | Week 12 | Δ |
|-----|---------------|---------|---|
| GSC clicks (28d) | | | |
| GSC impressions (28d) | | | |
| GSC CTR | | | |
| GA Organic sessions (28d) | | | |
| EWR sample pos | | | |
| JFK sample pos | | | |
| LAX sample pos | | | |
| Ahrefs organic keywords | | | |
| Ahrefs DR | | | |

### Wins / gaps
| Top 5 wins | Top 5 remaining gaps |
|------------|----------------------|
| | |
| | |
| | |
| | |
| | |

### Cycle C seed (fill at Week 12)
- Theme:
- Must-keep URLs:
- Stop doing:
- First 2 weeks of Cycle C:

---

## Ahrefs playbook for this cycle (Azad shared premium)

Use **Site Explorer** on `alarchauffeurservice.com` monthly:

1. **Overview** — DR, organic KW, traffic, RD/BL ratio (flag if still ~1:1)  
2. **Organic keywords** — any new terms → map to primaries  
3. **Top pages** — which URLs Ahrefs attributes traffic to (should match GSC primaries)  
4. **Referring domains** — sample quality; ignore mass low-DR spam  
5. **Competitors** (from `competitors.md`) — Content gap / keyword gap → H2/FAQ on **existing** pages  

Do **not** burn daily report quota on vanity checks. Cap: ~1 full domain dig + 2 competitor peeks per month unless diagnosing a drop.

---

## Ask Cursor prompts

- `Start Week 1 from /.agent/seo-organic-next-cycle-strategy.md using Day 30 scorecard from /.agent/seo-organic-daily-plan.md`
- `Execute Weeks 3–5 primary reinforcement for EWR/JFK; follow /.agent/seo.md and cluster map`
- `Build Top 20 GSC impression gaps and map to primaries per next-cycle strategy`
- `Ahrefs monthly dig for alarchauffeurservice.com — quality RD sample + organic KW; no spam link plan`

---

## Relationship to the first 30 days

| First 30 days | This cycle |
|---------------|------------|
| Stop crawl waste | Keep hygiene; don’t reopen spam gates |
| Rewrite Tri-State money pages | Reinforce + rank those same URLs |
| First blogs + LAX wave | Support blogs + gated expansion |
| First Ahrefs gap/outreach | Quality authority; ignore RD vanity |
| Day 30 scorecard | Cycle B baseline → Week 12 scorecard |

**Bottom line:** First month builds a clean, sellable site. This cycle makes Google **choose** those pages — by harvesting impressions, deepening hubs, and earning real local trust instead of fake link volume.
