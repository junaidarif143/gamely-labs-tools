# Gamely Labs: site plan

Started: **Thursday, October 22, 2026**

## Status on day one (Oct 22, 2026)

- 9 calculators live: Sprinkler Run Time, Lawn Fertilizer, Lawn Lime, Sod, Grass Seed, Square Foot Garden Planner, Raised Bed Soil, Compost, Mulch
- 8 guides live (Guides section)
- About, Contact, Privacy Policy, Terms published (owner: AJ Tech Studio, author: Junaid Arif, contact: info@ajtechstudio.com)
- Google Search Console verified (domain property), sitemap submitted: `https://gamelylabs.com/wp-sitemap.xml`
- Deployment: GitHub (`junaidarif143/gamely-labs-tools`, `junaidarif143/gamely-labs-theme`) pulled by Hostinger Git deploy into
  `wp-content/plugins/gamely-labs-tools` and `wp-content/themes/gamely-labs-theme`

## Plan

| When | What |
|---|---|
| Week of Oct 22 | ~~Build Gravel, Topsoil (leveling) and Paver Base calculators~~ Done Oct 22 |
| Oct 22 – Nov 9 | Publish about 2 guides a week. Behind schedule until Oct 31; catch-up guides scheduled: Oct 31, Nov 3, Nov 6, Nov 9 |
| Around Nov 9–12, 2026 | Apply for Google AdSense (site about 2.5–3 weeks old, indexed, with ~12 tools and 12+ guides) |
| Around Nov 26 – Dec 3, 2026 | First Search Console review: pick new guide topics from real search queries |
| Ongoing | ~2 guides a week; new tools whenever useful |

## Log

