// The version is the same everywhere: node tests/version.mjs
// With a tag, as the release does it: node tests/version.mjs v1.2.3 > notes.md
// That also asks for a dated heading, and prints the version's changelog as the release's notes.
import { gzipSync } from 'node:zlib';
import { readdirSync, readFileSync } from 'node:fs';

const read = (path) => readFileSync(new URL(`../${path}`, import.meta.url), 'utf8').replace(/\r\n/g, '\n');
const problems = [];
const { version } = JSON.parse(read('teme-theme.json'));
const [, heading, rest] = read('CHANGELOG.md').match(/^## (.+)\n([\s\S]*?)(?=\n## |$(?![\s\S]))/m) ?? [];
if (!heading?.startsWith(`${version} - `))
    problems.push(`teme-theme.json says ${version}; the changelog starts at "${heading}".`);

// Teme reads an uploaded ZIP's version from composer.json, and refuses one without it.
const packaged = JSON.parse(read('composer.json')).version;
if (packaged !== version) problems.push(`composer.json says ${packaged}; teme-theme.json says ${version}.`);

const tag = process.argv[2];
if (tag) {
    if (tag !== `v${version}`) problems.push(`The tag is ${tag}; teme-theme.json says ${version}.`);
    if (!/ - \d{2}\/\d{2}\/\d{4}$/.test(heading ?? ''))
        problems.push(`The changelog heading "${heading}" has no date.`);
}

// Teme's budgets for a theme, compressed.
const assets = new URL('../public/build/assets/', import.meta.url);
for (const [kind, most] of [
    ['css', 15],
    ['js', 20],
]) {
    const size = readdirSync(assets)
        .filter((name) => name.endsWith(`.${kind}`))
        .reduce((sum, name) => sum + gzipSync(readFileSync(new URL(name, assets))).length, 0);
    if (size > most * 1024)
        problems.push(`The ${kind} is ${(size / 1024).toFixed(1)} KB; the most is ${most} KB.`);
}

if (problems.length) {
    console.error(problems.join('\n'));
    process.exit(1);
}
console.log(tag ? rest.trim() : `${version}: the manifest, the changelog and the budgets agree.`);
