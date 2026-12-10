# Tenantism SEO audit and release guide

Audit date: 10 December 2026. The implementation is on `codex/tenantism-seo`, branched from local `main` at `e1fc2ee`. The audit checks were read-only. SEO commit `fa79082` is deployed on staging and production.

## Staging release

Hostinger staging source checksums matched the release baseline before deployment and the SEO commit afterward. The previous versions of affected files are backed up at `storage/app/backups/seo-fa79082.umQaQIuz` in the staging application. Laravel configuration, route and Blade caches were rebuilt. The existing staging environment, document-root entry point, storage links and database were preserved.

Live checks returned HTTP 200 for the homepage, listing feed, an available listing, both public guides, login and health check. Public pages rendered staging-host canonicals and SEO metadata. Staging returned `X-Robots-Tag: noindex, follow`; its dynamic robots file omitted a sitemap reference and its sitemap route returned 404, as designed.

## Production release

Deployed the staging-verified runtime and build assets after checking the production baseline. The release backup is `storage/app/backups/seo-fa79082.bDUI6eQZ` in the production application and includes the replaced static crawler files. The existing environment, Hostinger front controller, storage link and Google verification file were preserved. Laravel caches were rebuilt without database migrations.

Live checks verified HTTPS apex redirects, canonical URLs, social metadata, private-route authentication, filtered results noindex, the Google verification token, immutable caching for fingerprinted assets and staging's continued noindex. The production robots file advertises the dynamic sitemap. Its XML has four public URLs and no property details, matching the read-only production count of zero publicly visible properties. GA4 remains disabled. Google Search Console processing after the release has not yet been checked.

## Audit findings

| Area | Observed baseline |
| --- | --- |
| Architecture | Laravel 13.30, Blade and Vite. Public routes were the homepage, listing feed and listing detail. Guest auth, owner and renter workspaces, private downloads and API endpoints use separate route groups. |
| Metadata and headings | Production and staging returned HTTP 200 and a generic homepage title. Neither homepage exposed a canonical, description, social metadata or a robots meta tag in the HTML checked. The homepage had the existing hero H1 and owner section, but its background image ARIA role encompassed the hero text. |
| Sitemaps and verification | Production served XML with only `/` and `/listings`. Both sites served permissive robots rules. Production advertised the sitemap and served the Google verification token at its expected path. The token and live sitemap were outside the tracked release files. Search Console verification, sitemap processing and homepage indexing were reported in the brief and were not independently confirmed in Search Console. |
| URLs and status | Production HTTP redirected to HTTPS. HTTPS `www.tenantism.com` returned 200 and duplicated the apex host. The existing Apache rewrite strips trailing slashes for non-directory paths. Listing filters and pagination generate query variants. The existing detail visibility rule returns 404 for guests on unavailable listings and permits an eligible owner preview. |
| Images and frontend | Homepage hero already uses a 316 KiB, 1672×941 WebP with a high-priority preload. Cards reserve space with CSS aspect ratios and lazy-load thumbnails. Gallery hero lacked a priority hint. Vite emits fingerprinted CSS, JS and locally built Instrument Sans font assets. Existing uploads can vary in format and dimensions. |
| Links and analytics | Homepage linked into catalog discovery and authenticated owner onboarding. There were no standalone public product guides, blog routes or GA4 integration in the audited code. Firebase push configuration is separate from analytics. |

## Implemented

| Page or endpoint | Changes |
| --- | --- |
| `/` | Branded title and description, canonical, social preview, Organization and WebSite JSON-LD. Preserved the hero copy and design, removed the conflicting image role and added contextual access to the landlord guide. |
| `/listings` | Rental-discovery title and description targeting houses, apartments and commercial rentals in Pakistan. Unfiltered pagination keeps self-canonicals. Tracking parameters and the default rent flag are omitted from canonicals. Filtered or out-of-range results use noindex. The sale feed is separate when enabled and has results. |
| `/listings/{property}` | Canonical numeric route, generated title/description from public facts, public gallery image or branded fallback, RealEstateListing and BreadcrumbList JSON-LD, and an Offer with real price and monthly unit when applicable. Owner previews have no canonical, social metadata or JSON-LD. Authorization and visibility rules are reused. |
| `/property-management-software` | Landlord guide targeting property and rental management software, tenant management, rent tracking and maintenance. Includes an onboarding CTA and links to the workflow guide. |
| `/how-it-works` | Separate renter and landlord workflows with links to public listings and the landlord guide. No doorway location pages or unsupported marketing claims. |
| `/sitemap.xml`, `/sitemap-{part}.xml` | Laravel writes escaped XML with canonical URLs and property modification timestamps. Only allowlisted public pages and properties in the existing public visibility scope are included. The sitemap switches to an index above 10,000 properties. Bounded pages are read on request and sent without caching so publication and removal take effect immediately. |
| `/robots.txt` | Laravel serves a production sitemap reference. Staging/local omit it, return no sitemap and advertise noindex through HTTP headers and HTML where applicable. Crawling stays open so a crawler can read those directives. Add Hostinger password protection for private staging access when compatible with QA. |
| Auth, private pages and errors | Requests outside the eligible public set receive `X-Robots-Tag: noindex, follow`. Private routes retain existing access policies. Metadata excludes exact addresses, maps, contact fields and free-form private record data. |

