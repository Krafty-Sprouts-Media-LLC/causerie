# AGENTS.md: Causerie

Read this before changing the theme. The workshop's own rules are in `../../AGENTS.md`.

A magazine theme for Teme (`krafty-sprouts/causerie`, code `causerie`). `PLAN.md` says what is done, what is next and what the owner decided. `README.md` is for the people who run a site.

## Where things are

| Path | What |
|---|---|
| `teme-theme.json` | The manifest: menus, regions, settings, colours, version |
| `views/layouts/base.blade.php` | Every page's frame |
| `views/templates/` | One file for each kind of page, by Teme's names |
| `views/partials/` | The pieces. Each opens with a comment saying what it is given |
| `lang/` | The theme's words in seven languages. A new word goes in all of them |
| `assets/css/theme.css` | The stylesheet, with an index of the files it is made of |
| `assets/js/theme.js` | The script |
| `public/build/` | What the build writes. Committed, never edited by hand |
| `tests/` | The checks, below |
| `../../Demo/causerie/` | The prototype the owner approved. The theme is built from it |

## Rules

1. **The prototype and the theme match.** A change the owner asks for goes into both, or into `PLAN.md` with the reason. A new version of a demo goes in a new file.
2. **Only what Teme gives a theme:** the view data and `<x-teme::…>` components in Teme's `docs/reference/theme.md`. Never Teme's own `App\` classes; `tests/browser/preview.php` is the one exception and never ships.
3. **No inline script and no script library.** Pages work with no script; mark a control that needs it `data-needs-js`.
4. **Never rewrite an article's HTML.** Its headings are `$page->headings` and its blocks `$page->blocks`.
5. **Write start and end, never left and right,** in classes and styles, so pages turn round for Arabic.
6. **A link home is `$language->home`,** never `$site->url`.
7. **Every printed word goes through `__()`,** in plain English.
8. **A setting switches off a whole block.** Don't add one for part of a block.
9. **Ads belong to no network.** The places are regions, and an empty one shows nothing.
10. **Never run Teme's tests on balafama.** They empty its database.
11. **A release waits for the owner's yes.**

## Change and check

```bash
npm install                         # once
npm run format                      # after any change to assets/ or tests/
npm run build                       # after any change to assets/, or to the classes in views/
node tests/words.mjs                # every word is in every language
node tests/version.mjs              # one version, within Teme's size limits
node tests/browser/preview.mjs      # balafama wearing Causerie, read-only, at 127.0.0.1:8211. Stop it when done
node tests/browser/look.mjs         # every kind of page, in three languages, on a phone and a computer
CAUSERIE_SPANISH=1 node tests/browser/preview.mjs   # the same as a real English and Spanish site, never saved
node tests/browser/spanish.mjs      # with that one running: every page in both languages
node tests/browser/versions.mjs     # what a newer Teme gives, and the old way without it, with the first preview running
node tests/browser/screenshots.mjs  # screenshots/ and icon.png, with the first preview running. Made-up stories only
```

Run one preview only: several at once make the laptop's database time out. And from `balafama/`: `TEME_THEME_PATHS=workshop/themes/causerie php artisan teme:theme:check causerie`.
