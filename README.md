# Causerie

A magazine theme for [Teme](https://github.com/temecms/teme), for sites about everyday life. A causerie is a chat, and a short, friendly newspaper column.

By [Krafty Sprouts Media](https://kraftysprouts.com). Any Teme site can use it.

![The front page: the colour rail, the top stories and the cover story](screenshots/front.png)

## Features

- **A bold colour rail** holds the site's name, search, its sections and its follow icons. Phones get a bar with a menu and a search button.
- **A top bar on every page** says who publishes the site and opens its sister sites. At the other end it opens the page's other languages, however many there are.
- **A front page** with a strip of top stories, a cover story, three more beside it, a long read, the newest stories and the most read.
- **Articles** set for long reading, with a list of their headings in the rail.
- **Places for ads** that belong to no ad network and take no room while they are empty.

It works with no JavaScript, and has a light look only.

## Install

In your site's admin, open **Themes › Add theme**, install Causerie, then activate it under **Themes**. It needs Teme 1.23 or later, and runs on Teme 2, 3 and 4.

## Set it up

1. Under **Structure › Navigation**, give its places a menu. Each is optional.
   - **Sections (the rail)**: your sections. A section's own links open under it.
   - **Sister sites (the top bar)**: the publisher first, then its sites. To add a few words under one, write them as the link's description. Before Teme 3.1, put them after a bar in the label, as in `Inquiral | Answers and explainers`.
   - **Footer**: about, contact, privacy.
   - **Follow icons**: your social pages. Without a menu it shows the social links under **Settings › General** (Teme 3.1 or later), or else your feed.
2. Under **Settings › Design**, write the publisher's name. It shows as "A … publication".
3. Under **Structure › Regions**, fill the places you want: the long read, the most read, the newsletter, and the ads.

Before Teme 4, Navigation and Regions are under **Content**.

The rail, links and buttons take the accent colour chosen under **Settings › Design**.

## Languages

A site with one language shows no language button. With more, the button lists only the languages the page can be read in. Pages in Arabic and other right-to-left languages turn round.

The theme's own words come in German, Spanish, French, Hindi, Italian, Japanese and Brazilian Portuguese. In any other language they show in English. Its two typefaces cover Latin letters; other scripts use the reader's own system fonts.

Before Teme 3.3.1, the first step of the trail above a page in a second language goes to the main language's home page.

## Support

Tell us what is wrong, or what you need, in [the issues](https://github.com/Krafty-Sprouts-Media-LLC/causerie/issues).

## Licence

MIT. The fonts are under the SIL Open Font License 1.1 (`public/fonts/OFL-*.txt`); the icons are [Phosphor](https://phosphoricons.com) (MIT).
