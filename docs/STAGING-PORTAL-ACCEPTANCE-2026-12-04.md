# Staging portal acceptance check — 4 December 2026

## Result

The owner and renter portals both rendered and their screens were reviewed in Chrome on staging. Follow-up QA exercised maintenance comments and a labeled property-to-application-to-message flow. With the user’s approval, a temporary synthetic QA renter was created and invitation #7 for QA property #14 was accepted. The renter submitted an end request, the owner approved its requested date, and then ended the synthetic tenancy the same day to clean up the fixture. Property #14 was archived and is no longer visible to renters. This is broad verification, not full workflow certification. Live push delivery was not established in this latest check.

## Environment and safety

- Environment: `https://staging.tenantism.com`
- Signed in to the provided owner and renter accounts during the review. With user approval, a temporary synthetic QA renter account was created. Owner and QA renter sessions were signed out after the tests.
- Credentials are intentionally omitted from this report.
- Original owner and renter sessions were signed out after review. Staging-only QA records are detailed below. Existing financial records, active tenancy #2, original user profiles, production data, code, and deployment were not changed. The owner-side **Test desktop notification** action was used; the UI reported “Test sent to your browser.”

## Owner portal

| Screen / workflow | Result |
| --- | --- |
| Sign-in and dashboard | Sign-in succeeded. Dashboard rendered portfolio totals and recent items. |
| Properties | List and property detail rendered. Search for `safari` worked; combining category `Flat/Apartment` and status `Occupied` preserved the query and returned the matching listing. QA property #14 with three synthetic “QA TEST” photos was published, archived, then restored for invitation #7. It was archived again after testing and is recoverable under Deleted, not visible to renters. |
| Tenancies and renters | Lists and filters rendered. Filtering tenancies to `Active` returned active records. Invitation #7 was sent to the temporary synthetic renter account, accepted at Rs 1,000/month with zero deposit, and ended during cleanup after the owner approved the requested end date. The tenancy detail URL currently returns a 500 error; the list no longer shows it among current tenancies. |
| Rent & bill reviews | Page and filters rendered; the owner review list showed its empty state. |
| Maintenance and applications | Both lists rendered with existing records and filters. QA application #5 was reviewed as described below; the existing maintenance records were otherwise left unchanged. |
| Messages | Renter saw the owner's QA message and replied in the QA workflow. After the property was archived, the owner's `/messages` page showed its empty state; opening `/messages/2` displayed a 500 error page. Owner-side receipt/display of the reply therefore failed verification and is recorded as a staging issue. |
| Reports and audit trail | Report sections/charts and audit trail rendered. |
| Notifications | Inbox pagination rendered. Browser alerts showed enabled/registered; category preferences were checked and left unchanged. “Check delivery” said no push had reached this browser since the delivery check was added. The local test action said “Test sent,” which does not verify Firebase push transport. |
| Profile | Account and password forms rendered; no profile or password fields were changed. |
| Mobile width | Dashboard and property list checked at 390 × 844. Document/body widths stayed at 390 px. The properties table uses an internal horizontal scroll area. |

## Renter portal

