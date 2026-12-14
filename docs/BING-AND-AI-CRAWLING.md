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