Schema.org vocabulary provides machine-readable context. The listing markup does not establish eligibility for a Google rich result. SoftwareApplication markup was deferred because there is no verified public software offer or rating available to support Google's software-app presentation.

Gallery changes add a high-priority detail hero, descriptive image-link alternatives and async decoding below the fold. The Apache cache policy applies to successful fingerprinted build assets. The homepage's existing preload and layout dimensions are retained. No data changes, new dependencies, bulk image re-encoding or database migrations were required.

## GA4 preparation

Leave `GA4_MEASUREMENT_ID` empty during the initial rollout. When approved, set a production-only web stream ID. The visitor can opt in or revoke through **Analytics preferences**. The script is loaded only after opt-in and uses fixed event names and a sanitized origin, title and referrer. It omits search terms, property IDs, account IDs, contact data and payment data. Staging and local environments cannot load the integration.

Explicit events: `sign_up`, `login`, `search`, `view_property`, `start_property_listing`, `property_listing_published` and `rental_application_submitted`. Successful web workflow events are carried by one-time session flash data. Search and property-view events are attributed to the rendered page. Reloads and back/forward loads are suppressed. A publication event represents an action that moves a listing into the published and publicly visible state.

The tag queues one explicit `page_view` when it first starts on a page, after saved or newly granted analytics consent. Repeated consent or revoking and granting consent again within the same page does not queue another page view. The tag keeps automatic page views disabled and uses the same sanitized URL, title and referrer for the explicit event.

The local GA4 follow-up gives each successful web registration a random, single-use session receipt. After opt-in, the browser uses a Web Lock and local storage to queue one `sign_up` for that receipt across tabs and repeated consent clicks. The receipt stays in the browser. Google receives the fixed event name and `method: password`, without the user's email, phone or account ID. If consent or browser deduplication storage is unavailable, the event is skipped. This verifies one app-side dispatch, with delivery dependent on the browser and Google.

