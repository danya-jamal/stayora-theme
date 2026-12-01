# Stayora hotel booking theme

## Current state

- Phase 1 complete: WooCommerce, Figma design tokens, shared header/footer/mini-cart/mobile navigation, and base content templates.
- Phase 2 complete: Home page ID 51 is published at `/`, using seven editable core-block section patterns and the dedicated `front-page.html` template. Awaiting review before Phase 3.
- WordPress locale: English (`en_US`), LTR. Store currency: Libyan Dinar (`LYD`).
- Local site: `http://localhost:8891/`. WooCommerce is in Coming Soon mode.
- Shop `/shop/`, cart `/cart/`, checkout `/checkout/`, account `/my-account/` were created by WooCommerce.
- Header destinations added from Figma: About (page 22, `/about/`), Services (page 23, `/services/`), Events (page 24, `/events/`), Blog (page 25, `/blog/`), and Rooms (the existing WooCommerce Shop page 17, `/shop/`).
- The four new pages contain expanded, editable core blocks from reusable section patterns. Blog has six editable starter stories, featured images, and Travel / Local Guide / Wellness categories.
- The user confirmed an existing Contact page lives elsewhere. Its URL is still needed before adding Contact to the navigation; no duplicate Contact page was created.
- Rooms currently shows Figma imagery and an honest empty WooCommerce collection. Bookable room inventory, confirmed availability, and payment remain later phases.
- Prior Home page (ID 5) remains a draft for recovery; it was not overwritten. The database snapshot from before the new homepage is `/private/tmp/stayora-before-homepage.sqlite`.
- The complete pre-reset theme backup is `../stayora-theme-backup` and must remain untouched.

## Design source

- Figma: https://www.figma.com/design/0XAdOv7whw76uURh2JNCja/Untitled?node-id=0-1
- Found frames: Home, About, Services, Events, Rooms, Room details, Booking form, Contact, Blog, Single post, plus palette, typography, and buttons.
- Desktop design width: 1200px. Tablet/mobile breakpoints are inferred from the desktop design.
- Figma assets: `assets/images/figma/`. Fonts and license files: `assets/fonts/`.
- The page hero and section exports are stored in `assets/images/figma/`. The decorative Blog wave SVG was unavailable from the Figma asset host and was omitted.
- Theme palette, typography, spacing, and widths are in `theme.json`.
- Figma BUTTONS Code Connect mapping was approved, but Figma rejected saving it because this library requires an Organization or Enterprise plan.

## Booking decisions

- Guests select check-in/check-out dates and see confirmed availability before payment.
- Adapt wishlist to saved rooms and compare to room comparison (maximum four rooms).
- Use native product brands only if the site lists multiple properties.
- Gateway provider and API documentation are still unknown. A real payment gateway cannot be connected without them.
- WhatsApp number is unknown and will be editable in settings when the order button is built.

## Remaining phases

1. **Complete:** theme.json, header/footer, WooCommerce install, base templates.
2. **Complete:** Homepage patterns and editable front page.
3. Room archive/detail, availability, filters, and live search.
4. Cart, checkout, and customer account.
5. Saved rooms, comparison, offers, and optional property brands.
6. Payments and WhatsApp ordering.

Stop after each phase for review. Do not publish the store or switch off Coming Soon mode without authorization.

## About page — November 17, 2026

- Restored and published About page ID 22 at `/about/`, using `templates/page-about.html` and editable Kadence row/gallery blocks with core headings, paragraphs, and images.
- Updated the five `about-*` patterns to match Figma frame `1:1115`; exact supplied images are stored locally, including palm shadows and the hero image.
- Hero starts on the supplied resort image; its other two slides reuse the supplied pool panorama and villa images. Slider navigation is keyboard accessible and does not autoplay.
- Prior page content is backed up at `/tmp/stayora-about-before.html` and in WordPress revisions.

## About page — 18 November 2026

- Restored and rebuilt page 22, published at `http://localhost:8891/about/` from Figma node `1:1115`.
- Five reusable About patterns: hero, introduction, panorama, story, values. Text and images use named core Groups, Headings, Paragraphs and Images; hero retains the existing Kadence gallery with manual controls.
- Replaced unconfigured Kadence rows with core group grids so the layout picker no longer appears.
- Added page-scoped, once-only scroll reveals and a hero copy entrance; reduced-motion preferences disable those effects and the hero slide transition.
- Exact-match hashes verified for all 13 local About design assets. Verified 1280px desktop and 320px mobile without horizontal overflow; all images loaded; one H1 and registered blocks. Saved an image-alt edit through Gutenberg successfully. The in-app browser rendered Gutenberg's visual iframe blank, so visual-editor manipulation could not be fully verified; no new block-validation errors occurred after correcting image markup.
- Existing shared header/footer retained, including current navigation, contact and newsletter integrations; these differ from the static Figma footer.

## Events archive template — 18 November 2026

- The user's correction supersedes the earlier static Events page. `/events/` is now the native `event` post-type archive, using `templates/archive-event.html`. The static page **24** was moved to Trash and is recoverable; its content is no longer the live source.
- Figma source: file `0XAdOv7whw76uURh2JNCja`, frame `1:1431`. The hero remains an editable template pattern; the repeating rows come from published Event posts. Existing shared header/footer retained.
- All **four** Figma sections are separate published Event entries: **100 Seaside Wedding**, **104 Curated Dining Affairs (poolside photo)**, **107 Beachfront Yoga**, and **141 Curated Dining Affairs (sunset photo)**. The user explicitly requires both dining sections despite their repeated title/copy. Display order is 1, 2, 3, 4.

### Content mapping

| Design content | WordPress source |
| --- | --- |
| Event heading | Event title (`post_title`) |
| Description | Main Gutenberg content (`post_content`); excerpt fallback if empty |
| Large photo | Featured image (`_thumbnail_id`) |
| Small photo | First image in the existing `event_gallery` ACF field |
| Small photo crop | `event_detail_framing`: Fill frame / Portrait detail |
| Time or schedule | `event_schedule`; dining is “Everyday, 02:00 PM” |
| Contact CTA | `event_cta_link`; shown when Schedule is empty |
| Listing order | `event_display_order` (Display order), synchronized to native `menu_order`; archive paginates after 12 |
| Description measure | `event_text_measure`: compact / regular / wide |
| Stable design reference | `_stayora_event_design_source`: Figma file key + section node ID, independent of editable title |

