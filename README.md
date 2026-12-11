# Akif Fauzi · Portfolio

**Live: https://kivfauzi.freedev.app**

My portfolio as a senior mobile apps developer: three case studies (TheNoor, SepangKita,
Go Coffee) with real screens from the apps, the rest of my projects, experience and contact.

It is a small, fast site on purpose: plain PHP 8 for templating, hand-written CSS, a little
vanilla JavaScript, no framework, no build step and no database.

---

## Stack

| Layer | What I used | Why |
|---|---|---|
| Server rendering | **PHP 8.4** (works on 8.0+) | Runs on free shared hosting; templates without a build step |
| Content | One PHP array in `content/site.php` | Every word on the page in one file; no database to host or back up |
| Markup | Semantic HTML5 (`header`, `main`, `section`, `article`, `dialog`, `details`) | Readable by screen readers and search engines without JavaScript |
| Styling | Hand-written CSS: custom properties, `clamp()`, `color-mix()`, grid, scroll-snap | Two themes from one set of variables; fluid type |
| Motion | CSS keyframes, **scroll-driven animations** (`animation-timeline`), **View Transitions API**, small `requestAnimationFrame` loops | Modern effects with no animation library; JS fallbacks where browsers lack support |
| Behaviour | About 350 lines of vanilla JS, as progressive enhancement | The page works fully with JavaScript off |
| Media | WebP screenshots, H.264 MP4 screen recordings (muted, under 1.5 MB) | Real app screens that load fast on mobile data |
| Fonts | Bricolage Grotesque (display) and Inter (body) from Google Fonts | System fonts as fallback |
| Hosting | **InfinityFree** free plan: Apache, PHP 8.4, free SSL on the subdomain | Free, no card |
| CI/CD | **GitHub Actions**: PHP syntax and render check, then FTP deploy | Push to `main` and the site updates itself |

---

## Architecture

### How a page is built

```mermaid
flowchart LR
    V[Visitor's browser] -->|HTTPS| A["Apache on InfinityFree<br/>.htaccess: HTTPS redirect,<br/>blocks content/ and templates/"]
    A --> I[index.php]
    I --> C["content/site.php<br/>all text, links, media list"]
    I --> L["templates/layout.php<br/>head, top bar, footer, lightbox"]
    L --> P["templates/partials/*.php<br/>hero, statement, work, projects,<br/>approach, experience, about, contact"]
    P --> H[(One HTML page)]
    H --> V
    V -->|then loads| S["assets/css/site.css<br/>assets/js/site.js<br/>assets/media/*"]
```

1. Apache sends every request for `/` to `index.php`.
2. `index.php` loads the content array and lists which sections to render, in order.
3. `layout.php` writes the `<head>`, the top bar and the footer, and renders each section
   from `templates/partials/`. Every value goes through `e()` (HTML escaping) and every
   link through `safe_url()` (http and https only).
4. The browser then loads one CSS file, one JS file and the media. `asset()` adds each
   file's modified time to its URL, so an old cached copy never hides a new deploy.

### Folder layout

```
index.php                    Entry point: loads content, picks sections, renders the layout
content/site.php             All the words, numbers, links and media paths on the site
templates/helpers.php        e() escaping, partial(), asset() cache-busting, safe_url(), slug()
templates/layout.php         <head>, intro curtain, top bar, lightbox, footer
templates/partials/          One file per section, plus phone drawings for apps without screenshots
assets/css/site.css          Light and dark themes, layout, all animation
assets/js/site.js            Progressive enhancements (see below)
assets/media/                Real screenshots (WebP) and screen recordings (MP4)
.htaccess                    HTTPS redirect, no directory listing, security headers
content/.htaccess            Deny direct access
templates/.htaccess          Deny direct access
scripts/check.sh             php -l on every file, then a full render that fails on any warning
.github/workflows/deploy.yml CI/CD: check, then FTP deploy to InfinityFree
```

### What the JavaScript adds

All of it is optional. Without JavaScript every section still reads correctly: case
studies show all four steps, every project is listed and the experience entries open and
close with `<details>`.

| Feature | How |
|---|---|
| Intro curtain | Shown once per tab session (`sessionStorage`) |
| Phone preview | Buttons switch apps, a pill slides to the active button, videos play only when visible |
| Case-study tabs | ARIA tabs pattern with arrow, Home and End keys, plus a "Next" button and a progress bar |
| Project filter | Chips built from each project's tags; the result count is announced to screen readers |
| Statement and reel | Big words slide in from the sides and the iPad recording grows to full width as you scroll |
| Gallery | Drag to scroll with a mouse, scroll-snap on touch, `<dialog>` lightbox that returns focus |
| Theme | Light and dark, saved in `localStorage`, circular reveal with the View Transitions API |
| Small touches | Count-up numbers, magnetic buttons, pointer spotlight on cards, scroll progress bar |

Every animation is switched off when the visitor's system asks for reduced motion.

### Accessibility checks done

- Keyboard: skip link, visible focus rings, logical tab order, arrow keys in the tabs, Esc
  closes the lightbox and focus goes back to the screenshot that opened it.
