# Feeding programme: the facts the website must state

Source: Peter Wafula (WhatsApp to Moses, 27 Dec 2026): "Looks like the AI is misleading people that we offer feeding programs to the community, am getting a lot of calls. The feeding program targets children and is seasonal which needs a lot of donors to be done often." Screenshot: Meta AI on WhatsApp told a parent in Kayole (Kwa D.O) that Smile "helps families of Soweto and Kayole with community feeding" and to call or WhatsApp 0722 412 676 because the children had no food.

## Approved wording
- Children who live in the home get daily meals.
- The community feeding programme is for children. It is seasonal: a feeding day happens only when donors fund it.
- Smile is not a daily, walk-in or on-request food service and cannot give out food to people who call, WhatsApp or visit.
- Donors, churches, companies and groups can fund or organise the next feeding day.

## Do not say
- "families come to our office for a meal", "take cereals or flour home", "food support for widows and single parents", "mainly reaches women and children", "feeding support for ... community members", "community feeding" without "seasonal" and "for children".

## Where it is set (2.65.1)
- Live pages: inc/content-fixes.php `smile_feeding_2651_pairs()` replaces the old database sentences at output time (all pages, Elementor and classic content). Filter `smile_feeding_wording` (return false) switches it off.
- Source: demo/pages.json, demo/strings.json, demo/knowledge-centre.json (incl. new FAQ e42b), inc/elementor/registry.php, inc/home-sections.php, inc/category-intros.php.
- AI files: llms.txt has a "Feeding programme" note (inc/ai-discovery.php).

## 2.65.2
- Homepage Feeding Program block: "feeding support for vulnerable children and community members" replaced with "seasonal feeding days for vulnerable children ... only when donors make them possible. This is not a walk-in or on-request food service."

## Outside the website (not controlled by the theme)
- AI assistants refresh slowly; answers can stay wrong for weeks. Meta AI also reads the Google Business Profile and Facebook/Instagram pages: their descriptions should carry the same wording (needs access to those accounts).
