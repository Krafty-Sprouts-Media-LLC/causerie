<?php

// balafama wearing Causerie, to look at while building: node tests/browser/preview.mjs starts it. Read-only, GET only.
// The active theme, the menus, the settings and the languages are set in this process's memory, never saved, and the
// page cache is off. ?lang=fr or ?lang=ar words and turns the page (the stories stay as balafama has them); ?versions=1
// leaves the page one language, ?versions=12 gives it twelve. ?set=key:value,... tries settings; ?bare leaves the
// made-up menus and regions out.
//
// CAUSERIE_SPANISH=1 node tests/browser/preview.mjs gives it two real languages instead: balafama's Spanish stories are
// marked as Spanish and moved to /es/ inside a database transaction that is always rolled back, and Teme does the rest.
// Caches, sessions and jobs stay in memory, so nothing of it reaches balafama. It uses Teme's own classes, so a Teme update may break it. It never ships.
$root = getenv('TEME_ROOT') ?: throw new RuntimeException('Start it with tests/browser/preview.mjs.');
$theme = dirname(__DIR__, 2);
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if ($_SERVER['REQUEST_METHOD'] !== 'GET' || str_contains($path, '..')) {
    http_response_code(405);

    return;
}
$file = match (true) {
    str_starts_with($path, '/themes/causerie/') => $theme.'/public/'.substr($path, 17),
    str_starts_with($path, '/storage/') => $root.'/storage/app/public/'.substr($path, 9),
    default => $root.'/public'.$path,
};
if ($path !== '/' && is_file($file) && ! str_ends_with($file, '.php')) {
    $types = ['css' => 'text/css', 'js' => 'text/javascript', 'woff2' => 'font/woff2', 'webp' => 'image/webp', 'avif' => 'image/avif', 'svg' => 'image/svg+xml', 'png' => 'image/png', 'jpg' => 'image/jpeg'];
    header('Content-Type: '.($types[pathinfo($file, PATHINFO_EXTENSION)] ?? 'application/octet-stream'));
    readfile($file);

    return;
}
$spanish = getenv('CAUSERIE_SPANISH') === '1';
$alone = $spanish ? ['CACHE_STORE' => 'array', 'SESSION_DRIVER' => 'array', 'QUEUE_CONNECTION' => 'null'] : [];
foreach (['TEME_THEME_PATHS' => $theme, 'PAGE_CACHE_ENABLED' => 'false', 'APP_URL' => 'http://'.$_SERVER['HTTP_HOST']] + $alone as $key => $value) {
    putenv("$key=$value");
    $_ENV[$key] = $_SERVER[$key] = $value;
}
chdir($root.'/public');
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $root.'/public/index.php';
define('LARAVEL_START', microtime(true));
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
if ($spanish) {
    // Before anything reads the database, and never committed: closing the connection would undo it too.
    $app->booting(function (): void {
        $db = Illuminate\Support\Facades\DB::connection();
        if (config('cache.default') !== 'array') {
            throw new RuntimeException('The cache must stay in memory.');
        }
        $db->beginTransaction();
        register_shutdown_function(fn () => $db->rollBack(0));
        $db->unprepared(<<<'SQL'
            SET LOCAL lock_timeout = '5s';
            INSERT INTO settings (group_key, overrides, version) VALUES ('languages', '{"others":["es"],"prefixes":[{"name":"es","value":"es"}],"hidden":[]}', 1);
            CREATE TEMP TABLE spanish ON COMMIT DROP AS
                SELECT c.id::text AS id, 'content' AS kind FROM import_map m JOIN contents c ON c.id = m.teme_id
                    WHERE m.object_type = 'post' AND ltrim(m.facts->>'path', '/') LIKE 'es/%' AND (c.type = 'post' OR c.slug = 'contact-2')
                UNION SELECT id::text, 'term' FROM terms WHERE slug ~ '-es$';
            DELETE FROM paths WHERE path IN (SELECT 'es/' || p.path FROM paths p JOIN spanish s ON s.id = p.target_id AND s.kind = p.target_type WHERE p.is_current);
            UPDATE paths p SET path = 'es/' || p.path FROM spanish s WHERE s.id = p.target_id AND s.kind = p.target_type AND p.is_current;
            UPDATE contents SET language = 'es' WHERE id IN (SELECT id FROM spanish WHERE kind = 'content');
            UPDATE terms SET language = 'es' WHERE id IN (SELECT id FROM spanish WHERE kind = 'term');
            UPDATE contents SET translation_group = '01aaaaaaaaaaaaaaaaaaaaaaa1' WHERE slug IN ('different-types-of-goths-style', 'de-goth-tradicional-a-pastel-goth-27-estilos-que-definen-la-cultura-oscura');
            UPDATE contents SET translation_group = '01aaaaaaaaaaaaaaaaaaaaaaa2' WHERE type = 'page' AND slug IN ('contact', 'contact-2');
            UPDATE terms SET translation_group = '01aaaaaaaaaaaaaaaaaaaaaaa3' WHERE taxonomy = 'category' AND slug IN ('features', 'features-es');
            UPDATE terms SET translation_group = '01aaaaaaaaaaaaaaaaaaaaaaa4' WHERE taxonomy = 'category' AND slug IN ('animals', 'pet-animals-es');
            SQL);
    });
}
$app->booted(function ($app) use ($spanish): void {
    $app->resolving(App\Domain\Themes\ActiveTheme::class, function ($active) use ($app): void {
        $causerie = $app->make(App\Domain\Themes\ThemeRegistry::class)->find('causerie');
        (fn () => [$this->read, $this->theme] = [true, $causerie])->call($active);
        (fn () => $this->point())->call($active);
    });
    $names = ['en' => 'English', 'fr' => 'Français', 'ar' => 'العربية', 'de' => 'Deutsch', 'es' => 'Español', 'hi' => 'हिन्दी', 'it' => 'Italiano', 'ja' => '日本語', 'nl' => 'Nederlands', 'pl' => 'Polski', 'pt-BR' => 'Português (Brasil)', 'tr' => 'Türkçe'];
    $lang = isset($names[$_GET['lang'] ?? '']) ? $_GET['lang'] : 'en';
    $locale = str_replace('-', '_', $lang);
    if ($spanish) {
        $lang = 'en';
    }
    if ($lang !== 'en') {
        $app->setLocale($locale);
        $app->make('events')->listen(Illuminate\Foundation\Events\LocaleUpdated::class, function ($event) use ($app, $locale): void {
            if ($event->locale !== $locale) {
                $app->setLocale($locale);
            }
        });
    }
    $link = fn (string $label, string $url, array $children = []): array => ['label' => $label, 'url' => $url, 'current' => false, 'opensNewTab' => false, 'heading' => false, 'network' => null, 'children' => $children];
    $es = $spanish && preg_match('#^/es(/|$)#', (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)) === 1;
    $terms = Illuminate\Support\Facades\DB::table('terms')->where('taxonomy', 'category')->whereNull('parent_id')->when($spanish, fn ($query) => $es ? $query->where('language', 'es')->where('published_count', '>', 0) : $query->whereNull('language')->whereIn('slug', ['features', 'animals', 'health', 'lifestyle', 'entertainment-en']))->orderBy('id')->limit(7)->get(['name', 'slug']);
    $sections = $terms->map(fn ($term): array => $link($term->name, ($es ? '/es' : '').'/category/'.$term->slug.'/'))->all();
    if ($sections !== []) {
        $sections[0]['children'] = [$link('First topic', '#one'), $link('Second topic', '#two')];
    }
    $slots = [
        'primary' => ['label' => 'p', 'tree' => $sections],
        'network' => ['label' => 'n', 'tree' => [$link('Krafty Sprouts Media | Our company', 'https://example.com/1'), $link('Homequirer | Home and lifestyle', 'https://example.com/2'), $link('Inquiral | Answers and explainers', 'https://example.com/3'), $link('Bingegy', 'https://example.com/4')]],
        'footer' => ['label' => 'f', 'tree' => $es ? [$link('Contacto', '/es/contact-2/')] : [$link('About', '/about-2/'), $link('Disclosure', '/disclosure/'), $link('Contact', '/contact/'), $link('Privacy', '/privacy/')]],
        'social' => ['label' => 's', 'tree' => [$link('Facebook', 'https://facebook.com/example'), $link('X', 'https://x.com/example'), $link('Pinterest', 'https://www.pinterest.com/example/')]],
    ];
    // The site has every language below, for the parts of Teme that ask which languages there are.
    $spanish || $app->when(App\Domain\Languages\SiteLanguages::class)->needs(Teme\Contracts\Settings\SettingsReader::class)->give(fn () => new class($app->make(App\Domain\Settings\SettingsRepository::class), array_slice(array_keys($names), 1)) implements Teme\Contracts\Settings\SettingsReader
    {
        public function __construct(private Teme\Contracts\Settings\SettingsReader $own, private array $others) {}

        public function group(string $group): array
        {
            return $this->own->group($group);
        }

        public function get(string $group, string $key): mixed
        {
            return $group === 'languages' && $key === 'prefixes' ? array_map(fn (string $tag): array => ['name' => $tag, 'value' => strtolower($tag)], $this->others) : $this->own->get($group, $key);
        }

        public function string(string $group, string $key): string
        {
            return $this->own->string($group, $key);
        }

        public function int(string $group, string $key): int
        {
            return $this->own->int($group, $key);
        }

        public function bool(string $group, string $key): bool
        {
            return $this->own->bool($group, $key);
        }

        public function stringList(string $group, string $key): array
        {
            return $group !== 'languages' ? $this->own->stringList($group, $key) : ($key === 'others' ? $this->others : []);
        }
    });
    Illuminate\Support\Facades\View::creator('theme::*', function ($view) use ($app, $slots, $names, $lang, $spanish): void {
        // The page is worded in $lang while the stories stay the ones balafama has. Teme keeps a page's versions once it
        // has found them, so they are found first and these take their place.
        $spanish || (fn () => $this->tag = $lang)->call($app->make(App\Domain\Languages\PageLanguage::class));
        static $found = null;
        if ($found === null && ! $spanish) {
            $found = $app->make(App\Domain\Site\Alternates::class);
            $found->current();
            $many = array_keys(array_slice($names, 0, max(1, (int) ($_GET['versions'] ?? 3)), true));
            $versions = count($many) < 2 ? [] : array_map(fn (string $tag): App\Domain\Site\ViewModels\Alternate => new App\Domain\Site\ViewModels\Alternate($tag, $names[$tag], url('/?lang='.$tag), $tag === $lang, $tag === 'en'), $many);
            (fn () => $this->alternates = $versions)->call($found);
        }
        if (isset($_GET['bare'])) {
            return;
        }
        (fn () => $this->slots ??= $slots)->call($app->make(App\Domain\Menus\SlotMenus::class));
        $design = $app->make(App\Domain\Design\SiteDesign::class);
        $design->themeSettings();
        $tried = ['publisher' => 'Krafty Sprouts Media'];
        foreach (array_filter(explode(',', $_GET['set'] ?? '')) as $pair) {
            [$key, $value] = array_pad(explode(':', $pair, 2), 2, '');
            $tried[$key] = match ($value) {
                'on' => true, 'off' => false, default => $value
            };
        }
        (fn () => $this->themeSettings = $tried + $this->themeSettings)->call($design);
        $region = fn (string $html): array => ['html' => $html, 'before' => '', 'after' => '', 'start' => '', 'end' => '', 'undeclared' => false, 'minWidth' => null];
        $box = fn (int $w, int $h): array => $region('<span style="display:grid;place-items:center;width:'.$w.'px;max-width:100%;aspect-ratio:'.$w.'/'.$h.';margin:auto;background:#f2f3f7">'.$w.' × '.$h.'</span>');
        $regions = $app->make(App\Domain\Regions\Regions::class);
        $made = ['ad-leaderboard' => $box(728, 90), 'ad-in-feed' => $box(970, 250), 'ad-rectangle' => $box(336, 280), 'ad-in-article' => $box(300, 250), 'ad-half-page' => $box(300, 600), 'newsletter' => $region('<form><input type="email" aria-label="Email"><button type="submit">Sign up</button></form>')];
        $card = fn (int $id, ?string $heading, int $count): array => ['type' => 'featured-posts', 'attrs' => ['id' => sprintf('01J%023d', $id), 'heading' => $heading, 'source' => 'latest', 'items' => [], 'type' => 'post', 'termId' => null, 'count' => $count, 'images' => true]];
        foreach (['home-long-read' => [$card(1, 'The long read', 1)], 'home-most-read' => [$card(2, 'Most read', 5)]] as $name => $cards) {
            $key = App\Domain\Regions\RegionDeclarations::slug('causerie', $name).'|'.$app->make(App\Domain\Languages\PageLanguage::class)->stored();
            (fn () => $this->documents[$key] = ['type' => 'doc', 'content' => $cards])->call($regions);
        }
        (fn () => $this->drawn = $made + $this->drawn)->call($regions);
    });
    // An article's own language is the story's, which is English here, so the page it sends is turned to $lang.
    $app->make('events')->listen(Illuminate\Foundation\Http\Events\RequestHandled::class, function ($event) use ($lang): void {
        if ($lang !== 'en' && is_string($html = $event->response->getContent())) {
            $event->response->setContent(preg_replace('/(<html[^>]*?) lang="[^"]*" dir="[^"]*"/', '$1 lang="'.$lang.'" dir="'.($lang === 'ar' ? 'rtl' : 'ltr').'"', $html, 1));
        }
    });
    $draw = fn (string $kind, object $model, int $status) => App\Http\Site\PublicPage::render(new App\Domain\Themes\ViewIntent($kind), $model, $status);
    $app->make('router')->middleware('web')->get('/_try/{what}', fn (string $what) => $what === 'password'
        ? $draw('protected', new App\Domain\Site\ViewModels\ProtectedView('Notes for subscribers', 'post', '/_try/password', null), 200)
        : $draw('error', new App\Domain\Site\ViewModels\ErrorView(503), 503));
});
$app->handleRequest(Illuminate\Http\Request::capture());