- Editing destination: `http://localhost:8891/wp-admin/edit.php?post_type=event`. ACF field instructions explain the mapping. Contact fallback is the existing site's `mailto:info@stayora.com`, with a published Contact page preferred when available.
- `patterns/events-list.php` defines an explicit **core Query Loop** for `event`, ordered by `menu_order` ascending in both editor and frontend with core Post Template, Post Title and Featured Image blocks. `blocks/event-details/` supplies the small server-data block for event gallery/content/schedule/CTA, registered server-side through `inc/events.php`. The contact action renders the registered core Button style.
- `inc/events.php`: enabled the `events` archive, stable ordering, reusable field accessors and framing field; removed automatic sample-event seeding. Fixed a pre-existing extra closing div in the legacy homepage renderer. Existing event posts and the homepage's two-item preview remain in use.
- `inc/assets.php`: event gallery assets follow the event archive. `assets/css/theme.css`: styles native post-loop rows, alternating images and data-driven crop settings. Removed `templates/page-events.html` and its `theme.json` custom-page-template registration.
- Figma mappings corrected the old mismatched yoga/dining media and schedule. Reused Media Library images where their original hashes matched; imported missing original exports through WordPress. Source assets remain under `assets/images/figma/`.
- Validation: PHP syntax via `token_get_all(..., TOKEN_PARSE)`; JS syntax; registered saved blocks; archive template resolved as `stayora-theme//archive-event`; archive route is a post-type archive with one H1 and exactly four published event rows. Desktop 1440px and mobile 320px have no horizontal overflow. All photos loaded, no PHP/frontend console errors. Existing homepage still renders two event previews.
- Integration checks verified draft exclusion, new publish inclusion, edited content reflected immediately, trash exclusion and fixture cleanup. The temporary test Event was removed; the initial published IDs were 100, 104, 107; the required fourth entry is now 141. Verified the visible ACF fields, featured image and schedule in the Event editor, saved and reloaded successfully. The in-app browser cannot show Gutenberg's blob visual canvas, so visual-canvas manipulation remains unverified.
- Backups: `/private/tmp/stayora-events-before-mapping.json` contains the old page and all Event data/meta before migration. Earlier static-page backup: `/private/tmp/stayora-events-backup.json`. Test results: `/private/tmp/stayora-events-integration.json`. Temporary migration/test helpers removed.

### Four-event Figma mapping correction

- Re-read the complete `1:1431` design response and screenshot. The fourth section is **Curated Dining Affairs** with the sunset beach photograph, the same description as the poolside dining section and “Everyday, 02:00 PM”. It must remain a separate entry.
- Stable source mappings: `1:1478` → 100 (Wedding), `1:1486` → 104 (poolside Dining), `1:1459` → 107 (Yoga), `1:1468` → 141 (sunset Dining). Source references are hidden metadata; editing a title does not affect the rendered mapping.
- Added stable ACF keys `field_stayora_event_display_order` / `event_display_order` and `field_stayora_event_text_measure` / `event_text_measure`. Existing title, content, featured-image, gallery, framing, schedule and link field keys retained. ACF saves synchronize Display order into native menu order. The Events admin list includes order and photo columns to distinguish the two dining entries.
- Mapped four sets of content/images directly into the Event records, with the exact Figma Contact US label for Wedding/Yoga and matching dining schedules for both dining records. Existing publication dates/authors retained. No recurring content seeding or title-dependent rendering was added.
- Verified PHP syntax, four distinct records, unique source identifiers, synchronized ordering, all dynamic fields, REST editor query order and live query output. Desktop 1440px/mobile 320px show four rows with no horizontal overflow; all images load and no frontend console errors. Temporary migration helper removed.
- Backup before this correction: `/private/tmp/stayora-four-events-backup.json`. Mapping/test result: `/private/tmp/stayora-four-events-result.json`.
- This correction addresses the four-event data mapping. Shared-header WooCommerce placeholders and the editor-specific layout issues previously identified are separate outstanding work; WooCommerce remains inactive.

### Events definitions migrated to ACF Local JSON

- Replaced the theme's `register_post_type('event', ...)` and `acf_add_local_field_group(...)` calls with `acf-json/post_type_stayora_event.json` and `acf-json/group_stayora_event.json`.
- Synced through ACF's import APIs so the definitions are editable under ACF → Post Types (**Events**, definition ID 143) and ACF → Field Groups (**Event details**, definition ID 144). Both show Local JSON “Saved”. Future deployments can load the JSON directly and sync it in ACF to expose the editable database definitions.
- Effective WordPress registration, all labels, supports (including automatic autosave), capabilities, icon, archive slug `events`, singular rewrite slug `event`, feed/paging/front rules and field settings match the before-migration runtime snapshot exactly. All six field keys/names and group key `group_stayora_event` are preserved.
- A small scoped `acf/post_type/registration_args` filter in `inc/events.php` preserves WordPress's nullable `delete_with_user` default when the migrated JSON value is null; ACF otherwise coerces that unset value to false. This filter does not register a post type or field group.
- The custom Display order / Event photo admin-column code is byte-for-byte unchanged. All existing rendering, ordering hooks and archive templates remain in PHP/block templates as before.
- Validation: PHP syntax and JSON checks, exact runtime registration/support/rewrite comparisons, identical Event post data/meta/permalinks for IDs 100/104/107/141, identical field definitions and location rules, unchanged admin-column source, successful archive and four individual URL checks. No post content or field values migrated or renamed.
- Snapshot: `/private/tmp/stayora-events-before-acf.json`; post-migration snapshot: `/private/tmp/stayora-events-acf-final.json`. Temporary migration helper removed. The previously documented editor-preview/header issues are outside this registration-only migration.

### Events field cleanup and multi-image galleries

- User requested removal of Display order. Removed its ACF field definition and database field, saved `event_display_order`/`_event_display_order` values, synchronization hook and custom list column. Event photo column retained. The archive Query Loop and main query now use publication date ascending, preserving the current four-event sequence without an extra field.
- Added instructions explaining `event_text_measure`: Compact / Regular / Wide cap description line length at 235 / 272 / 311px, respectively, and do not change font size. These widths shrink on small screens.
- Added instructions explaining `event_detail_framing`: centered Fill frame versus a lower crop for tall photos using Portrait detail. Landscape images always use the centered frame; original uploads remain untouched.
- The ACF `event_gallery` field already supported multiple images with unlimited maximum. Fixed `blocks/event-details/render.php`, which previously output only index zero. It now renders every saved image in a Swiper gallery when there are multiple images, and leaves single images as plain figures with no navigation.
- `assets/js/event-gallery.js`: accessible native dot buttons, explicit labels, manual navigation for archive galleries, arrow-key navigation scoped to the focused gallery, inactive-slide accessibility states and reduced-motion speed. Homepage gallery behavior retained. `assets/css/theme.css`: fixed thumbnail track height, visible 24px dot hit areas, active-dot state and a no-JavaScript stacked-image fallback.
- Synced ACF group 144; five fields remain. Existing galleries, post content and remaining field values were preserved. Sunset dining Event 141 already contained attachment IDs 106 and 109; used those to verify actual two-image behavior without altering user selections. Events 100, 104 and 107 remain single-image examples with no dots.
- Validation: PHP/JS syntax, valid JSON, four event rows, all remaining event values preserved (excluding normal changing editor locks), click on dot 2 shows image 2, ArrowLeft restores image 1, Enter selects image 2, two labelled buttons, inactive slide hidden from assistive technology, 320px mobile without horizontal overflow and no frontend console errors. Gallery stays manual on the archive; one-image entries have no dots.
- Backup before removal: `/private/tmp/stayora-events-gallery-before.json`. Final verification snapshot: `/private/tmp/stayora-events-gallery-final.json`. Temporary helper removed. This update does not address the separately documented shared-header / visual-editor preview issues.

### Contact page — 18 November 2026

- Published Contact page 158 at `/contact/`, with Contact Form 7 form 157; five labelled fields and Submit. Recipient is the existing info@stayora.com; Reply-To uses the visitor email. Actual email delivery has not been tested.
- Figma source 1:2065. Core Groups/headings/images/shortcode remain editable; dedicated page-contact template and scoped responsive styling. Local design assets in assets/images/contact. Shared header/footer retained. Map is the supplied static design image.
- Preserved conflicting design copy (Malibu address, anfo@styora.com and Tripoli location) pending owner correction. Header/footer Contact links point to the new page where matching markup was present.
- Verified rendered form fields, all four content images loaded, no desktop overflow, and clean diff whitespace. Mobile and Gutenberg save/reload remain unverified.