| Screen / workflow | Result |
| --- | --- |
| Sign-in and dashboard | Original renter sign-in succeeded; dashboard showed the active tenancy, rent and bill summary, applications, saved listings, and unread count. A separate temporary QA renter account was created and its empty dashboard checked; it accepted invitation #7 and later used the termination flow. |
| Applications | Existing pending, rejected, and withdrawn states were visible. Renter submitted QA application #5 for property #14; owner verified it as Pending then changed it to Reviewed. No accept/reject decision was made. |
| Saved listings | Existing saved listing rendered. After property #14 was archived, the renter's saved list showed only the original saved listing; the QA favorite was no longer visible. |
| Tenancy | Original renter’s active tenancy details and history sections rendered; that real tenancy was left unchanged. The QA renter accepted invitation #7, requested an end date of 04 Jan 2027, and received the owner’s response. The owner ended this synthetic tenancy the same day for cleanup; a direct visit to its detail URL returned a 500 error afterward. |
| Rent & bills | History and status filter rendered. Draft filtering returned the draft record. The “Add rent & bills” form opened but was not submitted. |
| Maintenance | List and empty state rendered. “Report an issue” form opened but was not submitted. |
| Messages and notifications | QA conversation #2 appeared after the application was reviewed; renter saw the owner's QA message and sent a reply. Inbox showed four original unread items; unread filtering returned those four. The separate maintenance QA notifications were marked read after verification, preserving the original unread items. Browser alerts showed enabled/registered, but “Check delivery” initially reported no push had reached the browser since the check was added. |
| Property discovery | Area/type/budget search for DHA, House, PKR 50,000–100,000 returned two properties. “Clear filters” reset the query. The expanded size filter (minimum 1,000 square feet) returned one result; clearing filters reset it. An available listing’s detail and application form rendered; no application was sent or listing saved. |
| Mobile width | Dashboard and listings checked at 390 × 844. Document/body widths stayed at 390 px; no page-level horizontal overflow was found. |
| Profile | Profile form rendered; no account information was changed. |

## Findings and limits

- **Push delivery:** Browser registration appears enabled for both accounts, but each delivery check reported no received push since the check was added. The owner-side local test reported “Test sent”; no incoming Firebase push was triggered as part of this pass. Push transport is therefore not certified.
- **Historical application link:** The renter’s rejected application links to `/listings/1`, which currently renders “Page not found.” The property is occupied in the owner portal, so this may be expected once a listing is no longer available; confirm whether historical applications should retain a property details view.
- **Staging content:** Some visible records use `test`/`Demo` names and test descriptions. This is staging data, not a rendering failure.
- The browser console reported no errors or warnings during the reviewed pages. Public homepage, login, listings, health, and asset checks had returned HTTP 200 in the earlier staging check.
- Owner and renter dashboard/listing screenshots were captured inline in the chat. They are not separate image files.

## Not exercised

The following actions remain untested: editing an existing property, accepting/rejecting/withdrawing an application, accepting or ending a tenancy, submitting or approving rent/bill records, maintenance expense/reimbursement, removing the QA favorite, and payment execution. Test-only writes are listed in the follow-up sections; no real financial record or active tenancy was changed.

## Process-by-process verification — follow-up pass

This follow-up included one explicitly labeled staging-only maintenance request so the owner-to-renter comment and inbox path could be checked across both accounts. It was cancelled after verification. No production account, production data, code, or deployment was involved.