- Contrast: text colours checked against WCAG AA in both themes.
- Screen readers: real `alt` text on every screenshot; decorative layers are `aria-hidden`.
- Layout: no sideways scrolling from 390 px phones up to wide desktops.

### Security

| Risk | What protects it |
|---|---|
| Cross-site scripting | Every value is escaped with `e()`; links must be http(s) (`safe_url()`); the site takes no input at all (no forms, no query parameters); a strict **Content Security Policy** allows only this site's own scripts (no inline scripts) |
| Reading source or private files | `.htaccess` refuses every `.php` file except `index.php`, all dotfiles (`.git`, `.htaccess`), repo files (`*.md`, `*.yml`, `*.sh`, `*.json`) and backups or archives; `content/` and `templates/` deny all access; each include also stops itself unless loaded through `index.php`; folder listing is off |
| Error messages leaking paths | PHP errors are logged, never shown, outside localhost |
| Clickjacking | `X-Frame-Options: DENY` and CSP `frame-ancestors 'none'` |
| Downgrade to HTTP | 301 redirect to HTTPS, HSTS for this host, CSP `upgrade-insecure-requests` |
| Browser features | `Permissions-Policy` turns off camera, microphone, location, payment and USB; `Cross-Origin-Opener-Policy`, `nosniff`, a strict referrer policy; `X-Powered-By` removed |
| Secrets in git | None in the repo or its history; the FTP password only lives in GitHub secrets |
| CI supply chain | Third-party actions pinned to full commit SHAs, workflow token is read-only, pull requests never deploy |
| FTP password on the wire | The deploy uses explicit FTP over TLS (`ftps`) |
| Personal data in media | Screenshots are re-encoded with no EXIF; video metadata checked (no location or dates); a map screenshot showing the phone's location was left out on purpose |

---

## Run it on your computer

You need PHP 8.0 or newer (`php -v`).

```bash
git clone https://github.com/kivthenoor/portfolio.git
cd portfolio
php -S localhost:8000
```

Open http://localhost:8000. Edit a file, refresh, and the change shows straight away.

On my Mac I double-click `run-local.command` instead (kept out of git). It uses PHP if it is
installed, otherwise it downloads a prebuilt PHP 8.4 from static-php.dev into `.tools/`.

---

## Updating the site

```mermaid
flowchart LR
    E["Edit locally<br/>content/site.php,<br/>CSS, partials"] --> R[Check at localhost:8000]
    R --> K[./scripts/check.sh]
    K --> G[Commit and push to main]
    G --> CI["GitHub Actions:<br/>PHP syntax + render check"]
    CI -->|passes| D["FTP upload of<br/>changed files to htdocs"]
    D --> W[Live at kivfauzi.freedev.app]
    CI -->|fails| X[Nothing is uploaded]
```

1. **Change** text, links or projects in `content/site.php`. Change the look in
   `assets/css/site.css`, or a section's markup in `templates/partials/`.
2. **Look** at http://localhost:8000.
3. **Check**: `./scripts/check.sh`.
4. **Push** to `main` (GitHub Desktop or `git push`).
5. GitHub Actions runs the same check and, if it passes, uploads only the files that
   changed. Watch it under the repo's **Actions** tab; the live site updates in about a
   minute.

Pull requests run the check but never deploy.

### Adding screenshots or recordings

Put the file in `assets/media/` and list it under that project's `media` in
`content/site.php`:

- `phone_video` + `phone_poster`, or `phone_image`: what the phone at the top shows.
- `shots`: phone screenshots in the case-study gallery (tap to enlarge).
- `tablet`: a tablet recording, shown first in the gallery.

A project with no `media` falls back to the drawing in `templates/partials/screen-<id>.php`.
Keep screenshots around 540 px wide (WebP) and recordings short and muted.

---

## Deploying

**Host:** InfinityFree free plan. Site `kivfauzi.freedev.app`, files in `htdocs/`.
PHP and free SSL come with the plan.

### Automatic (GitHub Actions)

Add three repository secrets once, under **Settings → Secrets and variables → Actions →
New repository secret**:

| Secret | Value |
|---|---|
| `FTP_SERVER` | `ftpupload.net` |
| `FTP_USERNAME` | `if0_43668277` |
| `FTP_PASSWORD` | The hosting password from InfinityFree → Accounts → FTP Details |

Until `FTP_PASSWORD` is set, the workflow still runs the check and skips the upload.
The password only ever lives in GitHub secrets; nothing in this repository contains it.

### By hand

InfinityFree → Accounts → **File Manager** → `htdocs` → **Upload & Unzip**, with a zip of
everything except `.git`, `.github`, `scripts`, `README.md` and `.gitignore`.

---

## Credits and notes

- The content is mine and comes from my GitHub profile and public pages (Google Play, the
  SepangKita releases repo). Most project repositories are private.
- Screenshots and recordings are from my own builds of TheNoor and SepangKita.
- The scroll transitions and the floating "hologram" behind the phone are my own CSS and
  JavaScript, inspired by sites I worked on, not copied from them.
