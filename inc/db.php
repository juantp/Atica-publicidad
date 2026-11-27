<?php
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
    return db()->query("SELECT * FROM posts WHERE published = 1 AND published_at <= datetime('now', '+1 day') ORDER BY published_at DESC" . ($limit ? ' LIMIT ' . $limit : ''))->fetchAll();
}

function get_post(string $slug): ?array {
    $st = db()->prepare('SELECT * FROM posts WHERE slug = ? AND published = 1');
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
