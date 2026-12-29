// What Causerie takes from a newer Teme, and what it does on Teme 1.23, which lacks it (?old in preview.php), against a
// running preview: node tests/browser/versions.mjs [folder for pictures]
import { mkdirSync } from 'node:fs';
import { chromium } from 'playwright';

const base = process.env.CAUSERIE_URL ?? 'http://127.0.0.1:8211';
const shots = process.argv[2];
if (shots) mkdirSync(shots, { recursive: true });
const browser = await chromium.launch().catch(() => chromium.launch({ channel: 'chrome' }));
let failed = 0;
const is = (what, good, seen) => {
    if (!good) failed++;
    console.log(good ? 'ok  ' : 'FAIL', what, good ? '' : JSON.stringify(seen));
};
const read = async (query) => {
    const page = await browser.newPage({ viewport: { width: 1280, height: 900 } });
    page.on('pageerror', (error) => is(`no script error on ${query}`, false, error.message));
    const answer = await page.goto(`${base}/?${query}`, { timeout: 120000 });
    is(`/?${query} opens`, answer.status() === 200, answer.status());
    const seen = await page.evaluate(() => ({
        sites: [...document.querySelectorAll('.top-pick:first-of-type .top-list a')].map((a) =>
            [...a.children].map((part) => part.textContent.trim()),
        ),
        follow: [...document.querySelectorAll('aside ul[aria-label="Social links"] a')].map((a) => [
            a.ariaLabel,
            a.getAttribute('href'),
            a.querySelectorAll('svg').length,
            Math.round(a.querySelector('svg').getBoundingClientRect().width),
            a.querySelector('path').getAttribute('d').slice(0, 40),
        ]),
        count: document.querySelector('main header p.meta')?.textContent.trim(),
        prompts: ['.region-long-read', '.region-most-read'].map(
            (at) => document.querySelectorAll(`${at} .featured-story-prompt`).length,
        ),
    }));
    if (shots) await page.screenshot({ path: `${shots}/${query.replace(/\W+/g, '-')}.png` });
    await page.close();
    return seen;
};
const [now, old, social, feed, oldFeed] = await Promise.all(
    ['now', 'old', 'social', 'feed', 'old&feed'].map(read),
);

const words = (seen, name) => seen.sites.find(([site]) => site === name)?.[1];
is(
    'a site’s description stands under its name',
    words(now, 'Homequirer') === 'Home and lifestyle',
    now.sites,
);
is('words after a bar still do', words(now, 'Krafty Sprouts Media') === 'Our company', now.sites);
is('on an old Teme too', words(old, 'Krafty Sprouts Media') === 'Our company', old.sites);
is('and a site with no words has none', words(old, 'Homequirer') === undefined, old.sites);

const icon = (seen, name) => seen.follow.find(([label]) => label === name)?.[4];
is('the menu’s follow icons show', now.follow.length === 4, now.follow);
is('a short address gets its network’s icon', icon(now, 'YouTube') !== icon(old, 'YouTube'), now.follow);
is('an old Teme still knows Facebook', icon(now, 'Facebook') === icon(old, 'Facebook'), old.follow);
is(
    'with no menu, the site’s own social links show',
    social.follow.map(([label]) => label).join() === 'Bluesky,Our videos,The club',
    social.follow,
);
is(
    'each with one icon of the same size',
    social.follow.every((link) => link[2] === 1 && link[3] === now.follow[0][3]),
    [social.follow, now.follow],
);
for (const [name, seen] of [
    ['with neither, the feed shows', feed],
    ['on an old Teme too', oldFeed],
])
    is(name, seen.follow.length === 1 && new URL(seen.follow[0][1], base).pathname === '/feed/', seen.follow);

is('the front page counts the site’s stories', /^[\d,]+ stories$/.test(now.count), now.count);
is('an old Teme counts the page’s', /^\d+ stories on this page$/.test(old.count), old.count);
is('only the long read has "Read the story"', now.prompts[0] === 1 && now.prompts[1] === 0, now.prompts);
await browser.close();
console.log(failed ? `${failed} failed` : 'all good');
process.exit(failed ? 1 : 0);
