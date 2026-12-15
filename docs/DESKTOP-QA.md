# Desktop and laptop QA - smilecommunitycentre.org

Record of desktop reviews and fixes, newest first. Mobile and tablet: see docs/MOBILE-QA.md.

## 2026-12-15 - release 2.62.0

### Method
- Headless Chromium with a desktop Chrome user agent against the live site, all 60 sitemap URLs (29 pages, 19 posts, 12 categories) at 1280, 1440 and 1920px.
- Automatic checks per page and width: horizontal scroll, elements past the edge, clipped headings, text under 13px, small buttons, lines longer than ~48em with 140+ characters, images shown larger than their file (upscaled/blurry), distorted images, uneven card rows.
- Extra check at 1440px: single-column sections whose content leaves much more space on the right than on the left (lopsided), and where the drop cap appears.
- Full-page screenshots at 1440px reviewed by eye as contact sheets, plus close-ups of flagged sections.

### Found and fixed in 2.62.0
| Issue | Where | Fix |
|---|---|---|
| Text sections hugging the left with an empty right third | 23 sections on 10 pages (programme pages, Gallery, Our Goals, Privacy Policy, Careers) | Content column centred at 800px (desktop only) |
| Lines of ~100 characters | 7 guide pages, Christmas page, FAQ page | Reading column 860 -> 760px |
| Lines of ~150 characters | Careers FAQ | 1150 -> 820px, centred |
| Giant drop-cap "(" and drop cap on captions/policy | 4 posts with "(x minutes read)", 1 with "Featured Photo :", Privacy Policy | Drop cap opt-in via PHP, first real paragraph only |
| Featured images stretched 800 -> 1136px | 15 posts | Natural size up to 840px, centred |
| One story card stuck on the left | Categories with 1-2 posts | Cards centred |
| 12.2-12.5px notes, 28px Copy buttons | /donate/, /get-involved/ | 13px, 36px+ |

### Re-audit after deploy (2.62.0 live)
- 180 page-width checks: 0 horizontal scroll, 0 overflow, 0 clipped headings, 0 upscaled post images.
- Lopsided sections: 0 (the Get Involved "Every kind of help matters" section was flagged by the script but is a balanced card + 2 x 3 grid layout).
- Drop cap: only on real opening paragraphs of 15 posts.

### Left as is (by design or minor)
- Uppercase eyebrow/kicker labels and story meta at 12-12.5px (normal for labels).
- Slider dots and pause button 32px (above the WCAG 2.2 minimum of 24px); homepage quick links and "Learn more" are text links.
- Careers FAQ answers are 13px text at up to 818px when opened (63em); acceptable inside the accordion.
- /our-founder/ card photo is a 720px file shown at 940px on 1920px screens only; a larger upload would sharpen it.
