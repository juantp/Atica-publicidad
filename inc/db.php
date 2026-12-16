<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { http_response_code(404); exit; } // no se abre directamente
// Base de datos SQLite (archivo en /data, protegido) + funciones de consulta
const DB_FILE = __DIR__ . '/../data/atica.sqlite';

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $new = !is_file(DB_FILE);
    if (!is_dir(dirname(DB_FILE))) mkdir(dirname(DB_FILE), 0750, true);
    $pdo = new PDO('sqlite:' . DB_FILE, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');
    if ($new) { db_schema($pdo); db_seed($pdo); }
    db_migrate($pdo);
    return $pdo;
}

function db_schema(PDO $pdo): void {
    $pdo->exec(<<<SQL
    CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY, email TEXT UNIQUE NOT NULL, pass_hash TEXT NOT NULL, created_at TEXT DEFAULT CURRENT_TIMESTAMP);
    CREATE TABLE IF NOT EXISTS categories (id INTEGER PRIMARY KEY, name TEXT NOT NULL, slug TEXT UNIQUE NOT NULL, sort INTEGER DEFAULT 0);
    CREATE TABLE IF NOT EXISTS projects (
        id INTEGER PRIMARY KEY, title TEXT NOT NULL, slug TEXT UNIQUE NOT NULL, client TEXT DEFAULT '',
        summary TEXT DEFAULT '', body TEXT DEFAULT '', cover TEXT DEFAULT '', url TEXT DEFAULT '',
        featured INTEGER DEFAULT 0, published INTEGER DEFAULT 1, sort INTEGER DEFAULT 100,
        meta_title TEXT DEFAULT '', meta_description TEXT DEFAULT '',
        created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP);
    CREATE TABLE IF NOT EXISTS project_categories (project_id INTEGER REFERENCES projects(id) ON DELETE CASCADE, category_id INTEGER REFERENCES categories(id) ON DELETE CASCADE, PRIMARY KEY (project_id, category_id));
    CREATE TABLE IF NOT EXISTS project_images (id INTEGER PRIMARY KEY, project_id INTEGER REFERENCES projects(id) ON DELETE CASCADE, file TEXT NOT NULL, sort INTEGER DEFAULT 0);
    CREATE TABLE IF NOT EXISTS clients (id INTEGER PRIMARY KEY, name TEXT NOT NULL, logo TEXT DEFAULT '', url TEXT DEFAULT '', visible INTEGER DEFAULT 1, sort INTEGER DEFAULT 100);
    CREATE TABLE IF NOT EXISTS posts (
        id INTEGER PRIMARY KEY, title TEXT NOT NULL, slug TEXT UNIQUE NOT NULL, excerpt TEXT DEFAULT '', body TEXT DEFAULT '',
        cover TEXT DEFAULT '', published INTEGER DEFAULT 1, published_at TEXT DEFAULT CURRENT_TIMESTAMP,
        meta_title TEXT DEFAULT '', meta_description TEXT DEFAULT '', updated_at TEXT DEFAULT CURRENT_TIMESTAMP);
    CREATE TABLE IF NOT EXISTS leads (
        id INTEGER PRIMARY KEY, created_at TEXT DEFAULT CURRENT_TIMESTAMP, name TEXT, phone TEXT, email TEXT,
        service TEXT, message TEXT, page TEXT, status TEXT DEFAULT 'nuevo', notes TEXT DEFAULT '', updated_at TEXT DEFAULT CURRENT_TIMESTAMP);
    SQL);
}

