// A site with two real languages, English and Spanish: which versions each page offers, and that a Spanish reader stays
// in Spanish. Start CAUSERIE_SPANISH=1 node tests/browser/preview.mjs, then node tests/browser/spanish.mjs [folder]
import { mkdirSync, readFileSync } from 'node:fs';
import { chromium } from 'playwright';

const base = process.env.CAUSERIE_URL ?? 'http://127.0.0.1:8211';
const shots = process.argv[2];
if (shots) mkdirSync(shots, { recursive: true });
const words = JSON.parse(readFileSync(new URL('../../lang/es.json', import.meta.url), 'utf8'));
const goth = 'de-goth-tradicional-a-pastel-goth-27-estilos-que-definen-la-cultura-oscura';
// name, address, status, and the address its other language should have, or null for no language button.
const pages = [
    ['home', '/', 200, '/es/'],
    ['home-es', '/es/', 200, '/'],
    ['article', '/different-types-of-goths-style/', 200, `/es/${goth}/`],
    ['article-es', `/es/${goth}/`, 200, '/different-types-of-goths-style/'],
    ['article-es-only', '/es/animales-venenosos-en-california/', 200, null],
    ['section', '/category/animals/', 200, '/es/category/pet-animals-es/'],
    ['section-es', '/es/category/pet-animals-es/', 200, '/category/animals/'],
    ['section-es-only', '/es/category/export-es/', 200, null],
    ['page', '/contact/', 200, '/es/contact-2/'],
    ['page-es', '/es/contact-2/', 200, '/contact/'],
    ['page-en-only', '/about-2/', 200, null],
    ['search-es', '/es/?s=animales', 200, undefined],
    ['empty-es', '/es/?s=zzzqqq', 200, undefined],
    ['missing-es', '/es/no-existe/', 404, undefined],
];
const browser = await chromium.launch().catch(() => chromium.launch({ channel: 'chrome' }));
let failed = 0;
const page = await browser.newPage({ viewport: { width: 1280, height: 900 } });
page.on('pageerror', (error) => console.log('script:', error.message));

for (const [name, at, status, other] of pages) {
    const spanish = at.startsWith('/es/');
    const problems = [];
    await page.setViewportSize({ width: 1280, height: 900 });
    let answer = await page.goto(base + at, { timeout: 90000 });
    if (answer.status() === 500) {
        // A busy laptop's database turns connections away for a moment. A real fault fails again.
        console.log('     again:', name);
        answer = await page.goto(base + at, { timeout: 90000 });
    }
    if (answer.status() !== status) problems.push(`answers ${answer.status()}`);
    const seen = await page.evaluate(() => {
        const at = (el) => new URL(el.getAttribute('href') ?? el.getAttribute('action'), location.href);
        const own = [...document.querySelectorAll('a[href], form[action]')].filter(
            (el) => !el.closest('.top-pick') && at(el).host === location.host,
        );
        return {
            lang: document.documentElement.lang,
            over: document.documentElement.scrollWidth - innerWidth,
            h1: document.querySelectorAll('h1').length,
            versions: [...document.querySelectorAll('.lang-pick')].map((a) => [
                a.hreflang,
                at(a).pathname,
                a.ariaCurrent,
            ]),
            // The trail's first step goes to the English home until Teme sets the language before it builds the trail
            // (FINDINGS.md), so it is told apart here.
            home: own.some((el) => el.closest('main nav ol') && at(el).pathname === '/'),
            links: own
                .filter((el) => !(el.closest('main nav ol') && at(el).pathname === '/'))
                .map((el) => at(el).pathname + at(el).hash),
            lines: document.body.innerText.split('\n').map((line) => line.trim()),
            // Words a plugin adds inside the story are the plugin's to translate, not the theme's.
            plugins: [...document.querySelectorAll('.prose [data-sharely]')].flatMap((el) =>
                el.innerText.split('\n').map((line) => line.trim()),
            ),
            dates: [...document.querySelectorAll('main time')]
                .slice(0, 3)
                .map((time) => time.textContent.trim()),
        };
    });
    if (seen.lang !== (spanish ? 'es' : 'en')) problems.push(`lang is ${seen.lang}`);
    if (seen.over > 0) problems.push('scrolls sideways');
    if (seen.h1 !== 1) problems.push(`${seen.h1} h1`);
    if (other === null && seen.versions.length) problems.push('offers a language it has no version in');
    if (other) {
        const target = seen.versions.find((v) => v[2] !== 'page')?.[1];
        if (target !== other) problems.push(`its other language goes to ${target}`);
    }
    if (spanish) {
        const strays = [
            ...new Set(
                seen.links.filter(
                    (to) =>
                        !to.startsWith('/es/') &&
                        !to.startsWith('#') &&
                        !/^\/(author|storage|_teme)\//.test(to),
                ),
            ),
        ];
        if (strays.length) problems.push(`leaves Spanish: ${strays.slice(0, 5).join(' ')}`);
        const left = Object.entries(words).filter(
            ([en, es]) => en !== es && en.length > 3 && seen.lines.includes(en) && !seen.plugins.includes(en),
        );
        if (left.length) problems.push(`still English: ${left.map(([en]) => en).join(', ')}`);
        if (
            seen.dates.some((date) =>
                /January|February|March|April|June|July|August|December|ber \d/.test(date),
            )
        )
            problems.push(`English dates: ${seen.dates[0]}`);
    }
    if (shots) {
        await page.screenshot({ path: `${shots}/${name}-1280.png`, fullPage: true });
        await page.setViewportSize({ width: 375, height: 812 });
        if (await page.evaluate(() => document.documentElement.scrollWidth > innerWidth))
            problems.push('scrolls sideways on a phone');
        await page.screenshot({ path: `${shots}/${name}-375.png` });
    }
    if (problems.length) failed++;
    console.log(
        problems.length ? 'FAIL' : 'ok  ',
        name,
        seen.versions.map((v) => v[0]).join('+') || 'no button',
        seen.dates[0] ?? '',
        spanish && seen.home ? '(known: the trail starts at the English home)' : '',
        problems.join('; '),
    );
}

// The same reader, by clicking: home, a story, the logo, a search, a story found, then its English version.
const trail = [];
const step = async (act) => {
    await Promise.all([page.waitForNavigation({ timeout: 90000 }), act()]);
    trail.push(decodeURIComponent(new URL(page.url()).pathname + new URL(page.url()).search));
};
await page.setViewportSize({ width: 1280, height: 900 });
await page.goto(`${base}/es/`, { timeout: 90000 });
await step(() => page.locator('main .story .hed a').first().click());
await step(() => page.locator('aside a.wordmark').click());
await page.keyboard.press('/');
await page.keyboard.type('goth');
await step(() => page.keyboard.press('Enter'));
await step(() => page.locator('main .story .hed a').first().click());
if (!trail.every((at) => at.startsWith('/es/'))) failed++;
await page.locator('.top-pick').last().locator('summary').click();
await step(() => page.locator('.lang-pick[hreflang=en]').click());
if (trail.at(-1) !== '/different-types-of-goths-style/') failed++;
console.log(trail.join('\n  > '));
await browser.close();
console.log(failed ? `${failed} failed` : 'all good');
process.exit(failed ? 1 : 0);