| Process | Verification performed | Result |
| --- | --- | --- |
| Owner authentication | Signed into the owner portal, visited the dashboard and workflow pages, signed out. | Passed. |
| Renter authentication | Signed into the renter portal, visited the dashboard and workflow pages, signed out. | Passed. |
| Property discovery | Applied location, category, rent and size filters; checked results and cleared filters. | Passed in the prior browser pass; filters reset the query. |
| Owner property management | Created property #14 with three synthetic QA images, published it for the application test, then unpublished it and used the app's recoverable delete/archive action. | Create, image upload, publish, unpublish, and archive passed. Verified archive confirmation; public category count returned to its pre-test count. Property remains recoverable under Deleted. |
| Applications | Renter submitted application #5 to property #14; owner verified Pending and updated it to Reviewed. | Submission and review passed. Application acceptance/rejection was not tested because either decision changes access and business state; application remains in staging history. Historical rejected-application link to listing 1 still returns Page not found. |
| Tenancy | Owner created invitation #6 for the existing renter against QA property #14; renter saw invitation and the active-tenancy warning. Owner withdrew #6. After approval to use a separate synthetic renter, owner sent invitation #7; renter accepted at Rs 1,000/month and zero deposit, submitted an end request for 04 Jan 2027, and the owner approved that date. The owner then ended the QA tenancy on 04 Dec 2026 for cleanup. | Invite, acceptance, renter termination request, owner decision, and end-contract actions passed. The QA tenancy is no longer in the current tenancies list. Its detail URL returns a 500 error after ending; this defect needs investigation. Original tenancy #2 was not changed. |
| Rent and bills | Reviewed renter history and the current-month form, plus an existing frozen owner-side record and its receipt/summary section. | Read paths passed. No new record, approval, reopening, or payment was submitted. One existing staging record shows Rs 115,500 received against Rs 55,000 rent due while marked Paid; reconcile this staging record before treating its totals as a financial correctness check. |
| Maintenance request and comment | Renter submitted `STAGING QA TEST — no repair needed` (low priority, no expense). Owner list/detail showed the request. Owner posted a clearly labeled reply. Renter detail showed the reply and inbox gained “New comment on STAGING QA TEST — no repair needed.” Owner then changed the test request to Cancelled with a cleanup note; renter detail and unread inbox both showed the cancellation. | Cross-account workflow passed through creation, owner visibility, comment, renter inbox/timeline, cancellation, and renter verification. Test request ID 3 is left in staging as Cancelled so the audit trail remains clear; it cannot be changed further. |
| Messages | Owner sent a QA message in conversation #2 after application #5 was reviewed; renter saw it and sent a reply. | Owner-to-renter delivery and renter reply submission passed. After archiving property #14, owner `/messages` returned an empty state and `/messages/2` displayed a 500 error page. Owner-side thread/reply visibility is a defect to investigate; QA messages may remain in staging history. |
| Notifications | Verified the maintenance comment and cancellation generated renter inbox items. Reviewed browser registration and ran the built-in desktop test. | Inbox notifications passed. Desktop test UI said “Test sent”; Check delivery still said no push had reached this browser since the check was added. Actual push transport remains unverified/unsuccessful in this pass. |
| Favorites, profile, reports, audit log | Reviewed existing saved listing, profile forms, owner reports and audit log. | Read paths rendered. After QA listing #14 was archived, the renter's saved list returned to its single original listing. Profile, report-export, and account data were not changed. |

### Boundaries and remaining checks

- The separate QA renter was created with user approval, used only for invitation acceptance and termination testing, and signed out. Its login secret is intentionally not recorded. The account remains in staging because this UI pass did not identify a safe account deletion flow. Application acceptance/rejection and financial/payment paths remain untested to avoid high-impact or accounting changes in shared staging records.
- The maintenance test request #3 remains Cancelled. QA property #14 is archived/recoverable and not public; invitation #6 is Withdrawn; QA invitation #7 was accepted and its tenancy ended; application #5 remains Reviewed, and conversation #2 / its messages may remain in history. The QA favorite is no longer visible in the renter's saved list after archive.
- The “process by process” scope here is browser verification of the available web flows plus isolated repository tests. The Android app/API, external payment processing, email delivery, Firebase push transport, file upload/download integrity, and production environment were not tested.
- Browser console error and warning logs were empty during the browser pass. Automated suites were run later and are recorded below.
- This is a written activity log. Screenshots from the earlier review appeared inline in chat; no video recording or new standalone screenshot files were created during this follow-up.

## Full project check — automated and route-level follow-up

The repository's `phpunit.xml` sets `APP_ENV=testing`, SQLite `:memory:`, array cache/session, array mail, and disables push. The automated suite therefore ran against isolated test data and did not connect to staging or production.

| Check | Result |
| --- | --- |
| `php artisan test --compact` | Passed: 429 tests, 2,321 assertions. |
| `npm run test:js` | Passed: 37 tests. |
| `npm run build` | Passed. Vite noted that optional `fontaine` font fallback optimization is not installed; this did not prevent the build. |
| `git diff --check` | Passed. |

Additional staging checks in this pass:

- Owner property create, synthetic image upload, publish, unpublish, recoverable archive, restore, republish, and final archive were completed on QA listing #14 as authorized. Final staging UI showed it under Deleted with status Inactive and Draft; the public homepage no longer showed it and the house count returned to 7.
- Owner's existing assignment form confirmed no free property was available before the QA fixture. Invitation #6 to the original renter was withdrawn because of active tenancy #2. Invitation #7 to the approved temporary renter was accepted, then its termination request approved and contract ended the same day. Original tenancy #2 remains untouched.
- Existing staging records do not provide a safe pending monthly approval or a disposable renter for invitation acceptance. The live workflow reached application review, messaging, invitation, and withdrawal; acceptance and rent/payment still need separate QA fixtures and safe conditions.
- The automated feature and unit tests provide isolated coverage for many of those transitions, but they are not a substitute for an end-to-end live staging run.

