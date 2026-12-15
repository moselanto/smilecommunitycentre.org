# Mobile QA - smilecommunitycentre.org

Record of the mobile reviews and fixes, newest first.

## 2026-12-15 - releases 2.60.0, 2.60.1, 2.61.0

### Method
- Headless Chromium (Playwright) with a phone user agent against the live site, all 60 sitemap URLs (page, post and category sitemaps).
- Widths: 320, 360, 393 (Moses's phone class), 414 and 768px; footer also checked at 820 and 1280px.
- Automatic checks per page and width: horizontal scroll, elements past the right edge or off-screen, clipped headings, text under 13px, buttons under 40px tall, lopsided text blocks. Element screenshots reviewed by eye.

### Found and fixed
| Issue | Where | Release |
|---|---|---|
| 72px right-hand gap beside text, ticks and buttons (old WhatsApp-safe column) | Homepage sections, Supporter voices | 2.60.0 |
| Four pillars card cramped 2 x 2 on phones | Homepage | 2.60.0 |
| Founder heading on 4 short lines, swash wider than words | Homepage | 2.60.0 |
| Buttons pushed off-screen (flex column wrap + 100% basis) | Homepage programme cards, Ways to help, closing band; inner CTA band on 6 pages | 2.60.1 |
| Donate calculator and tick list wider than their column at 320px | /donate/ | 2.60.1 |
| Long URLs overflowing | Blog post "5 things to do while visiting" | 2.60.1 |
| Small tap targets (Copy 28px, Learn more 24px) | /donate/, homepage | 2.60.1 |
| Unbalanced, very long footer on phones; uneven 2 x 2 footer on tablets; local-format phone | All pages | 2.61.0 |
| Gap above "Learn more" in programme cards | Homepage | 2.61.0 |

### Result
- After 2.60.1: 0 of 300 page-width checks with horizontal scroll, off-screen or overflowing elements.
- Remaining by design: eyebrow and meta labels are 11.5-12.5px uppercase (normal for labels); slider dots are 32px (above the 24px WCAG 2.2 minimum); one heading on /our-programmes/ has a 5px decorative overrun that is not visible.

### Not changed
- No page text, Elementor data or plugin settings were changed; CSS plus the footer template only.

## 2026-12-15 - release 2.62.1 (homepage Stories block)
- Reported by Moses from his phone: the homepage "Stories" section looked cramped.
- Cause: the 480px rule `.smile-mag__item { grid-template-columns: 96px 1fr }` also applied to the lead card, turning its photo into a tall strip; small cards used a 120px photo, leaving the headline about 148px wide.
- Fix: below 768px the lead card stacks (photo on top, 16:10), small cards use an 88px thumbnail with a 3-line headline clamp. Measured after deploy at 360px: lead 308 x 471 (photo 306 x 192), small cards 308 x 141.
- Why the earlier mobile audit missed it: nothing overflowed or was clipped, so the automated checks passed; this was a proportion problem. Added to the visual checklist: image column narrower than 30% of a card with a photo taller than 2x its width.

## 2026-12-15 - release 2.63.0 (phone proportion pass)
- Scope: all 60 sitemap URLs (29 pages, 19 posts, 12 categories) at 360 and 393px, phone user agent, lazy images forced to load.
- Checks (prop.py): tall photo strip (height > 2x width and width < 50% of screen); heavy crop (object-fit cover where displayed shape differs from the file by more than about 2.2x); distorted image; image taller than 1.35 screens; squeezed headline (narrower than 55% of the screen and 4+ lines); narrow paragraph (narrower than 45% of the screen and 6+ lines).
- Results before: 3 flags per width, all on the homepage programme cards (square photo shown as a 336 x 90px strip, plus a ~150px empty gap above "Learn more"). Everything else passed.
- /stories/ reviewed by eye as requested: no broken proportions, but the lead headline ran 4-5 lines and "Also new" headlines were cut after 2 lines; restyled to match the homepage Stories block.
- After deploy: 0 flags and 0 errors at both widths. Programme card photo about 336 x 210px; /stories/ "Also new" rows 88px photo + 3-line headline.
- Before/after screenshots: Library, projects/smile-community-centre ("Homepage programme card on phone before and after", "Stories page on phone before and after", "Stories page on phone live 2.63.0").
