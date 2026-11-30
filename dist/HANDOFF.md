# Coach Masters Academy — front-end handoff

This folder is the complete redesigned front end of **www.coachmastersacademy.com**:
one folder per URL (for example `about-us/index.html`), plus `assets/`. Every page's
copy is exactly what is on the live site today; only the layout, styling and motion
are new. It is plain HTML, CSS and JavaScript with no framework, so it drops into
the existing back end.

## What the live site runs on

* The main site is a **Laravel** application (AdminLTE admin at `/admin`, Blade
  templates, theme assets under `/public/twenty25/`). It is not WordPress.
* The blog at `/blog/` **is WordPress**.

So the job is: convert these pages into Blade views for the main site, and into a
theme for the WordPress blog. Both use the same `assets/` folder.

## Step by step (Laravel main site)

1. **Assets.** Copy `assets/` to `public/twenty26/` (any folder name is fine) and
   change the `/assets/...` paths in the templates to match. Everything the pages
   need is in there: `css/main.css`, `js/main.js`, `js/globe-data.js`, `img/`
   (logo and the ICF/CMA badges), `video/` (home staircase film, About globe film,
   poster frames).
2. **Layout.** Every page shares the same head, top bar, header, footer and
   script tags. Take those from any `index.html` once and make them the Blade
   layout. The header nav and footer links are the live site's own.
3. **Page templates.** Open each `index.html`, take the `<main>` block, and make it
   a Blade view. The pages fall into three kinds:
   * **Hand-designed pages** (build them as their own views): home `/`, `about-us`,
     `pages/our-story`, `our-faculty`, `icf-master-certified-coach-mcc` (founder),
     `icf-coaching-training-program` (certification), `events/calendar`, `webinar`,
     `registration`, `events/news`, `events/gallery`, `workshops`, `blog/coaching`.
   * **Landing pages** (`pages/our-services`,
     `mentor-coaching`, and about 20 more): the CMS content is laid out as sections
     (logo lanes, stat cards, icon cards, chips). One view with these section
     patterns covers them all.
   * **Everything else** (articles, webinar and event detail, news detail, blog
     posts): one generic view — page title, breadcrumb, sub-navigation, then the
     content column.
4. **CMS regions.** Wherever the admin should keep editing content, the HTML is
   marked with `<!-- CMS: ... -->` comments. Replace the static text there with
   the Blade variables you already have. Do not change the wording; the client
   asked for the copy to stay as it is.
5. **Dynamic lists.** Faculty cards, calendar rows, news, gallery, webinars and
   blog cards are rendered from the same data the current site uses. Loop your
   existing collections into the card markup you see in those pages.
6. **Forms.** Field names, values and options are unchanged from the live site,
   so they post to the same controllers. Put back `action` and the `_token` field.
   Two things to note: long country lists were shortened to a placeholder (`<!-- CMS:
   full option list supplied by backend -->`), and the certification interest form
   is shown as a 4-step wizard by `main.js` (`form.js-steps`, `data-steps="2,2,5,3"`);
   it still submits as one form.
7. **Pagination.** Static preview uses `/page-2/` folders; keep your `?page=2`
   query strings and point the links at them.

## WordPress blog

Build a small theme from the same layout: `header.php` and `footer.php` from the
shared chrome, `index.php`/`archive.php` from `blog/coaching/index.html` (the card
grid), `single.php` from any post under `blog/…/index.html`. Enqueue `main.css`,
GSAP 3 (cdnjs), ScrollTrigger and `main.js`.

## Behaviour that lives in `assets/js/main.js`

