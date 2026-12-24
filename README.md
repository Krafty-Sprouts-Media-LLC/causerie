# Causerie

A magazine theme for [Teme](https://github.com/temecms/teme), for sites about everyday life. A causerie is a chat, and a short, friendly newspaper column.

By [Krafty Sprouts Media](https://kraftysprouts.com). Any Teme site can use it.

> **Not released yet.** [PLAN.md](PLAN.md) says what is done and what is next.

- **A bold colour rail** holds the site's name, search, its sections and its follow icons. Phones get a bar with a menu and a search button.
- **A top bar on every page** says who publishes the site and opens its sister sites. At the other end it opens the page's other languages, however many there are.
- **A front page** with a strip of top stories, a cover story, three more beside it, a long read, the newest stories and the most read.
- **Articles** set for long reading, with a list of their headings in the rail.
- **Places for ads** that belong to no ad network and take no room while they are empty.

It needs Teme 1.23 or later, and works with no JavaScript.

## Set it up

1. Install it from **Themes › Add theme**, with this repository's address, then activate it.
2. Under **Content › Navigation**, give its places a menu. Each is optional.
   - **Sections (the rail)**: your sections. A section's own links open under it.
   - **Sister sites (the top bar)**: the publisher first, then its sites. To add a few words, put them after a bar in the label, as in `Inquiral | Answers and explainers`.
   - **Footer**: about, contact, privacy.
   - **Follow icons**: your social pages. Without a menu it shows your feed.
3. Under **Settings › Design**, write the publisher's name. It shows as "A … publication".
4. Under **Content › Regions**, fill the places you want: the long read, the most read, the newsletter, and the ads.

The rail, links and buttons take the accent colour chosen under **Settings › Design**.

## Languages

A site with one language shows no language button. With more, the button lists only the languages the page can be read in. Pages in Arabic and other right-to-left languages turn round.

The theme's own words come in German, Spanish, French, Hindi, Italian, Japanese and Brazilian Portuguese. In any other language they show in English. Its two typefaces cover Latin letters; other scripts use the reader's own system fonts.

## Licence

MIT. The fonts are under the SIL Open Font License 1.1 (`public/fonts/OFL-*.txt`); the icons are [Phosphor](https://phosphoricons.com) (MIT).
