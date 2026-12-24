// What opens, closes and changes, with and without JavaScript, against a running preview: node tests/browser/use.mjs
import { chromium } from 'playwright';

const base = process.env.CAUSERIE_URL ?? 'http://127.0.0.1:8211';
const browser = await chromium.launch().catch(() => chromium.launch({ channel: 'chrome' }));
let failed = 0;
const is = (what, good) => {
    if (!good) failed++;
    console.log(good ? 'ok  ' : 'FAIL', what);
};

const page = await browser.newPage({ viewport: { width: 1280, height: 900 } });
await page.goto(`${base}/?versions=12`, { timeout: 120000 });
const [sites, languages] = [page.locator('.top-pick').nth(0), page.locator('.top-pick').nth(1)];
const open = (list) => list.evaluate((el) => el.open);
await sites.locator('summary').click();
is('the publisher opens its sites', (await open(sites)) && (await sites.locator('a').count()) === 4);
is(
    'words after a bar in a label are set apart',
    (await sites.locator('a span').first().innerText()) === 'Our company',
);
await languages.locator('summary').click();
is('twelve languages are listed', (await languages.locator('.lang-pick').count()) === 12);
is('opening one list closes the other', !(await open(sites)));
const box = await languages.locator('.top-list').boundingBox();
is('the list stays on the page', box.x >= 0 && box.x + box.width <= 1280);
await page.keyboard.press('Escape');
is(
    'Escape closes it and returns to its button',
    !(await open(languages)) &&
        (await languages.locator('summary').evaluate((el) => el === document.activeElement)),
);

const topics = page.locator('aside [data-fold-button]').first();
const list = page.locator('aside .rail-sub').first();
is('topics start folded', !(await list.isVisible()));
await topics.click();
is(
    'a section opens its topics',
    (await list.isVisible()) && (await topics.getAttribute('aria-expanded')) === 'true',
);

await page.keyboard.press('/');
is(
    '"/" opens the search and goes to its field',
    await page.locator('#search-panel-q').evaluate((el) => el === document.activeElement),
);
await page.keyboard.press('Escape');
is('Escape closes the search', !(await page.locator('[data-search-panel]').isVisible()));

const cards = page.locator('[data-feed] .card');
await page.locator('[data-view=list]').click();
is('the grid becomes a list', (await cards.first().getAttribute('class')).includes('card-row'));
await page.reload({ timeout: 120000 });
is('and stays one next time', (await cards.first().getAttribute('class')).includes('card-row'));
await page.locator('[data-view=grid]').click();
is('and turns back', !(await cards.first().getAttribute('class')).includes('card-row'));

await page.setViewportSize({ width: 375, height: 812 });
const menu = page.locator('#mobile-menu');
is('the phone menu starts shut', !(await menu.isVisible()));
await page.locator('[data-menu-button]').click();
is('and opens', await menu.isVisible());
await languages.locator('summary').click();
const phone = await languages.locator('.top-list').boundingBox();
is(
    'twelve languages fit a phone',
    phone.x >= 0 && phone.x + phone.width <= 375 && phone.y + phone.height <= 812,
);

const alone = await browser.newPage();
await alone.goto(`${base}/?versions=1&set=publisher:`, { timeout: 120000 });
is('one language and no publisher: no bar', (await alone.locator('.top-bar').count()) === 0);

const plain = await browser.newPage({ javaScriptEnabled: false, viewport: { width: 375, height: 812 } });
await plain.goto(`${base}/`, { timeout: 120000 });
is('with no script the phone menu stands open', await plain.locator('#mobile-menu').isVisible());
is('and its topics', await plain.locator('#mobile-menu .rail-sub').first().isVisible());
is('and a button that needs it is not shown', !(await plain.locator('[data-menu-button]').isVisible()));
await plain.locator('.top-pick summary').first().click();
is(
    'and the top bar still opens',
    await plain
        .locator('.top-pick')
        .first()
        .evaluate((el) => el.open),
);

await browser.close();
console.log(failed ? `${failed} failed` : 'all good');
process.exit(failed ? 1 : 0);