- 2026-10-22: Plan started. Tools 1–9 and guides 1–8 live.
- 2026-10-22: Gravel, Topsoil and Paver Base calculators live (12 tools). New "Yard tools" section in menu, homepage and footer.
- 2026-10-28: Keyword/topical clustering applied (v1.7.0): one intent per page, SEO titles, cluster meta descriptions, variant FAQs, two cannibalization fixes. See SEO-CLUSTERS.md.
- 2026-10-31: Review (site 9 days old, too early for Search Console trends). Hostinger server cache turned on. Social share tags (Open Graph/Twitter) + share image added (theme 1.3.0). 4 guides added with scheduled publishing (plugin 1.8.0): How much water a lawn needs (Oct 31), Spring lawn care checklist (Nov 3), Gravel path (Nov 6), Leveling a bumpy lawn (Nov 9).
- 2026-10-31: SEO audit (score 6.5/10; report in Claude Docs). v1.9.0: author box + About team section (Junaid Arif, Muhammad Ali, photos), Organization/WebSite/WebApplication schema, author pages out of sitemap and redirected to About, REST user list hidden, time zone set to America/Los_Angeles, water-guide overlap fixed. Bug fixed: the two v1.0 pages (Sprinkler, Square Foot Garden) never received updates, including the Oct 28 cluster fixes; they now refresh when unedited.
- 2026-10-31: v1.10.0 + theme 1.5.0: 24 original illustrations (one per tool and guide; diagrams of the method on each page, facts matched to page text). Bundled in assets/img/, imported to the Media Library automatically, set as featured images (share images, Article schema image, guide-card thumbnails) and shown in-article with alt text and captions. Search Console checked (28 days to Oct 28): 53 impressions, 0 clicks, avg position 75.7, 23 queries; index report last updated Oct 22 (1 indexed, 29 crawled-not-indexed: normal for a new site).
- 2026-10-31: Search Console: sitemap resubmitted. URL Inspection shows all 12 tool pages are on Google. Re-indexing requested for 11 (all but Sprinkler; daily quota hit). Follow-up scheduled Nov 1 for Sprinkler + guides.
- 2026-11-01: Search Console follow-up (Sprinkler + guides) not done: Chrome unreachable at 10:00 and 19:00 PKT. Waiting on the user.
- 2026-11-02: Search Console: indexing requested for Sprinkler, Gravel, Grass Seed and 8 guides (all already on Google). When to Fertilize hit the daily quota; it is already indexed.
- 2026-11-03: Spring lawn care checklist (id 59) published on schedule with its featured illustration (checked in WordPress; live-page view skipped, Chrome unreachable).
- 2026-11-15: Nov 9 check-in. Gravel path (Nov 6) and Level a bumpy lawn (Nov 9) guides published: 12 tools + 12 guides live. Search Console (28 days to Nov 13): 206 impressions, 0 clicks, avg position 63, 65 queries. Index report: 30 indexed; not indexed are only feeds/scripts and WordPress speculation-rule patterns (harmless). Ready for AdSense application; ads.txt to add once the publisher ID is known.
- 2026-11-15: AdSense readiness audit (logged-out crawl in Chrome): all 31 sitemap URLs 200, one H1 each, meta descriptions, no broken internal links, all calculators compute, no mobile overflow, privacy policy has the required Google/third-party cookie disclosures. Fixed: Guides category archive (duplicate of /guides/) now 301s to /guides/ and is out of the sitemap; Guides link added to footer (plugin 1.10.1, theme 1.5.1).
- 2026-11-16: v1.11.0: installable web app (step toward a Play Store app). /manifest.webmanifest, /sw.js (network-first pages, offline copies of home, guides and all 12 calculators, never caches logged-in pages or third-party/ad requests), /gl-offline.html fallback, app icons, 'Install the app' footer button where the browser supports it.
- 2026-11-16: AdSense application submitted by the user (publisher ca-pub-3391763778564662). v1.12.0 adds the google-adsense-account meta tag, the AdSense script (Auto ads) in <head>, and /ads.txt.
- 2026-11-16: v1.13.0: publishing schedule during the AdSense review (all written, illustrated and scheduled; tools can now carry a 'publish' date and stay hidden until then):
  - Nov 17: How many rolls of sod are on a pallet?
  - Nov 19: How many cubic feet is a 50 lb bag of gravel?
  - Nov 23: How many bags of mulch are in a yard?
  - Nov 25: Fall raised bed prep
  - Nov 30: Winter lawn care
  - Dec 3: Concrete Calculator (tool #13: slabs and post holes, 40/60/80 lb bags, ready-mix comparison)
- 2026-11-16: v1.13.1: privacy policy covers the Android app (same data practices as the site; offline copies). Play Store listing text, icon, feature graphic and 6 screenshots prepared in the gamely-app folder.
- 2026-11-17: Android app: private repo junaidarif143/gamely-labs-app (Bubblewrap TWA, CI builds unsigned AAB to 'builds' branch). Package com.gamelylabs.app, v1.0.0 (1), targetSdk 36, minSdk 24. Signed locally with the upload key (kept outside GitHub, given to the user). v1.13.2 serves /.well-known/assetlinks.json (upload key fingerprint; add the Play App Signing fingerprint after app creation).
- 2026-11-18: Play Console: store listing complete (phone + 7"/10" tablet screenshots), closed test track (all countries) with v1.0.0 saved as draft awaiting 12+ testers, internal test published to the owner. v1.13.3 adds the Play App Signing SHA-256 to assetlinks.json (verified via Google's Digital Asset Links API).
- 2026-11-26: AdSense rejected the site for "Low value content" (site ~5 weeks old, very little traffic). Not re-requesting review until ~mid-January. Switched ads to Ezoic (JavaScript integration): v1.14.0 adds Ezoic header + consent scripts, /ads.txt 301 to Ezoic's ads.txt manager, AdSense Auto ads script off (option gl_ad_provider, default 'ezoic'; set 'adsense' to switch back), Ezoic verification meta. Ezoic setup: ownership verified, MCM applied (AdSense email junaidarif545@gmail.com), privacy policy step done. v1.15.0: privacy policy covers Ezoic + embed, date/tag/attachment archives noindexed, 5 December guides scheduled (Dec 2 lime, Dec 5 fence posts, Dec 9 raised bed depth, Dec 12 SFG spacing, Dec 16 compost topdressing).
- 2026-12-03: Check-in: Nov 17–30 guides (ids 96–100), Dec 2 lime guide (113) and Concrete Calculator (page 95) are published; Dec 5–16 guides scheduled. Hostinger connector signed out and Chrome not reachable, so the cache clear and live logged-out check of the Concrete page/menus are pending.
- 2026-12-04: Ezoic declined the site ("Traffic Quality"). Plan: 16-week promotion (Pinterest, Reddit, Facebook groups, Quora; videos and blogger outreach in spring), re-apply AdSense ~March and Ezoic ~April when traffic targets are met. Plan page: https://claude.ai/artifact/PyesY19q6QgfK3WtuUjXiZ
- 2026-12-05: v1.16.0: ads back to AdSense mode (Ezoic scripts, consent pop-up and ads.txt redirect off; option gl_ad_provider='ezoic' turns them back on). New cookie-free visitor counter (includes/stats.php): footer beacon → POST /wp-json/gl/v1/hit, daily option gl_stats_YYYYMMDD with page and source counts, 120-day retention, dashboard widget. Privacy policy updated to match.
- 2026-12-05: Promotion accounts. Bing Webmaster Tools (junaidarif545@gmail.com): site verified via msvalidate.01 tag (v1.16.1), sitemap submitted. Quora account created (junaidarif545). Reddit: not possible (blocked for the browser extension; user's new accounts are auto-suspended; advised appeal). Pinterest: new linked business account "Gamely Labs" (@gamelylabs, login junaidarifid1@gmail.com, linked to the Aizen Power login), website claimed via p:domain_verify tag (v1.16.2), profile + logo, 5 boards (Lawn Care; Vegetable Gardens & Raised Beds; Yard & Patio Projects; Mulch, Soil & Gravel; Garden Planning). Pin 1 (mulch calculator) published Dec 5; pins 2–20 scheduled daily 12:00 PM Pacific Dec 6–24.
