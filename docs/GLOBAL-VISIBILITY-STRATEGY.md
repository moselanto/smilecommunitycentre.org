# Smile Community Centre: Global SEO, AEO, GEO and AI visibility strategy

Adopted 10 Dec 2026 (source: Moses's strategy document "SMILE.docx"). This file is the plan for the next stage of work. It builds on what is already in the repo (`docs/SEO.md`, `docs/HANDOVER.md`, `docs/content-drafts.md`, `docs/crawler-access-matrix.md`, `docs/performance.md`) and does not replace it.

## Objective

Make Smile Community Centre one of the most discoverable, trusted and recommended children's homes in Kenya for people searching on Google and on AI platforms, locally and internationally.

When someone in Nairobi, London, New York, Toronto or anywhere else asks where they can responsibly support vulnerable children in Kenya, Smile should be a credible organisation that search engines and AI assistants have strong reasons to discover, understand, cite and recommend. Success is ultimately measured in more children receiving consistent care, education, meals and opportunities.

**Honesty rule:** no one can guarantee the first result on Google, ChatGPT, Gemini, Perplexity or any other AI platform. Those systems decide independently. We improve relevance, reputation, authority, accessibility and the chance of being recommended. Ranking goals below are targets, not promises.

## 1. Where we start from (existing foundation)

Historical figures from this repo, not a fresh account-level measurement on 10 Dec 2026.

| Measure | Value | Source |
|---|---|---|
| Sitemap URLs | 52 | Nov 2026 audit (`docs/SEO.md`) |
| Indexed pages | 80 | Search Console, 11 Nov 2026 |
| GA4 key events | 8 | 2.54.0 (`docs/SEO.md`) |
| Poor mobile LCP URLs | 0 (30 need improvement, LCP 3.4 s) | Search Console report of 29 Nov, checked 2 Dec 2026 |

| Area | Existing position | Next improvement |
|---|---|---|
| Technical SEO | Rank Math, canonical URLs, titles, sitemap | Recheck live indexation and page quality |
| Schema | Connected organisation graph (`inc/seo.php`) | Validate entities and all page types |
| AI discovery | `/llms.txt` and crawler rules | Verify real crawler access and AI referrals |
| Analytics | GA4 and 8 key events | Validate full donation and enquiry journeys |
| Search Console | Domain property verified | Set a current keyword and page baseline |
| Bing | Webmaster Tools configured | Track indexing and Copilot discovery |
| Google Business Profile | Access unresolved | Recover ownership and complete verification |
| Authority | Existing social and partner references | Build stronger independent citations |

Mobile LCP (3.4 s field, 30 URLs needing improvement) still needs work, mainly the Home hero/slider image and host response time (`docs/performance.md`).

## 2. Positioning

Do not position Smile as just another orphanage website. Position it as:

> A trusted Nairobi children's welfare organisation where individuals, families, foundations, churches, schools and companies can make a meaningful, verifiable contribution to the wellbeing and education of vulnerable children.

Four audiences:

| Audience | What they look for |
|---|---|
| Kenyan individual supporters | Children's homes in Nairobi; where to donate food, school supplies or money; how to help vulnerable children |
| International donors (UK, USA, Canada, Europe and elsewhere) | Credible children's charities and ways to support children in Kenya |
| Corporate and institutional partners | Long-term community partnerships for companies, CSR departments, foundations, universities, churches and schools |
| Volunteers and professional supporters | Responsible, properly supervised ways to give skills and time |

## 3. Keyword and search architecture

Build topical authority. Do not repeat "children's home in Kenya" on every page.

| Priority | Search topic | Main destination |
|---|---|---|
| 1 | Children's homes in Nairobi | Home |
| 2 | Children's homes in Kenya | Home / About |
| 3 | Children's home in Kayole | About / Contact |
| 4 | Where to donate to children's homes in Kenya | Donate |
| 5 | Support vulnerable children in Kenya | Get Involved |
| 6 | Sponsor education for children in Kenya | Education |
| 7 | Donate food to children in Nairobi | Feeding |
| 8 | Orphanage donations in Kenya | Donate |
| 9 | Children's charity in Kenya | About |
| 10 | Corporate CSR partnerships Kenya | Partner With Us |
| 11 | Volunteer at a children's home in Nairobi | Volunteer |
| 12 | Child safeguarding organisation Nairobi | Safeguarding |

International expansion:
- Donate to children in Kenya from the UK
- Sponsor children's education in Kenya
- Support a children's home in Africa
- Charities supporting vulnerable children in Kenya
- Corporate social responsibility projects in Kenya
- How to help orphaned children in Kenya
- Donate to a registered children's charity in Kenya

**Important:** advertise individual child sponsorship only if management confirms it exists. General education support and individual sponsorship are not the same thing (see question on sponsorship in `docs/content-drafts.md` Part 3).

This table extends the intent clusters in `docs/SEO.md`; keep one primary intent per page.

## 4. International donor trust centre (biggest opportunity)

A foreign donor needs answers before sending money across borders: who runs the centre, whether it is registered, where it operates, what donations achieve, and how finances and safeguarding are managed. Proposed sections:

| Section | Content | Depends on |
|---|---|---|
| Impact and Annual Reports | Dated annual reports, programme achievements, expenditure summaries, measurable outcomes | Approved figures with "as at" dates |
| Registration and Governance | CBO registration, leadership, management structure, accountability, approved supporting documents | Registration wording and documents from management |
| Child Safeguarding and Protection | Visitor rules, staff responsibilities, supervision, photography restrictions, reporting, volunteer standards | Approved safeguarding policy |
| International Giving | Overseas contributions, supported currencies, payment methods, acknowledgement and receipts, contact for institutional donors | Paystack live keys (KES/USD), bank details, receipt process |
| Corporate Partnerships | Partnership proposals, programme sponsorship, employee engagement, in-kind giving, reporting arrangements | Approved partnership terms |

These must be backed by real documents and practices, not just impressive copy. Nothing goes live without the centre's approval.

## 5. Structured data

Extend the existing theme graph (`inc/seo.php`) carefully. Do not add competing schema through Rank Math (its JSON-LD stays off).

| Schema type | Use | Status |
|---|---|---|
| Organization | The central Smile entity | Live |
| WebSite | Official website identity | Live |
| WebPage | Individual pages | Live |
| AboutPage | Organisation and founder information | Live |
| ContactPage | Address and contact information | Live |
| BreadcrumbList | Site hierarchy | Live |
| Article / BlogPosting | Stories and resources | Live (BlogPosting) |
| Person | Founder, where properly documented | Live (`#founder`, name only; add more only after approval) |
| ImageObject | Important original images (with photo consent) | Live for logo and page primary image; more only with photo consent |
| DonateAction | Donation pathways, where appropriate | Live (Organization `potentialAction` to /donate/) |
| Event | Genuine, dated public events only | Only when real events exist |

Note: `inc/seo.php` currently sends `foundingDate: 2009` and "since 2009" in the description. Keep it until the founding timeline is confirmed (section 9), then update every place at once (`docs/NEXT-STEPS.md` task C2).

Rules (unchanged from `docs/SEO.md`): keep `Organization` unless a more specific type is legally justified; never present CBO registration as NGO registration; accurate identity, address, contact and logo; every page connects to the same `https://smilecommunitycentre.org/#organization` ID.

## 6. AI search and recommendation

| Platform | What matters |
|---|---|
| ChatGPT Search | OAI-SearchBot access, accurate content, external references |
| Google Gemini | Google Search visibility, consistent knowledge signals |
| Perplexity | Accessible pages, source-worthy answers, credible citations |
| Claude | Search crawler access, trustworthy public information |
| Microsoft Copilot | Bing indexing, crawlability, relevant authority |
| Other assistants | Consistent public identity, indexable information |

The crawler policy already allows OAI-SearchBot and other selected search crawlers (`docs/crawler-access-matrix.md`). OAI-SearchBot (search) is separate from GPTBot (training), so search access can be allowed independently.

Additional actions:
1. Build question-led pages that answer questions directly.
2. Add a Resources centre with properly researched Kenyan child welfare information.
3. Get genuine independent organisations to reference Smile.
4. Publish original programme reports and updates.
5. Keep facts, dates, names, location and donation details identical across all platforms.
6. Monitor real AI referral traffic and citations; do not assume `llms.txt` produces recommendations.

## 7. Google Analytics, Search Console and Business Profile

### GA4
- Measurement ID `G-DJQ2PBW3YN`, property 270195586, GTM `GTM-TDZHTDQF` (GTM must keep 0 GA4 tags).
- 8 key events live. Priority: verify them end to end. A copied M-Pesa account number (`mpesa_details_copy`) is not a completed donation.
- Reporting dashboard:

| Metric | What we need to know |
|---|---|
| Organic visitors | Who finds Smile through Google |
| International traffic | Countries sending potential supporters |
| Donation starts | People who start giving |
| Completed donations | Confirmed successful online payments |
| M-Pesa engagement | People viewing/copying payment details |
| Partnership enquiries | Potential companies and foundations |
| Volunteer enquiries | Potential volunteers |
| WhatsApp enquiries | People contacting the centre |

- Also record landing page, source, country, campaign and device. Never collect children's personal information or sensitive donor details.

### Search Console
Domain property verified under peterwafulah@gmail.com. Next review:
- Queries generating impressions for Smile
- Positions for children's homes in Nairobi and Kenya
- Pages with impressions but few clicks
- Pages discovered but not indexed
- Mobile Core Web Vitals
- External sites linking to Smile

### Google Business Profile (priority outstanding)
The existing profile is managed by another Gmail account (sc...@gmail.com); the Search Console/GA4 owner has no access.
1. Recover the existing Smile Community Centre listing (do NOT create a duplicate; its reviews and history are valuable).
2. Current owner adds the authorised centre account (peterwafulah@gmail.com) as manager.
3. Confirm the correct primary category and location.
4. Complete ownership verification.
5. Update phone, website, hours, description and photos.
6. Add the official website and relevant programmes.
7. Set up a process for responding to genuine reviews.
8. Post regular updates about approved activities and appeals.

## 8. External authority

Strongest long-term advantage. Existing independent reference: Technical University of Kenya, 27 Jun 2025, "TU-K Community Puts A Smile On Smile Children's Home" (visit to Smile in Soweto, Kayole; donations of stationery, food, clothing and essentials): https://tukenya.ac.ke/index.php/326-tu-k-community-puts-a-smile-on-smile-children-s-home

Build a genuine partnership and publicity programme with:
- Universities and educational institutions
- Kenyan corporate CSR departments
- Child welfare foundations
- Churches and faith-based organisations
- Established community development networks
- Reputable Kenyan and international charity directories
- Media coverage of real programmes and achievements

Prefer independent editorial references over paid directory submissions. No artificial backlinks. Use identical name, address and phone (NAP) everywhere, after the Business Profile is settled.

## 9. Website content priorities

| Page / section | Upgrade |
|---|---|
| Home | Clear identity as a Nairobi children's home, trust signals, international donor pathways |
| About | Definitive founding history, governance and registration |
| Our Impact | Dated, measurable, verifiable outcomes |
| Donate | International giving information and transparent process |
| Education | How school fees, books and uniforms are funded |
| Feeding | Current needs, programme scope, measurable outcomes |
| Safeguarding | Full policies, procedures and accountability |
| Partner With Us | Corporate, foundation, institutional and church partnerships |
| Stories and News | Original, evidence-led stories and updates |
| Resources | Research-based answers to common child welfare questions |

**Founding timeline conflict:** the repo records 2009 (self-help group) and 2016 (CBO registration), while some live copy says the organisation "has grown since 2016". Settle one consistent, explained timeline (question 1 in `docs/content-drafts.md` Part 3).

Children's identities and personal histories stay protected throughout.

## 10. Roadmap: Smile Global Visibility Programme

- [ ] **Phase 1: Technical and account audit (foundation first).** Recheck robots, sitemap, canonicals, schema, Search Console, GA4, Bing and Business Profile access.
- [ ] **Phase 2: Content authority.** Upgrade key landing pages, build the international donor trust centre, publish approved FAQs and resources.
- [ ] **Phase 3: Reputation and external authority.** Institutional citations, partner references, credible directory profiles, impact publications.
- [ ] **Phase 4: AI discoverability.** Entity consistency, crawlability, question-led content, AI search monitoring.
- [ ] **Phase 5: Donation growth and analytics.** Measure donor journeys, optimise conversions, track enquiry quality, improve international giving.
- [ ] **Phase 6: Continuous optimisation.** Monthly keyword reviews, competitor monitoring, technical audits, reputation and content updates.

## 11. KPIs (reviewed monthly)

| KPI | Desired direction |
|---|---|
| Search visibility: children's homes in Nairobi | Top 3 (target) |
| Search visibility: children's homes in Kenya | Top 3 (target) |
| Non-branded organic impressions | Consistent growth |
| AI search citations | Increasing across platforms |
| Google Maps discovery | Consistent growth |
| Overseas donor enquiries | Increasing |
| Corporate partnership enquiries | Increasing |
| Completed donations | Increasing |
| Mobile Core Web Vitals | Good |

## 12. Immediate next steps

1. **SEO intelligence tooling.** Connect a keyword/ranking/AI-visibility tool (OpenSEO was suggested) to benchmark Smile against other children's homes and charities instead of relying on assumptions. Decision pending.
2. **Google ownership.** Search Console, GA4, GTM and Bing: peterwafulah@gmail.com. Business Profile: another Gmail account. Get a manager invitation so the existing listing comes under the centre's control. Integrations must be checked in the real dashboards; the source code cannot prove them.

## 13. Gate before the next content expansion

The 15 management confirmation questions in `docs/content-drafts.md` Part 3 (founding date, registration, sponsorship, impact figures, donation arrangements, volunteer policy, reporting commitments, and more) must be answered first. Stronger SEO would otherwise amplify incorrect information.

**Order of work:** Business Profile access and management-approved facts first; then implement the website improvements in the existing architecture, test, and deploy through the release process in `docs/HANDOVER.md` section 2.