/** Cambios de estructura para bases de datos ya creadas (se ejecuta siempre, es rápido) */
function db_migrate(PDO $pdo): void {
    $pdo->exec("CREATE TABLE IF NOT EXISTS services (id INTEGER PRIMARY KEY, slug TEXT UNIQUE NOT NULL, name TEXT NOT NULL, short TEXT DEFAULT '', img TEXT DEFAULT '', sort INTEGER DEFAULT 0, visible INTEGER DEFAULT 1)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (k TEXT PRIMARY KEY, v TEXT)");
    // SEO inicial de trabajos y artículos (una sola vez; solo rellena campos vacíos)
    if (!$pdo->query("SELECT COUNT(*) FROM settings WHERE k = 'seo_meta_v1'")->fetchColumn() && is_file(__DIR__ . '/seo-content.php')) {
        $seo = require __DIR__ . '/seo-content.php';
        $pdo->beginTransaction();
        foreach (['projects' => $seo['projects'], 'posts' => $seo['posts']] as $table => $rows) {
            foreach ($rows as $slug => [$t, $d]) {
                $pdo->prepare("UPDATE $table SET meta_title = ? WHERE slug = ? AND TRIM(COALESCE(meta_title, '')) = ''")->execute([$t, $slug]);
                $pdo->prepare("UPDATE $table SET meta_description = ? WHERE slug = ? AND TRIM(COALESCE(meta_description, '')) = ''")->execute([$d, $slug]);
            }
        }
        $pdo->exec("INSERT INTO settings (k, v) VALUES ('seo_meta_v1', datetime('now'))");
        $pdo->commit();
    }
    // Artículos programados (una sola vez; no duplica si ya existe la misma dirección)
    if (!$pdo->query("SELECT COUNT(*) FROM settings WHERE k = 'blog_batch_2026_12'")->fetchColumn() && is_file(__DIR__ . '/blog-scheduled.php')) {
        $pdo->beginTransaction();
        foreach (require __DIR__ . '/blog-scheduled.php' as $b) {
            $pdo->prepare('INSERT INTO posts (title, slug, excerpt, body, cover, published, published_at, meta_title, meta_description)
                SELECT ?,?,?,?,?,1,?,?,? WHERE NOT EXISTS (SELECT 1 FROM posts WHERE slug = ?)')
                ->execute([$b['title'], $b['slug'], $b['excerpt'], $b['body'], $b['cover'], $b['date'], $b['meta_title'], $b['meta_description'], $b['slug']]);
        }
        $pdo->exec("INSERT INTO settings (k, v) VALUES ('blog_batch_2026_12', datetime('now'))");
        $pdo->commit();
    }
    // Nueva versión del artículo de Navidad: solo si sigue con el texto original (no pisa ediciones del panel)
    if (!$pdo->query("SELECT COUNT(*) FROM settings WHERE k = 'blog_navidad_v2'")->fetchColumn() && is_file(__DIR__ . '/blog-scheduled.php')) {
        foreach (require __DIR__ . '/blog-scheduled.php' as $b) {
            if ($b['slug'] !== 'ideas-marketing-navidad-pequenos-negocios') continue;
            $cur = $pdo->prepare('SELECT body FROM posts WHERE slug = ?'); $cur->execute([$b['slug']]); $cur = $cur->fetchColumn();
            if ($cur !== false && md5(str_replace("\r\n", "\n", $cur)) === '7a0ef4a589c03266655d509d6e8bc80d') {
                $pdo->prepare('UPDATE posts SET title = ?, excerpt = ?, body = ?, meta_title = ?, meta_description = ? WHERE slug = ?')
                    ->execute([$b['title'], $b['excerpt'], $b['body'], $b['meta_title'], $b['meta_description'], $b['slug']]);
            }
        }
        $pdo->exec("INSERT INTO settings (k, v) VALUES ('blog_navidad_v2', datetime('now'))");
    }
    // Auditoría SEO dic. 2026: títulos cortos para trabajos añadidos en el panel (solo si no tienen título SEO)
    // y dirección limpia para Aquario (la antigua redirige en proyecto.php)
    if (!$pdo->query("SELECT COUNT(*) FROM settings WHERE k = 'seo_audit_2026_12'")->fetchColumn()) {
        $titles = [
            'software-de-gestion-de-alquileres-para-una-inmobiliaria' => 'Software de gestión de alquileres para inmobiliaria · Atica',
            'aplicacion-de-gestion-para-hosteleria-albaranes-recetas-y-pedidos-con-ia' => 'App de gestión para hostelería con IA · Atica',
            'aplicacion-de-gestion-y-reservas-online-para-un-centro-hipico' => 'App de reservas para centro hípico · Atica',
            'mar-menor-mobility' => 'Mar Menor Mobility: web y gestión de alquileres · Atica',
        ];
        foreach ($titles as $sl => $t) $pdo->prepare("UPDATE projects SET meta_title = ? WHERE slug = ? AND TRIM(COALESCE(meta_title, '')) = ''")->execute([$t, $sl]);
        if (!$pdo->query("SELECT COUNT(*) FROM projects WHERE slug = 'aquario-celebraciones'")->fetchColumn()) {
            $pdo->exec("UPDATE projects SET slug = 'aquario-celebraciones' WHERE slug = 'https-aquariocelebraciones-com'");
        }
        $pdo->exec("INSERT INTO settings (k, v) VALUES ('seo_audit_2026_12', datetime('now'))");
    }
    if (!$pdo->query("SELECT COUNT(*) FROM settings WHERE k = 'hide_audiovisual_v2'")->fetchColumn()) {
        $pdo->exec("UPDATE services SET visible = 0 WHERE slug = 'audiovisual'");
        $pdo->exec("INSERT INTO settings (k, v) VALUES ('hide_audiovisual_v2', datetime('now'))");
    }
    // La fotografía no la hacemos directamente: fuera de la descripción de la guía de turismo
    $pdo->exec("UPDATE projects SET meta_description = REPLACE(meta_description, 'maquetación, fotografía y producción', 'maquetación y producción') WHERE slug = 'guia-de-turismo'");
    $pdo->exec("CREATE TABLE IF NOT EXISTS cookie_consents (id INTEGER PRIMARY KEY, created_at TEXT, consent_id TEXT, version INTEGER, analytics INTEGER, marketing INTEGER, external INTEGER, ip TEXT, user_agent TEXT)");
    $pdo->exec("CREATE TABLE IF NOT EXISTS seo_pages (path TEXT PRIMARY KEY, title TEXT DEFAULT '', description TEXT DEFAULT '', updated_at TEXT DEFAULT CURRENT_TIMESTAMP)");
    if (!(int)$pdo->query('SELECT COUNT(*) FROM services')->fetchColumn()) {
        foreach ($GLOBALS['SERVICES_DEFAULT'] ?? [] as $i => $sv) {
            $pdo->prepare('INSERT INTO services (slug, name, short, img, sort) VALUES (?,?,?,?,?)')->execute([$sv['slug'], $sv['name'], $sv['short'], $sv['img'], $i]);
        }
    }
}

function db_seed(PDO $pdo): void {
    $file = __DIR__ . '/seed.json';
    if (!is_file($file)) return;
    $seed = json_decode(file_get_contents($file), true);
    $pdo->beginTransaction();
    $catIds = [];
    foreach ($seed['categories'] as $i => [$name, $slug]) {
        $pdo->prepare('INSERT INTO categories (name, slug, sort) VALUES (?,?,?)')->execute([$name, $slug, $i]);
        $catIds[$slug] = (int)$pdo->lastInsertId();
    }
    foreach ($seed['projects'] as $p) {
        $pdo->prepare('INSERT INTO projects (title, slug, client, summary, body, cover, featured, sort) VALUES (?,?,?,?,?,?,?,?)')
            ->execute([$p['title'], $p['slug'], $p['title'], $p['summary'], $p['body'], $p['images'][0] ?? '', $p['featured'] ? 1 : 0, $p['sort']]);
        $pid = (int)$pdo->lastInsertId();
        foreach ($p['cats'] as $c) if (isset($catIds[$c])) $pdo->prepare('INSERT OR IGNORE INTO project_categories VALUES (?,?)')->execute([$pid, $catIds[$c]]);
        foreach (array_slice($p['images'], 1) as $k => $img) $pdo->prepare('INSERT INTO project_images (project_id, file, sort) VALUES (?,?,?)')->execute([$pid, $img, $k]);
    }
    foreach ($seed['clients'] as $i => $c) {
        $pdo->prepare('INSERT INTO clients (name, logo, sort) VALUES (?,?,?)')->execute([$c['name'], $c['file'], $i]);
    }
    foreach ($seed['posts'] ?? [] as $p) {
        $pdo->prepare('INSERT INTO posts (title, slug, excerpt, body, cover, published_at) VALUES (?,?,?,?,?,?)')
            ->execute([$p['title'], $p['slug'], $p['excerpt'], $p['body'], $p['cover'], $p['date'] . ' 09:00:00']);
    }
    $pdo->commit();
}

/* ---------- Consultas para la web pública ---------- */
function get_services(bool $all = false): array {
    return db()->query('SELECT * FROM services' . ($all ? '' : ' WHERE visible = 1') . ' ORDER BY sort, id')->fetchAll();
}

function get_categories(): array {
    return db()->query('SELECT c.*, (SELECT COUNT(*) FROM project_categories pc JOIN projects p ON p.id = pc.project_id WHERE pc.category_id = c.id AND p.published = 1) AS total FROM categories c ORDER BY sort, name')->fetchAll();
}

function attach_categories(array $projects): array {
    if (!$projects) return $projects;
    $ids = implode(',', array_map('intval', array_column($projects, 'id')));
    $rows = db()->query("SELECT pc.project_id, c.name, c.slug FROM project_categories pc JOIN categories c ON c.id = pc.category_id WHERE pc.project_id IN ($ids) ORDER BY c.sort")->fetchAll();
    $map = [];
    foreach ($rows as $r) $map[$r['project_id']][] = $r;
    foreach ($projects as &$p) $p['categories'] = $map[$p['id']] ?? [];
    return $projects;
}

function get_projects(bool $featuredOnly = false, int $limit = 0): array {
    $sql = 'SELECT * FROM projects WHERE published = 1' . ($featuredOnly ? ' AND featured = 1' : '') . ' ORDER BY sort, id DESC' . ($limit ? ' LIMIT ' . $limit : '');
    return attach_categories(db()->query($sql)->fetchAll());
}

function get_project(string $slug): ?array {
    $st = db()->prepare('SELECT * FROM projects WHERE slug = ? AND published = 1');
    $st->execute([$slug]);
    $p = $st->fetch();
    if (!$p) return null;
    $p = attach_categories([$p])[0];
    $st = db()->prepare('SELECT file FROM project_images WHERE project_id = ? ORDER BY sort, id');
    $st->execute([$p['id']]);
    $p['images'] = array_column($st->fetchAll(), 'file');
    return $p;
}

function get_clients(): array {
    return db()->query("SELECT * FROM clients WHERE visible = 1 AND logo <> '' ORDER BY sort, name")->fetchAll();
}

function get_posts(int $limit = 0): array {
    return db()->query("SELECT * FROM posts WHERE published = 1 AND published_at <= datetime('now', 'localtime') ORDER BY published_at DESC" . ($limit ? ' LIMIT ' . $limit : ''))->fetchAll();
}

function get_post(string $slug): ?array {
    $st = db()->prepare("SELECT * FROM posts WHERE slug = ? AND published = 1 AND published_at <= datetime('now', 'localtime')");
    $st->execute([$slug]);
    return $st->fetch() ?: null;
}

/* ---------- Utilidades ---------- */
function slugify(string $s): string {
    $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
    $s = strtolower(preg_replace('/[^A-Za-z0-9]+/', '-', $s));
    return trim($s, '-') ?: 'item-' . time();
}

// Markdown mínimo: ## títulos, ### subtítulos, **negrita**, *cursiva*, [enlace](url), listas con "- "
function md(string $text): string {
    $text = str_replace("\r\n", "\n", trim($text));
    // Un título siempre forma su propio bloque, aunque no tenga línea en blanco después
    $text = preg_replace('/^(#{2,3} .+)$/m', "\n$1\n", $text);
    $blocks = preg_split("/\n{2,}/", $text);
    $out = '';
    $inline = function (string $s): string {
        $s = htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
        $s = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $s);
        $s = preg_replace('/(?<!\*)\*(?!\*)(.+?)\*/', '<em>$1</em>', $s);
        $s = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', function ($m) {
            $url = html_entity_decode($m[2]);
            if (!preg_match('~^(https?://|/|#|mailto:|tel:)~', $url)) return $m[1];
            $ext = str_starts_with($url, 'http') ? ' target="_blank" rel="noopener"' : '';
            return '<a href="' . htmlspecialchars($url, ENT_QUOTES) . '"' . $ext . '>' . $m[1] . '</a>';
        }, $s);
        return $s;
    };
    foreach ($blocks as $b) {
        $b = trim($b);
        if ($b === '') continue;
        if (str_starts_with($b, '### ')) { $out .= '<h3>' . $inline(substr($b, 4)) . "</h3>\n"; continue; }
        if (str_starts_with($b, '## '))  { $out .= '<h2>' . $inline(substr($b, 3)) . "</h2>\n"; continue; }
        $lines = explode("\n", $b);
        if (count(array_filter($lines, fn($l) => str_starts_with(ltrim($l), '- '))) === count($lines)) {
            $out .= "<ul>\n" . implode('', array_map(fn($l) => '<li>' . $inline(substr(ltrim($l), 2)) . "</li>\n", $lines)) . "</ul>\n";
            continue;
        }
        $out .= '<p>' . implode('<br>', array_map($inline, $lines)) . "</p>\n";
    }
    return $out;
}