Route review visited 25 owner routes and 20 renter routes, plus the signed-out home, login, registration, password-reset, listings, and property-detail pages. Routes rendered their expected page titles except the stale `/listings/1` link, which showed the app's Page not found screen. `/push-config.js` serves JavaScript configuration rather than a visual page and was not treated as a UI route. Both sessions were signed out after review; the Chrome console had no errors or warnings.

During the owner notification check, desktop alerts briefly showed “temporarily unavailable”; the explicit “Try again” action restored the registered state. Check delivery still did not report a push receipt. The owner-side QA request notification and the renter's two QA notifications were marked read after verification; the renter's original four unread items were preserved. Both accounts were signed out.

### Overall coverage statement

The public and authenticated web screens were reviewed, search/filter behavior was exercised, maintenance and property/application/message/invitation/tenancy acceptance and termination flows were tested across staging accounts, and isolated automated suites passed. This is broad verification, but **not every live staging transaction was executed**. Rent/bill proof submission and owner approval/payment/reopen, owner-side message thread/reply display, profile/password changes, and some notification preference/read paths remain unverified live. The archived listing no longer appears in the renter's saved list. The synthetic QA renter remains in staging, signed out, with its QA-only ended tenancy retained in history where available.

## Supplementary browser QA — 5 December 2026

This pass revisited the live web portal in Chrome, recorded the browser walkthrough, and left the active user session signed out. It did not create or edit properties, applications, tenancy terms, messages, financial records, maintenance requests, profile data, or notification preferences. A read-only delivery check was run; search filters were applied and then cleared.

### Recording

- Video: [Tenantism comprehensive staging QA — 5 Dec 2026](/Users/waleed/Downloads/Tenantism-Comprehensive-QA-2026-12-05.webm)
- Duration: 8 minutes 35 seconds; approximately 24 MB; WebM.
- The local browser recording captures the staging browser walkthrough. It was downloaded to the user's Downloads folder and was not uploaded or shared.

### Screens and actions reviewed

| Area | Coverage in this pass |
| --- | --- |
| Public | Homepage, category shortcuts, listings, listing detail, search filters, and clear-filter behavior. Searching `DHA` returned three properties; clearing filters restored the seven-property result count. |
| Owner | Dashboard, property table, tenancy table, renter table, rent/bill reviews, maintenance, applications, messages, reports/charts, audit trail, notification inbox/settings/delivery status, and profile form. |
| Renter | Dashboard, applications, saved listings, tenancy list/detail, rent/bill history and edit form, maintenance list and request form, messages, profile, property detail, and discovery filters. |
| Mobile presentation | A device-preview panel rendered the property-detail page at phone width. This was a browser preview, not a physical Android or iOS device. |
| Route inventory | `php artisan route:list --json` reported 170 registered routes: 60 API, 44 owner web, 22 renter web, 41 public/other web routes, and 3 framework/special routes. This is an inventory, not proof that each route was exercised against live data. |

Forms were inspected without submitting them. No property, application decision, tenancy, payment, rent record, maintenance request, account, or notification preference was changed in this pass. Owner and renter sessions ended at the signed-out public homepage.

### Current findings

- **Messages:** The archived-property `/messages/2` route now returns the policy's 403 access-denied page instead of a server 500. The owner message list is empty because conversations tied to archived listings remain inaccessible under the current policy.
- **Push:** “Check delivery” reported: “This browser is connected, but no push has reached it since the delivery check was added. Your inbox can still update without push.” No Firebase push was sent during this pass, so actual push delivery remains unresolved.
- **Listing presentation:** The public listing `house for testing` displays an unrelated Pulse logistics/app promotional image. Other visible staging listing copy includes test descriptions and the misspelling “Stufio Apartmen”; these reduce marketplace credibility.
- **Tenancy detail:** The ended synthetic tenancy #7 page was rechecked after the staging release and now renders for its owner.
- **Mobile and accessibility:** Browser device preview is not equivalent to a real phone. A complete keyboard-only, screen-reader, contrast audit, and physical-device pass have not been completed.

