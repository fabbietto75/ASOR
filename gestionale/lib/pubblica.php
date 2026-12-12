<?php
declare(strict_types=1);
/* Pubblicazione degli articoli approvati sul sito (ASOR o CEDIM) e ritiro.
   Scrive i file della pagina, aggiorna l'elenco degli articoli correlati e la sitemap. */

function pub_root(): string
{
    return dirname(G_ROOT);
}

function pub_slug(string $t): string
{
    $t = mb_strtolower($t);
    $t = strtr($t, ['à' => 'a', 'á' => 'a', 'è' => 'e', 'é' => 'e', 'ì' => 'i', 'í' => 'i', 'ò' => 'o', 'ó' => 'o', 'ù' => 'u', 'ú' => 'u', '’' => '-', "'" => '-']);
    $t = preg_replace('/[^a-z0-9]+/', '-', $t);
    return trim(substr(trim((string) $t, '-'), 0, 80), '-') ?: 'articolo-' . date('Ymd');
}

/** Solo i tag semplici di un articolo: niente script, stili o attributi strani. */
function pub_sanifica(string $html): string
{
    $html = preg_replace('#<(script|style|iframe|object|embed|form)[^>]*>.*?</\1>#is', '', $html);
    $html = strip_tags($html, '<p><h2><h3><ul><ol><li><strong><b><em><i><a><br><blockquote>');
    // attributi: tiene solo href sicuri sui link
    $html = preg_replace_callback('#<(\w+)([^>]*)>#', function ($m) {
        $tag = strtolower($m[1]);
        if ($tag === 'a' && preg_match('#href\s*=\s*"([^"]+)"#i', $m[2], $h)) {
            $u = trim($h[1]);
            if (preg_match('#^(/|https?://|tel:|mailto:)#i', $u) && !preg_match('#^javascript:#i', $u)) {
                return '<a href="' . htmlspecialchars($u, ENT_QUOTES, 'UTF-8') . '">';
            }
            return '<a>';
        }
        return '<' . $tag . '>';
    }, $html);
    return trim((string) $html);
}

function pub_sitemap(string $url, bool $aggiungi): void
{
    $f = pub_root() . '/sitemap.xml';
    if (!is_file($f) || !is_writable($f)) {
        return;
    }
    $x = (string) file_get_contents($f);
    $blocco = "  <url>\n    <loc>" . htmlspecialchars($url, ENT_XML1) . "</loc>\n    <lastmod>" . date('Y-m-d') . "</lastmod>\n  </url>\n";
    $x = preg_replace('#\s*<url>\s*<loc>' . preg_quote(htmlspecialchars($url, ENT_XML1), '#') . '</loc>.*?</url>#s', '', $x);
    if ($aggiungi) {
        $x = str_replace('</urlset>', $blocco . '</urlset>', $x);
    }
    file_put_contents($f, $x, LOCK_EX);
}

function pub_json(string $file, callable $modifica): void
{
    $d = is_file($file) ? json_decode((string) file_get_contents($file), true) : [];
    $d = is_array($d) ? $d : [];
    $d = $modifica($d);
    if (file_put_contents($file, json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), LOCK_EX) === false) {
        throw new RuntimeException('Impossibile scrivere ' . basename($file) . ': controlla i permessi sul server.');
    }
}

/** Immagini del sito tra cui scegliere quella dell'articolo. */
function pub_immagini(): array
{
    $dirs = g_config()['pubblicazione'] === 'cedim' ? ['assets/images/news', 'assets/images'] : ['images/blog', 'images/home-novita'];
    $out = [];
    foreach ($dirs as $d) {
        foreach (glob(pub_root() . '/' . $d . '/*.{jpg,jpeg,png,webp,JPG,PNG}', GLOB_BRACE) ?: [] as $f) {
            $out[] = '/' . $d . '/' . basename($f);
        }
    }
    sort($out);
    return array_values(array_unique($out));
}

/* ---------------- ASOR ---------------- */

const PUB_ASOR_CAT = [
    'Incidenti stradali' => ['infortunistica-stradale', 'Infortunistica stradale', 'strada', '/avvocato-incidenti-stradali-roma/'],
    'Malasanità' => ['normativa', 'Malasanità', 'malasanita', '/avvocato-malasanita-roma/'],
    'Lavoro' => ['lavoro', 'Diritto del lavoro', 'lavoro', '/avvocato-del-lavoro-roma/'],
    'Famiglia' => ['diritto-di-famiglia', 'Diritto di famiglia', 'famiglia', '/avvocato-diritto-famiglia-roma/'],
    'Sovraindebitamento' => ['sovraindebitamento', 'Sovraindebitamento', 'debiti', '/avvocato-sovraindebitamento-roma/'],
    'Recupero crediti' => ['diritto-civile', 'Recupero crediti', 'debiti', '/avvocato-recupero-crediti-roma/'],
    'Cittadinanza' => ['normativa', 'Cittadinanza', 'civile', '/avvocato-cittadinanza-roma/'],
    'Immigrazione' => ['normativa', 'Immigrazione', 'civile', '/avvocato-immigrazione-roma/'],
    'Diritto civile' => ['diritto-civile', 'Diritto civile', 'civile', '/avvocato-diritto-civile-roma/'],
];