function img_url(string $file): string {
    return $file === '' ? '' : '/' . ltrim($file, '/');
}

function fecha(string $date): string {
    $meses = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    $t = strtotime($date);
    return date('j', $t) . ' de ' . $meses[(int)date('n', $t) - 1] . ' de ' . date('Y', $t);
}

/**
 * Limpia el HTML que llega del editor del panel: solo deja formato de texto
 * (negrita, cursiva, títulos, listas, enlaces, citas). Quita estilos, scripts y atributos.
 */
function sanitize_html(string $html): string {
    $html = str_replace(["\u{00A0}", '&nbsp;'], ' ', $html);
    if (trim(strip_tags($html)) === '') return '';
    $allowed = ['p', 'br', 'strong', 'em', 'u', 's', 'h2', 'h3', 'h4', 'ul', 'ol', 'li', 'a', 'blockquote'];
    $rename  = ['b' => 'strong', 'i' => 'em', 'h1' => 'h2', 'h5' => 'h4', 'h6' => 'h4', 'strike' => 's', 'del' => 's', 'div' => 'p'];
    $drop    = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'select', 'textarea', 'svg', 'math', 'img', 'video', 'audio'];

    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8"?><div id="__r">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    $root = $doc->getElementById('__r');
    if (!$root) return htmlspecialchars(strip_tags($html));

    $clean = function (DOMNode $node) use (&$clean, $doc, $allowed, $rename, $drop) {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMComment) { $node->removeChild($child); continue; }
            if (!$child instanceof DOMElement) continue;
            $tag = strtolower($child->tagName);
            if (in_array($tag, $drop, true)) { $node->removeChild($child); continue; }
            $clean($child);
            // Negrita / cursiva escritas como estilo (al pegar desde Word o Google Docs)
            $style = strtolower($child->getAttribute('style'));
            if ($tag === 'span' && $style) {
                $wrap = null;
                if (preg_match('/font-weight:\s*(bold|[6-9]00)/', $style)) $wrap = 'strong';
                elseif (str_contains($style, 'font-style: italic') || str_contains($style, 'font-style:italic')) $wrap = 'em';
                if ($wrap) { $tag = $wrap; }
            }
            if (isset($rename[$tag])) $tag = $rename[$tag];
            if (!in_array($tag, $allowed, true)) {
                // Etiqueta no permitida: se conserva solo su contenido
                while ($child->firstChild) $node->insertBefore($child->firstChild, $child);
                $node->removeChild($child);
                continue;
            }
            $new = $doc->createElement($tag);
            if ($tag === 'a') {
                $href = trim($child->getAttribute('href'));
                if (preg_match('~^(https?://|/|#|mailto:|tel:)~i', $href)) {
                    $new->setAttribute('href', $href);
                    if (preg_match('~^https?://~i', $href) && !str_contains($href, $_SERVER['HTTP_HOST'] ?? '___')) {
                        $new->setAttribute('target', '_blank');
                        $new->setAttribute('rel', 'noopener');
                    }
                }
            }
            while ($child->firstChild) $new->appendChild($child->firstChild);
            $node->replaceChild($new, $child);
        }
    };
    $clean($root);

    $out = '';
    foreach ($root->childNodes as $c) $out .= $doc->saveHTML($c);
    // Quitar párrafos vacíos al principio y al final
    $out = preg_replace('~^(\s*<p>(\s|<br>)*</p>)+|(<p>(\s|<br>)*</p>\s*)+$~', '', trim($out));
    return $out;
}

