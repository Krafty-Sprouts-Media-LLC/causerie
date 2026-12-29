<?php

// balafama wearing Causerie, to look at while building: node tests/browser/preview.mjs starts it. Read-only, GET only.
// The active theme, the menus, the settings and the languages are set in this process's memory, never saved, and the
// page cache is off. ?lang=fr or ?lang=ar words and turns the page (the stories stay as balafama has them); ?versions=1
// leaves the page one language, ?versions=12 gives it twelve. ?set=key:value,... tries settings; ?bare leaves the
// made-up menus and regions out. ?demo swaps every story for a made-up one, for the pictures in screenshots/.
// ?social drops the Follow icons menu and gives the site social links; ?feed drops both; ?old hides from the theme what
// Teme 1.23 did not have.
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
    $old = isset($_GET['old']);
    $link = fn (string $label, string $url, array $children = [], ?string $words = null): array => ['label' => $label, 'url' => $url, 'current' => false, 'opensNewTab' => false, 'heading' => false, 'children' => $children] + ($old ? [] : ['network' => App\Domain\Menus\SocialNetwork::of($url), 'description' => $words]);
    $es = $spanish && preg_match('#^/es(/|$)#', (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)) === 1;
    $terms = Illuminate\Support\Facades\DB::table('terms')->where('taxonomy', 'category')->whereNull('parent_id')->when($spanish, fn ($query) => $es ? $query->where('language', 'es')->where('published_count', '>', 0) : $query->whereNull('language')->whereIn('slug', ['features', 'animals', 'health', 'lifestyle', 'entertainment-en']))->orderBy('id')->limit(7)->get(['name', 'slug']);
    $sections = $terms->map(fn ($term): array => $link($term->name, ($es ? '/es' : '').'/category/'.$term->slug.'/'))->all();
    if ($sections !== []) {
        $sections[0]['children'] = [$link('First topic', '#one'), $link('Second topic', '#two')];
    }
    $demo = isset($_GET['demo']);
    if ($demo) {
        $sections = array_map(fn (string $name): array => $link($name, '#'.$name), ['House & Home', 'Food', 'Garden', 'Pets', 'Wellbeing', 'Travel', 'Money']);
        $sections[0]['children'] = [$link('Small spaces', '#small'), $link('Repairs', '#repairs')];
        // Core gives a template its page after creating it, so a composer, which runs as it is drawn, sees it first.
        Illuminate\Support\Facades\View::composer('theme::templates.*', fn ($view) => $view->with('page', demo($view->getData()['page'])));
    }
    $slots = [
        'primary' => ['label' => 'p', 'tree' => $sections],
        'network' => ['label' => 'n', 'tree' => [$link('Krafty Sprouts Media | Our company', 'https://example.com/1'), $link('Homequirer', 'https://example.com/2', [], 'Home and lifestyle'), $link('Inquiral | Answers and explainers', 'https://example.com/3'), $link('Bingegy', 'https://example.com/4')]],
        'footer' => ['label' => 'f', 'tree' => $es ? [$link('Contacto', '/es/contact-2/')] : [$link('About', '/about-2/'), $link('Disclosure', '/disclosure/'), $link('Contact', '/contact/'), $link('Privacy', '/privacy/')]],
        'social' => ['label' => 's', 'tree' => [$link('Facebook', 'https://facebook.com/example'), $link('X', 'https://x.com/example'), $link('Pinterest', 'https://www.pinterest.com/example/'), $link('YouTube', 'https://youtu.be/example')]],
    ];
    if (isset($_GET['social']) || isset($_GET['feed'])) {
        unset($slots['social']);
        $app->when(App\Domain\Site\SocialLinks::class)->needs(Teme\Contracts\Settings\SettingsReader::class)->give(fn () => new class(isset($_GET['social']) ? [['url' => 'https://bsky.app/profile/example.com', 'name' => ''], ['url' => 'https://www.tiktok.com/@example', 'name' => 'Our videos'], ['url' => 'https://example.org/club', 'name' => 'The club']] : []) implements Teme\Contracts\Settings\SettingsReader
        {
            public function __construct(private array $links) {}

            public function group(string $group): array
            {
                return ['social_links' => $this->links];
            }

            public function get(string $group, string $key): mixed
            {
                return $this->links;
            }

            public function string(string $group, string $key): string
            {
                return '';
            }

            public function int(string $group, string $key): int
            {
                return 0;
            }

            public function bool(string $group, string $key): bool
            {
                return false;
            }

            public function stringList(string $group, string $key): array
            {
                return [];
            }
        });
    }
    if ($old) {
        $app->extend(App\Domain\Themes\CoreComposers\SiteComposer::class, fn ($own) => new class($own) implements Teme\Contracts\Themes\ViewComposer
        {
            private static ?object $site = null;

            public function __construct(private object $own) {}

            public function views(): array
            {
                return $this->own->views();
            }

            public function with(Teme\Contracts\Themes\ViewContext $context): array
            {
                $given = $this->own->with($context);
                self::$site ??= (object) array_intersect_key(get_object_vars($given['site']), array_flip(['name', 'tagline', 'url', 'locale', 'language', 'year']));

                return ['site' => self::$site] + $given;
            }
        });
    }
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
    Illuminate\Support\Facades\View::creator('theme::*', function ($view) use ($app, $slots, $names, $lang, $spanish, $demo): void {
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
        if ($demo) {
            static $drawing = false;
            if (! $drawing) {
                $drawing = true;
                $list = fn (string $heading, array $items): array => $region(view('theme::cards.featured-posts', ['heading' => $heading, 'items' => $items, 'images' => true])->render());
                $stories = demo_stories();
                $made = ['home-long-read' => $list('The long read', [$stories[7]]), 'home-most-read' => $list('Most read', array_slice($stories, 1, 5))];
                (fn () => $this->drawn = $made + $this->drawn)->call($regions);
            }

            return;
        }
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
/** Made-up stories. Their pictures are drawn by screenshots.mjs. */
function demo_stories(): array
{
    static $stories = null;
    if ($stories !== null) {
        return $stories;
    }
    $v = 'App\\Domain\\Site\\ViewModels\\';
    $picture = Illuminate\Support\Facades\DB::table('media')->whereIn('mime_type', ['image/jpeg', 'image/png', 'image/webp'])->orderBy('id')->value('id') ?? throw new RuntimeException('The pictures need one image in the media library.');
    $image = new ($v.'ImageRef')(id: $picture, alt: 'A drawing', decorative: false, caption: 'Sunday supper, with room for one more.', credit: 'Drawing: Causerie');

    return $stories = array_map(fn (array $s) => new ($v.'ListingItem')(title: $s[0], url: '/#story', standfirst: $s[2], kicker: new ($v.'TermLink')($s[1], '/#section', 'category'), authors: [new ($v.'Person')($s[3], '/#writer', 'Writes about kitchens, neighbours and the small habits that hold a week together.')], published: new DateTimeImmutable('2026-12-'.$s[4]), publishedText: 'December '.$s[4].', 2026', image: $image, type: 'post', readingMinutes: $s[5]), [
        ['The Case for a Very Long Sunday Supper', 'Food', 'One pot, no phones and nowhere to be. How a slow meal became the best part of our week.', 'Nora Vale', 21, 9],
        ['A Reading Corner in a Room With No Corner to Spare', 'House & Home', 'A chair, a lamp and one square metre are enough.', 'Tobi Marsh', 20, 5],
        ['What Your Cat Is Really Saying at Five in the Morning', 'Pets', 'It is not always breakfast.', 'Ines Rocha', 19, 6],
        ['Tomatoes on a Balcony, From Seed to Salad', 'Garden', 'Six pots, a sunny rail and a little patience.', 'Sam Okoye', 18, 7],
        ['The Slow Train Is the Holiday', 'Travel', 'Leave the timetable loose and look out of the window.', 'Nora Vale', 17, 8],
        ['How to Sleep When the Neighbours Do Not', 'Wellbeing', 'Four fixes that cost less than new windows.', 'Ada Lind', 16, 4],
        ['A Money Talk That Does Not End in a Row', 'Money', 'Pick a time, bring tea and start with what went well.', 'Tobi Marsh', 15, 5],
        ['The Street That Eats Together', 'Food', 'Every August, forty households carry their tables outside. We asked how it started, who brings the chairs and why nobody has ever gone home early.', 'Ines Rocha', 14, 18],
    ]);
}
/** The page with the made-up stories in place of the site's own. */
function demo(object $page): object
{
    $v = 'App\\Domain\\Site\\ViewModels\\';
    $stories = demo_stories();
    $with = fn (object $from, array $new): object => new ($from::class)(...[...array_filter(get_object_vars($from), fn (string $k): bool => ! in_array($k, ['siblings', 'previous', 'next', 'blocks'], true), ARRAY_FILTER_USE_KEY), ...$new]);
    $one = new ($v.'Pagination')(1, 1, null, null, '/');
    $body = '<p>It began because the oven was already on. There was a pot of beans, a loaf that needed eating and a friend at the door with a bag of oranges. Nobody had planned a supper, and nobody left before ten.</p><p>We have done it nearly every Sunday since. The food is plain. The table is too small. The rule is only that no one is in a hurry.</p><h2 id="one-pot">Start with one pot</h2><p>Choose something that is better for waiting: a stew, a pot of beans, a tray of roots. It should be happy on a low heat while people talk.</p><blockquote><p>The best guest is the one who starts slicing the bread.</p></blockquote><h2 id="ask">Ask for one thing each</h2><p>People like to be useful. Ask one for bread, one for fruit and one for a story.</p><h2 id="end">Let it end by itself</h2><p>Put the kettle on, leave the plates and see who stays.</p>';
    $headings = [['level' => 2, 'text' => 'Start with one pot', 'id' => 'one-pot'], ['level' => 2, 'text' => 'Ask for one thing each', 'id' => 'ask'], ['level' => 2, 'text' => 'Let it end by itself', 'id' => 'end']];
    $first = $stories[0];

    return match (true) {
        $page instanceof App\Domain\Site\ViewModels\LatestView => new ($page::class)($first, [], $with($page->feed, ['items' => array_slice($stories, 1, 6), 'pagination' => $one, 'sorts' => null]), null),
        $page instanceof App\Domain\Site\ViewModels\ArticleView => $with($page, ['title' => $first->title, 'standfirst' => $first->standfirst, 'kicker' => $first->kicker, 'authors' => $first->authors, 'published' => $first->published, 'publishedText' => $first->publishedText, 'updated' => null, 'updatedText' => null, 'readingMinutes' => 9, 'lead' => $first->image, 'leadIsFeatured' => true, 'bodyHtml' => $body, 'headings' => $headings, 'tags' => [], 'fields' => [], 'fieldViews' => [], 'comments' => null, 'breadcrumbs' => [new ($v.'Crumb')('Home', '/'), new ($v.'Crumb')('Food', '/#section'), new ($v.'Crumb')($first->title, '/#story')], 'related' => []]),
        $page instanceof App\Domain\Site\ViewModels\ListingView && $page->search === null => $with($page, ['subject' => new ($v.'Subject')('term', 'House & Home', 'Small rooms, old walls and the people who live between them.', url: '/#section', taxonomy: 'category'), 'items' => array_slice($stories, 1, 6), 'pagination' => $one, 'total' => 6, 'sorts' => null, 'breadcrumbs' => null, 'introHtml' => null]),
        default => $page,
    };
}
$app->handleRequest(Illuminate\Http\Request::capture());