function pub_asor(array $a): string
{
    [$cat, $catNome, $topic, $servizio] = PUB_ASOR_CAT[$a['area']] ?? ['normativa', 'Approfondimenti', 'civile', '/avvocato-roma/'];
    $dir = pub_root() . '/articoli/' . $cat;
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        throw new RuntimeException('Impossibile creare la cartella articoli/' . $cat . '.');
    }
    $slug = pub_slug($a['slug'] ?: $a['titolo']);
    $url = '/articoli/' . $cat . '/' . $slug . '.html';
    $dom = g_config()['dominio'];
    $faq = [];
    foreach (json_decode((string) $a['faq'], true) ?: [] as $f) {
        if (!empty($f['domanda']) && !empty($f['risposta'])) {
            $faq[] = ['question' => (string) $f['domanda'], 'answer' => (string) $f['risposta']];
        }
    }
    $art = [
        'title' => $a['meta_title'] ?: $a['titolo'],
        'description' => $a['meta_desc'],
        'keywords' => implode(', ', array_filter(array_merge([$a['parola']], explode(',', (string) $a['parole'])), 'strlen')),
        'canonical' => 'https://' . $dom . $url,
        'h1' => $a['titolo'],
        'masthead' => $a['masthead'] ?: $catNome,
        'masthead_desc' => $catNome . ' a Roma',
        'cta_service' => $servizio,
        'cta_service_label' => $catNome . ' – ' . g_config()['nome_esteso'],
        'faq' => $faq,
        'body_html' => pub_sanifica((string) $a['corpo']),
    ];
    $php = "<?php\n/* Articolo pubblicato dal gestionale il " . date('d/m/Y H:i') . " (bozza di Claude, approvata dallo Studio). */\n"
        . "require_once dirname(__DIR__, 2) . '/includes/asor-root.php';\n\n\$asor_article = " . var_export($art, true) . ";\n\n"
        . "include ASOR_SITE_ROOT . '/includes/asor-seo-article-render.php';\n";
    if (file_put_contents($dir . '/' . $slug . '.php', $php, LOCK_EX) === false) {
        throw new RuntimeException('Impossibile scrivere il file dell\'articolo: controlla i permessi della cartella articoli/.');
    }
    pub_json(pub_root() . '/includes/asor-articoli-gestionale.json', function ($d) use ($url, $a, $catNome, $topic) {
        $d[$url] = ['u' => $url, 't' => $a['titolo'], 'img' => $a['immagine'] ?: '/images/home-novita/infortunistica-stradale.jpg', 'cat' => $catNome, 'topic' => $topic, 'guida' => true];
        return $d;
    });
    pub_sitemap('https://' . $dom . $url, true);
    return $url;
}

function ritira_asor(array $a): void
{
    $url = (string) $a['url'];
    if (!preg_match('#^/articoli/([a-z0-9-]+)/([a-z0-9-]+)\.html$#', $url, $m)) {
        return;
    }
    $f = pub_root() . '/articoli/' . $m[1] . '/' . $m[2] . '.php';
    if (is_file($f) && str_contains((string) file_get_contents($f), 'pubblicato dal gestionale')) {
        unlink($f);
    }
    pub_json(pub_root() . '/includes/asor-articoli-gestionale.json', function ($d) use ($url) {
        unset($d[$url]);
        return $d;
    });
    pub_sitemap('https://' . g_config()['dominio'] . $url, false);
}

/* ---------------- CEDIM ---------------- */

