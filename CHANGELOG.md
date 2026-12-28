# Changelog

All notable changes to the Smile Community Centre theme (`smile-community-child`) and the bundled Smile Community Core plugin. Newest first.

## 2.65.2 - 2026-12-28

Homepage leftover from the feeding programme wording fix (found when verifying 2.65.1, approved by Moses).

- Homepage Feeding Program block: "We also organise feeding support for vulnerable children and community members in Soweto, Kayole and nearby areas when donations make it possible." -> "We also hold seasonal feeding days for vulnerable children in Soweto, Kayole and nearby areas, only when donors make them possible. This is not a walk-in or on-request food service." The sentence lives in the database (Elementor), so it is added to `smile_feeding_2651_pairs()` in inc/content-fixes.php (output-time replacement) and changed at source in demo/pages.json.
- Tested: php -l (PHP 8.3); the filter on the homepage HTML snippet gives the new sentence. No CSS, JS or Core change (Core stays 1.8.1).
- Rollback: re-upload 2.65.1.

## 2.65.1 / Core 1.8.1 - 2026-12-28

Spam review after 2.65.0 went live, safer forms, and the feeding programme wording (reported by Peter Wafula on 27 Dec: Meta AI on WhatsApp was telling families in Kayole that Smile gives "community feeding" to families and to call 0722 412 676 for food). Details: docs/SPAM-PROTECTION.md (review log) and docs/FEEDING-PROGRAMME-FACTS.md.

- Spam review (Enquiries, read-only, 28 Dec 23:15 EAT): Spam view empty, "nothing blocked yet" - 2.65.0 went live at about 23:05, after the last spam. Inbox: 23 messages. Five arrived 18:12-19:59 the same evening before the fix (visit requests with share.google links: "won a reward", "valuable prize", "special chance", "goodie on your page", "possess access"); with 1.8.0 they score 9-13 and would be held. One QA probe ("Automated delivery test", gmx.com, 24 Dec). The other 17 are genuine (volunteers, donors, a partner, a talent application) and score 0. No genuine message held. Those 6 old spam messages are still in the inbox for staff to "Mark as spam".
- Core: added the wording of this spam wave and QA probes to the phrase list (won a reward/prize/gift, you have won / been selected, special chance, thrilling news, arranged a goodie, possess access, holding a valuable, automated delivery test). Tested against all 15 recent inbox messages plus a church-group example: genuine 0, spam 9-13. Threshold stays at 5 (lowering it would hold genuine messages that have no browser interaction).
- Core: pages that show a form are no longer page-cached (DONOTCACHEPAGE, set early on template_redirect and again when the form renders). A cached page kept an old nonce and signed time, so after 12-24 h genuine visitors would have seen "The form expired" - a silent way to lose real enquiries.
- Theme: feeding programme facts everywhere - for children, seasonal, only when donors fund a feeding day, not a daily, walk-in or on-request food service, no food given out to callers or by WhatsApp. Removed "families come to our office for a meal and take cereals or flour home", "mainly reaches women and children", "food support for widows and single parents" and "300+ children reached by community feeding". The old sentences live in the database (Elementor), so inc/content-fixes.php replaces them at output time (filter smile_feeding_wording to switch off); demo JSON, registry.php and the PHP sections carry the new wording at source. New FAQ e42b "Does Smile Community Centre give food to families or to people who call?" (FAQ page + FAQPage schema). llms.txt gets an explicit feeding note for AI assistants.
- Tested: php -l (PHP 8.3) on all changed files; the wording filter on saved copies of /feeding-program/ (11 old phrases -> 0) and /feeding-programme-for-children-nairobi/ (14 -> 0, only an SEO keyword left, since renamed).
- Rollback: re-upload 2.65.0 and Core 1.8.0.
- Deployed 28 Dec 2026 (about 23:20 EAT) and verified: style.css serves Version 2.65.1, Plugins list shows Core 1.8.1, WP Super Cache cleared. /feeding-program/, /faq-page/ (incl. new FAQ e42b) and llms.txt show the new wording. Enquiries: the 5 share.google spam messages marked as spam by staff; one new spam (visit request, 20:20 site time, after the update) was held automatically with score 13. Inbox 18, Spam 6, 30-day summary "1 held here as spam". Leftover found: one homepage sentence still says "feeding support for vulnerable children and community members" (database text) - to fix in the next release.

## 2.65.0 / Core 1.8.0 - 2026-12-28

Enquiry form spam fix (reported with screenshots of fake "Visit request from patricia Hall / john Lee / carol / anthony / edward / michael" emails, several per evening). Details and tuning: docs/SPAM-PROTECTION.md.

- Why the old protection let them through: the forms already had a nonce, a honeypot, a 3-second signed fill time and per-IP rate limits. These bots load the page, keep the nonce, wait, leave the honeypot empty and rotate IPs, so every layer passed. The messages themselves are obvious spam: share.google short links, HTML-escaped text ("&lt;", "It&#039;s"), "prize" / "your account" / "top priority" wording, fake +1 numbers and random group sizes.
- New `includes/spam-guard.php` (Core): content scoring (links where none are needed, link shorteners, HTML/entity junk, scam and marketing phrases, links or digits in the name, disposable email domains, mostly Cyrillic/CJK text, no real key/click/touch in the browser, senders staff marked as spam), duplicate suppression (same email + form + message within 24 h), and optional Cloudflare Turnstile (keys in wp-config.php only, invisible for most visitors, script loaded only on pages with a form).
- Spam is never thrown away and never emailed: it is kept under Enquiries > Spam (status "Spam", score and reasons on the enquiry screen) and the sender sees the normal thank-you, so bots learn nothing. "Not spam" moves it to the inbox and sends the normal email; "Mark as spam" also remembers the sender. Held spam is deleted after 30 days. The Spam view shows a 30-day summary of everything blocked per layer.
- Stricter fields: Number of visitors is now a whole number from 1 to 200 (bigger groups asked to call); Preferred date must be from today to 18 months ahead; phone numbers need 7-15 digits. Minimum fill time 3 -> 5 seconds (filter `smile_form_min_seconds`).
- Dashboard "new enquiries" count excludes spam. Notification email unchanged for genuine messages (refactored into `smile_core_notify_inquiry()`).
- Tested: `php -l` (PHP 8.5) on all changed Core files; scoring run against the two reported spam messages (scores 14-19, held) and genuine visit requests (0-4, delivered). Threshold is 5.
- No theme CSS/JS change (the browser-interaction check is a small inline script printed with the form). Build the zip with `bash scripts/build-theme-zip.sh` before deploying.
- Rollback: re-upload 2.64.0 (held spam stays as private enquiries with a `_smile_spam` flag; harmless).

## 2.64.0 - 2026-12-15

Tablet proportion pass across all 60 sitemap URLs at 768 and 820px (requested by Moses). Details: docs/TABLET-QA.md.

- Found 7 two-column sections where the columns wrapped onto separate rows but stayed half width, so each sat in the left half of the screen with the right half empty (forms squeezed to about 300px with cut-off dropdowns): Donate "How your gift is used" + "Tell us about your gift", Volunteer (two sections incl. the application form), Contact us (three sections incl. "Send a message"), Safeguarding ("How to raise a concern" + removal request form). Cause: 50% columns plus a 1.5-3rem gap add up to more than 100%. Fix (768-1024px only): those columns take the full width, content centred at 680px. Knock-on fixes: Safeguarding steps were 115-144px wide (26 lines each) and are now about 200px; Volunteer "where you stay" facts and Donate "how your gift is used" items went from 154-174px to 320px.
- About us founder card: between 601 and 800px the photo sat alone on the left with an empty right side above the quote. Now photo (240px) and quote side by side.
- Stories and category pages: the dark "Every story here starts with a child..." card had a 4-line, 27px headline with large empty gaps. Smaller headline (1.4rem) and content centred in the card.
- Left as is: Partner with us cards (3 across, 6-line text at 161-178px, readable); Feeding programme portrait photo shown as a landscape crop (subject stays in frame); card_gap flags on programme cards, contact cards and the M-Pesa card (false positives: the gap holds a link or is designed spacing).
- Phones and desktop unchanged. Re-audit after deploy: 0 stacked half-width sections, 0 squeezed headlines at 768/820; phone check at 360/393 matches the accepted baseline.
- Tools: docs/tools/prop.py now checks stacked half-width columns and empty gaps in cards, and uses a tablet user agent at 700px and wider. Added docs/tools/setup-sandbox.sh, compare.py, prop-baseline.json and urls_all.txt for the automated phone check routine.
- Rollback: re-upload 2.63.0.

## 2.63.0 - 2026-12-15

Phone proportion pass across all 60 sitemap URLs at 360 and 393px (requested by Moses after the 2.62.1 homepage Stories fix). Details: docs/MOBILE-QA.md.

- New automated proportion check (prop.py): tall photo strips (image taller than 2x its width and under half the screen wide), heavily cropped photos (displayed shape far from the original), distorted images, images taller than 1.35 screens, headlines under 55% of the screen width wrapping to 4+ lines, and paragraphs under 45% of the screen width running 6+ lines.
- Found: homepage programme cards (Education, Feeding, Health and the others). The square photo was squeezed to a 336 x 90px strip and a ~150px empty gap sat between "Support ..." and "Learn more". Cause: the card had a fixed height and the button block was set to grow (flex 1 1 100%), so the photo block (absolutely positioned image, no minimum height) shrank. Fix: photo block never shrinks; on phones the photo is 16:10 (about 336 x 210), the card height follows its content and "Learn more" sits right under the button.
- /stories/ lead story and "Also new" list matched to the homepage Stories block: smaller lead headline (1.35rem, 3-4 lines instead of 4-5), 3-line excerpt, smaller chips and date; "Also new" rows use an 88px square photo (76px below 360px), topic as a chip and the full headline up to 3 lines instead of being cut after 2 lines with "...".
- No other page had a proportion problem at either width (blog posts, categories, guides, programme pages, donate, contact, careers and the rest all passed).
- Desktop unchanged (programme cards measured identical at 1440px before and after).
- Re-audit after deploy: 60/60 URLs at 360 and 393px, 0 flags, 0 errors.
- Rollback: re-upload 2.62.1.

## 2.62.1 - 2026-12-15

Homepage "Stories" block on phones (reported by Moses with phone screenshots).

- The lead story card kept a 96px image column on phones, so the photo became a tall thin strip (96 x 573px at 360px wide) and the headline was squeezed into about 190px. It now stacks: full-width 16:10 photo on top, then topic, headline (1.3rem), a 3-line excerpt and the date.
- The three smaller story cards had a 120px photo and a 16.8px headline wrapping to 5 lines in a 148px column. They are now compact rows: 88px square photo (76px under 360px), 1rem headline capped at 3 lines, smaller topic chip and date. Card height 173-195px -> 141px; lead card 575px -> 471px.
- Phones only (767px and below). Tablet and desktop unchanged.
- Verified live at 360 and 393px. Rollback: re-upload 2.62.0.

## 2.62.0 - 2026-12-15

Desktop and laptop QA of all 60 sitemap URLs at 1280, 1440 and 1920px (headless Chromium, desktop user agent). Details: docs/DESKTOP-QA.md.

- Balanced reading sections: 23 single-column text sections (about 715-770px of text) sat against the left of a 1220px container, leaving the right third empty. Their content column is now centred at 800px (text stays left-aligned). Pages: Child Care and Shelter, Gallery (4 sections), Sports, Health and Wellbeing, Education, Feeding, Our Programmes, Our Goals (4), Privacy Policy, Careers. Targeted by measured Elementor section IDs, so cards and grids are untouched. Desktop only (>=1025px).
- Line length: knowledge-centre guides, the Christmas page and the FAQ page read at 860px (~100 characters per line); now 760px (~75). Careers FAQ was 1150px wide; now 820px, centred.
- Drop cap now opt-in: inc/content-fixes.php adds class "smile-dropcap" on single posts only, to the first of the first three paragraphs that starts with a letter and has 120+ characters. Removes the giant "(" on "(5 minutes read)" / "(3 Minutes Read)" lines, the drop cap on "Featured Photo :" captions and on the Privacy Policy.
- Post featured images were stretched from 800px to 1136px (soft). They now show at their own size up to 840px, centred over the 840px text column, with rounded corners.
- Category pages with one or two stories centre the cards instead of leaving them at the left; three or more keep three columns.
- Donate notes (Paystack line, calculator note) 13px instead of 12.2-12.5px; Copy buttons at least 36px tall on every screen.
- Re-audit after release: 0 horizontal scroll, 0 overflowing or clipped elements, 0 stretched post images, 0 lopsided reading sections, drop cap only on real opening paragraphs (15 posts). Phones and tablets unchanged apart from the drop cap, post image and note-size fixes.
- Rollback: re-upload 2.61.0.

## 2.61.0 - 2026-12-15

Footer redesign (owner review on a phone: "more professional, international and well balanced"). Details: docs/MOBILE-QA.md.

