# Bing Webmaster and AI crawler access - work log

Started 2026-12-14. Updated after each step (Moses: "always record what we have done to the repo").

## 2026-12-14 - AI crawler access check (live site, before any change)

robots.txt (served by `inc/ai-discovery.php`, policy in `docs/crawler-access-matrix.md`) allows every search
engine and AI crawler and lists `Sitemap: https://smilecommunitycentre.org/sitemap_index.xml`. Sitemap returns 200.

Live requests by user agent (curl from outside, page /faq-page/ and /llms.txt):

| User agent | Status |
|---|---|
| normal browser | 200 |
| Bingbot | 200 |
| ClaudeBot, Claude-SearchBot | 200 |
| CCBot, Google-Extended, Applebot | 200 |
| **GPTBot** (OpenAI training) | **403** |
| **OAI-SearchBot** (ChatGPT search) | **403** |
| **ChatGPT-User** (ChatGPT browsing) | **403** |
| **PerplexityBot** | **403** |

Even robots.txt returns 403 to these four. The 403 response still carries the WordPress page body and the
theme's security headers, which points to a server-level user-agent block (most likely an `.htaccess` rule
or a host/cPanel bot-protection setting) with the 403 error page routed back through WordPress.
No theme or Smile Core code checks user agents (grep for HTTP_USER_AGENT / user_agent: none).

Effect: ChatGPT search and Perplexity cannot read the site even though robots.txt invites them. Bing
itself is fine, so Copilot (which uses the Bing index) is not affected.

Next: read `.htaccess` (Rank Math > General Settings > Edit .htaccess, or cPanel File Manager) and the
host's bot-protection settings; remove the rule for these four agents; re-test with the table above.

## 2026-12-14 - Bing Webmaster Tools (done)

Signed in as peterwafulah@gmail.com (Google prompt approved on the third try).

- smilecommunitycentre.org was already added and verified (imported from Google Search Console; no code needed).
- Sitemap `https://smilecommunitycentre.org/sitemap_index.xml` resubmitted: status **Success**, crawled 14 Dec 2026.
  Sitemaps overview: 3 known sitemaps (index + children), 0 errors, 0 warnings, 107 URLs discovered.
- URL Submission (7 URLs, quota 10,000/day, 9,993 left):
  /, /faq-page/, /christmas-at-childrens-home-nairobi/, /feeding-programme-for-children-nairobi/,
  /sponsor-childrens-education-kenya/, /donate-to-childrens-home-kenya/, /volunteer-at-childrens-home-nairobi/
- Baseline, Search Performance 13 Sep - 12 Dec 2026: **15 clicks, 1.5K impressions**
  (Google for comparison, 12 Sep - 11 Dec: 943 clicks, 43,173 impressions - see docs/search-baseline.md).
- Site Explorer: **108 indexed, 0 errors, 4 warnings, 3 excluded**.
- IndexNow: active from Rank Math (25 URLs on 10 Nov 2026; the Christmas page was received today).
- Bing robots.txt tester: homepage **Allowed** for Bingbot, 0 errors, 0 warnings.

## 2026-12-14 - WordPress / Rank Math (read only, nothing saved)

