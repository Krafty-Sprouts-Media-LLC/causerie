// The pictures in screenshots/ and icon.png, for the README and Teme's directory, from a running preview:
//   node tests/browser/preview.mjs     then     node tests/browser/screenshots.mjs
// Every story is made up (?demo in preview.php) and every picture is drawn here, so nothing of a real site is published.
import { mkdirSync, readFileSync } from 'node:fs';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { chromium } from 'playwright';

const base = process.env.CAUSERIE_URL ?? 'http://127.0.0.1:8211';
const theme = fileURLToPath(new URL('../../', import.meta.url));
const out = join(theme, 'screenshots');
mkdirSync(out, { recursive: true });

const draw = (wall, floor, things) =>
    `data:image/svg+xml,${encodeURIComponent(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800" width="1200" height="800"><rect width="1200" height="800" fill="${wall}"/><rect y="570" width="1200" height="230" fill="${floor}"/>${things}</svg>`)}`;
const bowl = (x, y, fill) =>
    `<ellipse cx="${x}" cy="${y}" rx="78" ry="20" fill="#fff"/><path d="M${x - 58} ${y - 28}h116q-6 40-58 40t-58-40z" fill="${fill}"/>`;
const pictures = {
    // A table, a pot and four bowls
    'The Case for': draw(
        '#ffd9a8',
        '#c9683f',
        `<circle cx="600" cy="150" r="190" fill="#ffe9c9"/><path d="M600 0v90" stroke="#5a2a1c" stroke-width="8"/><path d="M510 160q0-80 90-80t90 80z" fill="#2135d8"/><path d="M70 500h1060l50 60H20z" fill="#8a3f28"/><path d="M20 560h1160v44H20z" fill="#6f2f1d"/><rect x="440" y="300" width="320" height="190" rx="40" fill="#d8402f"/><rect x="420" y="284" width="360" height="40" rx="20" fill="#b32f22"/><circle cx="600" cy="268" r="20" fill="#5a2a1c"/><path d="M520 240q-26-36 0-72m80 60q-26-36 0-72m80 84q-26-36 0-72" stroke="#fff" stroke-width="12" fill="none" stroke-linecap="round" opacity=".8"/>${bowl(230, 510, '#2135d8')}${bowl(360, 535, '#f2b134')}${bowl(850, 535, '#2f8f6b')}${bowl(985, 510, '#2135d8')}<path d="M860 440q70-70 170-30l-20 50H880z" fill="#e0a04f"/>`,
    ),
    // A chair, a lamp and books
    'A Reading Corner': draw(
        '#cfe0ff',
        '#e7b98c',
        '<rect x="110" y="110" width="250" height="300" fill="#fff"/><path d="M126 126h101v268H126zm117 0h101v268H243z" fill="#9fc3f2"/><path d="M480 330q0-90 90-90h150q90 0 90 90v190H480z" fill="#e4572e"/><rect x="430" y="420" width="90" height="180" rx="42" fill="#c9431d"/><rect x="770" y="420" width="90" height="180" rx="42" fill="#c9431d"/><rect x="510" y="490" width="270" height="90" rx="26" fill="#f27a54"/><path d="M500 600v60m290-60v60" stroke="#4a2a1a" stroke-width="18"/><path d="M980 660V230" stroke="#22264a" stroke-width="12"/><path d="m900 240 44-130h72l44 130z" fill="#ffd45e"/><g><path d="M140 620h190v34H140z" fill="#2135d8"/><path d="M155 586h170v34H155z" fill="#f2b134"/><path d="M145 552h176v34H145z" fill="#2f8f6b"/></g>',
    ),
    // A cat on a sill at night
    'What Your Cat': draw(
        '#1c2359',
        '#3a3f86',
        '<circle cx="900" cy="190" r="100" fill="#ffe9a8"/><g fill="#ffe9a8"><circle cx="200" cy="140" r="7"/><circle cx="380" cy="250" r="5"/><circle cx="640" cy="110" r="7"/><circle cx="1060" cy="380" r="5"/></g><path d="M400 580q-20-210 130-250V210l66 54h70l66-54v150q120 60 100 220z" fill="#f08a4b"/><circle cx="594" cy="318" r="15" fill="#1c2359"/><circle cx="674" cy="318" r="15" fill="#1c2359"/><path d="m622 344 12 14 12-14z" fill="#1c2359"/><path d="M820 570q130 0 120-110" stroke="#f08a4b" stroke-width="42" fill="none" stroke-linecap="round"/>',
    ),
    // Tomato plants in pots
    'Tomatoes on': draw(
        '#d8f0e2',
        '#93c9a8',
        [220, 600, 980]
            .map(
                (x) =>
                    `<path d="M${x} 540V180" stroke="#2f7d4f" stroke-width="14"/><g fill="#3f9d64"><ellipse cx="${x - 64}" cy="260" rx="80" ry="40"/><ellipse cx="${x + 64}" cy="320" rx="80" ry="40"/><ellipse cx="${x - 60}" cy="400" rx="80" ry="40"/><ellipse cx="${x}" cy="180" rx="60" ry="44"/></g><g fill="#e23d2e"><circle cx="${x + 54}" cy="250" r="38"/><circle cx="${x - 76}" cy="334" r="42"/><circle cx="${x + 60}" cy="410" r="40"/></g><path d="M${x - 110} 520h220l-28 180H${x - 82}z" fill="#d9713f"/><path d="M${x - 122} 500h244v50H${x - 122}z" fill="#bd5a2b"/>`,
            )
            .join(''),
    ),
    // A train between hills
    'The Slow Train': draw(
        '#bfe3f5',
        '#7fb069',
        '<circle cx="960" cy="160" r="80" fill="#ffd45e"/><path d="M0 570 260 270l220 300zM340 570 680 210l360 360z" fill="#5c8f86"/><path d="M800 570l240-220 260 220z" fill="#79a89f"/><rect y="610" width="1200" height="14" fill="#4a3b2c"/><rect x="90" y="450" width="300" height="140" rx="20" fill="#2135d8"/><rect x="410" y="450" width="300" height="140" rx="20" fill="#2135d8"/><path d="M730 450h230q90 0 110 140H730z" fill="#2135d8"/><g fill="#fff"><path d="M120 480h70v50h-70zm90 0h70v50h-70zm90 0h60v50h-60zM440 480h70v50h-70zm90 0h70v50h-70zm90 0h60v50h-60zM760 480h70v50h-70zm90 0h100q30 0 44 50H850z"/></g><g fill="#22264a"><circle cx="160" cy="596" r="24"/><circle cx="320" cy="596" r="24"/><circle cx="480" cy="596" r="24"/><circle cx="640" cy="596" r="24"/><circle cx="800" cy="596" r="24"/><circle cx="980" cy="596" r="24"/></g>',
    ),
    // A bed under a window
    'How to Sleep': draw(
        '#e6defc',
        '#b7a4ea',
        '<rect x="420" y="70" width="360" height="230" fill="#fff"/><path d="M436 86h156v198H436zm172 0h156v198H608z" fill="#2b2f6b"/><circle cx="690" cy="160" r="34" fill="#ffe9a8"/><rect x="200" y="330" width="800" height="200" rx="34" fill="#6b4fc4"/><rect x="200" y="480" width="800" height="190" rx="20" fill="#fff"/><rect x="270" y="410" width="280" height="110" rx="44" fill="#f7f3ff"/><rect x="650" y="410" width="280" height="110" rx="44" fill="#f7f3ff"/><path d="M200 540q200 70 400 0t400 0v140H200z" fill="#f2b134"/>',
    ),
    // Two mugs and a jar of coins
    'A Money Talk': draw(
        '#fff0c2',
        '#e3b04b',
        '<rect x="480" y="230" width="240" height="370" rx="50" fill="#fff" opacity=".85"/><rect x="500" y="200" width="200" height="50" rx="16" fill="#2135d8"/><g fill="#e59a1c" stroke="#b8740c" stroke-width="6"><ellipse cx="560" cy="560" rx="54" ry="20"/><ellipse cx="640" cy="560" rx="54" ry="20"/><ellipse cx="600" cy="525" rx="54" ry="20"/><ellipse cx="560" cy="490" rx="54" ry="20"/><ellipse cx="642" cy="485" rx="54" ry="20"/><ellipse cx="600" cy="450" rx="54" ry="20"/></g><path d="M170 420h190v130q0 60-60 60h-70q-60 0-60-60z" fill="#e4572e"/><path d="M360 450q70 0 70 50t-74 56" fill="none" stroke="#e4572e" stroke-width="24"/><path d="M840 420h190v130q0 60-60 60h-70q-60 0-60-60z" fill="#2f8f6b"/><path d="M840 450q-70 0-70 50t74 56" fill="none" stroke="#2f8f6b" stroke-width="24"/>',
    ),
    // Tables in a street, with bunting
    'The Street': draw(
        '#bfe0ff',
        '#c7ccd6',
        `${[
            [40, '#f27a54'],
            [330, '#ffd45e'],
            [620, '#7fb069'],
            [910, '#e58fb0'],
        ]
            .map(
                ([x, fill]) =>
                    `<path d="M${x} 210h250v360H${x}z" fill="${fill}"/><path d="M${x - 14} 214 ${x + 125} 90l139 124z" fill="#5a2a1c"/><path d="M${x + 36} 270h60v80h-60zm118 0h60v80h-60z" fill="#fff"/><rect x="${x + 95}" y="420" width="62" height="150" rx="8" fill="#22264a"/>`,
            )
            .join(
                '',
            )}<path d="M0 150q300 130 600 0t600 0" fill="none" stroke="#22264a" stroke-width="5"/><path d="M80 560h1040l40 80H40z" fill="#fff"/><path d="M40 640h1120v26H40z" fill="#dfe3ec"/>${[200, 400, 600, 800, 1000].map((x, i) => bowl(x, 606, ['#2135d8', '#e4572e', '#2f8f6b', '#f2b134', '#2135d8'][i])).join('')}`,
    ),
};

const browser = await chromium.launch().catch(() => chromium.launch({ channel: 'chrome' }));
const phone = { width: 390, height: 844 };
const shots = [
    { name: 'front', at: '/' },
    { name: 'explore', at: '/', to: '.region-long-read' },
    { name: 'article', at: '/different-types-of-goths-style/' },
    { name: 'section', at: '/category/animals/' },
    { name: 'languages', at: '/', query: '&versions=12', open: true },
    { name: 'phone', at: '/', size: phone },
];
const only = process.argv[2]?.split(',');
for (const { name, at, to, open, query = '', size = { width: 1280, height: 960 } } of shots) {
    if (only && !only.includes(name)) continue;
    const page = await browser.newPage({
        viewport: size,
        deviceScaleFactor: size === phone ? 2 : 1,
        reducedMotion: 'reduce',
    });
    await page.goto(`${base}${at}?demo${query}`, { waitUntil: 'load', timeout: 120000 });
    const missing = await page.evaluate(async (pictures) => {
        // The site's own name, wherever the page prints it.
        const own = document.querySelector('.wordmark').textContent.trim();
        const texts = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
        while (texts.nextNode()) texts.currentNode.data = texts.currentNode.data.replaceAll(own, 'Causerie');
        // The made-up site's number of stories, not balafama's.
        const count = document.querySelector('[data-template=latest] > header p.meta');
        if (count) count.textContent = '128 stories';
        const missing = [];
        for (const image of document.querySelectorAll('main img')) {
            const title = image.closest('.story, article')?.querySelector('.hed')?.textContent.trim();
            const found = Object.entries(pictures).find(([start]) => title?.startsWith(start));
            if (!found) {
                missing.push(title ?? image.outerHTML.slice(0, 80));
                image.remove();
                continue;
            }
            image
                .closest('picture')
                ?.querySelectorAll('source')
                .forEach((source) => source.remove());
            image.removeAttribute('srcset');
            image.removeAttribute('sizes');
            image.loading = 'eager';
            image.src = found[1];
            await image.decode();
        }
        await document.fonts.ready;
        return missing;
    }, pictures);
    if (missing.length) throw new Error(`${name}: no drawing for ${missing.join(', ')}`);
    if (open) await page.locator('.top-pick').last().locator('summary').click();
    if (to)
        await page.evaluate(
            (to) => scrollTo(0, document.querySelector(to).getBoundingClientRect().top - 40),
            to,
        );
    await page.waitForTimeout(200);
    await page.screenshot({ path: join(out, `${name}.png`) });
    await page.close();
    console.log(name);
}
const page = await browser.newPage({ viewport: { width: 512, height: 512 } });
await page.setContent(
    `<style>body{margin:0}svg{display:block}</style>${readFileSync(join(theme, 'icon.svg'), 'utf8')}`,
);
await page.screenshot({ path: join(theme, 'icon.png'), omitBackground: true });
await browser.close();