| Where | What happens |
|---|---|
| Home hero | Staircase film. Page holds on the first frame with the headline; the first scroll plays the climb at 2× speed, then the welcome block rises in centred over the classroom and the page releases. Replays on every load. Phones play on arrival without the hold. |
| About Us hero | Globe film, driven by the scroll bar. The hero pins for about one and a half screens: the scroll position sets the film frame (so the earth spins as you scroll), the subheading fades out, then four centred counters count up. Scrolling back up runs it in reverse. Below 960px the film simply loops and the counters show. |
| Our Story, Certification | Curved orange journey line drawn by scroll, milestone cards slide in. |
| Our Faculty | Featured large card driven by the small cards and arrows; tabs per group. |
| Certification badges, Our Services badges | Badges fly into line from above and below as the row scrolls in (`[data-strip]`). |
| Client logos | Two endless lanes drifting in opposite directions (`.logo-lanes`). |
| Every page | Preloader: deep green screen with the white CMA logo and a thin orange line, then orange steps climb in left to right, fill the screen and lift away to open the page (about 3.5s). It runs on the first page of a visit only (sessionStorage key `cmaPre`), and never with `?nomotion` or reduced motion. Page entrances and scroll input wait until it opens. Markup is the `PRELOADER` block right after `<body>`; remove that block to switch it off. |
| Our Services, Team Coaching | Stat groups render as orange rings (`.ring-stat`): the ring fills in step with the number as it counts. Two rings per row on phones. The heading and intro above a stat group are centred (`.lp-block--center`). The card row after the stats is a centred open/close list (`.acc-cards--center`). |
| About Us | What We Stand For cards land one after another (`[data-seq]` on the grid: each child waits ~0.4s after the previous). Phones: the globe film sits behind the hero, centred in the upper middle, with the headline and counters below. |
| Forms (workshop interest, registration, webinars, calendar, certification) | Flat label + field runs are grouped at build time into `.field` wrappers; radio/checkbox options sit under their question in `.field--choices`. Field names, values and wording are unchanged. |
| Home brochure form | Orange staircase shape climbs into the form's lower-left corner (`.form-stage::before`, pure CSS clip-path), with a thin orange ring at the top-left. |
| Video popups | Any link with `data-video` opens in a popup: YouTube links play in an embedded player, video files in a native player. Closes on the X, a click outside, or Escape, and returns focus to the link. The certification pages' poster video (`CoachMastersAcademyVideo.mp4`) is back after the paragraph ending 'shape lives and systems.'; About's Watch Video uses the same popup. |
| Removed sections | The shared closing registration band (Registration / Schedule a Call) and the certification pages' 'You can call our Global Office…' call block are no longer rendered, at the client's request. |
| Certification stepper form | White card with an orange flowing ribbon passing behind it, plus a dotted ring at the top-right. Hidden on phones. |
| Founder page | Orange ribbon pours down the left margin beside the long biography as it scrolls past (`.flow-side`). Sized from the text column so it never reaches the words; hidden below 1280px. |
| Mentor Coaching (`/pages/mentor-coaching`) | Open layout, no boxes: intro beside Dr Ben's portrait, green band about Ben, how-it-works with numbered steps, sample reports as three thumbnails that open in an image viewer (`[data-lightbox]`, arrows + Escape), two packages side by side with large prices, two rows of scrolling testimonials, and the ICF credential text beside a video that opens in the popup. Package headings keep their brackets and @ in the page text; those characters are hidden visually (`.price__br`). |
| Our Unique Approach | Layered, no boxes: intro split, green band with two large open quotes over an orange curve, two staggered sections joined by a dashed orange line, closing quote beside the ICF logo with arrow-bullet statements. |
| Open/close cards (everywhere) | Orange edge bar that grows on hover and fills on open, warm gradient when closed, orange corner curve and glow when open, orange focus ring instead of the browser's blue outline. |
| Site rule | No colour blends anywhere (client). Photo overlays are single flat tints, orange shapes are flat #eb6422, icons are plain SVG. Keep it that way in the CMS. |
| Coaching Education offices | A dotted globe (canvas, `assets/js/globe-data.js`) with an orange pin per office. Region chips and office chips choose an office; the globe turns to it and draws an arc from the Singapore Global Office. Drag to spin, tap a pin, or use the arrows. One office card shows at a time; every card is in the DOM (hidden) with the original rows. Pin positions come from `OFFICE_COORDS` in `src/pages_custom.py`. |
| Program Detail (5 pages) | Foundational / Competency / Mastery / Collective Advantage and Comparison Table share a photo hero and a five-tab row under it (`PROGRAM_TABS` in `src/pages_custom.py`). The run of tab links that opened each article on the live site is what became the row. Flattened credential pictures are swapped for the transparent seals (`BADGE_SWAP`). |
| FAQ | Open divided list (no cards): the intro on the left, each question a `details` row with a plus/minus on the right. |
| Our Unique Approach | The second step waits for its own scroll position (`[data-late]`), and the dashed link draws in as you scroll between the two. |
| Why CMA | Five open chapters (no cards): numbered head on the left, copy on the right, the methodology picture as a feature row, the last chapter on green. The five training labs sit as orange circles on a curve that draws itself as you scroll (same `.journey` engine as Our Story); the flattened labs picture is not shown. |
| Foundational / Competency / Mastery Advantage | Intro text beside the program video (poster + popup, `PROGRAM_VIDEOS`), benefit lines as three columns, a surface band with the Program Snapshot facts and small transparent seals (`PROGRAM_SEALS`) next to Program Structure drawn as session bars (bar width = sessions / most sessions), then the modules as an open numbered list. |
| Collective Advantage | The two large seal pictures are a small transparent pair beside their closing line; the ATC graphic is shown whole (not cropped). |
| Comparison Table | One colour lane per program: orange Core, mid green Advanced, deep green Mastery, with rounded headers and a tinted column under each. |
| Schedule (`/events/calendar`) | One page, two views behind a sliding toggle: Training Schedule and Complimentary Enrichment Learning. The toggle links keep the live `?type=` URLs, so deep links still open the right view. The filters in each table header now filter the rows in place (no reload). **Backend note:** on the live site the table rows, the country list and the timezone list come from the server (`/get-timezones` is a Laravel route called when a country is picked, and each filter submits the form as a GET). When converting: loop the rows from the database into the same table markup, keep the same field names, keep the `/get-timezones` route for the timezone dropdown; the in-page filter script works on whatever rows are rendered, so it can stay. Enrichment rows in this build were copied from the live `?type=Enrichment%20Learning` view into `src/content/calendar_enrichment.json`. |
| Executive Coaching | The three round photos sit as photo cards with their heading and text; photos that close a section now sit beside that section's text instead of the next one. |
| Our Social Foundation (`/pages/our-social-foundation`) and its two events (`…/i-am-not-afraid`, `…/dare-to-dream`) | New pages from the client's documents (Nov 2026), wording verbatim. **Delivered in both formats: Blade views and routes in `laravel/README.md`, WordPress page templates in `wordpress/README.md`.** Main page: photo hero, three chapters each with a photograph, a quotation between chapters, the three changes named in the document on the same numbered cards as What We Stand For (`.stand__card`), two cards linking to the event pages, and the closing quotation on a green band. Event pages: photo hero with place and date, four facts, the story as a reading column (the document's bold is kept), the camp video in the popup (I Am NOT Afraid) or the six participant testimonies from the LinkedIn post as review cards in two drifting columns, word for word (Dare to Dream; data in `SF_EVENTS` in `src/pages_custom.py`), and the document's last line on green. The four photographs were generated to match the site, with a global cast and no identifiable city (client request); the event pages' hero photos and the video cover are generated illustrations of such a camp, to be replaced with real photos when the client supplies them. The 'Our Social Foundation' item in the About sub-navigation had no destination on the live site (`href="#"`) and now links here — see `HREFS` in `subnav()` in `src/build.py`. |
| Coaching Workshop (`/coaching-skill-training-course-and-workshop`) and Talk That Helps (`/pages/talk-that-helps`) | New content from the client's documents (Dec 2026), wording verbatim; see `HANDOVER-DEC-2026.md`. Coaching Workshop is now **Leading with Impact**: an index of the five programmes, then each programme as photo + text with its outcomes list, its four capabilities on the numbered green cards (`.stand__card`) and its closing line (`leading_with_impact()` in `src/pages_custom.py`). Talk That Helps (`talk_that_helps()`): photo hero with the format line, six sections, the four capabilities on the numbered green cards, and a programme-guide form with the home brochure form's field names plus a hidden `down_program`. Both are in `laravel/resources/views/workshops/` and `wordpress/theme-files/page-templates/`. Talk That Helps is added to the Coaching Workshop sub-menu. |
| Logo | `assets/img/logo.png` is now 1000x280 (was 250x70, which blurred on high-density screens and in the preloader). It was enlarged from the live-site file, the only source available, and keeps its exact shapes; the 1500px master and the original are in `src/raw-photos/`. If the client has the vector artwork, drop an SVG in its place. |
| Team photos | Azadeh Entezami's new portrait replaces her old one on Our Faculty, the core-training team list and her webinar pages (`PHOTO_SWAPS` in `src/build.py`). Tall portraits in a wide photo row are anchored near the top so the crop keeps the face (`initPortraits()` in `main.js`, `.is-portrait`). |
| Journey line (Our Story, Why CMA labs) | A thick smooth orange curve drawn by scroll through each card or lab circle, with a moving dot at its head. On phones it is a straight vertical line. |
| Everywhere | Section entrances on `[data-reveal]`: headings and short copy arrive word by word with a soft blur, cards land as a shell first and then fill in, images scale in, buttons come last; items entering together are sequenced in DOM order. Hero headlines use `[data-split]`. Counters (`[data-count]`), marquees (`.marquee`). Add `?nomotion` to any URL to see the page without animation. |

Add `?nomotion` to any URL to see a page with all motion switched off. Users with
"reduce motion" turned on get that automatically.

## Keeping it up to date

Once the templates exist, most later changes from the designer are **asset swaps**:
replace `assets/css/main.css`, `assets/js/main.js` or files in `assets/img` and
`assets/video`. Layout changes to a specific page come as a fresh `index.html` for
that page plus a note of what moved. The designer keeps the source in git, so a
list of exactly what changed between two deliveries is always available.