- Rank Math Instant Indexing (IndexNow) was already ON: Posts and Pages submit automatically on publish,
  update or trash. Key file: https://smilecommunitycentre.org/348d21eacb9d4030803241534069e9e0.txt
  (Rank Math's local History tab says "No submissions yet", but Bing shows Rank Math submissions arriving.)
- `.htaccess` (read through Rank Math's editor, not changed) has **no user-agent rules**: only security
  file denies, HTTPS redirect, security headers, compression, caching, the WordPress block and the cPanel
  PHP 8.3 handler.

## 2026-12-14 - Where the ChatGPT / Perplexity 403 comes from

Follow-up test with a plain static file (no WordPress involved):

| Request | Normal browser | GPTBot user agent |
|---|---|---|
| /348d21eacb9d4030803241534069e9e0.txt (IndexNow key) | 200 | **403** |
| /wp-includes/js/jquery/jquery.min.js | 200 | **404** |

Static files are blocked too, and `.htaccess`, the theme and Smile Core have no user-agent rules, so the block
is at **server level on VivaWebHost** (ModSecurity / Imunify360 / host bot-protection list), outside WordPress.
It cannot be fixed from WordPress or the theme.

Caveat: some host firewalls only block requests that *claim* to be a bot but come from the wrong IP range.
Our tests come from a non-OpenAI IP, so only the host's firewall log can confirm whether real GPTBot /
OAI-SearchBot / ChatGPT-User / PerplexityBot traffic is blocked. Treat it as blocked until the host confirms.

Fix options:
1. cPanel > ModSecurity (or Imunify360 / "Bot protection") - check for a rule matching these agents.
2. Ask VivaWebHost support to allow them. Ticket text:

   > Hello, on smilecommunitycentre.org requests with the user agents GPTBot, OAI-SearchBot, ChatGPT-User and
   > PerplexityBot receive HTTP 403 (even for static files such as
   > /348d21eacb9d4030803241534069e9e0.txt), while normal browsers, Bingbot and ClaudeBot receive 200. Our
   > .htaccess has no user-agent rules and our robots.txt allows these crawlers. Kindly check ModSecurity /
   > Imunify360 / any bot-blocking list on our account and allow these four user agents (verified OpenAI and
   > Perplexity IP ranges are fine). Kindly confirm once done. Thank you.

Re-test after the change (all should return 200):
`curl -s -o /dev/null -w "%{http_code}" -A "GPTBot/1.2" https://smilecommunitycentre.org/robots.txt`
(repeat for OAI-SearchBot/1.0, ChatGPT-User/1.0, PerplexityBot/1.0, and /faq-page/, /llms.txt).

## 2026-12-14 10:41 EAT - AI crawler re-test (no change yet)

curl from outside, cache-busting query string, 07:41 UTC:

| User agent | /robots.txt | /faq-page/ | /llms.txt |
|---|---|---|---|
| GPTBot | 403 | 403 | 403 |
| OAI-SearchBot | 403 | 403 | 403 |
| ChatGPT-User | 403 | 403 | 403 |
| PerplexityBot | 403 | 403 | 403 |
| Chrome (control) | 200 | 200 | 200 |

Still blocked. The VivaWebHost ticket / cPanel ModSecurity check above has not been actioned yet.

## 2026-12-14 - Bing Site Explorer: 4 warnings and 3 excluded URLs

Read from Bing Site Explorer and URL Inspection (read only), then checked live with curl (Bingbot user agent).

### Warnings - "URLs with Crawling Issues (dead link - http 404-410)"

| URL | Bing | Live now | Cause |
|---|---|---|---|
| /contact-us.html | 404, crawled 4 Dec | 404 | **Confirmed:** old pre-WordPress .html address, no redirect. /contact-us/ exists (200). |
| /about/our-story/9-about/2-mission-vision.html | 404, crawled 5 Dec | 404 | **Confirmed:** old .html address, no redirect. Same content now lives at /our-goals/ ("Mission, Vision and Objectives"). |
| /docs/smile_proposal.pdf | 404 in Explorer; Inspection says "not able to connect" (13 Dec) | 404 | **Confirmed** missing file. The "connection" message is likely a one-off fetch failure; the live server answers 404. |
| /wp-content/uploads/2022/06/scc-audited_accounts2021-smile.pdf | 404, crawled 6 Dec | 404 | **Confirmed** missing file; not found by a media-library search for "audited". |

Not confirmed: where Bing still finds these links (old external links or Bing's memory of the old site are likely; none are in the current sitemaps).

### Excluded

| URL | Bing | Live now | Cause |
|---|---|---|---|
| /our-goals (no slash) | Excluded, "URLs with other Issues", 200, crawled 27 Nov; generic "issues preventing indexation" | 301 to /our-goals/, which is 200, index/follow, self-canonical, 563 words, in page-sitemap | **Not confirmed** - Bing names no defect. **Likely:** Bing is holding the no-slash variant, which redirects, rather than the real /our-goals/ address. |
| /category/education (no slash) | Excluded, "URLs selected not yet crawled" | 301 to /category/education/ (200, index) | **Confirmed stale:** URL Inspection says "Indexed successfully", crawled 13 Dec. Only a notice: 11 images without alt text. |
| /wp-json/wp/v2/posts/2199 | Excluded, "not yet crawled"; Explorer recorded 404 on 2 Dec | 404 (browser); 429 + `X-Robots-Tag: noindex, nofollow` (Bingbot UA) | **Confirmed:** a WordPress REST API data address, not a page; WordPress marks it noindex, so exclusion is correct. Discovered through WordPress's automatic `rel="alternate" application/json` link. **Likely, not confirmed:** why it 404s (/?p=2199 redirects to /5-things-to-do-while-visiting-a-childrens-home/). |

None of the seven is caused by robots.txt or the AI-crawler block.

### Separate Bing SEO report (Recommendations) - 9 issues
- /volunteers/: missing meta description, title too long, images without alt.
- /5-things-to-do-while-visiting-a-childrens-home/: missing H1, images without alt.
- /how-to-volunteer-your-time-at-a-childrens-home/ and /the-importance-of-providing-a-safe-and-loving-environment-for-children/: more than one meta description, images without alt.
- Homepage: images without alt.

### Suggested fixes (not done yet)
1. 301 redirects (Smile Core > Redirects): /contact-us.html -> /contact-us/; /about/our-story/9-about/2-mission-vision.html -> /our-goals/.
2. The two PDFs: re-upload if the centre wants them public (2021 audited accounts, proposal), otherwise redirect to the nearest page or leave as 404/410.
3. Bing URL Inspection on /our-goals/ (with slash) and Request indexing.
4. Fix the SEO report items above.

## 2026-12-14 ~10:55 EAT - Fixes shipped (theme 2.58.1, Smile Community Core 1.7.1)

Uploaded 2.58.1 (Replace current), updated the bundled Core to 1.7.1 through Smile Setup, WP Super Cache cleared.
Code commit: c053beb6e5075b470009993e721baadc5d570796. Release zip in the Town library (Smile Community Centre/releases).

### 301 redirects (Core built-in map, `includes/redirects.php`)

curl (Bingbot user agent):

| Old address | Result |
|---|---|
| /contact-us.html | **301** -> https://smilecommunitycentre.org/contact-us/ (200) |
| /about/our-story/9-about/2-mission-vision.html | **301** -> https://smilecommunitycentre.org/our-goals/ (200) |

The two missing PDFs (/docs/smile_proposal.pdf, /wp-content/uploads/2022/06/scc-audited_accounts2021-smile.pdf)
are unchanged and still 404 - waiting for a decision on whether to republish them.

### Bing URL Inspection + Request indexing: /our-goals/ (with slash)

- Before and after the request: **"Discovered but not crawled" / "URL cannot appear on Bing"**, discovered 13 Mar 2021,
  no last-crawl, fetch, canonical or indexing details shown; SEO/GEO and markup processing "only on indexed URLs".
- Bing's reason: "The inspected URL is known to Bing but has some issues which are preventing indexation. We
  recommend you to follow Bing Webmaster Guidelines to increase your chances of indexation."
- Request indexing: **"Success : URL submitted successfully. We will review the URL for indexation."**
  Status now "Indexing requested". Quota shown: 9,993 URLs left today.
- Live page is healthy (200, index/follow, self-canonical, in page-sitemap). Re-inspect in a few days.

### Bing SEO report - 9 issues

| Issue (Bing) | Cause | Change | Live check after |
|---|---|---|---|
| Multiple meta descriptions on /how-to-volunteer-your-time-at-a-childrens-home/ and /the-importance-of-providing-a-safe-and-loving-environment-for-children/ (2) | **Confirmed:** every blog post (18/18) had two identical descriptions - Rank Math's and one from the parent theme Hello Elementor (excerpt), printed after the Redux generator tag | inc/setup.php: `hello_elementor_description_meta_tag` -> false + remove_action | 1 description on both posts |
| Images without alt: homepage, /volunteers/ and the two posts (4) | **Confirmed:** story card photos were output with `alt=""` (featured image, first content image or fallback photo) and the WhatsApp avatar had `alt=""` | inc/components.php: alt = story title; inc/whatsapp-chat.php: alt "Smile Community Centre" | 0 images with empty alt on all 5 pages (homepage 20 images, /volunteers/ 7, posts 7-8) |
| Missing description + title too long on /volunteers/ (2) | **Already fixed before today** (Bing data older than the current page) | none | title 48 characters, 1 description |
| Missing H1 on /5-things-to-do-while-visiting-a-childrens-home/ (1) | **Already fixed before today** | none | 1 H1 |

Bing still shows the 9 errors until it re-crawls; its affected-URL table did not load in the browser, so the
report itself could not be refreshed today. Re-check Recommendations after the next crawl.

### Still open
- AI crawler 403 (GPTBot, OAI-SearchBot, ChatGPT-User, PerplexityBot): host-level, needs VivaWebHost / cPanel.
- Decision on the two old PDFs.
- Re-inspect /our-goals/ in Bing in a few days.

## 2026-12-14 ~11:05 EAT - Why Bing excludes /our-goals/ (read only, nothing changed)

### Technical checks - all pass (confirmed NOT the cause)
| Check (Bingbot user agent) | /our-goals/ |
|---|---|
| HTTP status / speed | 200, ~1.0 s, 131 KB; identical HTML for Bingbot and a normal browser |
| robots.txt | allowed (only /wp-admin/, /?s=, /search/ are disallowed) |
| X-Robots-Tag / meta robots | none / `follow, index` |
| Canonical | self (https://smilecommunitycentre.org/our-goals/) |
| Sitemap | in page-sitemap.xml, lastmod 2026-11-11 |
| Title / description / H1 | "Mission, Vision and Objectives \| Smile Community Centre", 1 description, 1 H1 |
| Schema | AboutPage JSON-LD + OpenGraph |
| Bing Live URL test | "URL can be indexed by Bing", no SEO/GEO issues |
| Bing Site Explorer | crawled 27 Nov 2026, HTTP 200, Excluded (so it *was* crawled; the "Discovered but not crawled" label is inconsistent) |

### Comparison with pages Bing indexes
| Page | Bing | Words in main content | Sentences also on another page | Pages linking from body text |
|---|---|---|---|---|
| /our-goals/ | Excluded | **296** | **7 of 19 (37%) also on /about-us/** | **1** (/about-us/) |
| /about-us/ | Indexed (8 Dec) | 568 | - | 4 |
| /our-founder/ | Indexed (5 Dec) | 459 | 0 | 4 |
| /our-impact/ | Indexed (14 Nov) | 465 | 0 | 3 |
| /contact-us/ | Indexed (13 Dec) | 550 | 0 | 26 |

Every page links to /our-goals/ from the menu/footer (59 of 60 URLs), so it is not orphaned.
/our-goals/ is not listed in llms.txt. Bing Search Performance: 1 impression in 6 months.

### Verdict
- Confirmed: no technical block; Bing crawled the page and chose not to index it; Bing gives no specific reason.
- Likely: Bing's quality/duplicate selection - the page is the thinnest of the compared pages, over a third of it
  repeats /about-us/ word for word (Bing likely treats /about-us/ as the version to show), and it has the weakest
  in-content linking.
- Possible: stale state from the 2021 legacy URL; the indexing request sent today may still clear it.

## 2026-12-14 - Site-wide SEO / AEO / GEO / schema audit (60 sitemap URLs, read only)

Passing everywhere: 200 status, self-canonical, no noindex, 1 description and 1 H1 per page, JSON-LD on every
page (Organization, WebSite+SearchAction, BreadcrumbList, AboutPage/ContactPage/CollectionPage, BlogPosting,
FAQPage Q&A, DonateAction, Person), IndexNow on, sitemap clean, Bing robots test clean.

Gaps found:
1. **AI crawler block (host):** GPTBot, OAI-SearchBot, ChatGPT-User, PerplexityBot get 403 - biggest AI-visibility gap.
2. **Thin pages (<300 words):** /gallery/ 156, /sports/ 169, /health-and-wellbeing/ 279, /feeding-program/ 257,
   /education-program/ 287, /our-goals/ 296, /our-programmes/ 264; categories /guides/ 130, /orphanages/ 129,
   /mental-health/ 204, /the-world/ 165, /volunteers/ 237 (and others).
3. **Weak in-content links:** /careers/ 0, /our-goals/ 1, /gallery/ 1.
4. **llms.txt coverage:** 34 of 60 sitemap URLs missing (all 18 stories, /our-goals/, /gallery/, /careers/, categories).
5. **Titles over 60 characters:** /orphaned-and-vulnerable-children-need-support-for-a-promising-future/ 62, /faq-page/ 63,
   /child-protection-in-kenya/ 61, /about-us/ 62, /donate/ 62; under 30: /a-place-to-call-home/ 28.
   Description over 160: /christmas-at-childrens-home-nairobi/ 168.
6. **Empty alt:** 1 image on /gallery/.
7. **Organization schema missing:** geo coordinates, hasMap, openingHours/visiting hours, nonprofitStatus
   (needs confirmed facts: map pin, visiting hours, registration wording - the last is already a gated fact).
8. **Off-site (GEO):** Google Business Profile access still blocked (sc...@gmail.com owner); Bing Places,
   directory listings and reviews not started.

Proposed plan (awaiting Moses's go-ahead - nothing changed yet): see the reply in the Town thread; record each
step here as it ships.

## 2026-12-14 - Release 2.59.0 built

Built and committed; zip saved to the Library (Smile Community Centre/releases/smile-community-child-2.59.0.zip). Not uploaded to WordPress yet. Full list in CHANGELOG.md.

- **/our-goals/ (Bing-excluded page):** rewritten as a page of its own - mission, vision, ten objectives and the labelled aspirations stay; new sections explain how each group of objectives is carried out today, with in-content links to education, feeding, child care, health, sports, impact, founder, safeguarding, volunteer, partner, donate, careers and gallery; 4-question Q&A. Def html 225 -> 947 words.
- **/about-us/:** the mission/vision block and the "Looking ahead" band are replaced by a short summary in new words and a "Read our mission, vision and objectives" link to /our-goals/. Check: no 6+ word sentence shared between the two pages.
- **Thin pages expanded** (def html words): our-programmes 163 -> 474, education-program 207 -> 526, feeding-program 189 -> 510, health-and-wellbeing 176 -> 512, sports 95 -> 460, gallery 62 -> 451, child-care-and-shelter 199 -> 494; each has answer-first sections, a Q&A block and a link to /our-goals/.
- **Category archives:** 86-112 word intros with 3 links each for the 12 sitemap categories (inc/category-intros.php), shown only when the category has no description of its own; also used for the category meta description (first sentence(s), max 155 characters).
- **Titles/descriptions:** /about-us/ 55, /donate/ 57, /faq-page/ 60, /child-protection-in-kenya/ 53, the orphaned-and-vulnerable-children post 54, /a-place-to-call-home/ 53 characters; Christmas guide description 150 characters. Written to Rank Math by the one-off refresh.
- **One-off refresh:** `smile_pages_refresh_259()` (admin_init 42, option `smile_pages_refresh` = 2.59.0, log `smile_pages_refresh_log`), backups in post meta `_smile_backup_259`.
- **llms.txt:** now lists every published page, post and non-empty category with a one-line description (transient `smile_llms_index`, cleared on save).
- **Gallery alt:** the empty alt was the lightbox placeholder image in `[smile_wall]`; it now has alt text, and every wall photo uses attachment alt -> caption -> wall caption -> title -> "Life at Smile Community Centre, Nairobi".
- **Still open:** AI crawler 403 at the host, Organization schema extras (need confirmed facts), off-site listings. After upload: re-check /our-goals/ in Bing URL Inspection and request indexing; re-run the word-count and title checks on the live pages.

## 2026-12-14 ~11:30 EAT - Release 2.59.0 deployed and verified

- Uploaded 2.59.0 (Replace current), dashboard shows 2.59.0, the one-off page refresh ran on the admin load
  (backups in post meta `_smile_backup_259`), WP Super Cache cleared. Pre-upload `php -l`: 55/55 files pass
  (static PHP 8.3 in the Town sandbox).
- Live check (Bingbot user agent, all 60 sitemap URLs, all 200):

| Page | Words before | Words now | Links to /our-goals/ in body |
|---|---|---|---|
| /our-goals/ | 296 | 1,021 | - |
| /about-us/ | 568 | 496 | yes |
| /our-programmes/ | 264 | 585 | yes |
| /education-program/ | 287 | 608 | yes |
| /feeding-program/ | 257 | 579 | yes |
| /health-and-wellbeing/ | 279 | 619 | yes |
| /sports/ | 169 | 536 | yes |
| /gallery/ | 156 | 550 | yes |
| /child-care-and-shelter/ | - | 603 | yes |

- /our-goals/ and /about-us/ now share **0** runs of 8+ words (was 7 shared sentences).
- In-content links: /our-goals/ 1 -> 13 pages, /careers/ 0 -> 7, /gallery/ 1 -> 8.
- Titles: none over 60 or under 30 characters site-wide (about-us 55, donate 57, faq-page 60,
  child-protection-in-kenya 53, the two posts 54 and 53). Christmas description 168 -> 150. Every page has exactly one
  description and one H1; no empty image alt anywhere (gallery lightbox placeholder fixed).
- llms.txt: 104 lines, all 60 sitemap URLs listed.
- Category intros live; still under 300 words: /category/guides/ 242, /category/orphanages/ 242,
  /category/the-world/ 270, /category/announcements/ 214 (few posts in those topics; up from 129-165).

### Bing after deploy
- /our-goals/ URL Inspection (before request): still "Discovered but not crawled" / "URL cannot appear on Bing".
- Request indexing: "Indexing requested." / "Success : URL submitted successfully. We will review the URL for indexation."
- URL Submission of the 8 other refreshed pages: "Success: 8 URLs submitted Succesfully"; quota 9,983 left (17 used today).
- Re-inspect /our-goals/ in a few days.

### AI crawlers
- Re-test 11:30 EAT: GPTBot, OAI-SearchBot, ChatGPT-User, PerplexityBot still **403** on /llms.txt.
- cPanel sign-in (https://smilecommunitycentre.org:2083) was cancelled, so ModSecurity/Imunify360 was not checked
  and no VivaWebHost ticket was opened. Needs the hosting login or Moses/Peter to send the ticket text above.

## 2026-12-14 ~11:40 EAT - Which layer returns the AI-crawler 403 (outside tests only)

### Confirmed
- Server: 217.174.152.175, reverse DNS **leader.vivawebhost.com** (VivaWebHost shared cPanel server). Header
  `Server: Apache`, HTTP/2. No Cloudflare/CDN, LiteSpeed or Imunify WebShield headers.
- It is a **user-agent rule**, not an IP block: from the same IP, a browser UA gets 200 seconds before/after.
- Matching is **case-insensitive substring**. Same request to /robots.txt:
  - **403:** GPTBot (also `gptbot` and bare `GPTBot`), OAI-SearchBot, ChatGPT-User, PerplexityBot, Perplexity-User,
    Amazonbot, meta-externalagent, MJ12bot, DotBot, and an **empty** user agent.
  - **200:** GPT, ChatGPT, "openai", openai.com URL, Perplexity, perplexity.ai URL, ClaudeBot, Claude-User,
    anthropic-ai, Claude-Web, CCBot, Google-Extended, Bytespider, Applebot-Extended, Diffbot, cohere-ai, YouBot,
    PetalBot, AhrefsBot, SemrushBot, Scrapy, python-requests, curl, Googlebot, bingbot, DuckAssistBot, MistralAI-User.
  So it is a fixed host-side "bad / aggressive bot" list, not a general AI-bot block.
- The refusal happens **in Apache before the file or PHP handler**: existing static files
  (/wp-includes/js/jquery/jquery.min.js, the theme style.css) return WordPress's 404 page to GPTBot instead of the file.
- **Smoking gun:** `http://smilecommunitycentre.org/robots.txt` with GPTBot returns `301 -> https://smilecommunitycentre.org/403.shtml`.
  Apache denied the request and served the server-level **`ErrorDocument 403 /403.shtml`** (cPanel default; not in our
  .htaccess). On HTTPS that file does not exist (browser gets 404 for /403.shtml), so WordPress's rewrite rule picks
  up the error-document request and renders the original URL with status 403 - which is why the 403 bodies looked
  like normal WordPress pages and static files came back as 404.
- Not WordPress, the theme, Smile Core, Rank Math or .htaccess (no user-agent rules anywhere; static files affected).

### Likely (cannot be told apart from outside)
1. **Most likely - a ModSecurity rule on the server**, either an Imunify360/CloudLinux custom rule using a crawler
   blacklist file (CloudLinux KB pattern: `SecRule REQUEST_HEADERS:User-Agent "@pmFromFile custom-crawlers-bl.data"
   ... deny,status:403`, case-insensitive phrase match) or the host's own WAF "bad bots" rule set. The empty-UA block is
   typical of WAF rule sets.
2. **Possible - an Apache access rule** in the global/vhost config (`SetEnvIfNoCase User-Agent ... bad_bot` +
   `Require not env bad_bot`), which logs `AH01797: client denied by server configuration`.
3. **Ruled out:** Imunify's newer WordPress "AI Bot Management" layer (runs as a PHP mu-plugin so it cannot block
   static files, answers 429 not 403, verifies bots by IP, and would not let ClaudeBot through while blocking GPTBot).
- No public VivaWebHost documentation about bot blocking was found.

### How to tell 1 from 2 (cPanel > Metrics > Errors, or ask the host)
- `ModSecurity: Access denied with code 403 ... [id "..."]` -> ModSecurity / Imunify360 rule (gives the rule ID).
- `AH01797: client denied by server configuration` -> Apache access-control list.

### What to ask VivaWebHost (ticket text)
> Hello, on smilecommunitycentre.org (server leader.vivawebhost.com, 217.174.152.175) every request whose User-Agent
> contains GPTBot, OAI-SearchBot, ChatGPT-User, PerplexityBot or Perplexity-User is refused with 403 before PHP runs.
> Apache serves the ErrorDocument /403.shtml (over http it even redirects to https://smilecommunitycentre.org/403.shtml);
> static files such as /wp-includes/js/jquery/jquery.min.js are refused too, so it is not WordPress or our .htaccess,
> which has no user-agent rules. Amazonbot, meta-externalagent, MJ12bot, DotBot and empty user agents are refused the
> same way, while ClaudeBot, CCBot, Bingbot and browsers get 200. Kindly:
> 1. Tell us which layer and rule does this (ModSecurity / Imunify360 rule ID, a custom crawler blacklist, or an
>    Apache "bad bot" list), as shown in the error log or ModSecurity audit log for our domain.
> 2. Allow GPTBot, OAI-SearchBot, ChatGPT-User, PerplexityBot and Perplexity-User for smilecommunitycentre.org
>    (removing them from the list or disabling that rule ID for our domain only; limiting to OpenAI's and Perplexity's
>    published IP ranges is fine). Please keep the rest of the firewall on.
> 3. Confirm whether real requests from OpenAI and Perplexity IPs to our site have been blocked recently.
> 4. Let us know once done so we can re-test. Thank you.