### Stayora Location Map block — 19 November 2026

- Replaced Contact page 158's map shortcode with static block `stayora/location-map`, registered from `blocks/location-map/block.json`. Attributes store locationName, latitude, longitude, mapHeight and buttonText; sidebar controls edit all five. Current settings preserved: Stayora, 32.8955/13.1995, 441px, Open in Google Maps.
- `blocks/location-map/index.js` provides React live Leaflet editor preview with teardown on change/unmount and static saved fallback link. Shared `assets/js/contact-map.js` initializes the same custom pin/popup on the frontend. Map height is saved per block; observer updates Leaflet when resized. Local Leaflet assets load through block dependencies, including in the editor. `inc/contact-map.php` registers assets/block and replaces shortcode registration.
- JS syntax, PHP parse, block registration and whitespace checks passed. Gutenberg List View recognizes the block; no editor console errors/warnings observed. Live frontend map and popup verified. The in-app browser still renders the Gutenberg iframe blank, so the live editor canvas and Inspector control interaction/save-reload could not be visually verified. Previous page revision retained, migration helper removed.

### Contact field validation — 19 November 2026

- Added `inc/contact-validation.php` and `assets/js/contact-validation.js`, scoped to CF7 form 157 on Contact page 158. PHP validates actual submissions; JS shows associated inline errors on blur/submit and corrects digits while typing. Phone numeric keyboard/max length 10, requested 091–095 pattern; Unicode-letter names 2–50; email pattern; optional subject field rules 3–100 when present; trimmed message 10–1000. No new subject field was added. Form content and mail settings unchanged.
- Verified PHP syntax, 15 valid/invalid boundary cases, rendered phone attributes, browser inline errors, and direct invalid CF7 REST submission rejected for all five existing fields without sending mail. JS syntax and diff whitespace checks passed. CF7 duplicate error tips are hidden when the custom error is visible. Temporary helper removed.

### Contact column heights — 19 November 2026

- Updated `assets/css/theme.css`: form content determines desktop grid height; cards use three equal fractional tracks and 32px preset gaps. Removed fixed/minimum card heights and inherited child margins. Each card retains centered flex content. Removed trailing submit spacing and positioned the CF7 spinner without reserving an extra line.
- At 1280px, form and cards measure 837px each, cards 257.664px with 32px gaps. With validation errors both columns expand to 982px and cards remain equal (306px). Verified at 782px with content fully contained and vertical center offsets below 0.01px. At 320px, cards stack at natural 210/189/210px heights with no horizontal overflow. No content/form settings changed; page 158 remains published at `/contact/`. Diff whitespace check passed.

### Services page — 19 November 2026

