# Findings

Gaps in Teme, and things worth knowing.

- **Declare the fonts once.** The stylesheet has the `@font-face` rules, so every font in the manifest says `"face": false`. Without it Teme writes a second set with no `unicode-range`, and capitals such as À are drawn from the wrong file, with the accent beside the letter.
- **A theme's text settings can't differ by language.** Teme translates the site's title, tagline and menus, not a theme's own settings. So Causerie has no text settings but the publisher's name.
- **An article's language is the story's own,** and its blocks are in `$page->blocks`. Plugins' insertions are in the body but not among the blocks, so the body is cut by finding a block's exact text, never rebuilt from the blocks.
- **Several previews at once** make the laptop's database time out. Run one.