- Phones (<=767px): centred brand block (logo 60px, tagline, full-width Donate button up to 320px), Explore and Our Programmes side by side in two columns, Contact in a soft card with icons (location, postal address, phone, email), centred social icons (46px), centred bottom bar with "All rights reserved." and Privacy Policy / Safeguarding / FAQ separated by dots. At <=380px the column headings stay on one line so both lists start level.
- Tablets (768-1024px): brand band (logo, tagline, Donate) above three equal columns (Explore, Our Programmes, Contact) instead of an uneven 2 x 2 grid.
- Desktop (>=1025px): same 4 columns, tidier type, sun-yellow hover on links and social icons, dot-separated legal links.
- Phone number shown in international format (+254 722 412 676) in template-parts/site-footer.php; the tel: link is unchanged and the number still comes from Smile settings.
- Homepage programme cards on phones: removed the tall empty gap between the main button and "Learn more".
- Verified live at 320, 393, 820 and 1280px: no horizontal scroll.
- Rollback: re-upload 2.60.1.

## 2.60.1 - 2026-12-15

Full mobile QA of all 60 sitemap URLs (29 pages, 19 posts, 12 categories) at 320, 360, 393, 414 and 768px with headless Chromium. Details: docs/MOBILE-QA.md.

- Fixed: buttons and headings pushed out of view on phones. Card and section widget wraps were flex columns with `flex-wrap: wrap` and a fixed height, and stacked buttons had `flex: 1 1 100%` (100% of the height in a column), so each button started a new column off-screen. Affected: homepage programme cards (buttons invisible), "Ways to help" cards (yellow sliver at the right edge), the homepage closing band ("Help make everyday care possible" heading and buttons off-screen) and the inner-page band "Help a child stay safe, fed and in school" on About, Founder, Programmes, Child Care, Impact and Get Involved.
- Donate calculator: the amount picker was 341px inside a 271px card at 320px. Tick lists (Donate "Where your gift goes") were 320px wide inside a 271px column.
- Long pasted URLs in blog posts now wrap; Donate "Copy" buttons are 40px tall; programme card buttons are full width with 44-48px tap targets.
- Section headings slightly smaller at <=360px; accented heading lines may wrap instead of clipping.
- Re-audit after release: 0 pages with horizontal scroll, 0 off-screen or overflowing elements at any width.
- Rollback: re-upload 2.60.0.

## 2.60.0 - 2026-12-15

Homepage on phones, balanced (owner review with phone screenshots).

- Removed the 72px right-hand "WhatsApp safe" gap (--smile-wa-safe, added in 2.56.1-2.56.3) from text, tick lists and buttons, so every section uses a symmetric full-width column; the floating WhatsApp button simply floats over content.
- Four pillars card (A safe home, Daily meals, Schooling, Healthcare): one clean list on phones, icon on the left, title and line beside it, hairline dividers, no empty cells.
- Eyebrow labels: the short rule and the label sit on one axis; wrapped labels stay indented.
- Founder heading on two lines ("A mission that began with" / "opening her own home.") with the yellow swash only under the words.
- Lead text 17px and body 16px; all buttons full width, 52px.
- Intro quick links (About our home in Kayole, Ways to give, Volunteer or visit, Questions and answers) as a tidy 2 x 2 grid of equal pills.
- Rollback: re-upload 2.59.0.

## 2.59.0 (Smile Community Core 1.7.1) - 2026-12-14

Content and crawl fixes from the Bing SEO / AEO / GEO audit of 14 Dec 2026. Details: docs/BING-AND-AI-CRAWLING.md. Copy uses only facts already published on the site; no gated facts (Tools > Smile facts) are used.

