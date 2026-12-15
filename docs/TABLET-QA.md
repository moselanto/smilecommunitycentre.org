# Tablet QA - smilecommunitycentre.org

Record of tablet reviews (768-1024px), newest first. Phones: docs/MOBILE-QA.md. Desktop: docs/DESKTOP-QA.md.

## 2026-12-15 - release 2.64.0

### Method
- docs/tools/prop.py on all 60 sitemap URLs (29 pages, 19 posts, 12 categories) at 768px (iPad portrait size) and 820px (iPad Air), Android tablet user agent, lazy images forced to load.
- Checks: tall photo strip, heavy crop, distorted image, image taller than 1.35 screens, squeezed headline (under 55% of the screen, 4+ lines), narrow paragraph (under 260px, 6+ lines), stacked half-width columns (Elementor columns wrapped onto rows but still under 70% of the container), empty gap in a card (more than 100px between content blocks or 120px under the last one).
- Every flag checked by measuring the layout and by before/after element screenshots.

### Found and fixed
| Issue | Pages | Fix |
|---|---|---|
| Columns wrapped but stayed half width, right half of the screen empty | /donate/, /volunteer/ (2 sections), /contact-us/ (3), /safeguarding/ | 768-1024px: full-width columns, content centred at 680px |
| Steps 115-144px wide, 26 lines each | /safeguarding/ "How to raise a concern" (820px) | Fixed by the full-width columns (now ~200px each) |
| Facts and gift items 154-174px wide | /volunteer/ international facts, /donate/ "how your gift is used" | Fixed by the full-width columns (now ~320px) |
| Founder photo alone on the left, empty right | /about-us/ (601-800px) | Photo and quote side by side |
| 4-line 27px headline, big gaps | /stories/ and 6 category pages, support card | 1.4rem headline, content centred |

### Reviewed and left as is
- /partner-with-us/ three cards across at 768-820px: text 161-178px wide, 6 lines, readable.
- /feeding-program/ portrait photo shown as a landscape crop: subject stays in frame.
- card_gap on /our-programmes/ cards (the "Learn more" link fills the space), /contact-us/ cards, the /donate/ M-Pesa card and the founder card on phones: designed spacing, not empty holes.

### After deploy (2.64.0 live)
- 768 and 820px: 0 stacked half-width sections, 0 squeezed headlines, 0 errors.
- 360 and 393px: only the 8 accepted flags listed in docs/tools/prop-baseline.json.
- Before/after screenshots: Library, projects/smile-community-centre ("Contact form on tablet before and after", "Founder card on tablet before and after", "Stories support card on tablet before and after").

## Automated phone check
A Town routine re-runs prop.py at 360 and 393px after each new theme release and reports flags not in docs/tools/prop-baseline.json. When a new flag is reviewed and accepted, add its key to the baseline.
