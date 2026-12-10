# Akif Fauzi · Portfolio

A one-page portfolio for a senior mobile developer, built with plain PHP 8, semantic HTML,
CSS and a small amount of JavaScript. No framework, no database, no build step.

## Run it on your computer

You need PHP 8.0 or newer (`php -v`). On a Mac, `brew install php` installs it.

```bash
git clone https://github.com/kivthenoor/portfolio.git
cd portfolio
php -S localhost:8000
```

Open http://localhost:8000. Edit a file, refresh the page and the change shows straight away.

On a Mac without PHP, double-click `run-local.command` if you have it: it downloads a
prebuilt PHP 8.4 from static-php.dev into `.tools/` (ignored by git) and starts the site.

## Real screenshots and recordings

Media lives in `assets/media/` and is listed per project under `media` in
`content/site.php`:

- `phone_video` / `phone_poster`: plays inside the phone at the top of the page.
- `shots`: phone screenshots in the case-study gallery (tap to enlarge).
- `tablet`: a tablet recording shown first in the gallery.

A project with no `media` falls back to the drawing in
`templates/partials/screen-<id>.php`. Keep screenshots around 540 px wide (WebP) and videos
short, muted and under 1 MB.

## Change the content

Everything you read on the page is in **`content/site.php`**: your intro, numbers, the three
case studies (problem, role, decision, outcome), the project grid, experience, skills and
contact links. The templates only read that file.

- A value set to `''` is hidden (for example `email`).
- Project filter chips are made from each project's `tags`, so a new tag becomes a new chip.
- To feature a different app, add an entry to `featured` and a phone drawing in
  `templates/partials/screen-<id>.php`.

## How it is put together

```
index.php                  Loads the content and the layout
content/site.php           All the words on the site
templates/layout.php       <head>, top bar, footer
templates/helpers.php      e() escaping, partial(), asset()
templates/partials/        One file per section, plus the phone drawings
assets/css/site.css        Styles, light and dark themes
assets/js/site.js          Theme reveal, phone preview, tabs, filter, gallery, lightbox, counters
assets/media/              Real app screenshots and short screen recordings
.htaccess                  HTTPS redirect and hides content/ and templates/ on Apache hosts
scripts/check.sh           PHP syntax check and a full render test
```

The interactive parts are progressive enhancements: with JavaScript off, the case studies
show all four steps, every project is listed and the experience entries still open and
close. Motion is turned off for people who ask their system for reduced motion.

## Check before you commit

```bash
./scripts/check.sh
```

It runs `php -l` on every PHP file and renders the page once, failing on any PHP warning.

## Put it online later (free)

**InfinityFree** is a free host that runs PHP (8.4 at the time of writing), gives a free
subdomain such as `yourname.great-site.net` or `yourname.rf.gd`, has no credit card or
expiry, and covers free subdomains with HTTPS automatically. Sources: the
[InfinityFree home page](https://www.infinityfree.com/) and its guides on
[free SSL](https://forum.infinityfree.com/t/how-to-get-free-ssl-https-on-infinityfree/49323)
and [free subdomain SSL limits](https://forum.infinityfree.com/t/why-ssl-doesnt-work-on-www-subdomains-and-other-free-subdomain-ssl-issues/116209)
(HTTPS works on `yourname.rf.gd`, not on `www.yourname.rf.gd`).

1. Create a free account at infinityfree.com, then **Create Account** with a free subdomain.
2. Upload the site into the account's **`htdocs`** folder, using either:
   - the online **File Manager**, or
   - FTP ([their guide](https://forum.infinityfree.com/t/how-to-upload-files-with-ftp/49306)),
     with the FTP host, user and password from the client area.
3. Upload everything except `.git`, `.github`, `scripts` and `README.md`.
4. Open `https://yourname.rf.gd`. The `.htaccess` file already redirects HTTP to HTTPS.

### Optional: deploy from GitHub

`.github/workflows/deploy.yml` uploads the site over FTP when you run it by hand
(**Actions → Deploy to InfinityFree → Run workflow**). It reads three repository secrets,
which you add under **Settings → Secrets and variables → Actions**:

| Secret | Value |
|---|---|
| `FTP_SERVER` | FTP hostname from the InfinityFree client area, e.g. `ftpupload.net` |
| `FTP_USERNAME` | FTP username, e.g. `if0_12345678` |
| `FTP_PASSWORD` | Your hosting account password |

Credentials only live in GitHub secrets. Never put them in a file in this repository;
`.gitignore` already excludes `.env` and common FTP config files.

## Notes

- Facts on the site come from my GitHub profile README and public pages (Google Play,
  the SepangKita releases repo). Most project repos are private.
- Fonts: Bricolage Grotesque and Inter from Google Fonts, with system fonts as fallback.
