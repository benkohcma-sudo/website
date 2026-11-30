# Update for the developer — 1 December 2026

Three changes from the client. Each one is finished on the front end and is in this repo.
Preview links are on the live preview: https://website-one-dun-67.vercel.app

| # | Page | What changed | Preview |
|---|---|---|---|
| 1 | Executive Coaching (`/executive-leadership-coaching-service-for-managers-and-leaders`) | The six photos are replaced with an international cast and no Singapore skyline (client: CMA is a global academy). Layout and text unchanged. | [open](https://website-one-dun-67.vercel.app/executive-leadership-coaching-service-for-managers-and-leaders) |
| 2 | Coaching Workshop (`/coaching-skill-training-course-and-workshop`) | **New content** from the client's document "Leading with Impact": the five programmes (Mastering Coach-Like Leadership, The Listening Advantage™, The Acknowledgement Advantage™, The 90-Second Advantage™, Teamshift™). The old text on this page is replaced. | [open](https://website-one-dun-67.vercel.app/coaching-skill-training-course-and-workshop) |
| 3 | **New page:** Talk That Helps (`/pages/talk-that-helps`) | The new workshop, from the client's document "Talk That Helps Webpage". Linked from the Coaching Workshop sub-menu. | [open](https://website-one-dun-67.vercel.app/pages/talk-that-helps) |

## 1. Executive Coaching — replace six images

Copy these six files over the ones on the server (on the live site they are in `public/twenty26/img/`):

```
assets/img/exec-engagements.jpg
assets/img/exec-evidence.jpg
assets/img/exec-measurable.jpg
assets/img/exec-realworld.jpg
assets/img/exec-roi.jpg
assets/img/exec-transformational.jpg
```

Same file names and sizes, so nothing else changes. Clear the browser/CDN cache if the old photos still show.

## 2 and 3. Coaching Workshop and Talk That Helps

**Copy these first** (to `public/twenty26/` or wherever `assets/` lives on the server):

```
assets/css/main.css                     (changed: styles for both pages)
assets/img/hero/talk-that-helps.jpg     (new)
assets/img/lwi-coach-like.jpg           (new)
assets/img/lwi-listening.jpg            (new)
assets/img/lwi-acknowledgement.jpg      (new)
assets/img/lwi-90-second.jpg            (new)
assets/img/lwi-teamshift.jpg            (new)
assets/img/tth-workplace.jpg            (new)
assets/img/tth-circle.jpg               (new)
assets/img/tth-online.jpg               (new)
```

**Laravel** (the live site):

* Views: `laravel/resources/views/workshops/leading-with-impact.blade.php` and
  `laravel/resources/views/workshops/talk-that-helps.blade.php`. Copy them into
  `resources/views/workshops/`. They `@extends('layouts.app')`; change that and the section names
  to your layout, as with the Social Foundation views.
* Routes: `laravel/routes/workshops.php`. Coaching Workshop already has a route: point it at the new
  view, or keep your route and replace its view's content.
* If your asset prefix is `twenty26/` and not `assets/`, change `asset('assets/...')` in the two views.

**WordPress:** `wordpress/theme-files/page-templates/template-leading-with-impact.php` and
`template-talk-that-helps.php`, plus the updated `functions-social-foundation.php` (it now loads the
CSS and JS on these two templates as well). Steps are the same as in `wordpress/README.md`.

### Sub-menu

The Coaching Workshop sub-menu (Coaching Workshop · Business Development) gains a third item,
**Talk That Helps** → `/pages/talk-that-helps`, on all three pages.

### The Talk That Helps form

"Request the Programme Guide" (in the first section) scrolls to the form at the end of the page.
The form uses the **same field names as the home page brochure form** (`down_username`,
`down_email`, `down_number`, `down_country`), plus a hidden `down_program` = `Talk That Helps`, so it
can post to the same controller. Put back the form `action`, `@csrf` and the country list, as on the
home page.

### Wording

All text is exactly the client's documents. Two things in the client's "Leading with Impact"
document that we kept as written, for the client to confirm:

* Programme 3 is titled **The Acknowledgement Advantage™**, but its text says **The Acknowledgement
  Effect™** twice.
* Programme 4's tagline is "Heart Intelligence Coherence: Lead Clearly When Pressure Rises." and its
  closing line names "Heart Intelligence Coherence" rather than "The 90-Second Advantage™".

One leftover from copy-pasting was removed: the words "Pasted text" at the end of one paragraph
in programme 3.

### Photos

All new photos are generated to match the site, with an international cast and no identifiable
city. None shows real CMA participants.
