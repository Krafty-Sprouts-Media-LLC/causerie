# Findings

Gaps in Teme, and things worth knowing.

- **Declare the fonts once.** The stylesheet has the `@font-face` rules, so every font in the manifest says `"face": false`. Without it Teme writes a second set with no `unicode-range`, and capitals such as À are drawn from the wrong file, with the accent beside the letter.
- **A theme's text settings can't differ by language.** Teme translates the site's title, tagline and menus, not a theme's own settings. So Causerie has no text settings but the publisher's name.
- **An article's language is the story's own,** and its blocks are in `$page->blocks`. Plugins' insertions are in the body but not among the blocks, so the body is cut by finding a block's exact text, never rebuilt from the blocks.
- **The trail’s "Home" is in the wrong language (fixed in Teme 3.3.1, [temecms/teme#1422](https://github.com/temecms/teme/issues/1422)).** On /es/ pages the first breadcrumb says "Home" and links to /, not "Inicio" and /es/. `PublicController` sets the page’s language after `PathResolver` has built the page, and `Breadcrumbs::home()` reads it while the page is being built. The BreadcrumbList in the page’s structured data is made from the same steps. The theme draws the trail as Teme gives it.
- **balafama has a real second language, unmarked.** Its Spanish stories came from a WordPress site with their old /es/ addresses. `CAUSERIE_SPANISH=1 node tests/browser/preview.mjs` marks them inside a transaction that is always rolled back.
- **Several previews at once** make the laptop's database time out. Run one.

## What Causerie needs from Teme (checked against 4.12.2 on 29/12/2026)

| What is missing | Issue | What Causerie does until then |
|---|---|---|
| Which menu item the reader is inside | [#1945](https://github.com/temecms/teme/issues/1945) | Compares addresses with the breadcrumb trail (`nav-sections`) |
| The publisher's name from Settings | [#1946](https://github.com/temecms/teme/issues/1946) | Has its own Publisher setting |
| More than three related stories | [#1947](https://github.com/temecms/teme/issues/1947) | Shares three among three places |
| Searching within a category | [#1948](https://github.com/temecms/teme/issues/1948) | Offers kinds of content |
| Story counts in a menu | [#1949](https://github.com/temecms/teme/issues/1949) | Leaves them out |
| Which network a writer's link is | [#1951](https://github.com/temecms/teme/issues/1951) | Guesses from the address (`link-icon`) |
| Teme's words in Arabic | [#1953](https://github.com/temecms/teme/issues/1953) | Shows English |
| A preview that changes nothing | [#1967](https://github.com/temecms/teme/issues/1967) | `tests/browser/preview.php`, on Teme's own classes |
| A writer's training, and since when they write | [#1958](https://github.com/temecms/teme/issues/1958) | Leaves them out |
| Saying which fields a theme has a place for | [#1961](https://github.com/temecms/teme/issues/1961) | Looks for `reviewed_by` and `takeaways` |
| Settings with words for each language | [#1940](https://github.com/temecms/teme/issues/1940) | Has no text setting but the publisher's name |
| Languages on search, not-found and writers' pages | [#1941](https://github.com/temecms/teme/issues/1941) | Shows no language button there |
| The writer's picture on their own page | [#1942](https://github.com/temecms/teme/issues/1942) | Shows initials |
| An article's text in parts, with ads | [#1943](https://github.com/temecms/teme/issues/1943) | Cuts the text at a block's exact HTML |
| The writer's role and links under an article | [#1904](https://github.com/temecms/teme/issues/1904) | Leaves them out |
| A Most read list | [#1759](https://github.com/temecms/teme/issues/1759) | An editor fills a region by hand |
| A font's width range in the manifest | [#1960](https://github.com/temecms/teme/issues/1960) | Writes its own `@font-face` rules |
| Several writers' names joined as the language does | [#1968](https://github.com/temecms/teme/issues/1968) | Joins them the English way (`byline`) |
| Numbers written as the language does | [#1972](https://github.com/temecms/teme/issues/1972) | Calls Laravel's `Number` |
| Asking about a region inside a condition | [#1973](https://github.com/temecms/teme/issues/1973) | Looks for `fp-item` in the HTML |
| Shortest reads first | [#790](https://github.com/temecms/teme/issues/790) | Leaves "Quick reads" out |

## What Causerie takes from a newer Teme

Since 0.3.0, each with the old way behind it for Teme 1.23. `tests/browser/versions.mjs` checks both.

| From Teme | Since | Before that |
|---|---|---|
| A menu item's `description` | 3.1 | Words after a bar in the label |
| `$site->social`, with its icons | 3.1 | The Follow icons menu only |
| A menu item's `network` | 1.22 | The address says which (`link-icon`) |
| `$site->published` | 3.1 | The stories on the page |
| `$region` in the Featured posts card | 1.7 | The button in every list, hidden by CSS |
| `$site->feedUrl` | 1.22 | `feed/` after the home address |
