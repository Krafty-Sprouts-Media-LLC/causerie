# Findings

Gaps in Teme, and things worth knowing.

- **Declare the fonts once.** The stylesheet has the `@font-face` rules, so every font in the manifest says `"face": false`. Without it Teme writes a second set with no `unicode-range`, and capitals such as À are drawn from the wrong file, with the accent beside the letter.
- **A theme's text settings can't differ by language.** Teme translates the site's title, tagline and menus, not a theme's own settings. So Causerie has no text settings but the publisher's name.
- **An article's language is the story's own,** and its blocks are in `$page->blocks`. Plugins' insertions are in the body but not among the blocks, so the body is cut by finding a block's exact text, never rebuilt from the blocks.
- **The trail’s "Home" is in the wrong language (fixed in Teme 3.3.1, [temecms/teme#1422](https://github.com/temecms/teme/issues/1422)).** On /es/ pages the first breadcrumb says "Home" and links to /, not "Inicio" and /es/. `PublicController` sets the page’s language after `PathResolver` has built the page, and `Breadcrumbs::home()` reads it while the page is being built. The BreadcrumbList in the page’s structured data is made from the same steps. The theme draws the trail as Teme gives it.
- **balafama has a real second language, unmarked.** Its Spanish stories came from a WordPress site with their old /es/ addresses. `CAUSERIE_SPANISH=1 node tests/browser/preview.mjs` marks them inside a transaction that is always rolled back.
- **Several previews at once** make the laptop's database time out. Run one.