To verify the measurement ID, open GA4 **Admin → Data streams**, choose the web stream for `https://tenantism.com`, and confirm its **Measurement ID** in the stream details. Only use that verified value in the production `GA4_MEASUREMENT_ID` setting. [Google's verification guide](https://developers.google.com/analytics/devguides/collection/ga4/troubleshoot)

Before enabling the stream, turn off Enhanced Measurement in GA4 **Admin → Data streams → Web stream**, keep ads signals and user-provided data collection disabled, and review the site's privacy disclosure and consent wording for the rollout. Verify in browser Network and GA4 Realtime that there are no Google requests before consent, no collection after opting out, and no actual URL paths, query values, titles or contact data in the consented measurement payloads. GA4 collector delivery has not been tested with a real ID. [Google Analytics stream setup](https://support.google.com/analytics/answer/9304153)

## Hostinger deployment

1. After approval, deploy the exact reviewed release through the existing Hostinger workflow. In hPanel File Manager, confirm the production application directory and actual document root. The documented layout is `/home/<user>/domains/tenantism.com/rentra` and `/home/<user>/domains/tenantism.com/public_html`. Determine whether `public_html` points to `rentra/public` or holds a separate copy. Repeat for staging using its own app, document root and environment. Back up each document root's `.htaccess`, `robots.txt`, `sitemap.xml` and verification file outside the public root before switching.
2. Preserve the server `.env`, app key, storage links, uploads, credentials, notification setup and Hostinger-specific `public_html/index.php`. Set the values below in the existing `.env` files.

   | Variable | Production | Staging |
   | --- | --- | --- |
   | `APP_ENV` | `production` | `staging` |
   | `APP_URL` | `https://tenantism.com` | `https://staging.tenantism.com` |
   | `APP_DEBUG` | `false` | `false` |
   | `SEO_INDEXABLE` | `true` | `false` |
   | `GA4_MEASUREMENT_ID` | Blank initially | Blank |

3. From the reviewed release directory, install production dependencies, build assets with the configured Node runtime and rebuild Laravel's deployment caches. Use the configured Hostinger PHP CLI binary with Laravel's extensions, including XMLWriter. If the asset build runs in CI, deploy its matching `public/build/` instead of rebuilding on Hostinger.

   ```sh
   composer install --no-dev --prefer-dist --optimize-autoloader
   npm ci
   npm run build
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan route:list --name=seo
   ```

4. With a shared document root, confirm the release's `public/.htaccess`, `public/build/` and Google verification file are present through the link. With a separate document root, copy `public/build/` into its existing `build/` directory, copy the verification file into the production root and merge the new crawler, canonical-host and cache rules into the existing `.htaccess`. Keep the crawler and host rewrite rules immediately after `RewriteEngine On`, before the file-exists front-controller check. Keep any existing authorization forwarding and worker cache rules. Move legacy `robots.txt` and `sitemap.xml` copies out of the served roots on both hosts. Use the verified token file from the release for subsequent production deploys.
5. Confirm HTTPS is forced in hPanel under **Websites → Manage → SSL** and that both apex and `www` have working TLS. The included rewrite redirects production `www` to the HTTPS apex and preserves the path and query. If the alias is routed to a separate vhost, apply the same permanent redirect there in hPanel. Purge applicable Hostinger/CDN caches for the affected paths. [Hostinger HTTPS instructions](https://www.hostinger.com/support/1583201-how-to-enable-or-disable-https-for-your-website-at-hostinger/) · [Hostinger .htaccess instructions](https://www.hostinger.com/support/1583307-how-to-create-an-htaccess-file-at-hostinger/)
6. Run the smoke checks below. Confirm production XML includes a known public listing and excludes a known unpublished listing without altering records. Confirm canonical hosts, query handling, and representative 404s. Check the verification token body against the release file. If routing or indexing smoke checks fail, switch back to the prior release and restore the backed-up settings and static crawler files, then purge the affected cache again.

   ```sh
   curl -fsS https://tenantism.com/robots.txt
   curl -fsS -D - https://tenantism.com/sitemap.xml
   curl -fsS https://tenantism.com/google4c7bcc93f12c9d98.html
   curl -sS -D - -o /dev/null 'https://www.tenantism.com/listings?utm_source=smoke'
   curl -sS -D - -o /dev/null https://tenantism.com/
   curl -sS -D - -o /dev/null https://tenantism.com/login
   curl -sS -D - -o /dev/null https://staging.tenantism.com/
   curl -sS -D - -o /dev/null https://staging.tenantism.com/sitemap.xml
   ```

## Search Console verification

1. In the existing production property, confirm ownership still holds and that the verification file responds publicly.
2. In **Sitemaps**, check the existing `sitemap.xml` submission and resubmit the same URL if needed. Review processing status and discovered URLs. [Google sitemap guide](https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap)
3. In **URL Inspection**, run a live test for the homepage, browse page, both guides and one public detail page. Confirm HTTP 200, crawl permission and the expected user-declared canonical. Request indexing for key new URLs if appropriate. Check an authenticated or filtered URL for the expected exclusion and verify staging's response header independently. [Google noindex guide](https://developers.google.com/search/docs/crawling-indexing/block-indexing)
4. Monitor Page Indexing for mismatched canonicals, soft 404s and unexpected exclusions. Review Core Web Vitals and Search Performance once sufficient data is available. Treat the target keywords as hypotheses until Search Console impressions and separate demand research validate them. [Google canonical guidance](https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls) · [Google pagination guidance](https://developers.google.com/search/docs/specialty/ecommerce/pagination-and-incremental-page-loading)

## Validation and follow-up

- Full PHP suite passed, 438 tests and 2,412 assertions. The seven SEO cases cover crawlers, XML, visibility transitions, metadata, structured data, staging, private responses, pagination and analytics markup.
- JavaScript suite passed, 39 tests, including consent gating, event allowlisting and deduplication. Vite production build passed and reported the existing optional Fontaine fallback notice.
- Headless Chrome verified the homepage, browse page, public detail and both guides at 1,440, 390 and 320 px using the isolated local preview. All 15 renders had one H1, the expected canonical and no horizontal document overflow. Pint and Git whitespace checks passed.
- After rollout, run Lighthouse and review field LCP, CLS and INP for homepage, feed and populated details. Evaluate responsive image variants and next-generation upload derivatives based on measured gallery size and device demand.
- The earlier staging report documented max-only filter validation as a separate interaction issue. Search filter business logic was outside this SEO change. Live GA4 and post-release Search Console processing remain unverified.

## Files

- Crawler and SEO runtime: `app/Http/Controllers/CrawlerController.php`, `app/Http/Middleware/ControlSearchIndexing.php`, `app/Support/Seo.php`, `bootstrap/app.php`, `routes/web.php`, `config/seo.php`, `.env.example`.
- Public templates: `resources/views/home.blade.php`, `resources/views/listings/{index,show}.blade.php`, `resources/views/seo/{property-management,how-it-works}.blade.php`, `resources/views/components/{seo-head,listing-card}.blade.php`, `resources/views/components/layouts/{app,guest}.blade.php`; data from `app/Http/Controllers/{HomeController,ListingController}.php`.
- Analytics: `resources/js/{analytics,app}.js`, `resources/views/components/analytics.blade.php`, `resources/views/owner/properties/{create,floors/create}.blade.php`, `app/Http/Controllers/Auth/{AuthenticatedSessionController,RegisteredUserController}.php`, `app/Http/Controllers/Owner/{PropertyController,PropertyFloorController,PropertyPublicationController}.php`, `app/Http/Controllers/Renter/ApplicationController.php`.
- Public root: `public/.htaccess`, `public/google4c7bcc93f12c9d98.html`; removed static `public/robots.txt` in favor of the Laravel route.
- Tests and release documentation: `tests/Feature/SeoTest.php`, `tests/Unit/JavaScript/analytics.test.js`, `docs/TENANTISM-SEO-AUDIT.md`.
