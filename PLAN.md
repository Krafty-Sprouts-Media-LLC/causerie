# Causerie: the plan

**Status: approved by the owner on 24/12/2026 and being built.** Steps 1 to 5 below are done; the release waits for the owner.

Causerie is the Fable design as a theme of its own, without skins. It is a new theme in its own folder and repository; Egberipiribo is left as it is.

A causerie is a chat, and a short, friendly newspaper column.

## Why

- Teme has no skins. Its styles change colours, sizes and fonts, not layouts.
- 119 of the 128 settings show or hide by skin, Strata's Featured posts are drawn with Fable's card, and every reader downloads both skins.
- Sites in more than one language need things Fable doesn't do yet.

## Ways considered

| Way | For | Against |
|---|---|---|
| **One theme for each design** (the owner's idea, recommended) | Each is small and moves at its own pace, as Wari, Livery and Vervain do | A shared fix is made in each theme |
| Keep skins in one theme | One place for fixes | Works around Teme; heavier with every skin |
| One theme with Teme's styles | Built into Teme | Can't change a layout |

## The design

**The theme is built from the prototype in `workshop/Demo/causerie`**: `index`, `article`, `archive`, `author`, `page`, `search` and `404`. Every page has the top bar and the language list. Where the prototype and this plan disagree, stop and ask.

The older `workshop/Demo/fable` set stays as it was, for reference: it also holds the picture-shape and icon-pattern samples. `fable-top-bar.html` there shows a list of twelve languages.

**Name**
- Theme name Causerie, code `causerie`, package `krafty-sprouts/causerie`.
- Its repository is github.com/Krafty-Sprouts-Media-LLC/causerie. It started from Egberipiribo's `master` branch, which holds Fable only.
- Its first version is 0.2.0, after Fable's 0.1.5. The 1.0.0 number belongs to the unreleased Strata work.

**Top bar, on every page**
- Beside the rail on computers, above the blue header on phones. It scrolls away.
- "A *publisher* publication" opens the publisher's site and its sister sites. The name is a setting; the sites come from the *Our network* menu. A label may carry a few words after a bar, as in Livery: `Inquiral | Answers and explainers`.
- With no publisher name that side is empty. With neither a publisher nor a second language there is no bar.
- The sister sites leave the footer, so they appear once.

**Languages**
- One button at the end of the top bar shows the page's language and opens the list. It takes any number: two columns on computers, one scrolling column on phones.
- The list is Teme's `$alternates`: only languages the page can be read in. With one language there is no button.
- Every link home and every search uses the current language's address.
- Every printed word is in the seven language files the theme has: German, Spanish, French, Hindi, Italian, Japanese, Brazilian Portuguese.
- Sides are written as start and end, so the page flips for Arabic. Arabic gets no tight letter spacing and taller lines.
- Bricolage Grotesque and Literata stay for Latin letters. Other scripts use the reader's own system fonts in 0.2.0, so no page gets heavier.
- The share label setting goes, because Teme can't translate a theme's settings. The gap is reported to Teme.

**Settings**
- 26, down from 128: whole blocks can be switched off, parts of blocks can't.
- Kept: the share row and its networks, updated date, reading time, tags, author card, contents, comments, related stories, the home page's blocks, layout switch, newsletter, icon pattern (which one, strength, colour).
- An advertisement place still draws only when it is filled, so it needs no switch.

**Not in 0.2.0**
- Dark mode, web fonts for other scripts, and new page types.

## Order of work

1. Start Causerie from Fable, without the skin layer. **Done.**
2. Cut the settings to 26. **Done.**
3. Top bar, language button and the language fixes. **Done.**
4. Replace the script library with a small script (24.9 KB to 1.4 KB), and read an article's headings and blocks from Teme. **Done.**
5. Check on a site with two real languages, English and Spanish, and compare each page with its page in the prototype. **Done.**
6. The owner's yes, then the 0.2.0 release.

Strata becomes its own theme later, under its own name, from Egberipiribo's `codex/strata` branch.

## Differences from the prototype

- **No counts beside the sections in the rail.** A menu has none.
- **"Quick reads" is not an order Teme offers.** The order buttons show the ones the site allows under Settings › Reading, *Sorting on lists*, and nothing when there is one.
- **Search chips are kinds of content,** such as Posts and Pages, not sections. Teme counts matches by kind.
- **"Page not found" shows the latest stories,** or the ones an editor picks. The prototype shows the most read, which Teme does not give that page.
- **A writer’s "With Causerie since" and "Training"** have no place in a Teme profile. Role, what they cover, links and the count do.
- **The front page counts the stories on that page,** not on the site.
- **Search, “page not found” and writers’ pages have no language button.** Teme gives those pages no other versions.
- **Dates are dates,** not "2 days ago", which a kept page would get wrong.

## Done when

- `php artisan teme:theme:check causerie` passes with JavaScript under Teme's 20 KB budget.
- A reader on a French page stays in French from the logo, the menu, search and "Go to the home page".
- The language list is right on a page with every version, with some, and with one.
- No sideways scrolling, and both lists work by keyboard and with no script.

## Open

- **On a page in a second language, the trail’s first step goes to the default language’s home.** It is a bug in Teme, [temecms/teme#1422](https://github.com/temecms/teme/issues/1422), so it waits for Teme’s fix.
- **Words in Arabic.** Pages turn round for Arabic, but the theme's own words show in English there: neither Teme nor the theme has them in Arabic yet. A native speaker should write or check them.