- Restored existing Services page **23** from Trash and published it at `http://localhost:8891/services/`. Dedicated `templates/page-services.html` uses the shared header/footer and editable page content. New `services-hero` and `services-list` pattern content is expanded into the page. The hero uses named core Groups, Heading and Paragraph blocks plus the existing Kadence manual slider. Existing Services records **74–79** remain the source for the six list sections through the existing shortcode renderer.
- Figma source: file `0XAdOv7whw76uURh2JNCja`, node `1:1257`. All **13** design photos/icons match existing theme assets byte-for-byte; all twelve service Media Library originals also match those source assets. Manifest: `/private/tmp/stayora-services-asset-manifest.json`. No new image files needed. Photos render in the same alternating slots, with the design's cover crops; SVGs retain their intrinsic dimensions (31×27, Yoga approximately 27.157×23.829px).
- Measured desktop hero height 742px; copy offset 296px; section starts 95px after hero; each photo/row 579px high, with 64px row gaps; odd photos 590px wide, even photos 611px in the responsive 1200px container (Figma's approximately 1197px container has 609px even photos). Titles 32px/40px, title measure 346px, descriptions 429/405/407px according to section. Added reusable design dimensions and Charcoal/Black palette tokens in `theme.json`.
- Changed files: `templates/page-services.html`, `patterns/services-hero.php`, `patterns/services-list.php`, `inc/services.php`, `assets/css/theme.css`, `theme.json`, and this record. Styles are scoped to `.stayora-services-page`; existing homepage carousel layout/behavior retained. Fixed ACF file-icon lookup to request the raw attachment ID instead of converting its returned array to integer 1. Non-home service copy has an additional headings wrapper for Figma spacing. All service post content, field names, metadata and slugs are unchanged.
- Validation: PHP parse and registered saved blocks; exactly six rendered service rows and one H1; all design images loaded; no frontend console errors; no overflow at 1440px desktop, 820px tablet or 320px mobile; keyboard arrow navigation changes hero slides with a visible white 2px focus ring. Six-slide homepage carousel still renders. A representative copy edit in temporary unpublished draft 171 saved/reloaded successfully without block-validation or console warnings, then the draft and helper were removed. The in-app browser still renders Gutenberg's blob visual canvas blank, so direct visual-canvas editing remains unverified.
- Remaining design differences: shared site header/footer retain existing live navigation and integrations; existing service punctuation/copy preserved. Figma supplies only the first hero photograph while depicting three dots; second/third manual slides reuse the supplied dining/yacht photos and remain editable in the gallery. No autoplay. Reduced-motion styling disables slide transitions. No service records were recreated or duplicated.
- Recovery: original page (including trashed state/content/template meta) and six records are backed up at `/private/tmp/stayora-services-before-build.json`; changed-file copies are under `/private/tmp/stayora-services-files-before/`. Verification snapshots/results: `/private/tmp/stayora-services-after-build.json`, `/private/tmp/stayora-services-build-result.json`. Preview: `/private/tmp/stayora-services-final.jpg`.

### Services native Query Loop and icon bindings — 19 November 2026

- Replaced `[stayora_services]` in published page **23** `/services/` and `patterns/services-list.php` with **core/query → core/post-template**, containing native Featured Image, Post Title, Post Content, and a core Image bound to ACF `service_icon`. Query uses existing post type **stayora_service** (UI label Services), ascending `menu_order`, up to 100 entries; current six records/order unchanged. No CPT/field names or slugs changed. Old shortcode registration remains for backwards compatibility, but is absent from the page/pattern.
- Added `inc/service-icon-bindings.php` and `assets/js/service-icon-bindings.js`, included by `functions.php`. WordPress source `stayora/service-icon`, labelled **ACF Service Icon**, returns the icon attachment URL from each Service's context. The ACF file field retains its existing name, type and array return format; native `acf/field` cannot directly convert that array into a Query Loop image URL. The existing scalar attachment-ID meta is registered for REST with authenticated edit permission; editor binding resolves the current Query Loop post and its media through core-data. Source is read-only, scoped to core Image URL/service_icon/stayora_service, and guards unpublished/password-protected posts and invalid/missing attachment IDs.
- `inc/services.php` permits `menu_order` in the native editor REST collection query without changing CPT supports. `assets/css/theme.css` handles Post Template list spacing and even-row ordering, retains 579px photos/64px gaps/590px or 611px widths, and scopes row styling to the Services section so it also applies to editor content. Native Group grid layout provides the editable two-column row structure. Empty legacy paragraphs do not add visual spacing. Homepage rendering was not replaced.
- Validation: PHP parsing, registered blocks/source, six independently rendered icon bindings, editor REST query order/attachment IDs, 11 Node VM cases against the actual editor binding resolver (different contexts, pending records/media, missing/invalid icons, edited values, read-only source), JS syntax and diff whitespace. Front-end geometry matches before migration; no overflow at 1440/820/320px, mobile rows stack photo first. Gutenberg List View exposes Query Loop, Post Template, Featured Image, ACF Service Icon, Title and Content. A native query-setting edit and binding metadata survived save/reload in unpublished draft174 without validation/console warnings; fixture/helper removed. The browser's blank Gutenberg iframe prevents direct visual-canvas preview verification; editor resolver and underlying REST data were independently tested.
- Hero content is byte-for-byte unchanged. All six Service posts/content/meta values (excluding changing editor locks) and ACF field definitions are unchanged. Backup: `/private/tmp/stayora-services-before-query.json`; after snapshot: `/private/tmp/stayora-services-after-query.json`; changed-file recovery copies: `/private/tmp/stayora-services-query-files-before/`; binding test result `/private/tmp/stayora-services-query-verify.json`.

### Rooms archive and single templates — 19 November 2026

- Implemented Figma listing **1:1564** and the related single-room design **1:1693** in file `0XAdOv7whw76uURh2JNCja`. Created **templates, not a WordPress Page**: `templates/archive-rooms.html` at `http://localhost:8891/rooms/` and `templates/single-rooms.html`, e.g. `http://localhost:8891/rooms/coastal-garden-suite-1/`.
- New **rooms** CPT is maintained by ACF Local JSON (`acf-json/post_type_stayora_rooms.json`), synchronized as ACF Post Types record **200**. ACF group **201** (`group_stayora_rooms.json`) defines stable fields `room_price`, `room_currency`, `room_area`, `room_bed`, `room_guests`, `room_gallery`, and the `room_amenities` repeater (`room_amenity_icon`, `room_amenity_label`). Titles, excerpts, featured images, description and policy answers use native WordPress blocks. No booking/payment integration or WooCommerce product changes were made.
- Published six separate editable design sample records **211, 213, 215, 217, 219, 221**, mapped to Figma cards **1:1593–1:1595 and 1:1597–1:1599** using hidden `_stayora_figma_source` metadata. All six Figma cards have the same “Coastal Garden Suite” title; distinct posts/photos are preserved. Listing price **$222** is the saved rate used consistently in archive and detail views; the detail mockup's conflicting **379** was not made a separate hardcoded rate. Area **550 sq. ft**, **1 King Bed**, **8 Guests**, and seven amenity labels/icons follow the design. Figma's duplicate “Premium King Bed” labels remain editable. Policy answer text was absent from Figma; native Details blocks contain clear prompts to contact the team instead of invented operational policies.
- `patterns/rooms-list.php` uses **core/query → core/post-template**, native Featured Image, Post Title, Post Excerpt, core Paragraphs bound to room facts/rate, and core Buttons bound to each room permalink. Core Query Pagination uses real archive pagination (six rooms per page, oldest first); no fake pagination appears when only six entries exist. Card details reveal on hover/keyboard focus and remain visible on touch devices. `inc/rooms.php` and `assets/js/room-bindings.js` register the ACF-backed `stayora/room` binding source with per-post editor context, REST metadata, edit permissions and unpublished/password-protected data guards.
- New rooms start with the editable `room-content` block pattern. Single template uses native Post Title for its H1 (the actual room name in place of Figma's generic “Your Space by the Sea”), native Post Content, the ACF gallery, and the existing interactive Leaflet Location Map block. Gallery/amenity data use the small registered server-data block in `blocks/room-data/`; gallery photos are horizontally scrollable without JS. Navigation supports clicks, Arrow keys, Home/End, visible 3px focus and reduced motion. Dots represent reachable gallery views: two at desktop, three at tablet and four at mobile with the supplied four photos.
- Reused six existing card photos and four existing gallery originals, verified byte-for-byte against Figma downloads. Imported gallery images into the Media Library (**189–192**) and added seven supplied SVG amenity icons under `assets/images/figma/room-amenity-*.svg`. Asset manifest: `/private/tmp/stayora-rooms-asset-manifest.json`. No expiring Figma URL is used at runtime.
- Added room dimensions to `theme.json` and scoped CSS in `assets/css/theme.css`: 742px hero, hero copy at 296px, 1200px content container, 141px archive intro offset, 469px cards, 32px grid gaps, 471px gallery photos, 96px detail content offset. Desktop/tablet/mobile use three/two/one listing columns; narrow screens wrap facts and stack policies. The location map touches the footer, with its circular logo centered on their boundary. Shared header/footer content otherwise retained.
- Other changed files: `functions.php`; patterns `rooms-archive-hero.php`, `room-single-hero.php`, `rooms-list.php`, `room-content.php`, `room-location.php`; Rooms links in `parts/mobile-menu.html`, `parts/footer.html`, and `patterns/home-rooms.php`. Existing Home **51** and saved Footer template part **49** had their `/shop/` Rooms links updated to `/rooms/`; no new Page ID was created.
- Validation: PHP parse, JSON, JS syntax and whitespace checks passed; every block in both templates/patterns/content is registered. Actual Gutenberg parser reports **zero invalid blocks** (35 room-content blocks, 45 expanded archive blocks, 15 single-template blocks). A native description edit and REST ACF scalar updates saved/reloaded in temporary draft **225**, then the fixture was removed. All seven ACF field names are exposed correctly. One separate temporary room verified draft exclusion, publish inclusion on `/rooms/page/2/`, edited price **$321**, bed/guest bindings, permalink binding and deletion exclusion; fixture removed. Final CPT/group definitions are unique.
- Browser checks: 1440, 820 and 320px layouts have one H1, six archive cards, no horizontal page overflow and no JavaScript runtime errors. Measured detail panel is 1200px wide at desktop, gallery images 378×471px. Gallery dots scroll to distinct positions; End focuses the final available dot with a 3px visible ring. Keyboard focus reveals card actions and each link points to its room. All four gallery images were inspected loaded in the viewport; full-page Chrome capture can omit composited lazy images even when decoded, so the direct gallery viewport was independently verified. Native policy disclosures expand with Space and Enter and retain keyboard-focusable Summary elements and clickable expansion. No accessibility certification is claimed.
- Recovery/verification: pre-build content backup `/private/tmp/stayora-rooms-before.json`; final data `/private/tmp/stayora-rooms-verify.json`; Gutenberg save/reload `/private/tmp/stayora-rooms-editor.json`; query behavior `/private/tmp/stayora-rooms-query-check.json`; responsive/keyboard metrics `/private/tmp/stayora-rooms-browser.json`; screenshots `/private/tmp/stayora-rooms-archive-{1440,820,320}.png`, `/private/tmp/stayora-rooms-single-{1440,820,320}.png`, and `/private/tmp/stayora-room-gallery-check.png`. Temporary migration/auth helpers are removed after verification.

### Rooms corrected to archive-only design — 19 November 2026

- The Rooms design now applies only through `templates/archive-rooms.html` at `http://localhost:8891/rooms/`, using the existing native Query Loop and ACF bindings. This supersedes the dedicated single-room template described above.
- Removed `templates/single-rooms.html` and its unused hero/location patterns. Removed the automatic single-room content template assignment from `inc/rooms.php`, so new Room posts are not prefilled with the detail layout. Existing Room posts, content, ACF fields, field values, slugs and links are preserved. Individual room URLs use the theme’s normal template fallback.
- Validation: PHP parsing, JS syntax and diff whitespace; archive rendering checked for one H1 and six room cards; checked WordPress for any saved single-room template override. No Page was created. Temporary verification helper removed after checking.

### Rooms archive cards share homepage styling

- Replaced the separate archive card class/layout treatments with the existing homepage card, copy, detail and feature classes in `patterns/rooms-list.php`. Native Query Loop, post data and ACF bindings remain connected. Removed the conflicting archive card CSS and reused the homepage photo crop, masked overlay, fixed composition and 0.7s reveal transition.
- `inc/assets.php` now loads the existing card interaction script on the Rooms archive as well as Home. Its keyboard handler ignores events from nested links/buttons so their native activation works. Archive keyboard focus reveals the same details; touch uses the existing tap toggle.
- JS syntax and whitespace checks passed; runtime verification checks the shared card classes, script, data and computed transition.

### Room card button label visibility

- Restricted the archive card’s inherited white link color to its heading link. The View Details button now retains the shared homepage navy text on white background. No content or URL changes. CSS whitespace check passed.

### Room nightly rate text field

- Removed `room_currency` from ACF, its database field definition, saved room metadata and REST/binding code. Changed existing `room_price` / `field_stayora_room_price` to text, retaining its name/key and Starting nightly rate label. Instructions now request the full display value, e.g. `$222`.
- Migrated all six saved rates to `$222` and updated frontend/editor bindings to display text without numeric conversion or an additional symbol. PHP parse, JS syntax and whitespace checks passed. Backup: `/private/tmp/stayora-rooms-price-before.json`. Temporary migration helper removed.

### Per-room FAQ repeater and native accordion

- Added ACF `room_faqs` repeater with required `question` and `answer` subfields, synced into existing Room details group 201. Other field names/values unchanged; no sample FAQs inserted into published rooms.
- Extended registered Room data block with FAQs view and Inspector option. It reads the current Room’s rows, escapes their text, and renders actual `core/accordion`, `core/accordion-item`, Heading and Panel blocks through WordPress. Native accordion handles interactions; no custom accordion JS. Empty/incomplete rows are omitted and rooms with no FAQs render no section.
- Archive includes a second inherited core Query Loop below the cards, showing FAQs for rooms on the current archive page. FAQ headings identify each room; layout and focus styles reuse theme presets. Repeater remains the editing source. Existing gallery/amenities views retained.
- PHP parse, JS syntax and whitespace checks passed. Temporary draft with one repeater row verified native accordion Interactivity API markup and correct question/answer mapping; fixture and sync helper removed.

### Single-room content migrated to ACF — 23 November 2026

- Current request supersedes the earlier archive-only template decision: added `templates/single-rooms.html` for the room detail URLs, leaving `archive-rooms.html` as the listing. Previously individual Room URLs fell back to the blog template. The dedicated template uses the current room’s featured image, bound Room name/summary, bound information pattern, ACF amenities/FAQ repeaters and ACF gallery.
- Backed up all six Room posts, complete metadata, both duplicate Room field groups and saved templates before migration: `/private/tmp/room-acf-before-2311.json`. The runtime contained duplicate group keys (229 and 238) and no Room Local JSON file. Consolidated into group **229** / `group_stayora_rooms`, preserved all existing field names and restored Local JSON in `acf-json/group_stayora_rooms.json`.
- Added `room_name`, `room_summary`, `room_about_title`, `room_description`, `room_rate_label`, `room_rate_unit`, `room_cta_text`, `room_cta_url`, `room_amenities_title`, `room_guide_title`. Extracted and saved each Room’s own actual block values rather than filling from a common default. Existing policy Details questions/answers were merged into each Room’s `room_faqs` repeater without duplicating matching questions. Existing structured facts, rate text, featured images, amenities, gallery, IDs, statuses and slugs remain intact.
- All six published Rooms **211, 213, 215, 217, 219, 221** verified against the backup: every migrated text value matches and all four policy rows are populated. Only after verification, cleared their hardcoded `post_content`. Bound markup in `patterns/room-content.php` holds empty text slots instead of fallback room copy. Normal room description/name/labels and CTA text/URL use **Block Bindings** on core Heading, Paragraph and Button blocks via the existing `stayora/room` source. Editor resolver and REST meta registration include all new scalar fields; multiline values stay multiline. CTA URL is text to support the existing `/contact/` relative path.
- Archive cards also bind Room name and card description to the same ACF fields. ACF repeaters remain rendered by the registered Room data block: FAQs generate actual core Accordion blocks; amenities and gallery retain their established rendering. Added optional `showHeading` to omit the extra FAQ heading within the single’s already-headed guest guide. FAQ group headings read ACF room names. Single fact-row styles preserve compact icons/text.
- Validation: PHP parsing, JS syntax, JSON and whitespace passed; all template blocks registered; resolved single template is `stayora-theme//single-rooms`. Compared every migrated room value with backup (all pass). Temporarily edited descriptions for 211 and 213 to different strings, fetched both actual single URLs, verified each displays its own edited value and excludes the other, then restored both original descriptions. Results: `/private/tmp/room-acf-verify-2311.json`, `/private/tmp/room-acf-edit-check-2311.json`. Browser confirms populated ACF fields and the live room page’s bound headings, description, rate, CTA, facts, amenities, native policy accordion and gallery. Existing editor image-data retrieval warning/blank Gutenberg canvas remains; direct visual template-canvas editing was not verified. No unrelated shared-header/footer changes. Migration helper and workspace backup copy removed after checks.

### Room field simplification, Location and slider — 23 November 2026

- Added ACF `room_location` (location name/address), `room_latitude`, `room_longitude`. Initialized all six rooms from the existing Contact Location Map settings (Stayora, 32.8955 / 13.1995), rather than inventing a separate address. Each Room may now override these fields. Single template includes a static Location heading, a bound Location paragraph and a Room data Location map; reuses existing Leaflet/OpenStreetMap assets, CSS pin, popup and Google Maps action. Shared map initialization selector now includes Room maps without changing Contact behavior.
- Removed duplicate `room_name` / `room_summary`, copying their current values back into native post titles/excerpts before deleting metadata. Single and archive templates now use core Post Title/Post Excerpt blocks. Removed `room_about_title`, `room_rate_label`, `room_rate_unit`, `room_cta_text`, `room_cta_url`, `room_amenities_title`, `room_guide_title` from ACF definitions, saved values and bindings. Shared About The Suite / Starting at / per-night labels, Suite Amenities and Guest guide heading are static core block text; Learn More links directly to `/contact/` in the template pattern.
- Gallery now shows one full-width photo per slide with explicit Previous/Next controls, one dot per photo, swipe/native scroll, ArrowLeft/Right/Home/End support, reduced-motion behavior and visible focus. Native scroll remains available without JS; a single-photo gallery omits controls. Slide labels and current-photo accessibility state reflect the selected photo. Images use contain sizing to avoid cropping.
- Source files changed: `acf-json/group_stayora_rooms.json`, `inc/rooms.php`, `assets/js/room-bindings.js`, `templates/single-rooms.html`, patterns `room-content.php` / `rooms-list.php`, `blocks/room-data/{block.json,index.js,render.php,view.js}`, `assets/css/theme.css`, `assets/js/contact-map.js`. Canonical Room group remains 229; duplicate import definition consolidated with definition backup.
- Checks: PHP parse, JS syntax, JSON and diff whitespace; six-record comparison verifies unchanged rate/facts/description/gallery/amenities/FAQ values, preserved title/excerpt values and absence of removed metadata. Browser verified single-photo viewport (1200px), Next selecting photo 2, keyboard Right selecting photo 3, no horizontal page overflow, live Leaflet pin and Google Maps popup. Static CTA and Location text render correctly. Existing Room IDs **211, 213, 215, 217, 219, 221**, publication states and slugs unchanged. Backup `/private/tmp/room-updates-before-2311.json`; comparison `/private/tmp/room-updates-verify-2311.json`; ACF definition backup `/private/tmp/room-group-backup-2311.json`. Temporary migration files removed.

### Removed Room Location name/address field

- Removed `room_location` / `field_stayora_room_location`, its ACF definition, all six rooms’ saved values and field-reference metadata, REST registration, editor/frontend binding and bound paragraph. Latitude/longitude and the map remain; the map’s label now uses the site name rather than deleted per-room metadata. PHP/JS syntax and whitespace checked; migration confirms zero remaining Location values. Temporary helper removed.

### Guest icon binding

- Added ACF image field `room_guests_icon` (Guest icon), initialized all six Rooms to the current SVG Media Library attachment 294. Bound the core Image URL under Room guests in the information pattern and archive cards to `stayora/room`. Server resolves the attachment URL; editor resolves per-room REST metadata/media. Removed static image URLs from both bound blocks. Existing guest-count field unchanged. PHP parse, JS syntax, whitespace and rendered media URL checks passed; temporary helper removed.

### Guest icon binding reverted

- Undid the Guest icon change at the user’s request. Restored static guest SVGs in the room information and archive patterns; removed the added ACF field, six rooms’ icon metadata and editor/frontend binding code. Existing guest-count data untouched. PHP/JS syntax and whitespace checks passed; helper removed.

### All Room detail icons bound to ACF

- Added dedicated image fields `room_area_icon`, `room_bed_icon`, `room_guests_icon`, separate from the existing Suite amenities repeater. Initialized every room with its existing corresponding SVG, reusing matching attachments. All three core Image blocks in room information and archive cards now bind their URL through `stayora/room`; no static detail-icon URL remains in these patterns.
- Editor binding resolves attachment URLs from the current room’s REST meta/media; PHP uses that room’s attachment ID. Existing number/text fields and Suite amenities icon mappings unchanged. PHP parsing, JS syntax and whitespace checks passed; rendered all three media URLs verified. Sync helper removed.

### One main-content source for Room descriptions

- Migrated all six rooms’ ACF `room_description` text into native Paragraph blocks in `post_content`; existing main content was preserved where present. Removed the custom field definition, stored values/reference metadata, REST registration and binding code.
- Single information pattern now uses core Post Content, preserving full block content rather than flattening it to text. Archive cards use core Post Excerpt limited to 20 words, automatically derived from the same main content; hero preview uses the same source. Cleared old manual excerpts and removed excerpt support from the ACF Rooms CPT so a second description source is not presented in the editor.
- Main content remains directly editable beneath the title. Shared labels, facts, icons, amenities, gallery, map and FAQs are unchanged. Added description wrapper typography for the new native content container.
- PHP/JS/JSON/whitespace checks passed; all six descriptions migrated (411 bytes of block markup each), manual excerpts cleared, custom-field metadata absent. Rendered archive/single checks verify truncated preview versus full ending. Backup: `/private/tmp/room-description-before-2311.json`; migration helper removed.


## About leaf prototype — 25 November 2026

- About page **22**, published at `http://localhost:8891/about/`; page blocks and copy retained.
- Reference: About frame `1:1115`, blush instance `1:1134`, component set `1:63` in file `0XAdOv7whw76uURh2JNCja`. The supplied prototype starts on Home; its About navigation leads to this frame.
- Read the prototype reactions directly: Default (`1:64`) → Variant2 (`1:67`) → Variant3 (`1:70`) → Default. Each state waits 1ms and transitions for 1500ms with `EASE_IN_AND_OUT_BACK`, for a 4503ms cycle. Different leaf layer names blend opacity; they do not interpolate between arbitrary falling-particle positions. The left1 layer persists across Variant3 → Default.
- Six decorative background layers preserve the variant crops, dimensions and rotations; source Figma rotations are inverted for CSS with a top-left transform origin. The scene fits the source 1440px artboard with its 1441px-wide blush instance at x=-2, y=760 (18px below the 742px hero). Existing introduction/panorama composition is retained.
- Reused `about-blush-left.png` and `about-blush-right.png`; SHA-256 matches verified against fresh Figma exports. No new runtime dependencies or temporary asset URLs.
- Changed `assets/js/about.js` and `assets/css/theme.css`. Reduced motion restores the existing static leaf decoration; hidden browser tabs pause the loop. Decorative nodes are hidden from assistive technology and cannot intercept clicks.
- Live desktop and 320px checks confirmed the animation cycle, source image URLs, running 4503ms timing, and no horizontal overflow at 320px. About block markup was not rewritten.


### About leaf overlap correction

- User correction supersedes the prototype's duplicated left1 layer in Variant3. Replaced six crossfading variant copies with exactly two persistent decorative elements, one per side. Each image moves/rotates through the source poses on the same 4503ms loop; no stacked opacity copies remain. Default left crop is produced by positioning the full 803px image at x=-401 behind the clipped stage.
- Existing source assets, reduced-motion static fallback, responsive scene scaling and tab-visibility pause remain in use.


### About transition correction

- Restored the reference's opacity dissolve between fixed poses (1500ms with Back easing and 1ms holds), replacing the continuous rotation introduced by the overlap fix. Both sides use the same complementary pose1/pose2/pose3 opacity timing.
- Retained the user's removal of the extra stationary left1 from Variant3. At each settled state there is one leaf per side; during transitions only the outgoing/incoming poses blend. Existing image exports, crop windows and static rotations are unchanged.


### Shared Home/About leaf transition

- Extracted the approved leaf dissolve lifecycle into `assets/js/leaf-motion.js`, enqueued only for the homepage and About. Both welcome/introduction sections share the same 4503ms cycle, original assets, source poses, reduced-motion fallback and tab pause behavior. The shared CSS replaces each section's static pseudo decorations only while animation is enabled.
- `about.js` retains only About content reveals; block markup and page content remain unchanged.


## About introduction logo and photo entrances — 25 November 2026

- Page 22 remains published at `http://localhost:8891/about/`. Only the saved logo URL changed; copy and other page blocks retained. Backup: `/private/tmp/stayora-about-before-logo.html`.
- Exported Figma node `1:1124` at its original 95 × 64 size as `assets/images/figma/about-mark.svg`. Figma's source is raster: the SVG preserves its embedded PNG and exported crop matrix. Existing local PNG matches the embedded export (base64 length 1597556; FNV-1a 4282965845). Removed CSS enlargement/cropping; multiply blending prevents a white background box, with no CSS blur or shadow.
- `assets/js/about.js` observes the introduction section's stable geometry once, reveals its two photos from opposite off-screen directions at 35% scale, then unobserves it. CSS uses a smooth 1.35s ease-out. Existing center-copy and other section reveals retained. Reduced motion bypasses photo animation; enabling reduced motion mid-entrance reveals content and disconnects observers. Content remains visible without JavaScript.
- Updated `patterns/about-intro.php`, `assets/css/theme.css`, `assets/js/about.js`, and exported SVG. PHP/JS syntax and whitespace passed. Browser verified initial opposite transforms, final full-size photos, no replay after re-entry, 95 × 64 logo, matching original logo position (1048px from page top excluding admin bar), loaded images, no console errors, and no 320px horizontal overflow. Gutenberg's previously observed blank preview prevents direct visual editor verification.


## Calmer motion and loading stability — 29 November 2026

- Slowed About photo entrances to 2.6s with soft easing, text reveals/hero copy to 1.8s, and shared Home/About leaf cycle to 9.006s with non-overshooting easing. Element scope, once-only entrances, and reduced-motion fallback retained.
- Shared HTML/body clip horizontal overflow, reserving a stable scrollbar gutter; preloaded the four above-the-fold local font faces in wp_head priority 1. No page-wide transform/zoom workaround or content change.
- Browser inspected existing wrappers: no body/main/site-wrapper transform or zoom; all shared/global/font styles were already in head. Original transient shrink could not be reliably reproduced; font substitution and off-screen overflow were addressed as possible sources rather than a proven root cause.
- Browser checked Home, About, Services and Rooms at mobile width, plus Home/Services/About desktop: normal scale, no horizontal overflow, untransformed wrappers. Confirmed live 2.6s entrances and 9.006s leaves, no console errors. PHP syntax and diff whitespace passed. Changed assets/css/theme.css and inc/assets.php.


## Search repair — 29 November 2026

- Site search now restricts the main search query to rooms, stayora_service, event and post, while post_type=post keeps sidebar searches blog-only. Search results use native core Query, linked image/title/excerpt, pagination, and a bound type label; blog results reuse the current listing/sidebar and hide the featured story. Existing saved Search stories blocks also receive the blog scope.
- Both result layouts include editable no-results copy and a core Button back to Home or Blog. Search heroes show the actual query and wrap at 320px; header search now says Search the site and has a white input background.
- Changed functions.php, inc/search.php, parts/header.html, parts/search-content.html, parts/blog-content.html, templates/search.html, templates/single.html, patterns/blog-stories.php and assets/css/theme.css. No page records or publication states changed; search is a template, with no Page ID. Live URLs: http://localhost:8891/?s=coastal and http://localhost:8891/?s=coastal&post_type=post.
- Browser: coastal returns six rooms, Yachting & Coastal Excursions, and two blog posts; sunset returns blog posts, a service, Beachfront Yoga and Seaside Wedding. Blog coastal returns just the two matching posts. zzznomatch987 returns the correct no-results message/back link in both scopes. Followed service title to the matching service page. At 320px, cards form one column and document has no horizontal overflow; no broken result images or console errors observed. PHP syntax and git diff whitespace pass. WordPress confirms all blocks in changed templates/parts are registered and parse/serialize round trips are unchanged. Direct Gutenberg save/reload and visual editor validation were not performed. Temporary validation endpoint removed.


## Birds.ly search reference — 29 November 2026

- Adapted birds.ly's compact search results composition to Stayora: Home/Search results breadcrumb banner, query heading and total count, two-column rounded text cards with type pills and linked titles. Full card surface follows its title link; keyboard focus outlines the card. Uses Stayora palette/fonts, native core Query/Post Title/Post Excerpt blocks, registered Search result card Group style, and theme.json search cardRadius token. No Birds assets or dependencies copied.
- Header search opens an underlined field beside its icon on desktop; narrow screens keep an accessible dropdown. Native details/form remain functional without JavaScript. Site-wide and post-only query scopes are unchanged. Blog searches keep the existing story/sidebar layout.
- Changed parts/search-content.html, parts/header.html, inc/search.php, assets/css/theme.css and theme.json. Search is a template, with no Page ID or publication-state change. URL: http://localhost:8891/?s=coastal .
- Browser checked coastal (9), sunset (5 including events), twin (2 rooms), the (17, 12 on page one/5 on page two), and zzznomatch987 (0 with No results found/back link). Followed a linked service card to its matching page; sidebar coastal search returns only two matching blog posts. At 320px, result cards form one column with no horizontal overflow. Header keyboard Tab reaches the input with visible focus; Enter submits. No console warnings/errors observed. PHP lint, theme JSON, diff whitespace, server block registration and parse/serialize checks pass. Direct Gutenberg save/reload was not performed. Temporary validation file removed.


## Search functionality clarification — 29 November 2026

- User clarified that Birds.ly is a functionality reference only. Restored Stayora's navy hero, display typography, original image/story cards and three-column desktop layout; removed the reference's breadcrumb banner, rounded text-card treatment and its unused radius token. Kept result totals, native pagination, type labels and full-card title links. Results page includes a native retry form, including for empty searches.
- Header search opens beside its icon on desktop and below it on mobile, focuses the field on opening, retains the submitted query, closes on Escape (returning focus to the icon), outside click and focus leaving the form. Native GET submission works without JavaScript; scopes remain site-wide versus blog-only. Added blog result totals through the existing block binding.
- Changed parts/search-content.html, parts/blog-content.html, inc/search.php, assets/css/theme.css, theme.json; added assets/js/header-search.js. No page IDs, records or publication states changed. Search URL: http://localhost:8891/?s=coastal ; blog URL: http://localhost:8891/?s=coastal&post_type=post .
- Browser rechecked coastal (9 mixed results), sunset (5 including events), the (17, 12 on page one and 5 on page two), blog coastal (2 posts only), and no-match messages/back links in both scopes. Verified query retained in header, automatic focus and Escape, mobile header submission, linked service destination, Stayora desktop/mobile styling and single-column cards without horizontal overflow at 320px. No broken result images or console warnings/errors observed. PHP/JS syntax, theme JSON and whitespace checks pass. Gutenberg visual save/reload remains unverified.


## Header search UI refinement — 29 November 2026

- Replaced the underlined field/heavy rectangular focus treatment with a white rounded search panel, Explore Stayora label, mist input surface, navy arrow submit button, contextual hint and soft focus ring. The panel sits below the header actions so navigation remains clear. Reused theme colors/spacing and added search field/panel radius tokens in theme.json.
- Changed parts/header.html, assets/css/theme.css and theme.json. Shared header change only; no page records, IDs or publication states changed. Preview: http://localhost:8891/ .
- Browser verified desktop and 320px layouts, no horizontal overflow, automatic input focus, working arrow submission (coastal returns 9), retained query, and Escape closing with focus returned to the search icon. JSON and whitespace checks pass. Direct Gutenberg save/reload was not performed.


## Search hero wave background — 29 November 2026

- Added the blog hero's existing nine decorative, aria-hidden wave layers to parts/search-content.html, reusing the same local SVG assets and shared CSS. Both results and no-results states use this template. No page IDs/statuses or content records changed.
- Browser visually confirmed the matching wave background for /?s=coastal (9 results) and /?s=zzznomatch987 (0 results with recovery link). Diff whitespace check passed.


## Search hero wave background — 29 November 2026

- Matched search and no-results heroes to Figma page-title-bg 323:404 using the existing nine decorative wave layers and local single-wave SVG assets. Dedicated stayora-search-hero class avoids the blog's alternate wave color mapping while keeping shared responsive heading/hero spacing.
- Changed parts/search-content.html and assets/css/theme.css. No page records or status changes; search is a template with no Page ID. Browser visually confirmed the wave artwork on /?s=coastal and /?s=zzznomatch987 with working results/no-results states. Whitespace check passes; editor save/reload was not performed.


## Removed Rooms introduction button — 29 November 2026

- Removed Explore more from the Rooms listing pattern and active customized archive-rooms template 408, preserving all other saved template content. Removed unused introduction-button CSS. Rooms remains available at http://localhost:8891/rooms/ ; no Room post or status changes.
- Changed patterns/rooms-list.php and assets/css/theme.css. PHP syntax and whitespace pass; browser reload confirms the introduction contains no button and all six rooms remain. Backup of saved template: /tmp/stayora-rooms-template-408-before-button-removal.html in the WordPress runtime. Temporary authenticated update helper removed.


## Editor-controlled Rooms query — 29 November 2026

- Switched the rooms Query Loop to inherit:false in patterns/rooms-list.php and active Rooms archive wp_template 408. Preserved saved perPage:10, rooms post type, ascending date order, queryId:1564, markup, hero/gallery settings and native pagination. Removed the pre_get_posts callback in inc/rooms.php that forced six posts and ascending order for the main Rooms archive.
- Tested by changing perPage from 10 to 3 through the Site Editor code view, clicking Save, and loading /rooms/: three rooms (King, Twin, Family) plus page-two link. Clicked Next to /rooms/?query-1564-page=2: remaining three rooms (Terrace, Studio, Two-Bedroom), Previous and page-number controls rendered. Restored the original block value 10 through the same editor, saved and reloaded; persisted query verified with inherit:false and /rooms/ displays all six available rooms.
- Visual Site Editor iframe remained blank in the in-app browser, preventing verification via the graphical Items per page/order controls; code-view save/reload succeeded. Existing native Chrome was in use, so further native control was avoided. No invalid-content notice observed on returning to visual mode, but full visual block validation remains unverified. PHP syntax/whitespace pass.
- No Room post changes or publication status changes. Source files: inc/rooms.php and patterns/rooms-list.php. Updated template ID 408, published at http://localhost:8891/rooms/ (archive, no Page ID). Backup: /tmp/stayora-rooms-query-before-custom.html in WordPress runtime. Authenticated temporary migration helper removed.


## Rooms pagination design — 29 November 2026

- Matched Figma 1:1603 with square 39×34px controls, 10px gaps, thin gray borders, navy current page/white number, and the supplied local 16px chevron SVGs. Inactive numerals use existing sea blue for readability. Native WordPress page numbers/current state remain actual text, with accessible Previous/Next names while visible labels are hidden through core showLabel:false/paginationArrow settings.
- Updated pattern and active archive-rooms template 408 pagination attributes only; user's current custom query remains 3 rooms per page, ascending date. Browser clicked Next from /rooms/ to /rooms/?query-1564-page=2, confirmed remaining three rooms and current page 2. Measured all controls 39×34px and visually checked design/focus outline. PHP syntax and whitespace pass.
- Changed assets/css/theme.css, theme.json, patterns/rooms-list.php; added assets/images/figma/pagination-previous.svg and pagination-next.svg. Temporary authenticated update helper removed. Runtime backup /tmp/stayora-pagination-before.html. No Room records/status changes.


## Editor-controlled Blog count — 29 November 2026

- Main listing Query 62 remains a custom post query with editable perPage/order, now clearly named Blog posts Query Loop. Removed render_block_context's forced inherit:true for archives/searches. Query filter copies only category/tag/author/date/search constraints from the main request, retaining block count/order and native custom-query pagination. Featured spotlight remains separately limited to one and excluded from the unfiltered listing.
- Changed inc/blog.php and parts/blog-content.html. Active blog-content template part is theme-sourced, with no saved override to migrate. No Page ID/status/content changes (blog page remains published at http://localhost:8891/blog/).
- Temporarily set the listing block's perPage to 2 and browser verified blog first/second pages, blog-only search (the) with two results per page, and October date filter with two results plus three-page navigation. Restored default 6 after testing. PHP syntax and whitespace pass. Visual editor control testing was not repeated; previous blank-canvas limitation remains. Temporary authenticated inspector removed.


## Kadence row layout-picker repair — 29 November 2026

- Root cause confirmed against the installed Kadence code: editor shows Select Your Layout when colLayout is empty, while PHP silently defaults it to equal. Both blog rows had saved 2-column children/custom widths but no colLayout. Added explicit equal to parts/blog-content.html; preserved every column, custom width, gap, padding and breakpoint setting. Added the same explicit fallback in inc/pattern-helpers.php and the legacy dynamic service-row generator in inc/services.php to prevent future malformed rows. Existing single-post row already had right-golden and was left unchanged. No CSS or front-end design change.
- Opened the actual blog-content editor in native Chrome, reloaded the corrected theme part: both Row Layouts showed saved Section children and content, with no SELECT YOUR LAYOUT. Saved through the UI, producing published template part 417, and confirmed saved rows contain colLayout:equal with 2 columns/2 children each. Original theme-sourced part had no saved override.
- Audited 32 saved page/post/room/service/event/template/part records, then all 17 resolved templates and 6 template parts. Only rows are blog-content (2) and single (1); all explicitly configured and child counts match. Opened all five page editors (22 About, 23 Services, 51 Home, 112 Blog, 158 Contact), all 17 template editors and all six shared-part editors. In-app canvas cannot render the blob iframe; used its code editor to inspect the actual saved markup for those checks. Native Chrome visually verified the repaired blog part. Thus full graphical verification of every unrelated editor is not claimed. Temporary Bad Gateway responses on some editor navigations were retried successfully.
- Front-end before/after comparison at the same viewport: both blog rows have identical inner HTML, widths, heights and grid columns (featured 599.195/572.797px; listing 374.797/797.195px). Bounding rectangles differ by a uniform 32px scroll offset only. Blog page 112 remains published at http://localhost:8891/blog/ ; no page/post content or publication states changed. Shared part 417 is the only saved WordPress content change.
- PHP lint for both modified generators, JSON checks on every literal row attribute and whitespace pass. Temporary authenticated audit endpoint removed. Changed source files: parts/blog-content.html, inc/pattern-helpers.php, inc/services.php.


## Blog Next/Previous pagination fix — 29 November 2026

- Blog pagination's inline-grid split the visible label and chevron into separate rows, making Next taller than the page numbers. Set core showLabel:false in the source blog part and saved blog-content 417; retained accessible Next/Previous names and native links. Normalized saved Rooms pagination 408 to the same core setting.
- Blog controls now have fixed 39×34px border-box sizing, zero padding, centered supplied local chevrons, consistent number-wrapper gaps and square corners. Source files changed: parts/blog-content.html and assets/css/theme.css. Item counts, order and content untouched.
- Browser measured both next and number at 39×34px, clicked Next to /blog/?query-62-page=2 (remaining story), then Previous to page 1; visually confirmed compact arrow-only appearance. Whitespace passed. Temporary authenticated helper removed; saved-part backups at /tmp/stayora-pagination-labels-417.html and /tmp/stayora-pagination-labels-408.html in WordPress runtime.

### Single-post lead image — 2026-11-29
- Added `stayora/post-lead-media` to the single-post template before the date, category, and title. It reuses the gallery saved in each post, with a featured-image fallback, and omits the duplicate gallery from the rendered body only.
- Gallery images remain editable in the post; the existing slider and full-size viewer remain intact.
- Changed: `templates/single.html`, `inc/single-gallery.php`, `blocks/post-lead-media/{block.json,index.js,index.asset.php,render.php}`, `assets/css/theme.css`.
- Validation: PHP syntax and JavaScript syntax passed. Browser confirmed posts 36 (Restful) and 26 (Perfect Coastal Weekend) show one loaded gallery before the metadata/title. Restful full-size viewer opened and closed. At 320px the Weekend story had no horizontal overflow. Published posts and their content were not modified.
