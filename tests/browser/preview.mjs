// balafama wearing Causerie, to look at while building: node tests/browser/preview.mjs, then open the address it prints.
// Read-only (see preview.php). Ctrl+C stops it. CAUSERIE_PORT, TEME_ROOT and PHP_BIN change where it runs and with what.
import { spawn } from 'node:child_process';
import { existsSync } from 'node:fs';
import { homedir } from 'node:os';
import { join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const here = fileURLToPath(new URL('./', import.meta.url));
const root = resolve(process.env.TEME_ROOT ?? join(here, '../../../../..'));
const port = Number(process.env.CAUSERIE_PORT ?? 8211);
const herd = join(homedir(), '.config/herd/bin/php84/php.exe');
const php = process.env.PHP_BIN ?? (existsSync(herd) ? herd : 'php');

if (!existsSync(join(root, 'artisan'))) {
    console.error(`No Teme at ${root}. Set TEME_ROOT.`);
    process.exit(2);
}
const preview = spawn(
    php,
    ['-d', 'max_execution_time=180', '-S', `127.0.0.1:${port}`, join(here, 'preview.php')],
    { cwd: here, env: { ...process.env, TEME_ROOT: root }, stdio: 'inherit' },
);
process.on('exit', () => preview.kill());
process.on('SIGINT', () => process.exit(0));
preview.on('exit', (code) => process.exit(code ?? 0));
console.log(`http://127.0.0.1:${port}/`);