/** Texto de un artículo o trabajo: HTML del editor o, si es antiguo, formato markdown */
function render_body(string $body): string {
    $t = ltrim($body);
    return $t !== '' && $t[0] === '<' ? sanitize_html($body) : md($body);
}

/** Minutos de lectura aproximados */
function read_time(string $body): string {
    $m = max(1, (int)ceil(count(preg_split('/\s+/u', trim(strip_tags(render_body($body))))) / 200));
    return $m . ($m === 1 ? ' minuto' : ' minutos');
}

/** Completa una dirección web escrita sin https:// (www.cliente.com → https://www.cliente.com) */
function normalize_url(string $url): string {
    $url = trim($url);
    if ($url === '') return '';
    if (!preg_match('~^[a-z][a-z0-9+.-]*://~i', $url)) $url = 'https://' . ltrim($url, '/');
    return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
}

/** Resumen con formato (negrita, cursiva, enlaces) para mostrar en línea, sin párrafos */
function inline_html(string $s): string {
    $t = ltrim($s);
    if ($t === '' || $t[0] !== '<') return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    $h = sanitize_html($s);
    $h = preg_replace('~</p>\s*<p>~', ' ', $h);
    return trim(strip_tags($h, '<strong><em><u><s><a><br>'));
}

/** Resumen como texto plano (para Google y datos estructurados) */
function plain_text(string $s): string {
    return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('</p>', ' </p>', $s)), ENT_QUOTES, 'UTF-8')));
}

/** Recorta un texto para Google sin cortar palabras (por defecto 155 caracteres) */
function meta_cut(string $s, int $max = 155): string {
    $s = trim(preg_replace('/\s+/u', ' ', $s));
    if (mb_strlen($s) <= $max) return $s;
    $cut = mb_substr($s, 0, $max - 1);
    $cut = preg_replace('/\s+\S*$/u', '', $cut);
    return rtrim($cut, ' ,.;:-') . '…';
}