- **/our-goals/ rewritten as a page of its own** (demo/pages.json): keeps the official mission and vision (`[smile_mv]`), the ten objectives (`[smile_objectives]`) and the "Looking ahead" aspirations (`[smile_dream]`, labelled as aspirations, not current services); adds "How our objectives are carried out today" (grouped objectives with links to the education, feeding, child care, health, sports and safeguarding pages), "Why these goals matter to us" (founder, impact, gallery), "Ways to support the work" (donate, volunteer, partner, careers) and a 4-question Q&A. Def html 225 -> 947 words.
- **/about-us/ no longer repeats /our-goals/**: the full mission/vision block (`[smile_mv]`) is replaced by a two-sentence summary in new words with a "Read our mission, vision and objectives" button to /our-goals/, and the "Looking ahead" `[smile_dream]` band is removed. Every other About section is unchanged. No 6+ word sentence is shared between the two pages (checked on html and Elementor text).
- **Thin pages expanded** with answer-first sections, a short Q&A block and contextual links (each links to /our-goals/; programme pages link to each other, /gallery/ and /careers/ or /volunteer/). Def html words: our-programmes 163 -> 474, education-program 207 -> 526, feeding-program 189 -> 510, health-and-wellbeing 176 -> 512, sports 95 -> 460, gallery 62 -> 451, child-care-and-shelter 199 -> 494. The our-programmes fallback html no longer says "more than 300 children" (gated fact `feeding_300`).
- **Category introductions** (new inc/category-intros.php): a 86-112 word intro with 3 links for guides, orphanages, mental-health, the-world, volunteers, community, charity, education, children, orphanages-in-nairobi, family and announcements. Used only when the term's own description is empty (filter `get_the_archive_description`, printed in `.smile-stories__lead`); the first sentence(s), clipped to 155 characters, feed the category meta description in `smile_seo_resolve()` / `smile_seo_description()`. Filter `smile_category_intros` to change them. No database writes.
- **Titles 30-60 characters**: /about-us/ "About Smile Community Centre | Children's Home, Nairobi" (55), /donate/ "Donate by M-Pesa or Card | Smile Children's Home, Nairobi" (57), /faq-page/ "Children's Home FAQ: Nairobi, Kenya | Smile Community Centre" (60), /child-protection-in-kenya/ "Child Protection in Kenya: Report a Concern, Call 116" (53; pages.json and knowledge-centre.json), post /orphaned-and-vulnerable-children-need-support-for-a-promising-future/ "Orphaned and Vulnerable Children in Kenya Need Support" (54), post /a-place-to-call-home/ "A Place to Call Home | Smile Children's Home, Nairobi" (53) (demo/post-seo.json). Christmas guide description shortened to 150 characters. Old titles/description added to demo/seo-history.json.
- **One-off page refresh** `smile_pages_refresh_259()` (inc/knowledge-centre.php, admin_init priority 42, once for a user with manage_options, option `smile_pages_refresh` = `2.59.0`, filter `smile_pages_refresh` to switch off): for our-goals, about-us, our-programmes, education-program, feeding-program, health-and-wellbeing, sports, gallery and child-care-and-shelter it saves post_content, _elementor_data, rank_math_title and rank_math_description to post meta `_smile_backup_259` (only if not already saved), then rewrites the page with `smile_kc_write_page()`. It also writes `rank_math_title` for the six titles above and `rank_math_description` for the Christmas guide, clears Elementor CSS, the page cache and the llms.txt index, and logs to `smile_pages_refresh_log` (time, refreshed, skipped, seo).
- **llms.txt full index** (inc/ai-discovery.php, `smile_llms_txt` filter priority 20): every published page, post and non-empty category with its absolute URL and a one-line description (Rank Math description, else excerpt, else first words, max 160 characters), grouped under About Smile, Programmes, Get involved and giving, Guides and answers, Stories and Topics; URLs already listed are not repeated, existing headings are extended rather than duplicated, and the privacy policy goes under Optional. Cached in transient `smile_llms_index`, cleared on save_post, deleted_post and category changes.
- **Gallery alt text** (inc/home-sections.php): `[smile_wall]` photos get alt from the attachment alt, else attachment caption, else the wall caption + "at Smile Community Centre, Nairobi", else the attachment title, else "Life at Smile Community Centre, Nairobi" (new `smile_wall_alt()`); the lightbox placeholder `<img>` (the one empty alt on the live page) now carries "Life at Smile Community Centre, Nairobi" until a photo is opened. The gallery fallback html images also have alt text.
- Rollback: re-upload 2.58.1. The previous page content, Elementor data and Rank Math title/description of each refreshed page are in post meta `_smile_backup_259`; delete option `smile_pages_refresh` only if you want the refresh to run again.

## 2.58.1 (Smile Community Core 1.7.1) - 2026-12-14

Fixes from Bing Webmaster Tools (Site Explorer warnings and the SEO report). Details: docs/BING-AND-AI-CRAWLING.md.

- Redirects (Core 1.7.1, built-in map): /contact-us.html -> /contact-us/ and /about/our-story/9-about/2-mission-vision.html -> /our-goals/ (301, only when WordPress would show a 404).
- Duplicate meta description on every blog post: the parent theme Hello Elementor printed its own `<meta name="description">` from the excerpt next to Rank Math's. Switched off in inc/setup.php (`hello_elementor_description_meta_tag` filter + remove_action); Rank Math is now the only source.
- Image alt text: story card photos (featured image, first content image or fallback photo) now use the story title as alt text instead of an empty alt (inc/components.php); the WhatsApp chat avatar has alt "Smile Community Centre" (inc/whatsapp-chat.php).
- /volunteers/ title and description and the H1 on /5-things-to-do-while-visiting-a-childrens-home/ were already correct on the live site (title 48 characters, one description, one H1); Bing's report was older than the current pages, so no change was needed.
- Rollback: re-upload 2.58.0.

## 2.58.0 - 2026-12-14

- Phones (<=767px): taller hero slider photo. The photo frame grows from min(62vw, 300px) to min(78vw, 340px), and the image now fills the frame (it was only ~88% of it, leaving a green band). On a 393px phone it goes from 214px to 307px, so it reaches just above "Because of you"; 320px: 174 -> 250px, 414px: 225 -> 323px. The slider dots move with it. Tablet and desktop unchanged.
- New Christmas guide: /christmas-at-childrens-home-nairobi/ ("Visit or Support a Children's Home in Nairobi This Christmas") - visits by arrangement, a Christmas meal, gifts for the new school term, Christmas drives and giving online. No dates, prices, wish-list amounts or payment numbers are published; visitors are asked to call or WhatsApp the centre's number from theme settings.
- 4 new Christmas FAQs (x1-x4) shown on the guide, the FAQ page, and the volunteer, feeding and donate guides; FAQ schema, Related guides and llms.txt pick them up automatically. The llms.txt FAQ count is now computed instead of fixed at 75.
- The page is created once on the next admin page load (option smile_kc_pages_setup = 2.58.0); existing pages are not touched.
- Rollback: re-upload 2.57.0 (the Christmas page stays as a normal page and can be moved to Trash).

## 2.57.0 - 2026-12-14

- Tablets (768-1024px): the care heading "More than shelter. / A chance to move forward." wrapped to 4 lines at 768-800px and 3 lines at 834-1024px because it kept a desktop-sized font (37.8-42.9px) inside a ~314-439px column. It is now sized from the column width, `clamp(1.4rem, calc((48vw - 55px) / 13.8), 2.4rem)`, with higher-specificity selectors so it applies.
- Verified with headless Chromium on the live site (CSS injected before release): exactly 2 lines at 768 (22.7px), 800 (23.8px), 834 (25.0px), 900 (27.3px) and 1024px (31.6px). Phones (<=767px) and desktop (>=1025px) are unchanged.
- CSS only; no PHP logic, migrations or Elementor data changes. Rollback: re-upload 2.56.4.
- Not in this release: the planned Christmas visit/giving page - waiting for the centre's confirmed Christmas dates, visiting arrangements, wish list/meal cost and M-Pesa confirmation.

## 2.56.4 - 2026-12-14

- Phones (<=767px): the 2.56.3 viewport-based sizes for the care heading ("More than shelter. / A chance to move forward.") and the Supporter Voices heading were being overridden by the shared `.smile-sec .elementor-widget-heading:not(.smile-eyebrow) h2.elementor-heading-title` phone rule (specificity 0,4,1 beats 0,4,0), which kept both at `clamp(1.75rem, 1.2rem + 3vw, 2.2rem)` (30px at 360px) and wrapped them to 3-4 lines. Added higher-specificity selectors (`.smile-intro2.smile-intro2 ... h2.elementor-heading-title`, `.smile-voices2.smile-voices2 ... h2.elementor-heading-title`) in home.css, home.min.css and home-front.min.css.
- Verified with headless Chromium against the live site (CSS injected before release): both headings exactly 2 lines with no horizontal overflow at 320, 360, 390 and 414px (care 20.5 / 23.4 / 25.5 / 27.2px; Supporter Voices 22.5 / 26.5 / 29.4 / 31.8px); 600px and 1440px unchanged.
- Known, unchanged: at tablet widths (~768-1024px) the care heading column is narrow (about 330px at 800px) and the heading wraps to 4 lines - candidate for a later tablet pass.
- CSS only; no PHP logic, migrations or Elementor data changes. Rollback: re-upload 2.56.3.

## 2.56.3 - 14 Dec 2026 (not yet deployed)

Phone fixes from the live check of 2.56.2 at 320px. CSS only (`assets/css/home.css` + rebuilt `home.min.css` / `home-front.min.css`): no new one-off migrations, no Elementor data or `demo/` changes, Core stays 1.7.0. All rules are inside `@media (max-width: 767px)`, so tablet and desktop (>=1025px: care heading on 2 lines, centred Supporter voices) are exactly as in 2.56.2.
- **Care heading `43e0ae3` clipped at 320px** ("A chance to move fo..."): the 2.56.2 size depended on `cqi` and the `<em>` was a nowrap table box, so a wrong container size clipped line 2. The `<em>` is now `display: block; width: fit-content; max-width: 100%; white-space: normal` (own line, may wrap, no clipping; the swash stays under the words), the heading widget is no longer a size container, and the size is viewport-based: `clamp(1.25rem, calc((94vw - 30px) / 13.2), 2.2rem)`. 94vw - 30px is the real phone content width (boxed container `padding-inline: clamp(.25rem, 3vw, 1.25rem)` on each side + 15px Elementor "extended" widget-wrap padding on each side; wider than that above 667px). Line 2 in Nunito 800 is 12.76em + .16em em spacing = 12.92em, so divisor 13.2 leaves about 2%: 320px 20.5px (line 265px in 271px), 360px 23.4px (302 in 308), 390px 25.5px (329 in 337), 414px 27.2px (351 in 359), 2.2rem cap from about 526px. The heading is 2 lines from about 313px up; below that the 1.25rem floor applies and line 2 may wrap to a third line.
- **WhatsApp button over the care text**: the eyebrow and both text widgets of `.smile-intro2__text` (lead + body `347e2be`, ticks `c8d09b8`) get `padding-right: var(--smile-wa-safe, 72px)` on phones, as Supporter voices did in 2.56.2 (buttons already had it). The heading keeps the full width so line 2 stays on one line from 360px. The button itself is unchanged.
- **Supporter voices heading `348e58f`** used the same `9.8cqi` pattern with `text-wrap: nowrap`, so it was at the same risk: now `clamp(1.25rem, calc((94vw - 87px) / 9.5), 2.2rem)` (94vw minus 15px left padding minus the 72px WhatsApp space; longest line "Experiences shared" 9.16em), wrapping allowed instead of clipping: 320px 22.5px (206px in 214px), 360px 26.5px (242 in 251), 390px 29.4px (270 in 280), 414px 31.8px (291 in 302), cap from about 448px.
- Build: `scripts/build-css.py` then `scripts/build-theme-zip.sh` (rcssmin/rjsmin not installed, so the repo minifier output is used; critical CSS, registry and strings regenerated and unchanged). `check-theme.py` passed; demo JSON valid. PHP lint not run (offline sandbox, no php); only the version string in `functions.php` changed.

## 2.56.2 - 13 Dec 2026 (not yet deployed)

Fixes from the owner's live check of 2.56.1 on desktop (~1440px) and in the WordPress mobile preview (320px). Theme only; Core stays 1.7.0. Desktop layout from 2.56.1 (care heading on 2 lines, centred Supporter voices) is unchanged.
- **Home SEO intro paragraphs (A)** (`[smile_home_intro]`, `main.css`): the lead (1.15-1.2rem) and the muted body paragraph (1rem) both used `max-width: 68ch`, but `ch` follows each paragraph's own font size, so the body was narrower. Both now share one absolute measure, `max-width: min(44rem, 100%)` (704px), centred, so their edges line up.
- **Phone buttons in "A home, care and opportunity" (B)** (`.smile-intro2`, <=767px): labels use `white-space: nowrap`; at <=414px 0.9375rem text and 1em side padding, at <=340px 0.9rem / 0.85em. "Learn About Smile" (8.45em in Figtree 700) is about 161px wide at 320px, inside the ~199px button left by the 2.56.1 72px WhatsApp safe space, which is kept. Buttons stay full-width and stacked.
- **Phone headings on exactly 2 lines (C)** (<=767px, measured from `nunito-latin.woff2` at weight 800): care heading `43e0ae3` ("A chance to move forward." = 12.76em) uses `min(clamp(1.75rem, 1.2rem + 3vw, 2.2rem), 7.4cqi)` with the heading widget as an inline-size container; Supporter voices `348e58f` ("Experiences shared" = 9.16em) uses the same clamp capped at `9.8cqi`. In both the `<em>` line is a nowrap `display: table` box, so line 2 never wraps and the swash stays under its words (centred in Supporter voices). Fallback without container queries: `(100vw - 3.5rem) / 13.4` and `(100vw - 3.5rem - 72px) / 10`. At 767px the clamp cap (2.2rem) applies, so tablets look as before.
- **Floating WhatsApp button over Supporter voices (D)**: on phones the button is already icon-only (label hidden at <=767px), 56px wide and 14px from the right edge (70px). `--smile-wa-safe` is now defined as 72px at <=767px, and the Supporter voices column (header and quote card) gets `padding-right: var(--smile-wa-safe)`, so the fixed button never covers the heading or the quote while scrolling. The button is not hidden or changed.
- **Unconfirmed founding year removed (E)**:
  - About Us fallback HTML (`demo/pages.json`, the page's post content): "Since 2009, Smile has grown ..." -> "For many years, Smile has grown from one woman's commitment to her neighbours into a children's home serving orphaned and vulnerable children in Soweto, Kayole."
  - Our Impact `seo_desc` (`demo/pages.json`, used by the theme's description fallback): "... has grown since 2009 and ..." -> "How Smile Community Centre has grown over the years and what support makes possible for orphaned and vulnerable children in Soweto, Kayole, Nairobi." (148 characters).
  - Older `[smile_intro_media]` badge (`inc/home-sections.php`): "2009 / Serving Soweto and Kayole since" -> "Soweto, Kayole / Caring for children in Nairobi" (new `smile-intro__badge--place` modifier sets the place name at 1.2rem so it fits the 170px badge). There is no founding-date gate in Tools > Smile facts, so no year is shown.
  - Live database: one-off `smile_since2009_fix_2562()` (`inc/content-fixes.php`, admin_init priority 47) runs once for an administrator (stamp `smile_since2009_fix` = `2.56.2`). It replaces the About Us sentence in `post_content` (and in `_elementor_data` only if the sentence is there), and replaces `rank_math_description` / `_seopress_titles_desc` on `our-impact` only when the stored value still equals the old theme text. Every changed value is backed up in post meta `_smile_since2009_previous` (field => old value), Elementor CSS and the page cache are cleared when something changed, the result is logged to `smile_since2009_fix_log`; missing pages or already-changed values are logged and skipped. Filter `smile_since2009_fix` (return false) switches it off.
  - Left unchanged on purpose: year-only timeline entries (About/Founder/Our Impact "2009" milestones, "In 2009 she registered the Smile self-help group"), the FAQ/landing answers that say "according to the centre's published history ... in 2009", the structured-data `foundingDate` 2009 and Organization description in `inc/seo.php`, README, and the `demo/seo-history.json` archive.
- Build: `scripts/build-css.py` then `scripts/build-theme-zip.sh` (rcssmin/rjsmin not installed, so the repo's own minifier output from `build-css.py` is used; purged front CSS, critical CSS, Elementor registry and strings regenerated). PHP lint not run: no php binary and no internet in the build sandbox (the static-php download was not reachable). Run `php -l inc/content-fixes.php inc/home-sections.php` on staging/CI before deploying.

## 2.56.1 - 13 Dec 2026 (not yet deployed)

Fixes from the owner's review of 2.56.0 on desktop (1270-1440px) and in the phone preview. Theme only; Core stays 1.7.0.
- **"A home, care and opportunity" heading** (`43e0ae3`, `.smile-intro2`): it still wrapped to 3 lines because the 17ch max-width (about 10.2em in Nunito 800) was narrower than the `<em>` line ("A chance to move forward." = 12.4em, measured from `nunito-latin.woff2` at weight 800). From 1025px the heading now uses the full text-column width, `font-size: clamp(2rem, 1rem + 1.9vw, 2.75rem)` capped at `7.6cqi` of its own width (container query on the heading widget; browsers without container queries use the clamp alone), and the `<em>` is a shrink-to-fit `display: table` line with `white-space: nowrap`, so it sets on exactly 2 lines ("More than shelter." / "A chance to move forward.") at 1025-1600px and the yellow swash stays the width of the words. Below 1025px nothing changes.
- **Floating WhatsApp button on phones:** at <=767px the stacked full-width buttons in `.smile-intro2`, `.smile-appeal`, `.smile-founder2` and `.smile-closing` (the sections that share the stacked-button rule) keep 72px clear on the right (`--smile-wa-safe`), so "Support a Child" and the other CTAs never sit under the fixed button. The WhatsApp button itself is unchanged.
- **Home SEO intro** (`[smile_home_intro]`, `inc/knowledge-centre.php`, CSS in `main.css`): new "Welcome to Smile" eyebrow; the H1 keeps the same text ("Children's Home in Nairobi, Kenya – Smile Community Centre") but is set as a main line plus a softer brand-green subline "Smile Community Centre" (the dash stays in the H1 text, visually hidden), `text-wrap: balance`, max-width 28ch, `clamp(1.7rem, 1.1rem + 2.2vw, 2.6rem)`; lead (1.15-1.2rem) and body paragraph (1rem, muted) share one centred 68ch measure; spacing H1->lead 1.25rem, lead->body 1rem. **Fact fix:** the lead no longer says "Since 2009" (founding date is unconfirmed and the next section's badge says "Since 2016"): "For many years, the centre has worked to give children opportunities to grow, learn and build brighter futures." New classes added to `scripts/front-used-tokens.txt` so the front-page purge keeps them.
- **"Supporter voices"** (section `4f56137`, `.smile-voices2`): whole header centred (eyebrow `ce5f826`, H2 `348e58f` on 2 lines with the `<em>` line centred as a table box so the swash sits centred under "by our supporters"); quote card max-width 860px centred, quote mark centred on its top edge, padding 56px 64px from 1025px, quote 1.25-1.35rem / 1.6, author centred. CSS fallback in `home.css` plus a one-off Home upgrade `smile_voices2_fix_2561()` (`inc/content-fixes.php`, admin_init priority 46): runs once for an administrator (stamp `smile_voices2_fix` = `2.56.1`), sets Elementor `align` = `center` on `ce5f826`, `348e58f` and `dc68d82` (and any tablet/mobile override), backs up `_elementor_data` in post meta `_smile_voices2_previous_elementor`, clears Elementor CSS and the page cache, logs to `smile_voices2_fix_log`; missing section or ids are logged and skipped; filter `smile_voices2_fix` (return false) switches it off. `demo/pages.json` has the same `align` values.
- Build: `scripts/build-css.py` then `scripts/build-theme-zip.sh` (critical CSS unchanged at 61,076 bytes; registry and strings regenerated). PHP lint not run: no php binary and no internet in the build sandbox (the static PHP download was not possible). Run `php -l inc/content-fixes.php inc/knowledge-centre.php` on staging/CI before deploying.

## 2.56.0 - 13 Dec 2026 (not yet deployed)

Home section "A home, care and opportunity" (Elementor section `790dc57`, `.smile-intro2`) rebalanced so it reads as a professional, international editorial split.
- **Problem (owner's screenshot):** the text column (eyebrow, 3-line H2, two long paragraphs, 3 ticks, 1 button) was much taller than the photo, so the photo floated low with empty space top-right; a stray empty box showed under the heading from a pasted browser-extension leftover (`<div hidden="" data-jw-selection-toolbar="">&nbsp;</div>`) in text widget `347e2be`.
- **Content (same published facts, shorter):** `347e2be` is now a `smile-lead` paragraph plus one body paragraph (the leftover div is gone); `c8d09b8` ticks reworded ("Referrals from children's officers, local chiefs and the police", "Safe accommodation, nutritious meals and schooling", "Healthcare and long-term wellbeing support"); new button widget `5a56b01` "Support a Child" -> /donate/ (`smile-btn-el--ghost`) next to "Learn About Smile" (`6034619`). Eyebrow `d2346a3`, heading `43e0ae3` and the "Since 2016" badge `d88050b` are unchanged.
- **Layout** (`assets/css/home.css`, end of file, scoped to `.smile-intro2`): desktop (>=1025px) 52/48 columns, both vertically centred; heading `clamp(2rem, 1.4rem + 2vw, 2.9rem)` with max-width 17ch so it sets on 2 lines (the `<em>` line on its own line); framed photo 4/5, object-fit cover, badge anchored bottom-left over the frame; rhythm eyebrow->heading 1rem, heading->lead 1.25rem, paragraphs 1rem, ticks 1.5rem top (max-width 58ch = paragraph width), buttons 1.75rem top; lead 1.15-1.25rem, body 1rem muted. Buttons share one row from 768px; the existing <=767px rules keep them stacked full width. Tablet/mobile: single column, photo after text, photo max-height 460px. Brand colours, sun-yellow frame and existing mobile behaviour unchanged.
- **One-off Home upgrade** (`inc/content-fixes.php`, `smile_intro2_fix_2560()`, admin_init priority 45, after the 2.55.0 setup): runs once for an administrator (stamp option `smile_intro2_fix` = `2.56.0`), touches only widgets `347e2be`, `c8d09b8` and the new `5a56b01` (inserted once after `6034619`) by Elementor id, backs up the previous `_elementor_data` in post meta `_smile_intro2_previous_elementor`, clears Elementor CSS and the page cache. Missing section or widget ids are logged in option `smile_intro2_fix_log` and skipped; nothing breaks. Filter `smile_intro2_fix` (return false) switches it off. No "Apply latest design" needed.
- **Render-time safety net:** `smile_strip_editor_junk()` also strips the id-less `data-jw-selection-toolbar` variant of the extension leftover.
- `demo/pages.json` Home updated to match, so fresh imports get the same section.
- Build: `rcssmin`/`rjsmin` and PHP were unavailable in the build sandbox (offline), so the new CSS block was minified and appended to `assets/build/home.min.css` by hand (it is the last block of `home.css`, so the result matches a full rebuild); the purged front CSS and critical CSS were then rebuilt by the normal scripts. PHP lint not run: run `php -l inc/content-fixes.php` on staging/CI.

## 2.55.0 / Core 1.7.0 - 13 Dec 2026 (not yet deployed)

FAQ Knowledge Centre from Moses's strategy ("smile 2.docx", `docs/strategy/FAQ-STRATEGY-SOURCE.md`). Full record: `docs/FAQ-KNOWLEDGE-CENTRE.md`.
- **Single source of truth** `demo/knowledge-centre.json`: 60 FAQs (sections A-G), 15 conversational questions (section H), 7 landing pages, gated facts. Rendered by `inc/knowledge-centre.php`.
- **/faq-page/** rebuilt with `[smile_faq_centre]`: contents list, 8 accessible `<details>` accordion sections, answer-first (25-62 words), each linked to its page, "Last reviewed" date. New title/description.
- **7 new pages** (`demo/pages.json`, `[smile_landing]`): /childrens-home-in-nairobi/, /child-protection-in-kenya/, /donate-to-childrens-home-kenya/, /sponsor-childrens-education-kenya/, /volunteer-at-childrens-home-nairobi/, /feeding-programme-for-children-nairobi/, /child-health-and-wellbeing-kenya/, each with breadcrumb, one H1, SEO title/description, answer box, related FAQs and guides.
- **Home H1** from strategy section 8 via `[smile_home_intro]` (inserted after the slider); the slider's first title becomes H2 when the intro is present (`inc/slider.php`).
- **Schema:** FAQPage only on /faq-page/ (`["WebPage","FAQPage"]`, 75 Questions with stable `#faq-<id>` @ids matching the visible anchors); landing WebPages get `mentions` of those @ids, `lastReviewed`, `keywords`. Still one graph, Organization unchanged.
- **Titles/metas:** About Us, Education Programme, Sports, Feeding Programme, Health and Wellbeing, Donate, FAQ (old values in `demo/seo-history.json` so the sync replaces them); 5 stories via `demo/post-seo.json` (only when no hand-typed Rank Math value).
- **Gated facts** (Tools > Smile facts): section 71 admission wording, "more than 300" feeding figure, monthly card giving, individual sponsorship, CCI registration, TU-K article link. Hidden in pages and schema until confirmed.
- **llms.txt:** "Guides and answers" section and a child-protection statement.
- **One-off setup** (option `smile_kc_setup`): creates the pages, upgrades FAQ and Home (backups in `_smile_kc_previous_elementor`). No "Apply latest design" needed.
- **Core 1.7.0:** 11 redirects for mistyped Search Console addresses and short URLs (`/faq/`, `/child-protection/`...).
- CSS: `.smile-kc-*`, `.smile-home-intro*` in `main.css`; Home intro classes added to `scripts/front-used-tokens.txt`. Quality gate passed (PHP lint not run: no php binary in the build sandbox; run `php -l` on staging/CI).

## 2.54.0 - 12 Nov 2026

- **GA4 key events** (`assets/js/main.js`, `inc/analytics.php`): sent with the theme's own gtag (GA4 `G-DJQ2PBW3YN`). Tag Manager stays empty, so nothing is counted twice. No names, emails, phone numbers or message text are sent.
  - `donation_start`: the Paystack giving form is submitted (method `paystack`, plus currency and frequency).
  - `mpesa_details_copy`: the M-Pesa paybill or account number is copied (method `mpesa`).
  - `donation_complete`: the donor returns from Paystack with `?smile_donation=thanks`.
  - `contact_submit`, `volunteer_enquiry`, `partner_enquiry` and `enquiry_submit` (for visit, donation and careers forms): a Smile form was received (`?smile_form=TYPE&smile_status=ok|saved`).
  - `whatsapp_click`: any wa.me or WhatsApp link, or "Send on WhatsApp" in the chat panel (with `link_location`).
  - `?smile_ga_debug=1` sends the visit's hits to GA4 DebugView.
- **Intermittent desktop care-strip shift:** Figtree (body text and the slide headings) is `font-display: optional` and preloaded. When it arrived inside its short block period after the first layout, the slide text was re-measured with different metrics, the slide grew and the care strip (7a9bc3d) moved; PageSpeed listed Figtree as the root cause. A metric-matched "Figtree Fallback" (Arial and Arial Bold with `size-adjust`, `ascent-override` and `descent-override` measured from `figtree-latin.woff2`) now sits behind Figtree in `--smile-font-body`, so a late font no longer changes text size. Same look once Figtree is loaded.
- `build-theme-zip.sh` now actually rebuilds `main.min.js`, because rjsmin is installed.

## 2.53.10 - 11 Nov 2026

- **Meta descriptions within the search-snippet length:** Home (192 to 150 characters) and About Us (167 to 145) in `demo/pages.json`, and the theme fallback in `inc/seo.php`. Same facts, no new claims. Live audit of all 52 sitemap URLs: every page has one H1, a unique title and description, a self-canonical, no noindex and valid JSON-LD; these two descriptions were the only length issues.

## 2.53.9 - 11 Nov 2026

- **"Because of you," now in handwriting:** a shared eyebrow rule in `main.css` (`.smile-eyebrow, .smile-slide__eyebrow { font-family: var(--smile-font-body) !important; letter-spacing: .14em !important }`) overrode the slider's Caveat eyebrow, so it showed in the body font with wide letter spacing even with Caveat loaded (2.53.8 check). The slider eyebrow rule in `home.css` now marks `font-family` and `letter-spacing: 0` as `!important`. The fixed line boxes from 2.53.7 stay, so nothing shifts.

## 2.53.8 - 11 Nov 2026

- **Handwritten slider lines always in handwriting** (`inc/setup.php`): Caveat (51 KB) is preloaded again on the front page only, with low fetch priority so it does not compete with the hero photo. It stays `font-display: optional`, and the eyebrow and note keep their fixed desktop line boxes from 2.53.7, so its arrival cannot move anything.

## 2.53.7 - 11 Nov 2026

- **Remaining desktop care-strip shift (about 0.02 in 2 of 3 runs):** the handwritten slider lines use Caveat (font-display: optional, not preloaded). When Caveat arrived inside its short block period after the first layout, the eyebrow ("Because of you,") and note line were re-measured, the slide grew and the care strip (7a9bc3d) below it moved. On desktop the eyebrow now has a fixed 1.1em line box and the note a 1em line box, both on one line (`assets/css/home.css`), so the font can no longer change the slide height. Same look.
- **Intro section shift (0.004):** the section padding that places the intro below the care strip (`.smile-sec`, `.home .smile-sec`, `.home .smile-sec.smile-intro2`, `.smile-intro2`) was only in the async stylesheet. It is now in the Home critical CSS (`scripts/build-critical-css.py`, `HOME_EXACT`). Critical CSS 60.3 KB to 61.0 KB.
- **Phone-width check of the trimmed Home CSS (2.53.5):** full-page 390px screenshots of `/` and `/?smile_full_css=1` were compared pixel by pixel. The only differences were capture timing (lazy photos not yet loaded and heading underlines mid-animation in the reference shot); nothing unstyled, so the purge safelist is unchanged.

## 2.53.6 - 11 Nov 2026

- **Desktop care-strip shift (0.058 in 1 of 3 runs), fixed** (`scripts/build-critical-css.py`): the boxed-section container rule (`.elementor-section.elementor-section-boxed>.elementor-container`: max-width and `padding-inline: clamp(.25rem,3vw,1.25rem)`) and `.smile-btn-row` were only in the full stylesheet, which loads after first paint. In runs where that stylesheet arrived after the first paint, the 'A safe home / Daily meals' strip (data-id 7a9bc3d) was first drawn without the container padding, then moved when it arrived; in faster runs it arrived before first paint, so no shift. Both rules are now in the critical CSS (Home 59.9 KB to 60.3 KB). Same look.
- **Full-CSS comparison switch** (`inc/setup.php`): `https://smilecommunitycentre.org/?smile_full_css=1` loads the full stylesheets instead of the trimmed front-page copies, for side-by-side checks after Home edits.

## 2.53.5 - 11 Nov 2026

- **Lighter Home styles** (`scripts/purge-front-css.py`, new; `inc/setup.php`): the front page now loads purged copies `main-front.min.css` (126 KB to 48 KB) and `home-front.min.css` (159 KB to 87 KB), holding only rules whose classes/ids appear in the live Home markup (mobile and desktop), in the theme/Core JavaScript, or in a safelist of runtime state classes. Every other page keeps the full files; critical CSS is still built from the full files. The used-token list is saved in `scripts/front-used-tokens.txt`; **after editing the Home page in Elementor, run `python3 scripts/purge-front-css.py --refresh` before building**, or new classes on Home will have no styles. `build-theme-zip.sh` runs the purge (offline) on every build.
- **Home DOM:** an empty browser-extension element pasted into the Home text (`#jw-selection-toolbar-host`) is stripped on render (`inc/content-fixes.php`). The Home body has about 740 elements, below Lighthouse's DOM-size warning, so no sections were restructured.
- **Phone slider heading shift (0.020 in 2 of 4 runs):** the handwritten eyebrow line has a fixed 1.2em height and the three-line heading's reserved height is raised to 3.45em, which covers its accent line, so neither can push text below.
- **Programme card photos** (wp-image-1048 and the others): the image widget itself is now a fixed 16:11 box and the photo fills it (object-fit: cover), so the image size never decides the layout. Same look.

## 2.53.4 / Core 1.6.2 - 11 Nov 2026

- **Donate form styles in the head** (Core `includes/donations.php`): `smile-give-css` was printed inside the Donate hero card, so the hero intro could paint before the form/hero rules were parsed and then move (Donate CLS 0.017 mobile, 0.029 desktop). It is now printed in `wp_head` on pages using `[smile_donate_form]`, `[smile_give_hero]` or `[smile_manage_giving]`; the shortcodes then skip it (shared `$GLOBALS['smile_pay_styles_done']` flag).
- **Photo widgets** (`.smile-photo img`, e.g. wp-image-13 "Young pupils in school uniform"): `height:auto`, so the existing width/height attributes (800x416) and aspect-ratio rules reserve the box.

## 2.53.3 - 11 Nov 2026

- **Home closing band:** the "Help make everyday care possible." heading now sits on a solid dark green panel, so Lighthouse can measure its white and yellow text (mobile contrast warning). Photo, overlay, eyebrow, text and buttons are unchanged.
- **Donate mobile layout shift (0.018):** the menu button (`.smile-nav-toggle`) had no rules in the critical CSS (the KEEP pattern matched `.smile-nav` but not `.smile-nav-toggle`), so it painted as a plain button and resized when the full stylesheet arrived, moving the header and the hero below it. `nav-toggle` is now kept in the critical CSS (open-menu states excluded via `.smile-nav-open`).

## 2.53.2 - 11 Nov 2026

- **Heading and body fonts never swap late** (`inc/setup.php`, `assets/css/main.css`): Figtree (body) now uses `font-display: optional` like Nunito, and the heading font stack no longer falls back to Figtree. Lighthouse's test machine has no Arial, so headings fell through to Figtree, which then swapped in and re-wrapped the slide h1 (Home mobile CLS 0.109), the article h1 (0.061) and the pillars strip text (Home desktop 0.058).
- **Slide h1 room reserved on phones:** the three-line split-slide title keeps `min-height: 3.3em`.
- **Closing band contrast:** the yellow bar under "everyday care possible." now sits under the words instead of behind them.
- **Programme card photos** (`.smile-pcard__img img`, e.g. wp-image-1048) and photo widgets get `height:auto`, so the box keeps its ratio and counts as sized.

## 2.53.1 - 11 Nov 2026

- **Home desktop layout shift (0.198) fixed:** the "A safe home / Daily meals / Schooling" pillars strip (`.smile-pillars`, widget 7a9bc3d) overlaps the bottom of the slider, so it is in the first screen. Its rules are now in the Home critical CSS (`scripts/build-critical-css.py` KEEP list; skipped on inner pages), so it no longer jumps from an unstyled list into the card grid when the async stylesheet arrives.
- **Contrast checks on Home:** the slider, its track and slides, and the closing "Help make everyday care possible" band now have a dark green background colour under their photos, so the white and yellow text is measured against dark green. The closing band's highlighted words keep a solid yellow.
- **Donate privacy note:** the Privacy Policy link is underlined, so it does not rely on colour alone.
- **Descriptive link text** (`inc/seo.php`, `smile_describe_generic_buttons`): Elementor "Learn more" buttons get hidden screen-reader text naming the linked page ("Learn more about Feeding Program"). The visible label is unchanged. This covers the four Home buttons (Education, Feeding, Health and Wellbeing, Sports).

## 2.53.0 - 11 Nov 2026

- **Staging links and editorial labels removed from posts** (`inc/content-fixes.php`, new): a one-off clean-up that runs once in wp-admin and then records `smile_content_fix_2530`. It rewrites `topnotchmall.co.ke/smilescommunity` links to the live domain in every post, page and Elementor template, and removes the writer's labels "Quick Answer (Featured Snippet Target)" and "Donation Call to Action". Before the fix the REST scan found 8 posts: 151 (sponsor guide: Donate, About, Feeding, Contact + both labels), 152 (Donate link + label), 159, 161, 163 (Donate links and image URLs), 166, 182 and 183 (Donate links). Posts are saved with wp_update_post, so revisions are kept.
- **Heading font no longer shifts layout** (`inc/setup.php`): Nunito now uses `font-display: optional` (still preloaded). Fixes the mobile CLS on the Home slide h1 (0.090) and the article h1 (0.061). On a very slow first visit, headings may stay in the metric-matched fallback for that page only.
- **Footer contrast audit** (`assets/css/main.css`): removed `content-visibility: auto` from the footer. The colours already pass (cream #DCE7E2 and yellow on #0B4021), but the skipped render made Lighthouse check them against white.
- **Highlighted heading words** (`.smile-em`): solid text colour per section, with the yellow smile mark placed under the text.
- **Soweto-Kayole photo** (`.smile-community-photo img`, wp-image-1053): fixed 1024/497 shape with `height:auto`, so its space is reserved before it loads.

## 2.52.0 - 11 Nov 2026

- **Fewer render-blocking stylesheets** (`inc/lean-assets.php`): small local CSS files (Hello reset, Elementor kit, page, header/footer template, widget-heading, widget-image, base desktop/mobile; each under 8 KB) are printed inline in the head in the same order and media, instead of about nine separate blocking requests. Elementor's 54 KB `frontend.min.css` stays external.
- **GA4 and Tag Manager deferred** (`inc/analytics.php`): dataLayer, gtag() and the GA4 config run at once, but the Google scripts (about 260 KB) load on the first scroll/tap/key/mouse move, or when the browser is idle after load (within about 4 s). Off switch: `smile_analytics_defer` filter.
- **Story featured image layout shift (CLS 0.140) fixed:** the article image rules are now in the inner-page critical CSS, and the image box has `height:auto` and a fixed `aspect-ratio`, so its space is reserved before it loads.

## 2.51.1 - 11 Nov 2026

- **Fixed desktop layout shift on the home slider (CLS 0.815 in PageSpeed).** The slider section's own layout rules (`.smile-slider-sec ...`, including where the slide text sits at 768 px and wider) were never in the critical CSS, so the slide text jumped when the full stylesheet arrived. `slider-sec` is now in the critical CSS selector list. Existing bug, not caused by 2.51.0.

## 2.51.0 - 11 Nov 2026

- **Smaller inline critical CSS.** `scripts/build-critical-css.py` now keeps only the matching selectors of each rule (not the whole comma list), leaves interaction states (:hover, :focus, open menu) to the full stylesheet, skips print media, and skips components that are never in a template's first screen (home: page banner, breadcrumbs, FAQ, stories lead; inner pages: slider, FAQ). Home: 81.0 KB to 55.2 KB (10.6 KB gzipped); inner: 66.1 KB to 53.5 KB. The remaining bulk is the header menu (desktop menu and mobile drawer markup are in the first screen).
- **Elementor footer CSS loads in the background** (`inc/lean-assets.php`): the footer template is always below the fold. The page's own Elementor CSS, the kit and Elementor's frontend layout CSS stay render-blocking because they lay out the first section (moving them would cause layout shift).

## 2.50.0 - 11 Nov 2026

Mobile LCP work (Search Console: "LCP issue: longer than 4s (mobile)", 33 URLs in one group, group LCP 4.2s, CrUX data to 8 Nov 2026).
- **Home hero photo preloaded.** The bundled first slide had no preload (the preload only handled Media Library images), so phones discovered it after about 90 KB of inline CSS. Now preloaded in the head with the same srcset/sizes as the `<img>`.
- **1200 px slide photos added.** Phones at about 2.6x density were downloading the 1600 px file (feeding-tables: 95 KB); they now get 1200 px (63 KB). All six slides have a 1200 px version (25-30% smaller).
- **Caveat font no longer preloaded** on the home page (51 KB, decorative, `font-display: optional`); it was competing with the hero photo.
- Findings recorded in `docs/performance.md`: the field data is a 28-day window, and the new site went live on 4 Nov 2026, so most of the 4.2s comes from the old site. Cached page TTFB is about 0.7s, but uncached it is 1.5-2.1s (VivaWebHost), so WP Super Cache preload mode was enabled to keep pages warm. Validate the fix in Search Console from about 2 Dec 2026.

## 2.49.1 / Core 1.6.1 - 11 Nov 2026

- Old sitemap addresses (`/sitemaps.xml`, `/sitemap.xml`, `/wp-sitemap.xml`) now reach Rank Math's `/sitemap_index.xml` in one 301. The saved redirect list from the original activation still pointed to `/wp-sitemap.xml`, causing two hops; built-in sitemap rules now always win.
- Verified live after 2.49.0: one JSON-LD block (theme graph), GA4 and GTM each loaded once (2 ID occurrences each: script + config/noscript), robots.txt and llms.txt live, `/shop/`, `/cart/`, `/volunteer.html` 301 in one hop, feeds send `X-Robots-Tag: noindex, follow`, GA4 Realtime receiving data.

## 2.49.0 / Core 1.6.0 - 11 Nov 2026

- **Rank Math SEO replaces SEOPress.** Theme titles and descriptions now feed Rank Math (`rank_math/frontend/title`, `rank_math/frontend/description`); hand-typed Rank Math values win, older SEOPress values are read as a fallback. Rank Math's JSON-LD is switched off so the theme's connected graph is the only schema. Setup wizard recommends Rank Math instead of SEOPress; importer and careers write both meta keys.
- **Analytics in the theme** (`inc/analytics.php`): GA4 `G-DJQ2PBW3YN` and GTM `GTM-TDZHTDQF`, not for logged-in staff, silent while SEOPress is still active (no double counting).
- **AI and crawler readiness** (`inc/ai-discovery.php`): robots.txt with explicit rules for Google, Bing, Apple, OpenAI, Perplexity, Anthropic and Common Crawl (all allowed; admin and search closed) and the active sitemap address; `/llms.txt`; feeds `noindex, follow` (15 feed URLs were "Crawled - currently not indexed").
- **Search Console 404s and old URLs (Core):** `/shop/`, `/cart/`, `/checkout/` to Donate, `/my-account/` to Home; old static-HTML addresses (`/volunteer.html`, `/smile-children-s-home-kenya.html` and others) to their pages; old sitemap addresses go to Rank Math's `/sitemap_index.xml` when Rank Math is active.
- Merged PR #22 first (verified facts: founder Margret Nekesa Khaemba, CBO, Organization type, no unverified postal box, periodic volunteering).
- Docs: `docs/SEO.md` (Rank Math, analytics, AI section), new `docs/crawler-access-matrix.md`.

## 2.48.2 / Core 1.5.2 (Re-check stuck donations with Paystack)
- **Smile Centre > Donations** has a **Re-check with Paystack** link on every donation that is not marked Paid, plus a bulk action of the same name (up to 50 at a time). It asks Paystack's verify API for the real status: a successful payment whose amount and currency match is marked Paid (and the receipt/notice steps run as usual); abandoned, failed or reversed payments get that status; anything else stays Pending. A notice lists each reference and its result.
- Useful when a donor paid but closed the window before returning to the site and the webhook did not arrive.

## 2.48.1 / Core 1.5.1 (Donate hero: compact form card)
- The "Give a smile" card in the Donate hero is tighter, so the amounts, name, email and **Donate** button fit the first screen on a normal laptop: "How often?" and "Currency" sit side by side, amounts are a compact 3-column grid (two-line descriptions), and "Other amount" is a normal tile beside KES 10,000 instead of a full-width row.
- The headline now starts at the top of the hero, level with the card, instead of sitting low with empty photo space above it.
- Phones keep a 2-column amount grid with "Other amount" full width.

## 2.48.0 / Core 1.5.0 (Donate page: form in the first screen)
- **New `[smile_give_hero]`** for the Donate page hero: headline, short lead and trust points on the left, the "Give a smile" Paystack form as a white card on the right. On phones the form comes straight after the headline, with the trust points below it. Attributes `eyebrow`, `title` and `lead` keep the wording editable; the defaults are the existing Donate page text.
- Use it in the hero section with the classes `smile-sec smile-pagehero smile-pagehero--give` (the demo Donate page is updated). If online giving is off, the hero shows the headline only.
- `[smile_donate_form]` now renders once per page, so a second copy further down the page is skipped automatically.

## 2.47.5 / Core 1.4.2 (Paystack payment window on the Smile page)
- **Donors stay on smilecommunitycentre.org.** The donation form now opens Paystack's secure payment window (Paystack Inline v2, `resumeTransaction`) over the Donate page instead of sending donors to checkout.paystack.com. The server still starts the transaction (same reference, amount, plan and metadata), and the payment is still verified on the server and by the webhook.
- After paying, donors land on the usual thank-you message; closing the window shows the "not completed" message.
- **Fallback:** if Paystack's script can't load or the window can't open, the form falls back to the previous full-page redirect, so giving never breaks.
- `Permissions-Policy` now allows `payment` for checkout.paystack.com, so wallet payments can work inside the window.

## 2.47.4 / Core 1.4.1 (Paystack key status on the settings page)
- **Smile Centre > Centre details > Online donations (Paystack)** now shows a status line under the heading: the Paystack mode (test or live), whether the secret key for that mode was found in wp-config.php, and the webhook URL to enter in Paystack. The key itself is never shown. The status function existed in 1.4.0 but was not displayed.

## 2.47.3 (mobile hero heading shift)
- **A metric-matched fallback font for Nunito.** Fresh mobile PageSpeed on 5 Nov showed CLS 0.108 on `h1.smile-slide__title` while Nunito swapped in. A new `Nunito Fallback` font-face (local Arial, Liberation Sans or Arimo) is sized to Nunito's measured widths and line metrics:
  - weights 200-500: `size-adjust` 100.19%
  - weights 600 and up (headings): matched against Arial Bold, `size-adjust` 95.35%
  - ascent, descent and line-gap overrides from Nunito's own file

  Text no longer re-wraps or moves when Nunito arrives. `--smile-font-display` is now `"Nunito", "Nunito Fallback", "Figtree", ...`.
- **Hero slide image** has `aspect-ratio: 1600 / 871` as well as its width and height attributes. Lighthouse had flagged it as "unsized".
- The minified CSS and critical CSS have been rebuilt.

## 2.47.2 (desktop layout shift from fonts)
- **Caveat no longer swaps in late.** One desktop PageSpeed run on 4 Nov showed CLS 0.747 on the hero slide content, with the Caveat web font listed as a contributor. Caveat is decorative (captions and signatures), so it now uses `font-display: optional`: if it isn't ready for the first paint, the fallback stays and nothing moves. On the home page it is also preloaded, so it is usually ready in time. Nunito and Figtree are unchanged (preloaded, `swap`).

## Core 1.4.0 (Paystack donations: one-time and monthly)
- **New `[smile_donate_form]`:** a Paystack donation form with:
  - one-time or monthly giving
  - KES and USD amounts (standard presets: KES 1,000/2,500/5,000/10,000 and USD 10/25/50/100, each with an impact line), plus a custom amount
  - an optional "cover the processing fee" tick box, off by default
  - an accessible, mobile-first layout matching the site palette. It works without JavaScript; the script only updates the button label and shows the fee amount.
- **Payments:** donors pay on Paystack's own checkout page, so card data never touches the site.
  - Monthly gifts use Paystack Plans and Subscriptions. One plan is created per currency and amount, then reused.
  - Every payment is verified on the server against the stored amount and currency before it is marked paid.
- **Webhook** `POST /wp-json/smile/v1/paystack`:
  - checks the HMAC-SHA512 signature on every request and processes each reference only once
  - records monthly renewals and stores subscriptions
  - tracks cancellations and failed renewals, and tells staff when a renewal fails
- **New `[smile_manage_giving]`:** Paystack emails donors a secure link to update their card or cancel. The page never reveals whether an email address has a gift on file.
- **Records and emails:**
  - a private Smile Centre > Donations list with amount, type, status and reference, plus a CSV export that is safe from formula injection
  - branded HTML receipts for donors
  - staff notices
- **Security:**
  - keys are read only from `wp-config.php` (`SMILE_PAYSTACK_SECRET_KEY`, optional `SMILE_PAYSTACK_TEST_SECRET_KEY` and `SMILE_PAYSTACK_MODE`)
  - the form has a nonce, a honeypot and a limit of 10 payment starts per hour per visitor; the manage form allows 5 requests per hour
  - the return URL is validated, and the redirect only goes to `checkout.paystack.com`
  - donation result pages are never cached
  - CSP `form-action` now allows `https://checkout.paystack.com`
- **Settings:** Smile Centre > Centre details > Online donations (Paystack), for administrators only. Covers on/off, currencies, amounts, fee percentages (KES 2.9%, USD 3.8%), the notification email and the manage page URL.
- Setup and test steps: `docs/paystack-donations.md`.

## 2.47.1 (fix: layout shift with lean mode)
- **Critical CSS was missing the slider and header element rules.** The selector filter in `scripts/build-critical-css.py` used `\b` after the block name, and `_` counts as a word character, so BEM elements like `.smile-slide__content`, `.smile-slider__controls` and `.smile-header__inner` were left out. On slow loads, the hero text and controls moved when the full stylesheet arrived. This caused CLS 0.481 in one of three mobile PageSpeed runs on 4 Nov. The filter now matches BEM elements (`__`) and modifiers (`--`), and the critical files have been rebuilt: 14.8 KB gzipped for home and 12.2 KB for inner pages.

## 2.47.0 (lean assets, opt-in)
- New `inc/lean-assets.php`, turned on with `define( 'SMILE_LEAN_ASSETS', true );`. It is off by default; test it on staging first.
  - Elementor's frontend scripts (and jQuery when unused) are skipped on pages that use only static widgets. All pages except FAQ qualify today. Each page and its header and footer templates are checked automatically.
  - Critical CSS is inlined in `<head>`, and the theme stylesheets load without blocking rendering (preload plus a noscript fallback). Elementor's CSS stays blocking to avoid layout shift.
- **FAQ without Elementor JS:** Elementor accordion widgets render as native `<details>` elements for all visitors. The questions and answers are still edited in Elementor and look the same as before (new `.smile-faq__*` rules in `main.css`). The FAQ page no longer needs Elementor's scripts. To switch it off: `smile_native_accordion` filter.
- **Mobile image delivery:** the bundled hero slides now include 720 px versions (`*-720.webp`) in their srcset, so phones no longer download the 960 px file.
- **Accessibility:** a `<main id="content">` landmark is added around page content on Elementor full-width pages, so both skip links now land on the content. The parent theme's second skip link is visually hidden but still focusable; it was `display:none`, which Lighthouse reports as not focusable.
- New `scripts/build-critical-css.py`, which builds `assets/build/critical-home.min.css` and `critical-inner.min.css`. It runs from `build-theme-zip.sh`.
- Plan and staging test steps: `docs/lean-assets-plan.md`.

## 2.46.1 (mobile speed)
- **jQuery no longer blocks rendering.** It was the only blocking script in `<head>`. It now loads in the footer on the public site, after the page has painted. Everything that uses it (Elementor) was already in the footer. This is skipped for signed-in users and in the Elementor editor. To switch it off: `add_filter( 'smile_jquery_in_footer', '__return_false' )`.
- **Lighter slides on phones.** Every hero slide after the first now uses the 1280 px image size instead of 1920 px. The first slide is unchanged.
- **Server config:** JavaScript is served as `text/javascript`, which the compression and cache rules in `docs/server/htaccess-production.conf` did not cover. Live JS files were going out uncompressed with only one week of caching. Both rules now include `text/javascript`.

## 2.46.0 / Core 1.3.7 (security, production)
- **Redirect targets validated:** only `/path` or `http(s)://host` targets are accepted. `javascript:`, `data:` and `//host` targets are ignored. Absolute targets that an administrator adds now redirect correctly instead of falling back to wp-admin.
- **Rate limits behind a CDN:** new `smile_core_client_ip()`. Forms and the login limiter use the forwarded visitor IP only when the request comes from a trusted proxy (`SMILE_TRUSTED_PROXIES` or the `smile_trusted_proxies` filter). The default behaviour is unchanged.
- **Server configuration** in `docs/server/`: production `.htaccess` (security deny rules, HTTPS, Brotli/Deflate compression, one-year caching for versioned assets), an uploads `.htaccess` that blocks script execution, and a `wp-config.php` hardening guide.
- Docs: SECURITY-AUDIT production re-audit, and status updated to live in the PRD, README, AGENTS and ARCHITECTURE docs.

## Unreleased (repository clean-up after launch)
- Removed the outdated standalone copy of Smile Community Core (1.0.1) from `wp-content/plugins/`. The only maintained copy is the one bundled in the theme (`plugins/smile-community-core`, 1.3.6), which the Smile Setup wizard installs. The old copy contained a separate page builder that could overwrite pages with older content and change search-engine visibility.
- Added a GitHub Actions workflow (`.github/workflows/build.yml`) that runs PHP 8.3 syntax checks and builds `smile-community-child.zip` as a downloadable artifact.
- Docs: corrected the bundled plugin version (1.3.6), and added sub-folder-to-root migration steps (serialized-safe search and replace, `.htaccess` RewriteBase, site URLs).

## 2.45.1 (sync with edits made on the site)
- `demo/pages.json` now matches the page content edited directly in WordPress on the staging site (export of 31 Oct 2026), so "Apply latest design" no longer overwrites those edits:
  - **Home:** new "who we are" intro aligned with Kenya's Care Reform Strategy; badge now "Since 2016"; HIV/AIDS card renamed "Health & Wellbeing" with a "Learn more" button; new featured Google review quote.
  - **About Us:** "Since 2016" intro; banner photo is now the founder with children.
  - **Our Founder:** founder photo is now the founder with children.
  - **Health and Wellbeing:** updated HIV/AIDS introduction text.
- Stray browser-extension markup (`jw-selection-toolbar-host`) that the editor had saved into text blocks is removed. Theme and plugin files on the site were already identical to 2.45.0.

## 2.45.0 (speed)
- **Lighter CSS on inner pages.** `scripts/build-css.py` now also writes `main-inner.min.css` and `home-inner.min.css` without the home-page-only rules (slider, pillars, intro, programme cards, appeal, founder, ways-to-help head, voices, closing). Inner pages load home styles of 118 KB instead of 159 KB (about 20 KB gzipped instead of 26). The home page, the Elementor editor, Customizer previews and any page that uses one of those sections still get the full files (`smile_needs_full_css()`), so editing is unchanged.
- **Banner photos load first and right-sized (About, Donate and every page with a photo banner).** The banner photo was preloaded at the wrong size while Elementor painted the full original, so browsers found it late. The page now preloads the exact phone (768 px) and desktop (1536 px) files with high priority and points the banner at them. It follows whatever photo is chosen in Elementor; nothing changes inside the editor.
- **Donate banner compressed.** A theme copy of "children eating at the centre" replaces the 867 KB original on the page: 203 KB on desktop, 74 KB on phones (`assets/images/heroes/`). Choose a different banner in Elementor and that photo is used instead.
- **Contact map loads on scroll.** Google Maps (about 500 KB) now loads only when a visitor scrolls near it, with a light map-pin placeholder; without JavaScript it loads as before. Smile Community Core 1.0.1 / bundled 1.3.6.

## 2.44.1
- **Home copy matches the founders' approved content document (29 Oct 2026).** Cross-checked every heading, paragraph, caption and button in sections 2.2-2.11: all match except the HIV/AIDS card button, which 2.36 had changed to "Support Health" plus "Learn more". Restored the approved single button "Explore This Program" (to Health and Wellbeing). Apply latest design to update.

## 2.44.0
- **Bottom bar docked to the screen edge.** The 2.43 floating rounded dock left a gap under it with page content showing through. It is now a full-width bar fixed flush to the bottom of the screen (white, thin top border, soft shadow), with the phone's gesture area included inside it. Active-page highlight and the raised yellow Donate button stay; page content and the WhatsApp button are kept clear of it.

## 2.43.0 (mobile menu)
- **Sub-menus are never hidden.** The menu drawer's contact block (Donate, two contact cards and the hours line) was fixed at the bottom and took about a third of the screen, so opened sub-menus slid behind it with no sign the list could scroll. Now only the menu list scrolls; the footer is one compact row (Donate, round Call and WhatsApp buttons); a soft fade and a small "More" tag appear while there is more below; and an opened sub-menu scrolls itself into full view.
- **Calmer menu rows:** bolder labels, softer dividers, and the opened section gets a light background.
- **Bottom bar redesigned** as a floating rounded dock: even spacing, a green pill with a yellow tick on the current page, the raised yellow Donate button, and page content and the WhatsApp button kept clear of it.

## 2.42.0
- **Menu chevrons stay still.** The sub-menu arrows no longer flip; they sit beside the label as a fixed 18 px item (turning yellow on hover or when open), so they can never cover letters. The current-page underline stops before the arrow. Phones: the round arrow button no longer flips either.
- **Headings never run under photos.** Emphasised words in headings (for example "A chance to move forward.") used to stay on one unbreakable line and slid under the photo beside them. They now wrap with the rest of the heading on every screen; columns can no longer be pushed wider than their space, and the intro heading is sized to its column, with the text layer above the photo.

## 2.41.0 (mobile)
- **Menu opens clearly on phones.** The sticky header formed its own layer, so the dimmed backdrop sat on top of the open menu and blurred it. The menu panel now always sits above the page; the backdrop is a plain dim layer behind it.
- **One menu button.** The bottom bar's "Menu" button is gone (the header button is the menu); Home, Programmes, Donate and Contact share the bar evenly.
- **Content stacks into one clean column on phones.** Text and photo, and headings with their "All programmes"/"All stories" buttons, were squeezed side by side; every section now stacks full width with readable heading sizes, consistent spacing and 4:3 photos.
- **Buttons the same size.** On phones every call-to-action button is full width and 52 px tall, stacked with even gaps (slider, appeal, closing, page bands).
- **Hero slider on phones.** Photo on top, then the message on solid green straight after it (no empty band or mismatched green strip); full text visible, buttons stacked and equal; dots sit on the photo.

## 2.40.0
- **Sub-menus are obvious again.** About, Programmes, Impact and Get Involved show a clear round chevron next to the label that turns yellow and flips when the sub-menu opens (2.38's underline had taken over the arrow's slot and shrunk it to a tiny yellow mark). The current-page underline no longer clashes with it, dropdowns have a small pointer and a hover bridge so they don't close while moving the mouse down. Phones and tablets get a 44 px round chevron button beside each parent item and a yellow guide line beside the opened sub-menu.
- **Accessibility:** one "Skip to content" link instead of two; the WhatsApp button has a spoken label.
- **Gallery:** opening a photo shows only the Smile photo viewer (Elementor's own lightbox no longer opens on top of it).
- **Volunteer page wording:** "there is a place for your skills" replaced with register-your-interest wording that matches the "placements full" notice (Apply latest design).

## 2.39.0
- **Hero slider text is never cut off.** On the first slide ("Because of you, / They eat. They dream. They smile.") the top line was hidden under the header because the slide had more text than the fixed-height slider could hold. On tablets and desktops the slider now grows to fit its tallest slide (all slides stay the same height and still cross-fade), the text has proper room above and below, and the split slide uses a slightly calmer type size. On short laptop screens the small handwritten "Change a life today." line is hidden to keep everything visible. Phones are unchanged.
- **Go-live link check (29 Oct 2026).** All 55 addresses in the live smilecommunitycentre.org sitemaps (28 posts, 16 pages, 12 categories) are in `docs/old-urls.txt`; `scripts/check-old-urls.sh` on staging: 96 of 96 old addresses (sitemaps, categories, pagination, feeds, tags, old ?p= links) open a working page with at most one 301 redirect.

## 2.38.0
- **Top menu balanced.** Logo on the left, menu centred in the space between, Donate on the right; even spacing between items, larger tap targets, a soft hover highlight and a yellow underline for the current page; dropdowns as tidy cards. Spacing tightens slightly on smaller laptops so nothing crowds.
- **"A home, care and opportunity" redesigned.** Balanced 52/48 split with more breathing room; larger heading; the lead paragraph now uses the full column (a clash with the Stories layout was squeezing it into a narrow strip; this also fixes the same squeeze on the feeding appeal, page banners and closing text across the site); three even tick rows; tall photo with a sunshine block behind it, a dot pattern and a floating "Since 2009" badge.
- **Hero:** text, buttons and slider dots now sit clear of the pillars strip.
- **Ways to help and Supporter voices:** headings centred; tighter, even gaps (the big gap above the cards and the line before the volunteering note are gone).
- **Closing appeal:** "Every day matters" back to a small label; heading, text and buttons stacked and centred.
- Re-run **Apply latest design** for the "Since 2009" badge.

## 2.37.0
- **Lighter photos.** All bundled photos and slider images recompressed (same sizes and sharpness): 3.6 MB down to 2.9 MB in total; the largest slider image went from 299 KB to 182 KB, and the first slide that every visitor downloads is smaller.
- **Smaller CSS.** New `scripts/build-css.py` rebuilds all minified CSS in one step and strips more whitespace safely: main 115 KB (20 KB gzipped), home 141 KB (23 KB gzipped).
- **Security, section 7 of `inc/security.php`:** theme/plugin code editor disabled in wp-admin, pingbacks and trackbacks off, comments closed on pages and media, application passwords off, and "Lost your password?" limited to 5 requests per hour per connection. Each can be switched off with a filter.
- **Code guide.** New `docs/CODE-GUIDE.md`: where everything lives, how the CSS is organised, how to rebuild and check, and a security summary including the server settings a theme cannot control.

## 2.36.0
- **Home page redesign (senior UI/UX pass).**
  - New signature "pillars" strip that overlaps the bottom of the hero: A safe home, Daily meals, Schooling, Healthcare, each with an icon (2 x 2 on tablets and phones).
  - Intro: balanced 54/46 split, a readable lead (it was squeezed into a narrow column), checklist as tidy tick rows, and a different photo (children with hygiene kits) so the founder photo is no longer used twice.
  - Founder section mirrors the intro (photo on the left) for a better zig-zag rhythm.
  - Programme cards: equal heights, images the same shape, titles aligned, buttons lined up at the bottom, and every card now has "Support" plus "Learn more" (Health card included).
  - Ways to help: the three stacked sections now read as one seamless forest band (the visible seams and lighter strip are gone), centred heading, even cards, pill-style volunteering note.
  - Supporter voice: featured quote card with a yellow quote badge.
  - Closing appeal: centred, larger heading, yellow emphasis (the green-on-green words were unreadable), eyebrow on one line, buttons centred.
  - Phones: full-width buttons, smaller photo accents, no forced title heights.
- **Inner pages, one consistent system.** Page banners are taller with a left-to-right forest overlay, larger headings, readable lead and a three-colour brand stripe; even section spacing; text + photo sections split and centred evenly (stacked on tablets); consistent photo shape and shadow; shared card radius, shadow and hover lift across all card grids; the "Help a child stay safe, fed and in school" band is centred with soft yellow and coral light, readable text and full-width buttons on phones; roomier, accessible forms with a clear focus ring; tidier FAQs and breadcrumbs.
- Re-run **Apply latest design** to get the new home pillars strip, the new intro photo and the Health card buttons.

## 2.35.0
- **Brand heading font bundled.** Nunito (the Smile Logo Kit heading font, SIL Open Font License, licence in `assets/fonts/OFL-Nunito.txt`) is now served from the theme as a single latin variable WOFF2 (`assets/fonts/nunito-latin.woff2`, about 40 KB, weights 200-1000) and preloaded. Headings now match the logo kit exactly on every device; Figtree stays as the fallback. The block editor uses it too.
- **One logo size on every page.** The header logo is locked to 60 px tall (50 px when scrolled, 48/44 px on tablets and phones, 40 px on very small screens) and the footer logo to 72 px, with rules no page or Elementor setting can override. Fixes the oversized logo on Get Involved.
- **Navigation stays visible while scrolling.** The menu used to scroll away because it was only sticky inside the Elementor header wrapper. The wrapper is now pinned: the green top bar scrolls off, and the logo, menu and Donate bar stay at the top and compact slightly with a soft shadow. Works on large screens, tablets and phones, with or without the WordPress admin bar (also when Elementor is off). Anchor links land below the header; motion is reduced for visitors who prefer less animation.

## 2.34.0
- **Page-by-page polish after a full review of all 19 pages on staging.**
- **Logo:** header now uses the kit's no-tagline lockup (full colour) so "SMiLE Community Centre" reads clearly; the footer uses the official Reversed lockup (yellow and coral on Forest Green) with no white panel. New favicon and phone icons from the supplied symbol artwork.
- **Readable buttons everywhere:** white text on green buttons (Where help is needed now, See our gallery), Forest Green text on yellow buttons (footer Donate Now), white outline buttons on dark bands and the slider.
- **Dark green banners** ("Help a child stay safe, fed and in school" and others): white headings and text, yellow accents, yellow primary button, white outline secondary buttons.
- **Home:** Ways to help rebuilt as four even cards with readable titles (its class names clashed with an older component); centred headings in Ways to help, Supporter voices and the closing appeal; closing text readable on the photo; side-by-side buttons; one clean accent behind each photo instead of stacked boxes; comfortable reading width for the intro.
- **Programme pages:** "Our other programmes" cards now show the photo across the whole card (new authentic photos for Education, Feeding and Sports); spacing fixed after emphasised words ("further here").
- **About Us:** mission and vision icons sit above their labels.
- **Stories:** balanced side column and full story titles.
- **WhatsApp chat:** no longer pops a welcome bubble over the page; compact round button on desktop.

## 2.33.0
- **New logo applied (Smile Logo Kit v1.2).** Primary full-colour lockup in the header, the approved reversed colourway on the Forest Green footer, the sign-in screen, and new browser and phone icons (symbol on Sunshine Yellow). 1x/2x/3x PNG and WebP, the master SVG and a 512 px symbol are in `assets/images/brand/`. Sizes respect the kit minimum (full lockup at least 150 px wide).
- **Brand colours and type.** Theme tokens, Elementor global colours and hard-coded colours moved to the kit palette: Forest Green #0B4021, Sunshine Yellow #FDDC05, Warm Coral #ED5534 (eyebrows/accents, darkened to #B8391C for text contrast). Headings use Nunito ExtraBold when installed, otherwise Figtree heavy (rounded, closest match); Newsreader is no longer preloaded. Pill buttons, yellow header rule and footer band.
- **Home page rebuilt to the revised content structure (29 Oct 2026)**, entirely from native Elementor sections, columns, headings, text, images and buttons so every word, photo and link is editable in Elementor: hero slider (new copy "Help us give orphaned and vulnerable children..."), "More than shelter. A chance to move forward.", new Soweto community section (wide photo with caption, photo above text on mobile, links to About Us #community), four programme cards (Education, Feeding Program, HIV/AIDS Counselling & Support, Sports & Talent), feeding appeal, founder introduction, four ways to help with the volunteer availability notice, supporter voice (Ruth Kamau), stories and updates, and a closing appeal.
- **Eight new authentic photos** bundled in `assets/images/photos/` (JPEG for the Media Library, 1200/640 WebP) and added to `demo/images.json` with alt text from the photo plan. New `theme:` sources are copied from the theme instead of downloaded; **Apply latest design** imports any missing bundled photo automatically, and sections fall back to the bundled WebP if a photo is not in the library yet. `medical.jpg` was not added (restricted in the photo plan).
- **Slider**: new slide photos (feeding, founder with children, school uniforms, sports court) and a Sports and Talent slide.
- **Inner pages**: new banner photos on About Us, Our Founder, Education, Feeding and Sports; About Us community section uses the Soweto view and has the anchor `#community`.
- **Office hours**: Mon-Sat 9am-5pm, Sun from 2pm (top bar, contact cards, help box, Smile widgets); Saturday counts as an office day by default.

## 2.32.0
- **The whole site is now editable in Elementor (no Elementor Pro needed)**, following the same pattern as ThemeForest themes such as Ryse.
- **Smile Theme Options (Redux Framework).** Appearance > Smile Theme Options: site header and footer templates, top bar, Donate button, WhatsApp chat, footer line, brand colours, content width and custom CSS. Redux Framework is listed in Smile Setup > Plugins (one click). Without Redux, a built-in screen at the same place keeps header/footer, colours and custom CSS working. Top bar, Donate, WhatsApp and footer line stay in step with Appearance > Customize both ways. All values live in the `smile_options` option.
- **Elementor header and footer.** Build a header or footer as an Elementor template (Templates > Saved Templates, type Section) and choose it site-wide in Smile Theme Options. Any page can choose its own header/footer, the built-in one, or hide them: Elementor > Page settings > Smile header & footer, or the "Smile header & footer" box in the WordPress editor (both save to the same place). Safe fallback: if nothing is chosen, Elementor is off, or the template is missing, unpublished or empty, the built-in header/footer shows exactly as before. Elementor Pro Theme Builder headers still win when present.
- **Smile widgets.** A "Smile Community Centre" panel in Elementor with every section as a widget: all 57 sections plus Site header and Site footer (59), and four building blocks (Logo, Menu links, Social icons, Donate button). Each section widget has Settings (form type, programme, number of stories ...), Texts (every sentence it prints, 791 in total, editable per widget; an empty box keeps the Site text & photos wording), Photos (61 photo slots, per widget) and Style (alignment, heading/text colours and typography, link and button colours) plus Elementor's Advanced tab. Shortcodes keep working, so existing pages are unchanged.
- **Starter templates.** "Create starter header and footer templates" in Smile Theme Options makes two Elementor templates that reproduce the current header and footer, ready to edit. The same templates ship as `elementor-templates/*.json` for Templates > Import.
- Built-in header/footer markup moved to `template-parts/site-header.php` and `site-footer.php`; `header.php`/`footer.php` now choose between the Elementor template and the built-in design.
- New `scripts/build-elementor-widgets.py` generates `inc/elementor/registry.php` and `widget-classes.php` from the shortcodes; it runs in `build-theme-zip.sh`. Re-run after changing any shortcode.
- Elementor's icon font is kept when an Elementor header/footer is in use.

## 2.31.5
- **Old /dev/ links.** Four old pages (Blog, Our goals, Our impact infographic, From a children's home in slums to university) link to 7 photos under /dev/wp-content/uploads/. On the live site those already redirect to the home page, so the photos do not show; the real files are at /wp-content/uploads/... Any old /dev/... address now drops the /dev prefix in one hop (photos go to the real file, /dev/about-us/ goes to /about-us/). The photos themselves will only load after go-live if the old uploads folder is kept.
- Decision recorded (Agnes, 20 Oct 2026): the 9 retired posts stay as redirects; they are not being imported.
- Smile Community Core 1.3.5.

## 2.31.4
- **Old numbered links (?p=2299, ?page_id=263).** The old site's pages link to posts and pages by number. Those numbers are different on the new site, so all 42 of them were 404 on staging. Each old number now redirects in one hop to the right page (27 posts, 15 pages, mapped from the live site on 20 Oct 2026; none of these numbers is used by other content on staging). Previews are not affected. Filter: smile_core_old_id_map. Smile Community Core 1.3.4.
- docs/old-urls.txt now includes the numbered links.

## 2.31.3
- Old category page numbers (/charity/page/2/, /education/page/2/) now always go to page 1 of the matching category. The new archives show a different number of posts per page, so old page numbers could land past the end (/education/page/2/ was still a 404 in 2.31.2). Smile Community Core 1.3.3.
- Verified on staging after 2.31.2: all 18 old tag pages and /blog/page/2/ and /blog/page/3/ now go to Stories; /charity/page/3/ goes to the Charity category.

## 2.31.2
- **Fix: the 2.31.1 tag, blog-page and category-page redirects never ran.** The new tag/blog redirect function was added but not called, and the category "past the last page" check was missing from the shipped file. Both are now in place. Smile Community Core 1.3.2.

## 2.31.1
- **Links found inside old pages, not just the sitemaps.** Crawled all 56 old pages: 123 more linked addresses (feeds, tag pages, archive pages, ?p= links, old /dev/ image paths). All 51 feeds already work. Fixed:
  - 18 old tag pages (/tag/impact/ and others, with /page/N/ or /feed/) were 404 because staging has no tags. They now go to Stories (only when the tag does not exist).
  - /blog/page/2/ and /blog/page/3/ were 404. They now go to Stories.
  - Old category pages past the new last page (/charity/page/3/, /education/page/2/) were 404. They now go to page 1 of that category.
- docs/old-urls.txt now includes these addresses. Smile Community Core 1.3.1.

## 2.31.0
- **No broken links after the switch.** Audited every address in the old site's sitemaps (smilecommunitycentre.org: 28 posts, 16 pages, 12 categories, 19 Oct 2026) against the staging site. All 56 now open a page or 301-redirect to the best match.
- Redirects are now built in (always on), not only saved at activation, so clearing the Redirects screen can no longer break old links. Rules typed at Smile Centre > Redirects still take priority; the screen lists the built-in ones.
- Old category addresses without "/category/" (/charity/, /children/, /orphanages-in-nairobi/, including /page/2/ and /feed/) redirect to the matching category archive.
- Old posts not carried over redirect to the closest page (founder post to Our founder, "half of the world's extreme poor" to Our impact, the COVID announcement to Announcements, the rest to Stories). /education/ goes to the Education category, as on the old site.
- Old SEOPress sitemap files (sitemaps.xml, post-sitemap1.xml and the rest) redirect to the WordPress sitemaps.
- Post addresses: the first administrator visit after the update sets permalinks to /post-name/ (staging used /year/month/day/post-name/), so every old post keeps its exact address. Off switch: smile_core_postname_permalinks filter.
- Smile Community Core 1.3.0.
- Uploaded to staging and verified on 19 Oct 2026: all 59 old addresses (docs/old-urls.txt) end on a 200 page within one redirect. New `scripts/check-old-urls.sh` re-runs the check; AGENTS.md added as the handover file for developers and AI agents.

## 2.30.0
- **Two-step login (two-factor authentication).** The official WordPress.org "Two Factor" plugin is now listed in Smile Setup > Plugins (recommended), so it installs in one click.
- Until it is installed, administrators see a dashboard reminder with an "Install Two Factor" button.
- Once it is active, every staff member who has not set it up sees a dashboard reminder with the six setup steps (authenticator app, QR code, recovery codes, main method, update profile, sign out and in) and a "Set up two-step login" button that opens the right part of their profile. "Remind me in a week" hides it for 7 days (nonce protected).
- Users > All Users shows a "Two-step login: On / Not set up" column when the plugin does not add its own.
- The code screen after the password uses the branded sign-in page: "Two-step verification" heading, large spaced 6-digit code box, tidy links to recovery codes.
- New file inc/two-factor.php; reminders can be switched off with the smile_2fa_reminder filter. Editable texts now 811. Docs updated.

## 2.29.0
- **Speed: banner photo first on every page.** Inner pages (About, Programmes, Donate and the rest) now tell the browser to fetch their banner photo straight away, at high priority and in the right size for the screen, as the home page already did for its first slide. Story pages do the same for their main photo.
- **Lighter photos for new uploads.** Uploads are scaled to at most 1920 px (was 2560 px), PNG photos get WebP copies like JPEGs, and WebP/JPEG quality is 80 (was 84), about 15 to 25% smaller with no visible change.
- **Fewer files for visitors.** The dashboard icon font, the embed helper and the heartbeat script no longer load for visitors (still there for signed-in staff); oEmbed and REST discovery links removed from the page head.
- **Elementor speed settings kept on.** After each theme update, the first administrator visit to the dashboard switches on Elementor's cacheable CSS files, optimised image loading, element caching, lazy background images and local fonts, then clears Elementor's CSS cache once.
- New file inc/performance.php; each part has an off switch (smile_preload_page_hero, smile_light_uploads, smile_trim_frontend, smile_elementor_speed). Docs updated.

## 2.28.0
- **WhatsApp chat fix.** Sending a message could open WhatsApp twice (a new tab and the current page), because the browser returns nothing when a tab is opened in "noopener" mode. It now opens once in a new tab, still safely cut off from the site, and falls back to the same tab only if pop-ups are blocked.
- **Office hours are now settings, not code.** New fields in Smile Centre > Centre details: office opens at (hour), closes at (hour), and "open on Saturdays". They drive both the WhatsApp chat status ("Online now" / "We will reply when the office opens") and the "Office open now" badge on Contact, in Nairobi time. Previously both were fixed at Monday to Friday, 9am to 5pm.
- The "Office open now" badge now also respects weekends (it showed "open" on Saturdays and Sundays before).
- Last fixed English words in scripts made editable in Site text & photos: "Office open now", "Office closed now", "KES", "about US$" (gift calculator), "Play slideshow" and "Pause slideshow" (slider button).
- Full recheck: every PHP file linted, both scripts syntax-checked, quality gate passed; WhatsApp chat reviewed for keyboard use, Escape to close, focus return, the no-JavaScript fallback, the child-privacy note and the CSP form rule.
- Smile Community Core 1.2.2. Editable texts now 792. PRD and SECURITY-AUDIT updated to the current theme and core versions, with a re-check section for 2.28.0 / 1.2.2.

## 2.27.0
- **Nothing hard-coded on the site any more.** Site-wide check of every template and section for fixed wording, numbers, contacts and links.
- Google rating bar: the score (4.7), the number of reviews (111) and the "Read all reviews" link are now settings in Smile Centre > Centre details > Google reviews. Leave the rating empty to hide the bar; the sentence adapts when the count is empty.
- Form drop-down choices (contact subject, partner interest, donation area and method, photo-removal relationship, careers area) are now editable in Site text & photos. Submissions are still checked against the same list.
- Sign-in page logo text uses the organisation name from Centre details; organisation and founder names in the search-engine data are editable.
- Fixed a wrong fallback for the other phone numbers (0720 805 865 corrected to 0720 809 885 to match Centre details).
- Security: links and the WhatsApp chat form that open a new tab now use rel="noopener noreferrer". Full re-check of form handling, nonces, permission checks, AJAX and admin actions, output escaping, redirects, headers and JavaScript found no other issues.
- Smile Community Core 1.2.1 (new Google reviews settings, translatable drop-down choices). Editable texts now 787.

## 2.26.1
- **Sign-in page polish after the first live check.** The heading and logo were being cut off at the top on shorter screens; the card now centres safely and never goes above the top edge.
- Logo, heading, messages, fields, button and the "Lost your password?" / "Back to" links now sit together in one white card, with a divider above the links.
- The photo panel now fills the full height of the page, with a lighter tint on the right so more of the photo shows.
- The language drop-down under the card is hidden (the site is English only).
- The secure-connection note is aligned and narrower; the privacy link is quieter. On phones the card overlaps the photo banner slightly.

## 2.26.0
- **New staff sign-in page.** wp-login.php now uses a split layout: a photo panel on the left (deep green over the feeding photo, "Staff and volunteers" label, headline, three things staff can do, and a "Need access or locked out?" line with the centre's phone and email from Centre details), and a clean sign-in card on the right.
- The card has a "Welcome back" heading (or "Reset your password" / "Choose a new password" on those screens), large rounded fields with a green focus ring, a visible show-password button, a full-width "Sign in" button, softer success and error messages, and a secure-connection note under the card.
- On phones and tablets the photo becomes a short banner above the card.
- The site's own fonts now load on the sign-in page too. Keyboard focus, reduced motion and the core WordPress features (password reset, language switcher, privacy link) are kept.
- Every wording is editable in Smile Centre > Site text & photos. The whole design can be turned off with the `smile_login_design` filter.
- New files inc/login.php and assets/css/login.css (minified to assets/build/login.min.css); docs updated.

## 2.25.0
- **Careers.** New Careers page (/careers/, under Get Involved and in the footer) created automatically on first admin visit: hero, "Why work at Smile" values, open roles, "How we hire" four-step process, talent community form and a Careers FAQ with a recruitment-fraud warning.
- **Jobs** admin (Jobs > Add New Job): title, description, excerpt and a Job details box (type, team, location, hours, pay, start, closing date, reference, apply email or link). Roles list on Careers while published and before their closing date (Nairobi time), then drop off automatically; admin list shows type, closing date and whether the role is live.
- Open roles list with type filter chips, "Closes in N days" flag, and a polished "no open positions" state. Job pages with hero, at-a-glance card, Apply button (email with prefilled subject or external link), share links, safeguarding commitment, closed-role notice.
- Google for Jobs JobPosting structured data on open roles; closed roles are noindex.
- Smile Community Core 1.2.0: new "careers" talent community form (area of work, CV/LinkedIn link, consent to keep details 12 months), stored in Enquiries. Email fallback until the plugin is updated.
- New files inc/careers.php and template-parts/job.php; docs updated.

## 2.24.0
- Social profiles: Instagram, Facebook (facebook.com/smilecommunitycentre) and LinkedIn (linkedin.com/company/smile-community-centre) as matching round icon buttons in the top bar and in a new "Follow us" row in the footer Contact column. Shared helper smile_social_profiles()/smile_social_icons() in inc/template-tags.php; links open in a new tab with accessible labels; also used for the organisation sameAs in structured data. New LinkedIn URL field and Facebook default in Smile Centre settings.

## 2.23.1
- "Read all reviews on Google" now opens the reviews panel of the centre's Google listing directly.

## 2.23.0
- "What people say / Voices from our community" (Our Impact and Get Involved pages) now uses real Google reviews: Melissa Nz, Eugene Emmanuel and Maureen Ngobili (all 5 stars). Added a rating summary bar: 4.7 out of 5 from 111 Google reviews, with a "Read all reviews on Google" link (https://share.google/xseS4IIjXcfL36FcG). Rating checked 13 Oct 2026.

## 2.22.7
- Desktop menu: only one dropdown shows at a time. Hovering a menu item hides any other open dropdown (e.g. Impact on the Our Impact page no longer stays open beside Get Involved).

## 2.22.6
- Fix: on desktop, the dropdown of the section you are in (e.g. About on the About pages) no longer stays stuck open. The current section now auto-opens only in the phone/tablet menu. Desktop dropdowns opened with the arrow close on a click elsewhere or Escape, and resizing to desktop closes any open sub-menus.

## 2.22.5
- "Keep every child in school" slide: enhanced photo of the pupils (noise removed, upscaled from 770px to 1600px, local contrast, colour and sharpening), bundled as assets/images/slides/pupils-1600.webp and -960.webp and used instead of the original imported photo. A photo chosen in the Customizer still wins. Slide photos now have their own alt text.

## 2.22.4
- Home page photo banner ("Give a child a reason to smile today"): the M-Pesa line now shows both Paybill 247247 and Account 147516 in a glass pill, each with a Copy button.

## 2.22.3
- First slide: the smile arc now sits directly under the word "smile." instead of under the start of the line.

## 2.22.2
- Home page: "See your impact" and "Get involved" are now hidden by the theme itself, so they disappear on upload even if "Apply latest design" is not run or the home page was edited in Elementor.

## 2.22.1
- Home page shortened: removed the "See your impact" gift calculator and the "Get involved" section (both remain on the Donate and Get Involved pages). Community section now on cream and Latest stories on white to keep the alternating rhythm.

## 2.22.0
- New first home slide "They eat. They dream. They smile.": the feeding photo with its baked-in text cropped away (bundled in assets/images/slides, 1600 and 960 px WebP), and the message rebuilt as real, editable text on a deep green panel (script "Because of you,", bold headline, italic "They smile." with the smile curve, Donate Now and Feeding Programme buttons, "Change a life today." note). Photo can be swapped in Customizer > Smile: Home slider > Slide 1. Slider now supports up to four slides.

## 2.21.0
- WhatsApp chat: floating green button on every page (round above the tab bar on phones, "Chat with us" pill on larger screens) opening a branded chat card with the centre's avatar, online/offline status from Nairobi office hours, a welcome message, quick topic chips and a message box that opens WhatsApp with the message ready to send. One gentle nudge per visit after 12 seconds (not on Contact or Donate). Keyboard and screen-reader friendly, no third-party scripts. New file inc/whatsapp-chat.php; Customizer toggle under Smile: Header & Footer; all text editable in Site text & photos.

## 2.20.2
- Mobile menu polish: no dot on the parent section (only on the exact page), "Go to <section> →" text link instead of "Overview:", flatter evenly inset sub-menu card, tidier spacing.

## 2.20.1
- Updated to the centre's current logo (four children, one carrying a baby): header, footer, sign-in page, schema logo, theme preview picture, and the umbrella-and-children favicon and phone icons.

## 2.20.0
- **Mobile sub-menus:** tapping a section name (e.g. Get Involved) now opens its sub-menu instead of leaving the menu; an "Overview" link at the top still reaches the section page. One section open at a time; the section you are in opens automatically. Sub-menus are white cards with arrows and a yellow dot for the current page.
- Call and WhatsApp buttons in the menu: label above the number, no wrapping.
- Header menu button: three even bars in a soft round button.

## 2.19.1
- **Smile curve toned down:** now used only under words an editor highlights in a heading (slimmer) and on the founder's signature. Removed from small labels, page banner titles, centred titles, the menu, the phone bar, story cards, impact figures and the footer; those return to clean straight lines or a small dot.

## 2.19.0
- **Mobile menu redesign:** full-width panel with the logo at the top and a round close button; large airy links without boxes or dividers; rotating chevrons instead of +/-; sub-menus indented with a fine guide line; current page marked with the smile curve; staggered slide-in; Donate pill plus Call and WhatsApp quick buttons with icons. Phone bottom bar lighter and glassy, Donate button ringed in white.

## 2.18.1
- Favicon and phone icons: the umbrella with the three children only (no yellow box), transparent for browser tabs, on white for the iPhone home screen.

## 2.18.0
- **The Smile curve:** the yellow crescent from the new logo becomes the site's signature mark: under highlighted heading words (drawn in), beside every small label, under page titles and centred section titles, active menu link, phone tab bar, story card hover, founder quote, impact figures and the top of the footer. Accent yellow warmed towards the logo yellow.

## 2.17.0 (13 Oct 2026)
- **Editable content:** new Smile Centre > Site text & photos screen. All 589 visitor-facing texts are listed by section with search; an empty box restores the original. Photos tab replaces any section photo from the Media Library.
- Testimonial names, partner names, founder signature, impact figures and gift amounts are now editable.
- **Speed:** self-hosted fonts with preload; Elementor icon font only where used; speculative prerender for instant page changes.

## 2.16.0
- New logo bundled in 1x/2x/3x PNG and WebP; site icons (32, 180, 192, 512); login page logo; schema logo; theme preview picture updated.

## 2.15.1
- Every page, story and topic gets a title and description; SEOPress filters fed from one resolver; hand-typed values always win.

## 2.15.0
- Connected schema.org graph (NGO, WebSite, pages, breadcrumbs, BlogPosting); keyword-mapped titles and descriptions; indexing rules; `docs/SEO.md`.

## 2.14.1
- Compact gift calculator: one card, two bands.

## 2.14.0
- Security hardening module (headers, HTTPS, login limits, sessions, passwords, enumeration, XML-RPC, CORS); form, importer, JS and SQL fixes; Smile Community Core 1.1.0; README, ARCHITECTURE, ARCHITECTURE-ESSENTIALS, PRD, SECURITY-AUDIT; security checks in the quality gate.

## 2.13.x
- Stories lead story as a clean card, one-line topic bar; Founder quote full-width band; Goals and Safeguarding upgrades that work without re-applying layouts.

## 2.12.x
- Stories "Top stories", topic labels, "Stay close to Smile" band; Volunteer places notice restored.

## 2.11.0
- Founder "Her journey" timeline and portrait quote; Volunteer international facts beside the form.

## 2.10.x
- Stories topics without sideways scroll, 12 stories per page; theme preview picture.

## 2.9.x
- Clean top bar, header and banners; 53 broken CSS rules fixed; full-site scan; quality gate in the build; closing band on one line.

## 2.8.x
- Balanced titles; About, Founder and Goals components; PHP parse error fix; slider disappearing fix; speed tweaks.

## 2.4 to 2.7
- Gallery wall of hope, Impact stats, Stories journal, Get Involved family, Contact hub, Donate.

## 1.7 to 2.3
- Speed (minified bundles, fonts, preload), inner pages, programme pages, signature details, mobile navigation, balance layer.