### Automated validation carried forward

At the end of the 5 December follow-up, the isolated repository PHP suite passed 431 tests with 2,329 assertions. The earlier 37 JavaScript tests and production Vite build also passed. These checks use test configuration and do not certify staging Firebase delivery, physical mobile-app behavior, or every live API route.

### Coverage statement

This work gives broad coverage of the public site and the main owner and renter web journeys, plus the repository's automated test suites. It does **not** prove every screen, every route, every input/error combination, or every integration is defect-free. Still outstanding are real Android/iOS app testing on physical devices, live Firebase push delivery, API routes exercised end-to-end, and safe disposable-fixture verification for financial submissions/approvals and irreversible or housing-impacting decisions. The archived tenancy detail has been rechecked on staging; archived-listing messages remain forbidden by policy.

## Follow-up: local message-route fix — 5 December 2026

The message-thread 500 was traced to `ConversationPolicy`: when the linked property had been archived, Laravel's soft-delete scope made the relationship `null`, and the policy dereferenced it while checking availability. The policy now treats the missing property as unavailable, so viewing or sending on that archived-property conversation is forbidden instead of crashing. This preserves the existing rule that archived listings cannot be messaged; it does not restore access to archived listing conversations.

- Added regression coverage for both opening the thread and posting to it after property archive.
- Focused regression test passed; complete PHP suite passed: 431 tests, 2,329 assertions; `git diff --check` passed.
- Local branch: `codex/fix-archived-conversation-500`.
- Deployed to staging after explicit approval; the post-release outcome is recorded below.

## Follow-up: local archived-tenancy history fix — 5 December 2026

The ended-tenancy detail 500 had the same underlying cause: its property was archived, so the normal relationship returned `null` while `Tenancy::isAvailableInMarketplace()` dereferenced it. The model now handles a missing/archived property safely. Owner and renter participants can view historical tenancy details with the archived property loaded for display; ownership and renter checks still restrict access, and owner mutation actions remain blocked when the property is unavailable.

- Added regression coverage for owner/renter history access after archive, outsider denial, and blocked owner edits.
- Focused test passed; full PHP suite passed: 431 tests, 2,329 assertions; `git diff --check` passed.
- Both archived-resource fixes were initially local on `codex/fix-archived-conversation-500`; staging release verification is recorded below.

## Staging release — archived-resource fixes — 5 December 2026

After explicit user approval, the five changed application PHP files were deployed directly to staging. Before copying, the server reported `APP_ENV=staging`, the five remote files matched the local baseline, and a private rollback copy was created at `/home/u577461158/domains/staging.tenantism.com/rentra-staging/storage/app/backups/pre-archived-resource-fix-20261205`. Only the five PHP files were replaced. There was no database migration, asset build, configuration/credential change, push send, or production change. The Hostinger public entry point and storage link were checked and preserved. The changes and QA report were committed as `bc1ccda` and pushed to `codex/fix-archived-conversation-500`; they are not merged to `main`.

Verification after deployment:

- All five remote PHP files passed `php -l`; their SHA-256 hashes matched the deployed local files.
- Staging home and login returned HTTP 200.
- Signed in as the staging owner and opened `/owner/tenancies/7`: the archived property's ended QA tenancy rendered successfully, including its historic terms and property details (no 500).
- Opened `/messages/2` as that owner: it returned the app's 403 access-denied page instead of a 500. This is the existing policy for conversations attached to archived listings; messages on archived listings remain inaccessible by design.
- Signed the owner session out; browser returned to the public homepage.
- The local full PHP suite remains green at 431 tests / 2,329 assertions. Push delivery and the other broader QA gaps remain unresolved.

## Recorded staging browser QA — 5 December 2026

The user started macOS screen recording manually after the browser refused access to the local `file://` recorder page. The saved video filename and location are not yet known; add them after the user stops and saves the recording. Production remained untouched.

