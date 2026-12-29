// Every kind of page, in English, French and Arabic, on a phone and a computer, against a running preview:
//   node tests/browser/preview.mjs     then     node tests/browser/look.mjs [folder for pictures]
// It fails on sideways scrolling, a missing or second h1, a script error, a link that leaves the page's language for
// the default home, a missing top bar, or a word of the theme left in English.
import { readFileSync, mkdirSync } from 'node:fs';
import { chromium } from 'playwright';

const base = process.env.CAUSERIE_URL ?? 'http://127.0.0.1:8211';
const shots = process.argv[2];
if (shots) mkdirSync(shots, { recursive: true });
const browser = await chromium.launch().catch(() => chromium.launch({ channel: 'chrome' }));

const start = await browser.newPage();
await start.goto(`${base}/`, { timeout: 120000 });
const find = (selector) =>
    start
        .locator(selector)
        .first()
        .getAttribute('href')
        .catch(() => null);
const path = (url) => url && new URL(url, base).pathname;
const pages = {
    home: '/',
    article: path(await find('main .story .hed a')),
    section: path(await find('aside .rail-link[href*="/category/"]')),
    writer: path(await find('main [rel=author]')),
    search: '/?s=the',
    empty: '/?s=zzzqqq',
    missing: '/no-such-page/',
    error: '/_try/error',
    password: '/_try/password',
};
if (!(await start.content()).includes('/themes/causerie/')) {
    console.error(`${base} is not drawing Causerie. Is another preview on that port?`);
    process.exit(2);
}
console.log(pages);
await start.close();

// Name some to look at only those: node tests/browser/look.mjs pictures article,search
const only = process.argv[3]?.split(',');
const jobs = Object.entries(pages)
    .filter(([name, at]) => at && (!only || only.includes(name)))
    .flatMap(([name, at]) => ['en', 'fr', 'ar'].map((lang) => ({ name, at, lang })));
let failed = 0;
const words = { fr: JSON.parse(readFileSync(new URL('../../lang/fr.json', import.meta.url), 'utf8')) };

async function look({ name, at, lang }) {
    const page = await browser.newPage({ viewport: { width: 1280, height: 900 } });
    const problems = [];
    page.on('pageerror', (error) => problems.push(`script: ${error.message}`));
    const answer = await page.goto(`${base}${at}${at.includes('?') ? '&' : '?'}lang=${lang}`, {
        timeout: 120000,
    });
    const due = { missing: 404, error: 503 }[name] ?? 200;
    if (answer.status() !== due) problems.push(`answers ${answer.status()}`);
    await page.waitForTimeout(300);
    const seen = await page.evaluate(() => ({
        over: document.documentElement.scrollWidth - innerWidth,
        h1: document.querySelectorAll('h1').length,
        dir: document.documentElement.dir,
        bar: document.querySelectorAll('.top-bar .top-pick').length,
        homes: [...document.querySelectorAll('a.wordmark, .rail-link, form[role=search], main .btn')]
            .map((el) => el.getAttribute('href') ?? el.getAttribute('action'))
            .filter((to) => to && new URL(to, location.href).pathname === '/'),
        text: document.body.innerText,
        // Words a plugin adds inside the story are the plugin's to translate, not the theme's.
        plugins: [...document.querySelectorAll('.prose [data-sharely]')].map((el) => el.innerText).join('\n'),
    }));
    if (seen.over > 0) problems.push(`scrolls sideways by ${seen.over}px`);
    if (seen.h1 !== 1) problems.push(`${seen.h1} h1`);
    if (seen.bar !== 2) problems.push(`top bar has ${seen.bar} lists`);
    if (lang !== 'en' && seen.homes.length) problems.push(`${seen.homes.length} links to the default home`);
    if ((seen.dir === 'rtl') !== (lang === 'ar')) problems.push(`dir is ${seen.dir}`);
    if (lang === 'fr') {
        const theirs = new Set(seen.plugins.split('\n').map((line) => line.trim()));
        const lines = new Set(seen.text.split('\n').map((line) => line.trim()));
        theirs.forEach((line) => lines.delete(line));
        const left = Object.entries(words.fr).filter(
            ([en, fr]) => en !== fr && en.length > 4 && lines.has(en),
        );
        if (left.length) problems.push(`still English: ${left.map(([en]) => en).join(', ')}`);
    }
    if (shots) await page.screenshot({ path: `${shots}/${name}-${lang}-1280.png` });
    await page.setViewportSize({ width: 375, height: 812 });
    await page.waitForTimeout(150);
    const phone = await page.evaluate(() => document.documentElement.scrollWidth - innerWidth);
    if (phone > 0) problems.push(`scrolls sideways by ${phone}px on a phone`);
    if (shots) await page.screenshot({ path: `${shots}/${name}-${lang}-375.png` });
    if (problems.length) failed++;
    console.log(problems.length ? 'FAIL' : 'ok  ', name, lang, problems.join('; '));
    await page.close();
}
for (const job of jobs) await look(job);
await browser.close();
process.exit(failed ? 1 : 0);
