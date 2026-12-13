# NEXT STEPS: the task list for the next AI agent or developer

Written 10 Dec 2026, 20:45 EAT (Nestor / Town). Live: theme **2.54.0** / Core **1.6.2**.

**How to use this file**
1. Read `AGENTS.md` (rules + work log), `docs/HANDOVER.md` (state + release steps) and `docs/GLOBAL-VISIBILITY-STRATEGY.md` (the plan these tasks come from).
2. Pick the first open task in section B that is not blocked. Section A items need people, not code: ask for them, do not guess.
3. When you finish a task: tick its box here, add the date and a one-line result, add a dated line to the `AGENTS.md` work log, and update `docs/HANDOVER.md` if the state changed.
4. Code changes follow the release flow in `docs/HANDOVER.md` section 2 (version bump, build zip, CHANGELOG, commit to `main`, upload, clear cache, PageSpeed x3).

**Hard rules (from AGENTS.md and the strategy)**
- No new public site wording, facts or figures without the centre's approval. Drafts go in `docs/`, marked DRAFT, with `[CONFIRM: ...]` where a fact is missing.
- Never publish children's names, locations or identifying details. No secrets in code. No invented facts in schema.
- Never call Smile an NGO (it is a registered CBO). No "best/largest/official" claims. No bought links or fake listings.
- Do not create a second Google Business Profile; recover the existing one.
- GTM `GTM-TDZHTDQF` must keep 0 GA4 tags (the theme's gtag already sends GA4; a GTM tag would double count).
- Rank Math values typed by hand override `demo/pages.json`: change both.

---

## A. Blocked on people (ask; do not work around)

| # | What is needed | From whom | Unblocks |
|---|---|---|---|
| A1 | **Google Business Profile access.** The current manager (sc...@gmail.com) adds peterwafulah@gmail.com as manager, or the centre confirms no profile exists. | Profile owner / Peter | B10, C5, C6 |
| A2 | **Answers to the 15 questions** in `docs/content-drafts.md` Part 3 (founding year 2009 vs 2016, registration wording, Sunday hours, Instagram handle, sponsorship, food list, feeding figure, child count "as at", card/bank giving, receipts, international platforms, safeguarding sentence, Resources location, reviewer, approval of Q&A + Articles 1-3). | Centre management (decisions contact in HANDOVER) | C1-C4 |
| A3 | **Launch confirmations** in `docs/known-limitations.md` (child count, founder spelling Margret/Margaret, M-Pesa Paybill 247247 / account 147516 + account name, volunteer fee/status, testimonials, WhatsApp hours, consent for 24 "pending-review" photos, Privacy Policy, giving amounts). | Centre management | C1, C3 |
| A4 | **Paystack live keys** for KES and USD card giving (`docs/paystack-donations.md`). | Centre / Paystack account holder | B6 (donation events), C3 |
| A5 | **SEO intelligence tool decision:** connect a keyword / rank-tracking / AI-visibility tool (OpenSEO was suggested) or confirm manual tracking only. | Moses / Peter | B3 automation |
| A6 | **Dashboard access for the agent** (Search Console, GA4, Bing as peterwafulah@gmail.com). Without it, B2, B3 and B6 can only be prepared, not run. | Peter | B2, B3, B6 |
| A7 | **CDN decision:** put Cloudflare (free) in front of VivaWebHost, or not. Needs DNS access. | Owner / host | B4 option 4 |

**Known fact conflict already in the live code:** `inc/seo.php` sends `foundingDate: 2009` and the Organization description says "since 2009", while some page copy says 2016. Do not change either until A2 question 1 is answered; then fix every place at once (task C2).

---

## B. Can be done now by an AI agent or developer

### B1. Phase 1 technical audit of the live site
- [ ] **Do:** fetch `/robots.txt`, `/sitemap_index.xml`, `/llms.txt` and every sitemap URL (one at a time; the host rate-limits). For each URL record: HTTP status, redirects, canonical, meta robots, title + length, description + length, H1 count, JSON-LD types and whether it parses. Validate 5 sample pages (Home, About Us, Donate, one programme page, one story) in the Schema.org validator and Google Rich Results Test. Run `bash scripts/check-old-urls.sh https://smilecommunitycentre.org`.
- **Check also:** every page's graph points to `https://smilecommunitycentre.org/#organization`; no Rank Math JSON-LD appears; no staging links (`topnotchmall.co.ke`) remain.
- **Output:** `docs/audit-2026-12.md` (table per URL + list of issues), then fix code issues through the release flow.
- **Done when:** all sitemap URLs 200 with one H1, unique title/description, self-canonical, valid JSON-LD; old-URL check passes.

### B2. Search Console baseline (needs A6)
- [ ] **Do:** in the domain property, export the last 3 months: top queries, top pages, countries, devices. Record impressions, clicks, CTR and average position for the 12 priority topics in `docs/GLOBAL-VISIBILITY-STRATEGY.md` section 3 (and the 7 international terms). List pages with impressions but CTR under 1%, "Discovered/Crawled - not indexed" pages, and the top linking sites.
- [ ] Click **Validate fix** on the 404 group (`/shop/`, `/cart/` now 301). Do NOT validate the "LCP longer than 2.5s" issue until B4 is done.
- **Output:** `docs/search-baseline.md` (dated). This is the starting point for the KPIs in strategy section 11; re-run monthly (D1).

### B3. Bing and Copilot baseline (needs A6)
- [ ] **Do:** in Bing Webmaster Tools record indexed pages, sitemap status, crawl errors, top queries, backlinks; check IndexNow submissions are arriving. Add to `docs/search-baseline.md`.

### B4. Mobile LCP under 2.5 s (Core Web Vitals)
State: field LCP 3.4 s on 30 mobile URLs (report of 29 Nov), lab Home mobile LCP 2.7-3.0 s. Options, in order (details in `docs/performance.md`):
- [ ] 1. Home hero/slider image: check its real rendered size on a 390px phone, serve a smaller mobile source (e.g. 640-800w AVIF/WebP), keep `fetchpriority="high"` preload only for the first slide (`inc/slider.php`, `inc/performance.php`).
- [ ] 2. Shrink the inline critical CSS further (about 89 KB inline on Home) (`scripts/build-critical-css.py`, `scripts/purge-front-css.py`).
- [ ] 3. Load Elementor per-page CSS async where critical CSS covers it.
- [ ] 4. Server: confirm WP Super Cache is serving cached HTML (TTFB under 0.8 s); propose Cloudflare (A7).
- [ ] 5. Add width/height to the unsized Home images `wp-image-1048` / `wp-image-1053` in Elementor (removes the PageSpeed hint).
- **Measure:** PageSpeed mobile, 3 runs per change, logged in `docs/performance.md`. Field data takes about 28 days to move.
- **Done when:** Search Console mobile shows Good for the group; then click Validate fix on the 2.5 s issue.

### B5. Keyword map vs current titles and descriptions
- [ ] **Do:** compare each page's title/description (`demo/pages.json` AND the hand-typed Rank Math fields) against the 12 priority topics. Propose changes in a table in `docs/search-baseline.md`.
- **Rule:** wording changes that only reorder existing approved facts may ship; anything adding a claim waits for approval. Keep one primary intent per page; no keyword stuffing.

### B6. GA4: verify every key event and build the reporting view (needs A6; donation events need A4 or Paystack test mode)
- [ ] Verify `donation_start` and `donation_complete` with a Paystack test-mode payment, and `partner_enquiry` / `enquiry_submit` with a test submission, in DebugView (`?smile_ga_debug=1`, logged out).
- [ ] Remember `mpesa_details_copy` is engagement, not a completed donation. Report it separately.
- [ ] Build a GA4 Exploration or Looker Studio report with: organic visitors, international traffic by country, donation starts, completed donations, M-Pesa engagement, partnership / volunteer / WhatsApp enquiries; dimensions landing page, source/medium, country, campaign, device.
- [ ] Add a custom channel group "AI assistants" matching referrers `chatgpt.com`, `chat.openai.com`, `perplexity.ai`, `gemini.google.com`, `copilot.microsoft.com`, `claude.ai`.
- **Rule:** no children's data, no donor names/emails/phones in any event parameter.
- **Output:** event status table updated in `docs/SEO.md`; report link noted in `docs/HANDOVER.md`.

### B7. Schema review (no new facts)
Already live in `inc/seo.php`: Organization (with founder Person `#founder`, DonateAction, logo ImageObject, sameAs), WebSite + SearchAction, WebPage/AboutPage/ContactPage/CollectionPage, BreadcrumbList, BlogPosting, primaryImageOfPage. The FAQ page is deliberately typed WebPage.
- [ ] Validate (part of B1) and fix any errors.
- [ ] Confirm `sameAs` only lists official, confirmed profiles (Instagram handle is unconfirmed: A2 question 4).
- [ ] Do not add Event, Dataset, rating or new Person details until real, approved data exists. FAQPage schema only where Q&A is visible on the page and approved (C1).

### B8. AI visibility monitoring
- [ ] Create `docs/ai-visibility-log.md` with a fixed prompt set, run monthly in ChatGPT (search on), Gemini, Perplexity, Copilot and Claude, recording whether Smile is mentioned or cited and which URL. Suggested prompts: "children's homes in Nairobi I can donate to", "how can I support a children's home in Kenya from the UK", "children's home in Kayole", "volunteer at a children's home in Nairobi", "CSR partnership with a children's charity in Kenya", "what is Smile Community Centre".
- [ ] Check host access logs (cPanel > Raw Access / Visitors) for OAI-SearchBot, PerplexityBot, Claude-SearchBot, Bingbot and Googlebot hits; confirm none get 403/429 from the host firewall (`docs/crawler-access-matrix.md`).
- [ ] Check `/llms.txt` (`inc/ai-discovery.php`) lists only verified facts and the current key pages.

### B9. Draft the international donor trust centre (DRAFT only, not published)
- [ ] Add **Part 4** to `docs/content-drafts.md` with drafts for: International Giving, Registration and Governance, Impact and Annual Reports, Safeguarding (expanded), Corporate Partnerships. Reuse existing pages where they exist (Safeguarding, Partner With Us, Our Impact, Donate) rather than creating duplicates. Mark every missing fact `[CONFIRM: ...]`, and list the documents the centre must supply (registration certificate, safeguarding policy, latest annual report/accounts, partnership terms).
- **Done when:** drafts are ready to send to the centre for approval alongside A2.

### B10. External authority plan
- [ ] Create `docs/authority-targets.md`: researched list (with URLs) of Kenyan universities, corporate CSR programmes, child-welfare foundations, churches, community networks, reputable Kenyan and international charity directories and local media. Note eligibility and what each needs.
- [ ] Existing independent reference: Technical University of Kenya, 27 Jun 2025 ("TU-K Community Puts A Smile On Smile Children's Home"). Draft (do not send) a friendly note asking TU-K to link to the official site.
- [ ] Directory submissions wait for A1 so name, address and phone are identical everywhere.
- **Rule:** editorial references over paid listings; outreach is sent by people at the centre or Pimofy, not by the agent, unless explicitly asked.

### B11. Resources article drafts 4-20
- [ ] Draft the outlined articles in `docs/content-drafts.md` Part 2 (Kenyan sources such as the Children Act 2022 and the National Care Reform Strategy 2022-2032 for 14-16). Drafts only; 14-16 need the reviewer from A2 question 14.

---

## C. After the approvals arrive (publish phase)

- [ ] **C1.** Publish approved Q&A blocks on the 10 pages and Articles 1-3 (Resources location per A2 question 13). FAQPage schema only where the Q&A is visible.
- [ ] **C2.** Settle the founding timeline everywhere at once: `inc/seo.php` (`foundingDate`, description), `/llms.txt` (`inc/ai-discovery.php`), `demo/pages.json`, Rank Math fields, About/Founder pages, Google Business Profile and directory listings.
- [ ] **C3.** Publish the trust-centre pages from B9 with the supplied documents; add the child count with its "as at" date if approved; International Giving after Paystack live keys (A4).
- [ ] **C4.** Update `docs/SEO.md` "Verified organisation facts" with every newly confirmed fact.
- [ ] **C5.** Google Business Profile: confirm primary category and location, verify ownership, update phone, website, hours, description, photos and programmes; set a review-response routine; post approved updates.
- [ ] **C6.** Directory and partner listings with identical NAP (B10 list).
- [ ] **C7.** Re-run B1 after each content release; re-submit changed URLs (IndexNow does this automatically for posts/pages).

---

## D. Recurring (Phase 6: continuous optimisation)

- [ ] **D1. Monthly (first week):** Search Console + Bing numbers vs `docs/search-baseline.md`; KPI table from strategy section 11; AI prompt log (B8); GA4 report (B6); Core Web Vitals; broken links / old-URL check. Write a dated summary at the end of `docs/search-baseline.md`.
- [ ] **D2. After every release:** HANDOVER section 2 steps, PageSpeed x3, CHANGELOG, AGENTS.md work log, tick items here.
- [ ] **D3. Quarterly:** competitor check for the 12 priority topics (other Nairobi children's homes and charities), refresh `docs/authority-targets.md`, refresh Google rating/count in Centre details (it does not update automatically).

---

## E. FAQ Knowledge Centre: deploy, confirm facts, and the off-site work to reach top positions (added 13 Dec 2026)

On-site work is built (2.55.0 / Core 1.7.0, `docs/FAQ-KNOWLEDGE-CENTRE.md`). Ranking first for "children's home Nairobi/Kenya" and being recommended by Maps and AI assistants now depends mostly on the items below. Nobody can guarantee position 1; these are the signals that drive it.

- [ ] **E1. Deploy 2.55.0 / Core 1.7.0** after a full cPanel backup (`docs/FAQ-KNOWLEDGE-CENTRE.md` section 8). Do not click "Apply latest design". Then request indexing for Home, /faq-page/ and the 7 new URLs.
- [ ] **E2. Confirm the gated facts** in Tools > Smile facts (section 7 of the FAQ doc): Children Act 2022 s.71 admission wording (safeguarding lead), CCI registration and exact designation (never "government rescue centre"), "more than 300" feeding figure, monthly card giving (Paystack live keys), individual sponsorship, TU-K article URL. Also answer founding 2009 vs 2016 wording, Sunday office hours, M-Pesa account name, Mzesa address wording for listings (same as A2/A3).
- [ ] **E3. Google Business Profile (biggest lever for "near me" and Maps; 3,360 "near me" impressions at ~1% CTR).** The sc...@gmail.com manager adds peterwafulah@gmail.com (Owner or Manager); do not create a second profile. Then: address from "Mzesa, Nairobi" to the full site wording (Mzesa, Soweto-Kayole, near Donholm Phase 8, Nairobi) with the map pin checked; primary category "Children's home" (secondary: Orphanage, Non-profit organisation, Charity); hours exactly as confirmed in E2; website https://smilecommunitycentre.org/ with UTM `?utm_source=google&utm_medium=organic&utm_campaign=gbp`; description from the Home intro; services = the 5 programmes; photos only with consent (no identifiable children: buildings, meals, activities from behind, staff who agree).
- [ ] **E4. Reviews (4.7 from 113):** reply to every review, oldest unanswered first (thank by first name, no child details); ask visitors, volunteers, partners and donors for an honest review with the Business Profile review link after each visit. Never pay for, gate or script reviews. Update Centre details > Google reviews count afterwards.
- [ ] **E5. Bing Places and Apple Business Connect:** import/claim the listing with identical name, address, phone (0721 318 869), website, hours and category. Bing Places feeds Copilot and ChatGPT search; Apple feeds Siri and Apple Maps.
- [ ] **E6. Consistent NAP everywhere:** Facebook page (20 of the 52 links), Idealist, Benevity, GlobalGiving-type and Kenyan charity directories, netzkraft.net, any church/university partner pages: same name "Smile Community Centre Children's Home", address, phone, email info@smilecommunitycentre.org and website. Remove or correct any listing still pointing to topnotchmall.co.ke (8 links).
- [ ] **E7. Third-party mentions:** ask TU-K to link its 27 June 2025 article to https://smilecommunitycentre.org/ and add the URL in Tools > Smile facts; seek editorial mentions from partners (Rotary, Thrive Kenya, Lift the Children, universities, churches, local media). Editorial over paid; outreach by the centre or Pimofy.
- [ ] **E8. Bing Webmaster Tools:** submit the new URLs, check IndexNow arrivals, record Bing/Copilot queries in `docs/search-baseline.md`.
- [ ] **E9. Search Console:** retry Request indexing for /safeguarding/ (failed twice on 13 Dec with a Google-side error); check the 7 new URLs are indexed within 2-3 weeks; validate the 404 group.
- [ ] **E10. Mobile LCP 3.4 s -> under 2.5 s** (task B4): smaller first-slide image for phones, leaner inline critical CSS, confirm WP Super Cache TTFB under 0.8 s, Cloudflare decision (A7). Then "Validate fix" on the 2.5 s issue.
- [ ] **E11. Monthly measurement** per `docs/FAQ-KNOWLEDGE-CENTRE.md` section 9 (Search Console queries/pages, GA4 landing pages and AI referrals, 10 AI-assistant prompts logged in `docs/ai-visibility-log.md`).
- [ ] **E12. Story links:** add a sentence linking to the matching new page in the posts what-you-need-to-know-about-childrens-homes-in-nairobi, orphanages-in-nairobi and how-to-sponsor-a-child-in-kenya...; paste `demo/post-seo.json` titles into Rank Math where those posts have hand-typed values.

## Progress log for this file

- 13 Dec 2026: section E added with the FAQ Knowledge Centre release (2.55.0 / Core 1.7.0, built, not deployed). B5 (keyword map vs titles) and B7 (schema review for FAQ) addressed for the pages the repo controls; C1 partly superseded (FAQ answers live in `demo/knowledge-centre.json`, unconfirmed facts gated).

- 10 Dec 2026: file created from `docs/GLOBAL-VISIBILITY-STRATEGY.md`, `docs/HANDOVER.md` section 4, `docs/content-drafts.md` Part 3, `docs/known-limitations.md` and `docs/performance.md`. Nothing in B started yet.