### Recorded checks

| Area | Result |
| --- | --- |
| Public discovery | Homepage, 7-property listings, location search (`DHA` returned 3), and property detail opened. Search results and property detail were readable. |
| Owner portal | Login/dashboard, property list/detail/create form, tenancies and archived QA tenancy #7, renters, rent/bill reviews, maintenance, applications, reports, audit log, messages, notification inbox/settings, and profile opened. |
| Renter portal | Login/dashboard, applications, saved listings, tenancy #2 detail, monthly history/create form, maintenance list/request/detail, messages, inbox/settings, and profile opened. |
| Notifications | Both accounts showed browser registration. Check delivery reported: “This browser is connected, but no push has reached it since the delivery check was added.” The local **Test desktop notification** action reported “Test sent”; this did not prove Firebase push delivery or confirm a system popup in this recording. Inbox pagination moved from results 1–20 of 37 to 21–37 and back. |
| Responsive/keyboard | Listings and renter dashboard were checked at 320, 390, 768, and 1,440 CSS pixels; no horizontal overflow was detected. The mobile menu opened and closed, and keyboard focus reached the notification control with a visible focus ring. |
| Forms and writes | Registration, password recovery, monthly record, maintenance request, and property creation forms were inspected without submission. No financial, tenancy, property, maintenance, application, profile, or preference data was changed. The local desktop alert test and read-only delivery check were used. Both accounts were signed out. |

Visual inspection found the public `house for testing` listing still uses an unrelated Pulse logistics-app promotional image. The listing data also includes staging/test copy and spelling issues recorded earlier.

### Validation

- `php artisan test --compact`: passed, 431 tests / 2,329 assertions.
- `npm run test:js`: passed, 37 tests.
- `npm run build`: passed. Vite printed the existing optional `fontaine` optimization notice.
- `git diff --check`: passed; branch was clean before this QA note update.
- Staging `/` and `/login` returned HTTP 200 after the code release. The five deployed PHP files passed syntax checks and matched local hashes.

Automatic review rejected reading the raw private staging worker heartbeat JSON because it could contain secrets. No alternative extraction of that private file was attempted. Push transport therefore remains unverified in this pass.

### Remaining live verification

Safe, disposable fixtures are still needed to exercise rent submission and owner approval end-to-end without changing the real renter's tenancy or financial history. Authenticated API flows were not individually run against staging, and Android/iOS were excluded. The video file's saved path is pending the user's manual stop/save step.

## Recorded staging QA restart — 7 December 2026

At the user's request, the walkthrough restarted from the public staging homepage and stayed on desktop web. Mobile responsive testing and Android/iOS were excluded. Production was not opened or changed.

### Screens revisited

| Area | Checks during this restart |
| --- | --- |
| Public site | Homepage, category shortcuts, public listings, expanded search filters, property detail #11, registration, and password-recovery form. The property detail showed gallery images, rent, size, amenities, address privacy, owner contact/login prompts, and related listings. Account creation and password reset were not submitted. |
| Owner | Signed in with the supplied staging account; dashboard and properties, tenancies, renters, rent/bill reviews, maintenance, applications, messages, reports, audit log, notifications/settings, and profile pages were opened. Create/update and financial decision forms were not submitted. |
| Renter | Signed in with the supplied staging account; dashboard, applications, favorites, tenancy list/detail #2, rent/bill list and draft detail #3, maintenance list/detail #2 and request form, messages, notifications, and account forms were opened. No existing account records were changed. |
| Search | Expanded filters showed minimum/maximum size, unit, and building use. A max-only rent/location submission did not preserve the entered values or query in this run and returned to the 7-property unfiltered state. In a prior fresh attempt, submitting max price without min price displayed “The max price field must be greater than or equal to min price.” Treat max-only filtering as a reproducible search defect requiring a focused follow-up. |
| Notifications | Renter inbox showed 38 results and 9 unread; owner inbox showed 35 results and 4 unread. Topic preferences were enabled. Desktop alerts showed enabled/registered; the local test action displayed “Test sent.” A fresh delivery check still reported that no push had reached the browser since delivery checks were added. This does not establish Firebase transport delivery. |