function pub_cedim(array $a): string
{
    $slug = pub_slug($a['slug'] ?: $a['titolo']);
    $url = '/associazione/blog/' . $slug . '.html';
    $dir = pub_root() . '/content/partials';
    $t = htmlspecialchars((string) $a['titolo'], ENT_QUOTES, 'UTF-8');
    $img = htmlspecialchars((string) ($a['immagine'] ?: '/assets/images/news/risarcimento-del-danno-sanitario.png'), ENT_QUOTES, 'UTF-8');
    $faq = '';
    foreach (json_decode((string) $a['faq'], true) ?: [] as $f) {
        if (!empty($f['domanda']) && !empty($f['risposta'])) {
            $faq .= '    <h3>' . htmlspecialchars((string) $f['domanda'], ENT_QUOTES, 'UTF-8') . "</h3>\n    <p>" . htmlspecialchars((string) $f['risposta'], ENT_QUOTES, 'UTF-8') . "</p>\n";
        }
    }
    $html = "<!-- pubblicato dal gestionale il " . date('d/m/Y H:i') . " -->\n<article class=\"cedim-article-content\">\n  <header class=\"article-header clearfix\">\n    <h1 class=\"article-title\">$t</h1>\n  </header>\n"
        . "  <p class=\"item-image\">\n    <img src=\"$img\" alt=\"$t\" />\n  </p>\n\n  <section class=\"article-content\">\n" . pub_sanifica((string) $a['corpo']) . "\n"
        . ($faq ? "\n    <h2>Domande frequenti</h2>\n" . $faq : '') . "  </section>\n</article>\n";
    if (file_put_contents($dir . '/blog-' . $slug . '.html', $html, LOCK_EX) === false) {
        throw new RuntimeException('Impossibile scrivere l\'articolo in content/partials: controlla i permessi.');
    }
    pub_json($dir . '/blog-gestionale.json', function ($d) use ($slug, $a) {
        $d[$slug] = ['title' => (string) $a['titolo'], 'description' => (string) $a['meta_desc'], 'keywords' => array_values(array_filter(array_merge([$a['parola']], array_map('trim', explode(',', (string) $a['parole']))), 'strlen'))];
        return $d;
    });
    // scheda nell'elenco del blog
    $lista = $dir . '/blog.html';
    if (is_file($lista) && is_writable($lista)) {
        $b = (string) file_get_contents($lista);
        $intro = htmlspecialchars((string) $a['meta_desc'], ENT_QUOTES, 'UTF-8');
        $scheda = "    <div class=\"col-sm-6\" data-gestionale=\"$slug\">\n      <div class=\"item column-1\">\n        <article>\n          <div class=\"pull-left item-image\">\n            <a href=\"$url\"><img src=\"$img\" alt=\"$t\" itemprop=\"thumbnailUrl\"/></a>\n          </div>\n"
            . "          <section class=\"article-intro clearfix\">\n            <header class=\"article-header clearfix\">\n              <h2 class=\"article-title\"><a href=\"$url\">$t</a></h2>\n            </header>\n            <p>$intro</p>\n"
            . "            <div class=\"readmore\"><a href=\"$url\"><span>Leggi tutto: $t</span></a></div>\n          </section>\n        </article>\n      </div>\n    </div>\n";
        $b = preg_replace('#\s*<div class="col-sm-6" data-gestionale="' . preg_quote($slug, '#') . '">.*?</article>\s*</div>\s*</div>#s', '', $b);
        if (!str_contains($b, 'items-row-gestionale')) {
            $b = preg_replace('#<div class="blog">#', "<div class=\"blog\">\n\n  <div class=\"items-row cols-2 row items-row-gestionale\">\n  </div>", $b, 1);
        }
        $b = str_replace("<div class=\"items-row cols-2 row items-row-gestionale\">\n", "<div class=\"items-row cols-2 row items-row-gestionale\">\n" . $scheda, $b);
        file_put_contents($lista, $b, LOCK_EX);
    }
    pub_sitemap('https://' . g_config()['dominio'] . $url, true);
    return $url;
}

function ritira_cedim(array $a): void
{
    if (!preg_match('#^/associazione/blog/([a-z0-9-]+)\.html$#', (string) $a['url'], $m)) {
        return;
    }
    $slug = $m[1];
    $dir = pub_root() . '/content/partials';
    $f = $dir . '/blog-' . $slug . '.html';
    if (is_file($f) && str_contains((string) file_get_contents($f), 'pubblicato dal gestionale')) {
        unlink($f);
    }
    pub_json($dir . '/blog-gestionale.json', function ($d) use ($slug) {
        unset($d[$slug]);
        return $d;
    });
    $lista = $dir . '/blog.html';
    if (is_file($lista)) {
        $b = (string) file_get_contents($lista);
        $b = preg_replace('#\s*<div class="col-sm-6" data-gestionale="' . preg_quote($slug, '#') . '">.*?</article>\s*</div>\s*</div>#s', '', $b);
        file_put_contents($lista, $b, LOCK_EX);
    }
    pub_sitemap('https://' . g_config()['dominio'] . (string) $a['url'], false);
}

function pubblica(array $a): string
{
    return g_config()['pubblicazione'] === 'cedim' ? pub_cedim($a) : pub_asor($a);
}

function ritira(array $a): void
{
    g_config()['pubblicazione'] === 'cedim' ? ritira_cedim($a) : ritira_asor($a);
}

/** Pagine già presenti sul sito (per non scrivere doppioni e per i link interni). */
function pub_pagine_sito(int $max = 120): array
{
    $f = pub_root() . '/sitemap.xml';
    if (!is_file($f)) {
        return [];
    }
    preg_match_all('#<loc>https?://[^/]+(/[^<]*)</loc>#', (string) file_get_contents($f), $m);
    return array_slice(array_values(array_unique($m[1] ?? [])), 0, $max);
}
