# Enquiry form spam protection (Core 1.8.0)

All public forms (`[smile_form type="contact|visit|volunteer|partner|donation|removal|careers"]`) go through these layers, cheapest first. Code: `plugins/smile-community-core/includes/forms.php` and `includes/spam-guard.php`.

| Layer | What it stops | What the sender sees |
|---|---|---|
| Honeypot field | Bots that fill every field | Normal thank-you (nothing stored) |
| Nonce + signed timestamp | Forged or very old forms | "Form expired" |
| Minimum fill time (5 s) | Instant bot posts | Normal thank-you (nothing stored) |
| Rate limit (5 messages / 20 attempts per hour per IP) | Floods from one connection | "Please wait" |
| Field rules | Nonsense values (visitors 1-200, date today to +18 months, phone 7-15 digits) | Field error |
| Cloudflare Turnstile (optional) | Headless and scripted browsers | "Security check" message |
| Spam score (threshold 5) | Content spam that passes everything above | Normal thank-you; message held in Spam |
| Duplicate check (24 h) | The same message sent again | Normal thank-you; held in Spam |

## Spam score

| Signal | Points |
|---|---|
| Link or bare domain in a field that does not need one | 3 (+2 if several) |
| Link shortener / redirect host (share.google, bit.ly, t.me, tinyurl, ...) | 4 |
| HTML tags, BBCode or escaped entities (`&lt;`, `&#039;`) typed as text | 3 |
| Scam or marketing wording (prize, your account, crypto, SEO, top priority, ...) | 2 each, max 6 |
| Link, email or 2+ digits in the name | 3 |
| Mostly Cyrillic / East Asian script | 2 |
| Disposable email domain | 3 |
| Sender previously marked as spam by staff | 5 |
| No key press, click, touch or focus seen in the form | 2 |
| Visit form, group over 50 | 1 |
| Turnstile on but Cloudflare unreachable | 2 |

The two reported messages score 14-19. A genuine visitor who mentions their church website and a group of 60 scores 4 and is delivered.

## Staff: reviewing spam

- WP Admin > Smile Centre > Enquiries shows the **Inbox**; the **Spam** link above the list shows held messages, with a 30-day summary of everything blocked.
- Each held enquiry shows its score and the reasons. **Not spam** moves it to the inbox and emails the team as usual. **Mark as spam** (on any inbox message) moves it and holds future messages from that email address.
- Held spam is deleted automatically after 30 days.
- Check the Spam view once a week for the first month after deploying, in case a genuine message was held.

## Switching on Cloudflare Turnstile (recommended, free)

1. Cloudflare dashboard > Turnstile > Add widget. Domain `smilecommunitycentre.org`, mode **Managed**. The site does not need to use Cloudflare DNS.
2. Add to `wp-config.php` (cPanel File Manager), above "That's all, stop editing":
   ```php
   define( 'SMILE_TURNSTILE_SITE_KEY', '0x...' );
   define( 'SMILE_TURNSTILE_SECRET_KEY', '0x...' );
   ```
3. Purge WP Super Cache. Send a test from /contact-us/ and the visit form, then check Enquiries.
Never commit the keys. Remove the two lines to switch it off.

## Tuning (filters, in a small mu-plugin)

`smile_spam_threshold` (default 5), `smile_spam_phrases`, `smile_spam_disposable_domains`, `smile_spam_score` (adjust the final result), `smile_spam_retention_days` (30), `smile_form_min_seconds` (5), `smile_visit_max_group` (200), `smile_turnstile_enabled`.

## If spam still gets through

1. Open the message in Enquiries and read its score and reasons.
2. Mark it as spam (the sender is then blocked).
3. If a pattern repeats, add its wording to `smile_core_spam_phrases()` or switch on Turnstile.

## Server-side (optional, host level)

Imunify360 / ModSecurity on the cPanel host can also rate-limit POSTs to `/wp-admin/admin-post.php`. Not needed for this fix.