### Findings and limits

- Both owner and renter `/messages` pages showed “No messages yet” while the QA property was archived. As a controlled follow-up, QA property #14 was temporarily restored (it remained unpublished), and its existing `/messages/2` conversation opened with both the prior owner message and renter reply. The property was immediately archived again. This indicates the earlier empty state was consistent with archived-listing access policy; the historical inbox item remains, but no new message was sent in this restart.
- The renter's existing tenancy #2 remained “Termination requested” with a requested end date of 26 Nov 2026. Its cancellation note and historic terms were visible. It was intentionally left untouched.
- The renter's November 2026 record #3 remained Draft; its detail showed Rs 105,000 rent due, Rs 0 received, and Rs 105,000 outstanding. October's record remained Frozen. Neither was edited or submitted.
- Maintenance #2 rendered its completion state and comment timeline. The request form exposed amount, payer, responsible party, reimbursement, attachment, and expense-note fields; it was not submitted.
- Owner property create/edit forms rendered, including listing details, utility-payment defaults, image/video controls, and floor-by-floor rental settings. Existing property #12 showed three photos and one occupied/published floor. The owner tenancy-create page showed “No property is free to rent,” so no invitation could be safely created from the current portfolio.
- Owner application #3 and monthly-record detail #3 rendered with response/payment controls. Both were existing renter records and were left unchanged; the monthly record remained a Draft.
- The notification inbox and settings rendered. “Test sent” is the local browser test result only; “Check delivery” still reported no push receipt. System popup delivery and Firebase transport were not certified by this restart.
- No application, tenancy, payment, monthly record, maintenance request, profile, favorite, or notification preference was changed during this restart. QA property #14 alone was temporarily restored and then returned to its original archived/unpublished state; it was never republished or publicly visible during this check.

This is a broad desktop portal recheck, not proof that every route, API endpoint, validation path, integration, or end-to-end state transition works. Financial submission/approval using a safe disposable tenancy, application decisions, tenancy acceptance/termination, upload flows, and authenticated live API workflows still need dedicated controlled verification. Android/iOS and responsive mobile remain explicitly out of scope.

### Automated validation — 7 December 2026

- `php artisan test --compact`: passed, 431 tests / 2,329 assertions.
- `npm run test:js`: passed, 37 tests.
- `npm run build`: passed; Vite printed the optional `fontaine` optimization notice.
- `git diff --check`: passed before this report update.
- A manual macOS screen recording is present at [Screen Recording 2026-12-07 at 5.36.13 PM.mov](</Users/waleed/Desktop/Screen Recording 2026-12-07 at 5.36.13 PM.mov>), about 23 MB. Its duration and full playback were not verified in this pass.

### QA invitation retry — 7 December 2026

To continue the renter invitation flow, two staging-only QA renter accounts were created after the original QA renter login could not be used. The owner tenancy screen showed the new invitation, but did not render the one-time password needed for either new renter login. The application code expects that password to be flashed and displayed on the tenancy detail page, so the account-creation/login handoff is currently blocked in the staging UI.

- QA tenancy invitation #9 to QA renter #13 remains **Invitation pending** at Rs 1,000/month, zero deposit, and a 7 December 2026 start date. It was left pending for the user-approved QA flow.
- Retry invitation #10 to QA renter #14 was **withdrawn** as cleanup after its one-time password also failed to render. It was not accepted.
- Earlier QA invitation #8 remains withdrawn. No QA invitation was accepted, and no payment, financial record, contract, or real tenancy was changed.
- QA property #14 remains active in the owner's inventory but unpublished; it was not publicly listed during this retry.
- The renter acceptance step was not reached. Continue only after the staging one-time-password handoff is repaired or a safe login method is available; stop before clicking acceptance so the user can take control at that binding step.

The manual screen recording was left under the user's control. The previously located 23 MB video at `/Users/waleed/Desktop/Screen Recording 2026-12-07 at 5.36.13 PM.mov` has not been checked for duration or full playback; do not treat it as verified coverage of this retry.
