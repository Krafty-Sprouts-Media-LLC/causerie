// Every word the views print is in every language file, and no file holds a word nothing prints: node tests/words.mjs
import { readdirSync, readFileSync } from 'node:fs';

const root = new URL('../', import.meta.url);
const read = (path) => readFileSync(new URL(path, root), 'utf8');
const used = new Set();
for (const entry of readdirSync(new URL('views/', root), { recursive: true })) {
    if (!entry.endsWith('.php')) continue;
    for (const [, , word] of read(`views/${entry.replaceAll('\\', '/')}`).matchAll(
        /\b(__|trans_choice)\(\s*'((?:[^'\\]|\\.)*)'/g,
    ))
        used.add(word.replaceAll("\\'", "'"));
}
let wrong = 0;
for (const file of readdirSync(new URL('lang/', root))) {
    const words = JSON.parse(read(`lang/${file}`));
    const missing = [...used].filter((word) => !(word in words));
    const unused = Object.keys(words).filter((word) => !used.has(word));
    // A translation keeps the marks its English has, such as :name.
    const marks = (text) => [...new Set(text.match(/:[a-z]+/g) ?? [])].sort().join();
    const broken = Object.entries(words)
        .filter(([en, own]) => marks(en) !== marks(own))
        .map(([en]) => en);
    wrong += missing.length + unused.length + broken.length;
    console.log(
        `${file}: ${missing.length} missing, ${unused.length} unused, ${broken.length} with lost marks`,
    );
    if (process.argv.includes('--list')) console.log({ missing, unused, broken });
}
console.log(`${used.size} words`);
process.exit(wrong ? 1 : 0);
