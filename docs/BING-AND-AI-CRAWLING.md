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

## 2026-12-14 - Bing Webmaster Tools

- Sign-in to Bing Webmaster Tools with Google (peterwafulah@gmail.com) started; it is waiting for Peter to
  approve the Google prompt on his phone (number 42). Nothing in Bing has been changed yet.
- Planned once signed in: confirm or add smilecommunitycentre.org (import from Google Search Console if not
  added), submit `sitemap_index.xml`, submit URLs for the homepage, /faq-page/, the 7 guides and
  /christmas-at-childrens-home-nairobi/, record a baseline (indexed pages, clicks, impressions, crawl errors),
  and check IndexNow (Rank Math Instant Indexing) so new pages reach Bing and Copilot within minutes.
