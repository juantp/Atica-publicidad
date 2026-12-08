<?php
require __DIR__ . '/inc.php';

$p = $_GET['p'] ?? 'dashboard';
$pdo = db();
$hasUsers = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0;

/* =============================================================
   ACCESO: instalación, login y salida
   ============================================================= */
if (!$hasUsers) {
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        check_csrf();
        $email = strtolower(post('email')); $pass = post('pass');
        if (!hash_equals(setup_code(), strtoupper(post('code')))) $error = 'El código de instalación no es correcto.';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Email no válido.';
        elseif (strlen($pass) < 10) $error = 'La contraseña debe tener al menos 10 caracteres.';
        else {
            $pdo->prepare('INSERT INTO users (email, pass_hash) VALUES (?,?)')->execute([$email, password_hash($pass, PASSWORD_DEFAULT)]);
            @unlink(__DIR__ . '/../data/codigo-instalacion.txt');
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => (int)$pdo->lastInsertId(), 'email' => $email];
            flash('Cuenta creada. ¡Bienvenido al panel!'); go('p=dashboard');
        }
    }
    setup_code();
    layout_start('Instalación'); ?>
    <form class="login card" method="post">
      <img src="/assets/img/atica_logo6.png" alt="Atica" class="login-logo">
      <h1>Crear acceso al panel</h1>
      <p class="muted">Abre en Plesk el archivo <code>data/codigo-instalacion.txt</code> (Administrador de archivos, dentro de la carpeta de la web) y copia aquí el código.</p>
      <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
      <?= csrf_field() ?>
      <label>Código de instalación<input name="code" required autocomplete="off"></label>
      <label>Tu email<input name="email" type="email" required value="<?= e(post('email')) ?>"></label>
      <label>Contraseña (mín. 10 caracteres)<input name="pass" type="password" required minlength="10" autocomplete="new-password"></label>
      <button class="btn">Crear cuenta</button>
    </form>
    <?php layout_end(); exit;
}

if ($p === 'logout') { $_SESSION = []; session_destroy(); header('Location: /admin/'); exit; }

if (!user()) {
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        check_csrf();
        // Bloqueo por IP: 5 fallos en 15 minutos = 15 minutos sin poder probar (aunque el robot borre sus cookies)
        $ip = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . antispam_secret());
        $pdo->exec('CREATE TABLE IF NOT EXISTS login_fails (ip TEXT, created_at INTEGER)');
        $pdo->prepare('DELETE FROM login_fails WHERE created_at < ?')->execute([time() - 900]);
        $q = $pdo->prepare('SELECT COUNT(*) FROM login_fails WHERE ip = ?'); $q->execute([$ip]);
        if ((int)$q->fetchColumn() >= 5) {
            $error = 'Demasiados intentos fallidos. Espera 15 minutos y vuelve a probar.';
        } else {
            $st = $pdo->prepare('SELECT * FROM users WHERE email = ?'); $st->execute([strtolower(post('email'))]);
            $u = $st->fetch();
            if ($u && password_verify(post('pass'), $u['pass_hash'])) {
                $pdo->prepare('DELETE FROM login_fails WHERE ip = ?')->execute([$ip]);
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => (int)$u['id'], 'email' => $u['email']];
                go('p=dashboard');
            }
            $pdo->prepare('INSERT INTO login_fails (ip, created_at) VALUES (?, ?)')->execute([$ip, time()]);
            sleep(1);
            $error = 'Email o contraseña incorrectos.';
        }
    }
    layout_start('Acceder'); ?>
    <form class="login card" method="post">
      <img src="/assets/img/atica_logo6.png" alt="Atica" class="login-logo">
      <h1>Panel de gestión</h1>
      <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
      <?= csrf_field() ?>
      <label>Email<input name="email" type="email" required autofocus autocomplete="username"></label>
      <label>Contraseña<input name="pass" type="password" required autocomplete="current-password"></label>
      <button class="btn">Entrar</button>
    </form>
    <?php layout_end(); exit;
}

/* =============================================================
   ACCIONES (POST)
   ============================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $a = $_POST['action'] ?? '';
    try {
        switch ($a) {
            /* ---- Contactos ---- */
            case 'lead_save':
                $id = (int)post('id');
                $status = array_key_exists(post('status'), LEAD_STATUSES) ? post('status') : 'nuevo';
                $pdo->prepare("UPDATE leads SET status = ?, notes = ?, updated_at = datetime('now','localtime') WHERE id = ?")->execute([$status, post('notes'), $id]);
                flash('Contacto actualizado.'); go("p=lead&id=$id");
            case 'lead_new':
                $pdo->prepare("INSERT INTO leads (created_at, name, phone, email, service, message, page, status, notes) VALUES (datetime('now','localtime'),?,?,?,?,?,?,?,?)")
                    ->execute([post('name'), post('phone'), post('email'), post('service'), post('message'), 'Alta manual', post('status', 'nuevo'), post('notes')]);
                flash('Contacto añadido.'); go('p=lead&id=' . $pdo->lastInsertId());
            case 'lead_delete':
                $pdo->prepare('DELETE FROM leads WHERE id = ?')->execute([(int)post('id')]);
                flash('Contacto eliminado.'); go('p=leads');

            /* ---- Categorías ---- */
            case 'cat_save':
                $id = (int)post('id'); $name = post('name');
                if ($name === '') throw new RuntimeException('Escribe un nombre.');
                $slug = unique_slug('categories', slugify(post('slug') ?: $name), $id);
                if ($id) $pdo->prepare('UPDATE categories SET name = ?, slug = ?, sort = ? WHERE id = ?')->execute([$name, $slug, (int)post('sort'), $id]);
                else $pdo->prepare('INSERT INTO categories (name, slug, sort) VALUES (?,?,?)')->execute([$name, $slug, (int)post('sort')]);
                flash('Categoría guardada.'); go('p=categories');
            case 'cat_delete':
                $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([(int)post('id')]);
                flash('Categoría eliminada (los trabajos no se borran).'); go('p=categories');

            /* ---- Servicios ---- */
            case 'service_save':
                $id = (int)post('id');
                if (post('name') === '') throw new RuntimeException('Escribe el nombre del servicio.');
                $pdo->prepare('UPDATE services SET name = ?, short = ?, sort = ?, visible = ? WHERE id = ?')->execute([post('name'), post('short'), (int)post('sort'), isset($_POST['visible']) ? 1 : 0, $id]);
                if ($img = upload_image($_FILES['img'] ?? [], 'servicios', 1400)) {
                    delete_upload($pdo->query("SELECT img FROM services WHERE id = $id")->fetchColumn());
                    $pdo->prepare('UPDATE services SET img = ? WHERE id = ?')->execute([$img, $id]);
                }
                flash('Servicio guardado.'); go('p=services');

            /* ---- Logos de clientes ---- */
            case 'client_save':
                $id = (int)post('id');
                if (post('name') === '') throw new RuntimeException('Escribe el nombre del cliente.');
                $logo = upload_image($_FILES['logo'] ?? [], 'clientes', 600);
                if ($id) {
                    if ($logo) { delete_upload($pdo->query("SELECT logo FROM clients WHERE id = $id")->fetchColumn()); $pdo->prepare('UPDATE clients SET logo = ? WHERE id = ?')->execute([$logo, $id]); }
                    $pdo->prepare('UPDATE clients SET name = ?, url = ?, visible = ?, sort = ? WHERE id = ?')->execute([post('name'), normalize_url(post('url')), isset($_POST['visible']) ? 1 : 0, (int)post('sort'), $id]);
                } else {
                    if (!$logo) throw new RuntimeException('Sube el logo.');
                    $pdo->prepare('INSERT INTO clients (name, logo, url, visible, sort) VALUES (?,?,?,?,?)')->execute([post('name'), $logo, normalize_url(post('url')), isset($_POST['visible']) ? 1 : 0, (int)post('sort', '100')]);
                }
                flash('Logo guardado.'); go('p=clients');
            case 'client_delete':
                $id = (int)post('id');
                delete_upload($pdo->query("SELECT logo FROM clients WHERE id = $id")->fetchColumn());
                $pdo->prepare('DELETE FROM clients WHERE id = ?')->execute([$id]);
                flash('Logo eliminado.'); go('p=clients');
            case 'clients_order':
                $pdo->beginTransaction();
                foreach ((array)($_POST['order'] ?? []) as $i => $cid) $pdo->prepare('UPDATE clients SET sort = ? WHERE id = ?')->execute([$i, (int)$cid]);
                $pdo->commit();
                json_out(['ok' => true, 'msg' => 'Orden de los logos guardado']);

            /* ---- Trabajos: orden arrastrando, categorías y estados sin recargar ---- */
            case 'projects_order':
                // Reordena la lista completa: los trabajos movidos ocupan los huecos que tenían (sirve también con filtros)
                $moved = array_map('intval', (array)($_POST['order'] ?? []));
                $all = array_map('intval', $pdo->query('SELECT id FROM projects ORDER BY sort, id DESC')->fetchAll(PDO::FETCH_COLUMN));
                $slots = array_keys(array_filter($all, fn($id) => in_array($id, $moved, true)));
                foreach ($slots as $k => $pos) $all[$pos] = $moved[$k];
                $pdo->beginTransaction();
                foreach ($all as $i => $pid) $pdo->prepare('UPDATE projects SET sort = ? WHERE id = ?')->execute([$i, $pid]);
                $pdo->commit();
                json_out(['ok' => true, 'msg' => 'Orden de los trabajos guardado']);
            case 'images_order':
                $pdo->beginTransaction();
                foreach ((array)($_POST['order'] ?? []) as $i => $iid) $pdo->prepare('UPDATE project_images SET sort = ? WHERE id = ?')->execute([$i, (int)$iid]);
                $pdo->commit();
                json_out(['ok' => true, 'msg' => 'Orden de las fotos guardado']);
            case 'project_remove':
                $pid = (int)post('id');
                delete_upload($pdo->query("SELECT cover FROM projects WHERE id = $pid")->fetchColumn() ?: null);
                foreach ($pdo->query("SELECT file FROM project_images WHERE project_id = $pid")->fetchAll(PDO::FETCH_COLUMN) as $f) delete_upload($f);
                $pdo->prepare('DELETE FROM projects WHERE id = ?')->execute([$pid]);
                json_out(['ok' => true, 'msg' => 'Trabajo eliminado']);
            case 'project_cat':
                $pid = (int)post('id'); $cid = (int)post('cat');
                $st = $pdo->prepare('SELECT COUNT(*) FROM project_categories WHERE project_id = ? AND category_id = ?'); $st->execute([$pid, $cid]);
                if ($st->fetchColumn()) { $pdo->prepare('DELETE FROM project_categories WHERE project_id = ? AND category_id = ?')->execute([$pid, $cid]); $on = false; }
                else { $pdo->prepare('INSERT INTO project_categories VALUES (?,?)')->execute([$pid, $cid]); $on = true; }
                json_out(['ok' => true, 'on' => $on, 'msg' => $on ? 'Categoría añadida' : 'Categoría quitada']);
            case 'project_flag':
                $pid = (int)post('id'); $field = post('field') === 'published' ? 'published' : 'featured';
                $pdo->exec("UPDATE projects SET $field = 1 - $field WHERE id = $pid");
                $on = (bool)$pdo->query("SELECT $field FROM projects WHERE id = $pid")->fetchColumn();
                json_out(['ok' => true, 'on' => $on, 'msg' => $field === 'featured' ? ($on ? 'Destacado en portada' : 'Quitado de portada') : ($on ? 'Publicado' : 'Oculto en la web')]);

            /* ---- Trabajos ---- */
            case 'project_save':
                $id = (int)post('id'); $title = post('title');
                if ($title === '') throw new RuntimeException('Escribe el título del trabajo.');
                $rawSlug = post('slug');
                if (preg_match('~^(https?:|www\.)|\.(com|es|net|org)(/|$)~i', $rawSlug)) $rawSlug = ''; // pegaron una web: usar el título
                $slug = unique_slug('projects', slugify($rawSlug ?: $title), $id);
                $body = post('body'); if ($body !== '' && $body[0] === '<') $body = sanitize_html($body);
                $summary = post('summary'); if ($summary !== '' && $summary[0] === '<') $summary = sanitize_html($summary);
                $url = normalize_url(post('url'));
                if (post('url') !== '' && $url === '') throw new RuntimeException('El enlace al proyecto no parece una dirección web válida.');
                $vals = [$title, $slug, post('client'), $summary, $body, $url, isset($_POST['featured']) ? 1 : 0, isset($_POST['published']) ? 1 : 0, (int)post('sort', '100'), post('meta_title'), post('meta_description')];
                if ($id) {
                    $pdo->prepare("UPDATE projects SET title=?, slug=?, client=?, summary=?, body=?, url=?, featured=?, published=?, sort=?, meta_title=?, meta_description=?, updated_at=datetime('now','localtime') WHERE id=?")->execute([...$vals, $id]);
                } else {
                    $pdo->prepare('INSERT INTO projects (title, slug, client, summary, body, url, featured, published, sort, meta_title, meta_description) VALUES (?,?,?,?,?,?,?,?,?,?,?)')->execute($vals);
                    $id = (int)$pdo->lastInsertId();
                }
                if ($cover = upload_image($_FILES['cover'] ?? [], 'trabajos')) {
                    delete_upload($pdo->query("SELECT cover FROM projects WHERE id = $id")->fetchColumn());
                    $pdo->prepare('UPDATE projects SET cover = ? WHERE id = ?')->execute([$cover, $id]);
                }
                $pdo->prepare('DELETE FROM project_categories WHERE project_id = ?')->execute([$id]);
                foreach ((array)($_POST['cats'] ?? []) as $c) $pdo->prepare('INSERT OR IGNORE INTO project_categories VALUES (?,?)')->execute([$id, (int)$c]);
                $max = (int)$pdo->query("SELECT COALESCE(MAX(sort),0) FROM project_images WHERE project_id = $id")->fetchColumn();
                foreach (files_list('gallery') as $k => $f) {
                    if ($img = upload_image($f, 'trabajos')) $pdo->prepare('INSERT INTO project_images (project_id, file, sort) VALUES (?,?,?)')->execute([$id, $img, $max + $k + 1]);
                }
                foreach ((array)($_POST['del_img'] ?? []) as $imgId) {
                    $st = $pdo->prepare('SELECT file FROM project_images WHERE id = ? AND project_id = ?'); $st->execute([(int)$imgId, $id]);
                    delete_upload($st->fetchColumn() ?: null);
                    $pdo->prepare('DELETE FROM project_images WHERE id = ?')->execute([(int)$imgId]);
                }
                flash('Trabajo guardado.'); go("p=project&id=$id");
            case 'project_delete':
                $id = (int)post('id');
                delete_upload($pdo->query("SELECT cover FROM projects WHERE id = $id")->fetchColumn());
                foreach ($pdo->query("SELECT file FROM project_images WHERE project_id = $id")->fetchAll(PDO::FETCH_COLUMN) as $f) delete_upload($f);
                $pdo->prepare('DELETE FROM projects WHERE id = ?')->execute([$id]);
                flash('Trabajo eliminado.'); go('p=projects');
            case 'project_toggle':
                $id = (int)post('id'); $field = post('field') === 'published' ? 'published' : 'featured';
                $pdo->exec("UPDATE projects SET $field = 1 - $field WHERE id = $id");
                go('p=projects' . (post('back') ? '&' . post('back') : ''));

            /* ---- Blog ---- */
            case 'post_save':
                $id = (int)post('id'); $title = post('title');
                if ($title === '') throw new RuntimeException('Escribe el título del artículo.');
                $slug = unique_slug('posts', slugify(post('slug') ?: $title), $id);
                $date = post('published_at') ? date('Y-m-d H:i:s', strtotime(post('published_at'))) : date('Y-m-d H:i:s');
                $body = post('body'); if ($body !== '' && $body[0] === '<') $body = sanitize_html($body);
                $vals = [$title, $slug, post('excerpt'), $body, isset($_POST['published']) ? 1 : 0, $date, post('meta_title'), post('meta_description')];
                if ($id) $pdo->prepare("UPDATE posts SET title=?, slug=?, excerpt=?, body=?, published=?, published_at=?, meta_title=?, meta_description=?, updated_at=datetime('now','localtime') WHERE id=?")->execute([...$vals, $id]);
                else { $pdo->prepare('INSERT INTO posts (title, slug, excerpt, body, published, published_at, meta_title, meta_description) VALUES (?,?,?,?,?,?,?,?)')->execute($vals); $id = (int)$pdo->lastInsertId(); }
                if ($cover = upload_image($_FILES['cover'] ?? [], 'blog')) {
                    delete_upload($pdo->query("SELECT cover FROM posts WHERE id = $id")->fetchColumn());
                    $pdo->prepare('UPDATE posts SET cover = ? WHERE id = ?')->execute([$cover, $id]);
                }
                flash('Artículo guardado.'); go("p=post&id=$id");
            case 'post_delete':
                $id = (int)post('id');
                delete_upload($pdo->query("SELECT cover FROM posts WHERE id = $id")->fetchColumn());
                $pdo->prepare('DELETE FROM posts WHERE id = ?')->execute([$id]);
                flash('Artículo eliminado.'); go('p=posts');

            /* ---- SEO de páginas fijas ---- */
            case 'seo_save':
                $path = post('path');
                if (!isset(seo_defaults()[$path])) throw new RuntimeException('Página no válida.');
                $pdo->prepare("INSERT INTO seo_pages (path, title, description, updated_at) VALUES (?,?,?,datetime('now','localtime'))
                    ON CONFLICT(path) DO UPDATE SET title = excluded.title, description = excluded.description, updated_at = excluded.updated_at")
                    ->execute([$path, post('title'), post('description')]);
                flash('SEO guardado. Deja un campo vacío para volver al texto por defecto.'); go('p=seo');

            /* ---- Cuenta ---- */
            case 'account':
                $st = $pdo->prepare('SELECT pass_hash FROM users WHERE id = ?'); $st->execute([user()['id']]);
                if (!password_verify(post('current'), $st->fetchColumn())) throw new RuntimeException('La contraseña actual no es correcta.');
                if (strlen(post('new')) < 10) throw new RuntimeException('La nueva contraseña debe tener al menos 10 caracteres.');
                $pdo->prepare('UPDATE users SET pass_hash = ? WHERE id = ?')->execute([password_hash(post('new'), PASSWORD_DEFAULT), user()['id']]);
                flash('Contraseña cambiada.'); go('p=account');
        }
    } catch (Throwable $ex) {
        flash('⚠ ' . $ex->getMessage());
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/admin/')); exit;
    }
}

/* Exportar registro de consentimientos de cookies (prueba del consentimiento) */
if ($p === 'consents_csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="consentimientos-cookies-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w'); fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Fecha', 'ID consentimiento', 'Versión', 'Análisis', 'Publicidad', 'Terceros', 'IP (anonimizada)', 'Navegador'], ';');
    foreach ($pdo->query('SELECT * FROM cookie_consents ORDER BY created_at DESC') as $c) fputcsv($out, [$c['created_at'], $c['consent_id'], $c['version'], $c['analytics'] ? 'Sí' : 'No', $c['marketing'] ? 'Sí' : 'No', $c['external'] ? 'Sí' : 'No', $c['ip'], $c['user_agent']], ';');
    exit;
}

/* Exportar contactos a CSV (Excel) */
if ($p === 'leads_csv') {
    header('Content-Type: text/csv; charset=utf-8');
    $svc = trim($_GET['svc'] ?? '');
    header('Content-Disposition: attachment; filename="' . ($svc ? 'lista-' . slugify($svc) : 'contactos-atica') . '-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w'); fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Fecha', 'Nombre', 'Teléfono', 'Email', 'Servicio', 'Mensaje', 'Estado', 'Notas'], ';');
    $st = $pdo->prepare("SELECT * FROM leads WHERE status <> 'spam'" . ($svc ? ' AND service = ?' : '') . ' ORDER BY created_at DESC'); $st->execute($svc ? [$svc] : []);
    foreach ($st as $l) fputcsv($out, [$l['created_at'], $l['name'], $l['phone'], $l['email'], $l['service'], $l['message'], LEAD_STATUSES[$l['status']] ?? $l['status'], $l['notes']], ';');
    exit;
}

/* =============================================================
   PANTALLAS
   ============================================================= */
switch ($p) {

/* ---------------- INICIO ---------------- */
case 'dashboard':
    $c = fn($sql) => (int)$pdo->query($sql)->fetchColumn();
    $stats = [
        ['Contactos nuevos', $c("SELECT COUNT(*) FROM leads WHERE status='nuevo'"), 'leads&status=nuevo'],
        ['Contactos este mes', $c("SELECT COUNT(*) FROM leads WHERE status <> 'spam' AND created_at >= date('now','start of month')"), 'leads'],
        ['Trabajos publicados', $c('SELECT COUNT(*) FROM projects WHERE published=1'), 'projects'],
        ['Destacados en portada', $c('SELECT COUNT(*) FROM projects WHERE featured=1 AND published=1'), 'projects&f=featured'],
        ['Logos visibles', $c('SELECT COUNT(*) FROM clients WHERE visible=1'), 'clients'],
        ['Artículos del blog', $c('SELECT COUNT(*) FROM posts WHERE published=1'), 'posts'],
        ['Consentimientos de cookies', $c('SELECT COUNT(*) FROM cookie_consents'), 'consents_csv'],
    ];
    $last = $pdo->query("SELECT * FROM leads WHERE status <> 'spam' ORDER BY created_at DESC LIMIT 6")->fetchAll();
    layout_start('Inicio', 'dashboard'); ?>
    <header class="head"><h1>Hola 👋</h1><p class="muted">Resumen de tu web</p></header>
    <div class="stats"><?php foreach ($stats as [$l, $n, $q]): ?><a class="stat card" href="/admin/?p=<?= $q ?>"><b><?= $n ?></b><span><?= $l ?></span></a><?php endforeach; ?></div>
    <section class="card">
      <div class="card-head"><h2>Últimos contactos</h2><a href="/admin/?p=leads">Ver todos →</a></div>
      <?php if (!$last): ?><p class="muted">Todavía no ha llegado ningún contacto desde la web.</p><?php else: ?>
      <table class="table"><tbody><?php foreach ($last as $l): ?>
        <tr onclick="location='/admin/?p=lead&id=<?= $l['id'] ?>'"><td><span class="pill s-<?= e($l['status']) ?>"><?= e(LEAD_STATUSES[$l['status']] ?? $l['status']) ?></span></td><td><b><?= e($l['name']) ?></b><br><small class="muted"><?= e($l['email']) ?></small></td><td><?= e($l['service']) ?></td><td class="muted nowrap"><?= e(date('d/m/Y H:i', strtotime($l['created_at']))) ?></td></tr>
      <?php endforeach; ?></tbody></table><?php endif; ?>
    </section>
    <?php $eng = webp_engine(); ?>
    <p class="muted small" style="margin-top:14px">Conversión de imágenes a WebP: <?= $eng ? '<b style="color:#1f9d55">activa</b> (' . ($eng === 'imagick' ? 'Imagick' : 'GD') . ')' : '<b style="color:#c62828">no disponible en el servidor</b>: pide a tu hosting que active WebP en GD o la extensión Imagick' ?></p>
    <div class="quick">
      <a class="btn" href="/admin/?p=project">+ Nuevo trabajo</a>
      <a class="btn btn-light" href="/admin/?p=client">+ Nuevo logo</a>
      <a class="btn btn-light" href="/admin/?p=post">+ Nuevo artículo</a>
    </div>
    <?php layout_end(); break;

/* ---------------- CONTACTOS ---------------- */
case 'leads':
    $status = $_GET['status'] ?? ''; $q = trim($_GET['q'] ?? ''); $svc = trim($_GET['svc'] ?? '');
    $where = []; $args = [];
    if ($svc !== '') { $where[] = 'service = ?'; $args[] = $svc; }
    if (isset(LEAD_STATUSES[$status])) { $where[] = 'status = ?'; $args[] = $status; } else { $where[] = "status <> 'spam'"; }
    if ($q !== '') { $where[] = '(name LIKE ? OR email LIKE ? OR phone LIKE ? OR message LIKE ?)'; array_push($args, "%$q%", "%$q%", "%$q%", "%$q%"); }
    $st = $pdo->prepare('SELECT * FROM leads' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY created_at DESC'); $st->execute($args);
    $rows = $st->fetchAll();
    $counts = $pdo->query('SELECT status, COUNT(*) n FROM leads GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
    $kitList = 'Kit Digital – lista de espera';
    $kitCount = (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE status <> 'spam' AND service = " . $pdo->quote($kitList))->fetchColumn();
    $emails = array_values(array_unique(array_filter(array_column($rows, 'email'))));
    layout_start('Contactos', 'leads'); ?>
    <header class="head"><h1><?= $svc ? e($svc) : 'Contactos' ?></h1>
      <div class="head-actions">
        <?php if ($emails): ?><button type="button" class="btn btn-light" data-copy="<?= e(implode(', ', $emails)) ?>">Copiar <?= count($emails) === 1 ? 'el email' : count($emails) . ' emails' ?></button><?php endif; ?>
        <a class="btn btn-light" href="/admin/?p=leads_csv<?= $svc ? '&svc=' . rawurlencode($svc) : '' ?>">Exportar a Excel</a><a class="btn" href="/admin/?p=lead">+ Añadir</a>
      </div></header>
    <?php if ($kitCount || $svc === $kitList): ?>
    <a class="kit-list-banner <?= $svc === $kitList ? 'on' : '' ?>" href="/admin/?p=leads<?= $svc === $kitList ? '' : '&svc=' . rawurlencode($kitList) ?>">
      <b>Kit Digital – lista de espera</b><span><?= $kitCount ?> <?= $kitCount === 1 ? 'persona espera' : 'personas esperan' ?> el aviso de la nueva convocatoria</span><i><?= $svc === $kitList ? 'Ver todos los contactos ←' : 'Ver lista →' ?></i>
    </a>
    <?php endif; ?>
    <div class="filters">
      <a href="/admin/?p=leads<?= $svc ? '&svc=' . rawurlencode($svc) : '' ?>" class="<?= $status === '' ? 'on' : '' ?>">Todos <small><?= array_sum($counts) - ($counts['spam'] ?? 0) ?></small></a>
      <?php foreach (LEAD_STATUSES as $k => $l): ?><a href="/admin/?p=leads&status=<?= $k ?>" class="<?= $status === $k ? 'on' : '' ?>"><?= $l ?> <small><?= $counts[$k] ?? 0 ?></small></a><?php endforeach; ?>
      <form><input type="hidden" name="p" value="leads"><?php if ($svc): ?><input type="hidden" name="svc" value="<?= e($svc) ?>"><?php endif; ?><input name="q" placeholder="Buscar…" value="<?= e($q) ?>"></form>
    </div>
    <div class="card"><?php if (!$rows): ?><p class="muted">No hay contactos.</p><?php else: ?>
      <table class="table"><thead><tr><th>Estado</th><th>Nombre</th><th>Teléfono</th><th>Servicio</th><th>Fecha</th></tr></thead><tbody>
      <?php foreach ($rows as $l): ?><tr onclick="location='/admin/?p=lead&id=<?= $l['id'] ?>'">
        <td><span class="pill s-<?= e($l['status']) ?>"><?= e(LEAD_STATUSES[$l['status']] ?? $l['status']) ?></span></td>
        <td><b><?= e($l['name']) ?></b><br><small class="muted"><?= e($l['email']) ?></small></td>
        <td class="nowrap"><?= e($l['phone']) ?></td><td><?= e($l['service']) ?></td>
        <td class="muted nowrap"><?= e(date('d/m/Y H:i', strtotime($l['created_at']))) ?></td></tr><?php endforeach; ?>
      </tbody></table><?php endif; ?></div>
    <?php layout_end(); break;

case 'lead':
    $id = (int)($_GET['id'] ?? 0);
    $l = $id ? $pdo->query("SELECT * FROM leads WHERE id = $id")->fetch() : null;
    layout_start($l ? $l['name'] : 'Nuevo contacto', 'leads'); ?>
    <header class="head"><div><a class="back" href="/admin/?p=leads">← Contactos</a><h1><?= $l ? e($l['name']) : 'Nuevo contacto' ?></h1></div></header>
    <?php if ($l):
      $wa = preg_replace('/\D/', '', $l['phone']); if ($wa && strlen($wa) === 9) $wa = '34' . $wa; ?>
    <div class="grid-2">
      <section class="card">
        <dl class="dl">
          <dt>Fecha</dt><dd><?= e(date('d/m/Y H:i', strtotime($l['created_at']))) ?></dd>
          <dt>Email</dt><dd><a href="mailto:<?= e($l['email']) ?>"><?= e($l['email']) ?></a></dd>
          <dt>Teléfono</dt><dd><?= $l['phone'] ? '<a href="tel:' . e($l['phone']) . '">' . e($l['phone']) . '</a>' : '—' ?></dd>
          <dt>Servicio</dt><dd><?= e($l['service'] ?: '—') ?></dd>
          <dt>Origen</dt><dd class="muted"><?= e($l['page'] ?: '—') ?></dd>
        </dl>
        <h3>Mensaje</h3><p class="msg"><?= nl2br(e($l['message'] ?: '(sin mensaje)')) ?></p>
        <div class="row-actions">
          <a class="btn" href="mailto:<?= e($l['email']) ?>?subject=<?= rawurlencode('Tu proyecto con Atica Publicidad') ?>">Responder por email</a>
          <?php if ($wa): ?><a class="btn btn-wa" href="https://wa.me/<?= $wa ?>" target="_blank">WhatsApp</a><?php endif; ?>
        </div>
      </section>
      <form class="card" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="lead_save"><input type="hidden" name="id" value="<?= $l['id'] ?>">
        <label>Estado<select name="status"><?php foreach (LEAD_STATUSES as $k => $s): ?><option value="<?= $k ?>" <?= $l['status'] === $k ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></label>
        <label>Notas internas<textarea name="notes" rows="8" placeholder="Llamado el día…, presupuesto de…"><?= e($l['notes']) ?></textarea></label>
        <button class="btn">Guardar</button>
      </form>
    </div>
    <form method="post" class="danger-zone"><?= csrf_field() ?><input type="hidden" name="action" value="lead_delete"><input type="hidden" name="id" value="<?= $l['id'] ?>"><button class="link-danger" data-confirm="¿Eliminar este contacto?">Eliminar contacto</button></form>
    <?php else: ?>
    <form class="card form" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="lead_new">
      <div class="grid-2"><label>Nombre<input name="name" required></label><label>Email<input name="email" type="email"></label></div>
      <div class="grid-2"><label>Teléfono<input name="phone"></label><label>Servicio<input name="service"></label></div>
      <label>Mensaje / necesidad<textarea name="message" rows="4"></textarea></label>
      <div class="grid-2"><label>Estado<select name="status"><?php foreach (LEAD_STATUSES as $k => $s): ?><option value="<?= $k ?>"><?= $s ?></option><?php endforeach; ?></select></label><label>Notas<input name="notes"></label></div>
      <button class="btn">Añadir contacto</button>
    </form>
    <?php endif; layout_end(); break;

/* ---------------- TRABAJOS ---------------- */
case 'projects':
    $f = $_GET['f'] ?? ''; $cat = (int)($_GET['cat'] ?? 0);
    $sql = 'SELECT p.*, (SELECT COUNT(*) FROM project_images i WHERE i.project_id = p.id) imgs FROM projects p WHERE 1';
    if ($f === 'featured') $sql .= ' AND featured = 1';
    if ($cat) $sql .= " AND id IN (SELECT project_id FROM project_categories WHERE category_id = $cat)";
    $rows = attach_categories($pdo->query($sql . ' ORDER BY sort, id DESC')->fetchAll());
    $cats = get_categories();
    layout_start('Trabajos', 'projects'); ?>
    <header class="head"><h1>Trabajos</h1><div class="head-actions"><a class="btn" href="/admin/?p=project">+ Nuevo trabajo</a></div></header>
    <p class="muted tip"><b>Arrastra las fichas</b> para cambiar el orden en la web (se guarda solo). Pulsa las <b>categorías</b> de cada ficha para asignarlas o quitarlas. ⭐ Los <b>destacados</b> salen en la portada (se recomiendan 8).</p>
    <div class="filters">
      <a href="/admin/?p=projects" class="<?= !$f && !$cat ? 'on' : '' ?>">Todos</a>
      <a href="/admin/?p=projects&f=featured" class="<?= $f === 'featured' ? 'on' : '' ?>">⭐ Destacados</a>
      <?php foreach ($cats as $c): ?><a href="/admin/?p=projects&cat=<?= $c['id'] ?>" class="<?= $cat == $c['id'] ? 'on' : '' ?>"><?= e($c['name']) ?> <small><?= $c['total'] ?></small></a><?php endforeach; ?>
    </div>
    <div class="cards" data-sort="projects_order">
    <?php foreach ($rows as $r): $mine = array_column($r['categories'], 'slug'); ?>
      <article class="pcard card <?= $r['published'] ? '' : 'off' ?>" data-id="<?= $r['id'] ?>">
        <span class="drag-handle" title="Arrastra para ordenar" aria-hidden="true">⠿</span>
        <a class="pcard-img" href="/admin/?p=project&id=<?= $r['id'] ?>" draggable="false"><?php if ($r['cover']): ?><img src="<?= e(img_url($r['cover'])) ?>" alt="" loading="lazy" draggable="false"><?php endif; ?></a>
        <div class="pcard-body">
          <a href="/admin/?p=project&id=<?= $r['id'] ?>" draggable="false"><b><?= e($r['title']) ?></b></a>
          <div class="pcard-cats">
            <?php foreach ($cats as $c): ?><button type="button" class="cat-chip <?= in_array($c['slug'], $mine, true) ? 'on' : '' ?>" data-ajax="project_cat" data-id="<?= $r['id'] ?>" data-cat="<?= $c['id'] ?>"><?= e($c['name']) ?></button><?php endforeach; ?>
          </div>
          <div class="pcard-actions">
            <button type="button" class="chip <?= $r['featured'] ? 'on' : '' ?>" data-ajax="project_flag" data-field="featured" data-id="<?= $r['id'] ?>" data-on="⭐ Destacado" data-off="☆ Destacar"><?= $r['featured'] ? '⭐ Destacado' : '☆ Destacar' ?></button>
            <button type="button" class="chip <?= $r['published'] ? 'on' : '' ?>" data-ajax="project_flag" data-field="published" data-id="<?= $r['id'] ?>" data-on="Publicado" data-off="Oculto"><?= $r['published'] ? 'Publicado' : 'Oculto' ?></button>
            <span class="muted small"><?= (int)$r['imgs'] + ($r['cover'] ? 1 : 0) ?> fotos</span>
            <button type="button" class="del-btn" data-remove="project_remove" data-id="<?= $r['id'] ?>" data-name="<?= e($r['title']) ?>" title="Eliminar trabajo" aria-label="Eliminar <?= e($r['title']) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v6M14 11v6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
    </div>
    <?php layout_end(); break;

case 'project':
    $id = (int)($_GET['id'] ?? 0);
    $r = $id ? $pdo->query("SELECT * FROM projects WHERE id = $id")->fetch() : null;
    $r = $r ?: ['id' => 0, 'title' => '', 'slug' => '', 'client' => '', 'summary' => '', 'body' => '', 'cover' => '', 'url' => '', 'featured' => 0, 'published' => 1, 'sort' => 100, 'meta_title' => '', 'meta_description' => ''];
    $mine = $id ? $pdo->query("SELECT category_id FROM project_categories WHERE project_id = $id")->fetchAll(PDO::FETCH_COLUMN) : [];
    $imgs = $id ? $pdo->query("SELECT * FROM project_images WHERE project_id = $id ORDER BY sort, id")->fetchAll() : [];
    layout_start($r['title'] ?: 'Nuevo trabajo', 'projects'); ?>
    <header class="head"><div><a class="back" href="/admin/?p=projects">← Trabajos</a><h1><?= e($r['title'] ?: 'Nuevo trabajo') ?></h1></div>
      <?php if ($id && $r['published']): ?><div class="head-actions"><a class="btn btn-light" href="/proyectos/<?= e($r['slug']) ?>/" target="_blank">Ver en la web ↗</a></div><?php endif; ?></header>
    <form class="form" method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="project_save"><input type="hidden" name="id" value="<?= $r['id'] ?>">
      <div class="grid-main">
        <section class="card">
          <label>Título<input id="t" name="title" required value="<?= e($r['title']) ?>"></label>
          <div class="grid-2">
            <label>Cliente<input name="client" value="<?= e($r['client']) ?>"></label>
            <label>Dirección de esta página en tu web <small><?= e(parse_url(SITE_URL, PHP_URL_HOST)) ?>/proyectos/<b data-slug-preview><?= e($r['slug'] ?: '…') ?></b>/</small><input name="slug" data-slug-from="#t" value="<?= e($r['slug']) ?>"></label>
          </div>
          <div class="field-editor"><span class="lbl">Resumen <small>(1-2 frases: se ve en las tarjetas de proyectos y como entradilla de la página del trabajo)</small></span>
            <div class="editor mini" data-editor="summary" data-toolbar="mini"><?= render_body($r['summary']) ?></div><textarea name="summary" hidden><?= e($r['summary']) ?></textarea></div>
          <div class="field-editor"><span class="lbl">Descripción completa <small>Puedes pegar desde Word o Google Docs: se mantienen negritas, cursivas, títulos, listas y enlaces.</small></span>
            <div class="editor" data-editor="body" style="min-height:260px"><?= render_body($r['body']) ?></div><textarea name="body" hidden><?= e($r['body']) ?></textarea></div>
          <label>Web del cliente o enlace externo <small>(opcional: aparece en la página del trabajo como «Visitar la web»)</small>
            <span class="url-row"><input name="url" type="text" inputmode="url" value="<?= e($r['url']) ?>" placeholder="www.webdelcliente.com"><?php if ($r['url']): ?><a class="btn btn-light" href="<?= e($r['url']) ?>" target="_blank" rel="noopener">Abrir ↗</a><?php endif; ?></span></label>

          <h3>Galería</h3>
          <?php if ($imgs): ?>
          <p class="muted small" style="margin:-4px 0 10px">Arrastra las fotos para cambiar el orden en que se ven en la web (se guarda solo).</p>
          <div class="gallery" data-sort="images_order"><?php foreach ($imgs as $i): ?>
            <div class="gimg" data-id="<?= $i['id'] ?>">
              <span class="drag-handle" aria-hidden="true">⠿</span>
              <img src="<?= e(img_url($i['file'])) ?>" alt="" draggable="false">
              <label class="gdel"><input type="checkbox" name="del_img[]" value="<?= $i['id'] ?>"> Eliminar</label>
            </div>
          <?php endforeach; ?></div><?php endif; ?>
          <label class="drop">Añadir fotos a la galería <small>(puedes elegir varias)</small><input type="file" name="gallery[]" accept="image/*" multiple data-preview="#gprev"></label>
          <div class="preview" id="gprev"></div>
        </section>
        <aside>
          <section class="card">
            <label class="check"><input type="checkbox" name="published" <?= $r['published'] ? 'checked' : '' ?>> Publicado</label>
            <label class="check"><input type="checkbox" name="featured" <?= $r['featured'] ? 'checked' : '' ?>> ⭐ Destacado en portada</label>
            <label>Orden <small>(menor = antes)</small><input type="number" name="sort" value="<?= (int)$r['sort'] ?>"></label>
            <button class="btn full">Guardar trabajo</button>
          </section>
          <section class="card">
            <h3>Imagen principal</h3>
            <div class="preview cover" id="cprev"><?php if ($r['cover']): ?><img src="<?= e(img_url($r['cover'])) ?>" alt=""><?php endif; ?></div>
            <label class="drop">Cambiar imagen<input type="file" name="cover" accept="image/*" data-preview="#cprev"></label>
            <p class="muted small">Recomendado: vertical u horizontal, mínimo 1200 px de ancho.</p>
          </section>
          <section class="card">
            <h3>Categorías</h3>
            <?php foreach (get_categories() as $c): ?><label class="check"><input type="checkbox" name="cats[]" value="<?= $c['id'] ?>" <?= in_array($c['id'], $mine) ? 'checked' : '' ?>> <?= e($c['name']) ?></label><?php endforeach; ?>
            <a class="small" href="/admin/?p=categories">Gestionar categorías</a>
          </section>
          <section class="card">
            <h3>SEO <small class="muted">(opcional)</small></h3>
            <label>Título para Google<input name="meta_title" maxlength="70" value="<?= e($r['meta_title']) ?>"></label>
            <label>Descripción para Google<textarea name="meta_description" rows="3" maxlength="170"><?= e($r['meta_description']) ?></textarea></label>
          </section>
        </aside>
      </div>
    </form>
    <?php if ($id): ?><form method="post" class="danger-zone"><?= csrf_field() ?><input type="hidden" name="action" value="project_delete"><input type="hidden" name="id" value="<?= $id ?>"><button class="link-danger" data-confirm="¿Eliminar este trabajo y sus fotos?">Eliminar trabajo</button></form><?php endif;
    layout_end(); break;

/* ---------------- CATEGORÍAS ---------------- */
case 'categories':
    $cats = get_categories(); $edit = (int)($_GET['id'] ?? 0);
    layout_start('Categorías', 'categories'); ?>
    <header class="head"><h1>Categorías de trabajos</h1></header>
    <div class="grid-2">
      <section class="card"><table class="table"><thead><tr><th>Nombre</th><th>Trabajos</th><th>Orden</th><th></th></tr></thead><tbody>
      <?php foreach ($cats as $c): ?><tr>
        <td><b><?= e($c['name']) ?></b><br><small class="muted"><?= e($c['slug']) ?></small></td><td><?= $c['total'] ?></td><td><?= $c['sort'] ?></td>
        <td class="nowrap"><a href="/admin/?p=categories&id=<?= $c['id'] ?>">Editar</a>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="action" value="cat_delete"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="link-danger" data-confirm="¿Eliminar la categoría «<?= e($c['name']) ?>»?">Eliminar</button></form></td>
      </tr><?php endforeach; ?></tbody></table></section>
      <?php $ec = $edit ? $pdo->query("SELECT * FROM categories WHERE id = $edit")->fetch() : null; ?>
      <form class="card form" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="cat_save"><input type="hidden" name="id" value="<?= $ec['id'] ?? 0 ?>">
        <h2><?= $ec ? 'Editar categoría' : 'Nueva categoría' ?></h2>
        <label>Nombre<input id="cn" name="name" required value="<?= e($ec['name'] ?? '') ?>"></label>
        <label>Dirección (slug)<input name="slug" data-slug-from="#cn" value="<?= e($ec['slug'] ?? '') ?>"></label>
        <label>Orden<input type="number" name="sort" value="<?= (int)($ec['sort'] ?? count($cats)) ?>"></label>
        <button class="btn"><?= $ec ? 'Guardar' : 'Añadir' ?></button> <?php if ($ec): ?><a href="/admin/?p=categories">Cancelar</a><?php endif; ?>
      </form>
    </div>
    <?php layout_end(); break;

/* ---------------- SERVICIOS ---------------- */
case 'services':
    $rows = get_services(true);
    layout_start('Servicios', 'services'); ?>
    <header class="head"><h1>Servicios</h1></header>
    <p class="muted tip">La foto aparece al pasar el ratón por cada servicio en la portada. Mejor horizontal, mínimo 1000 px de ancho.</p>
    <div class="cards">
    <?php foreach ($rows as $r): ?>
      <a class="pcard card <?= $r['visible'] ? '' : 'off' ?>" href="/admin/?p=service&id=<?= $r['id'] ?>">
        <span class="pcard-img"><?php if ($r['img']): ?><img src="<?= e(img_url($r['img'])) ?>" alt="" loading="lazy"><?php endif; ?></span>
        <span class="pcard-body"><b><?= e($r['name']) ?></b><small class="muted"><?= e($r['short']) ?></small><span class="muted small">Orden <?= (int)$r['sort'] ?><?= $r['visible'] ? '' : ' · Oculto' ?></span></span>
      </a>
    <?php endforeach; ?>
    </div>
    <?php layout_end(); break;

case 'service':
    $id = (int)($_GET['id'] ?? 0);
    $r = $pdo->query("SELECT * FROM services WHERE id = $id")->fetch();
    if (!$r) go('p=services');
    layout_start($r['name'], 'services'); ?>
    <header class="head"><div><a class="back" href="/admin/?p=services">← Servicios</a><h1><?= e($r['name']) ?></h1></div></header>
    <form class="card form narrow" method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="service_save"><input type="hidden" name="id" value="<?= $r['id'] ?>">
      <label>Nombre<input name="name" required value="<?= e($r['name']) ?>"></label>
      <label>Descripción corta <small>(aparece en la lista de servicios)</small><textarea name="short" rows="3"><?= e($r['short']) ?></textarea></label>
      <h3>Foto</h3>
      <div class="preview cover" id="sprev"><?php if ($r['img']): ?><img src="<?= e(img_url($r['img'])) ?>" alt=""><?php endif; ?></div>
      <label class="drop">Cambiar foto<input type="file" name="img" accept="image/*" data-preview="#sprev"></label>
      <div class="grid-2"><label>Orden<input type="number" name="sort" value="<?= (int)$r['sort'] ?>"></label><label class="check"><input type="checkbox" name="visible" <?= $r['visible'] ? 'checked' : '' ?>> Visible en la web</label></div>
      <p class="muted small">La dirección de la página (/servicios/<?= e($r['slug']) ?>/) no cambia para no perder posicionamiento.</p>
      <button class="btn">Guardar</button>
    </form>
    <?php layout_end(); break;

/* ---------------- LOGOS DE CLIENTES ---------------- */
case 'clients':
    $rows = $pdo->query('SELECT * FROM clients ORDER BY sort, name')->fetchAll();
    layout_start('Logos de clientes', 'clients'); ?>
    <header class="head"><h1>Logos de clientes</h1><div class="head-actions"><a class="btn" href="/admin/?p=client">+ Nuevo logo</a></div></header>
    <p class="muted tip">Arrastra los logos para cambiar el orden en la web. Los logos se muestran sobre fondo blanco: mejor PNG con fondo transparente o blanco.</p>
    <div class="logos" data-sort="clients_order">
    <?php foreach ($rows as $r): ?>
      <a class="logo card <?= $r['visible'] ? '' : 'off' ?>" href="/admin/?p=client&id=<?= $r['id'] ?>" data-id="<?= $r['id'] ?>" draggable="false">
        <span class="drag-handle" aria-hidden="true">⠿</span>
        <span class="logo-img"><img src="<?= e(img_url($r['logo'])) ?>" alt="" draggable="false"></span><small><?= e($r['name']) ?><?= $r['visible'] ? '' : ' (oculto)' ?></small>
      </a>
    <?php endforeach; ?>
    </div>
    <?php layout_end(); break;

case 'client':
    $id = (int)($_GET['id'] ?? 0);
    $r = $id ? $pdo->query("SELECT * FROM clients WHERE id = $id")->fetch() : null;
    $r = $r ?: ['id' => 0, 'name' => '', 'logo' => '', 'url' => '', 'visible' => 1, 'sort' => 100];
    layout_start($r['name'] ?: 'Nuevo logo', 'clients'); ?>
    <header class="head"><div><a class="back" href="/admin/?p=clients">← Logos</a><h1><?= e($r['name'] ?: 'Nuevo logo') ?></h1></div></header>
    <form class="card form narrow" method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="client_save"><input type="hidden" name="id" value="<?= $r['id'] ?>">
      <label>Nombre del cliente<input name="name" required value="<?= e($r['name']) ?>"></label>
      <div class="preview logo-prev" id="lprev"><?php if ($r['logo']): ?><img src="<?= e(img_url($r['logo'])) ?>" alt=""><?php endif; ?></div>
      <label class="drop"><?= $r['logo'] ? 'Cambiar logo' : 'Subir logo' ?> <small>(PNG transparente o fondo blanco)</small><input type="file" name="logo" accept="image/*" data-preview="#lprev" <?= $r['logo'] ? '' : 'required' ?>></label>
      <label>Web del cliente <small>(opcional)</small><input name="url" type="text" inputmode="url" value="<?= e($r['url']) ?>" placeholder="www.webdelcliente.com"></label>
      <div class="grid-2"><label>Orden<input type="number" name="sort" value="<?= (int)$r['sort'] ?>"></label><label class="check"><input type="checkbox" name="visible" <?= $r['visible'] ? 'checked' : '' ?>> Visible en la web</label></div>
      <button class="btn">Guardar</button>
    </form>
    <?php if ($id): ?><form method="post" class="danger-zone"><?= csrf_field() ?><input type="hidden" name="action" value="client_delete"><input type="hidden" name="id" value="<?= $id ?>"><button class="link-danger" data-confirm="¿Eliminar este logo?">Eliminar logo</button></form><?php endif;
    layout_end(); break;

/* ---------------- BLOG ---------------- */
case 'posts':
    $rows = $pdo->query('SELECT * FROM posts ORDER BY published_at DESC')->fetchAll();
    layout_start('Blog', 'posts'); ?>
    <header class="head"><h1>Blog</h1><div class="head-actions"><a class="btn" href="/admin/?p=post">+ Nuevo artículo</a></div></header>
    <div class="card"><table class="table"><thead><tr><th></th><th>Título</th><th>Fecha</th><th>Estado</th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?><tr onclick="location='/admin/?p=post&id=<?= $r['id'] ?>'">
      <td class="thumb"><?php if ($r['cover']): ?><img src="<?= e(img_url($r['cover'])) ?>" alt=""><?php endif; ?></td>
      <td><b><?= e($r['title']) ?></b><br><small class="muted"><?= e(mb_strimwidth($r['excerpt'], 0, 110, '…')) ?></small></td>
      <td class="nowrap muted"><?= e(date('d/m/Y', strtotime($r['published_at']))) ?></td>
      <td><span class="pill <?= $r['published'] ? 's-cliente' : 's-descartado' ?>"><?= $r['published'] ? (strtotime($r['published_at']) > time() ? 'Programado' : 'Publicado') : 'Borrador' ?></span></td>
    </tr><?php endforeach; ?></tbody></table></div>
    <?php layout_end(); break;

case 'post':
    $id = (int)($_GET['id'] ?? 0);
    $r = $id ? $pdo->query("SELECT * FROM posts WHERE id = $id")->fetch() : null;
    $r = $r ?: ['id' => 0, 'title' => '', 'slug' => '', 'excerpt' => '', 'body' => '', 'cover' => '', 'published' => 1, 'published_at' => date('Y-m-d H:i:s'), 'meta_title' => '', 'meta_description' => ''];
    layout_start($r['title'] ?: 'Nuevo artículo', 'posts'); ?>
    <header class="head"><div><a class="back" href="/admin/?p=posts">← Blog</a><h1><?= e($r['title'] ?: 'Nuevo artículo') ?></h1></div>
      <?php if ($id && $r['published']): ?><div class="head-actions"><a class="btn btn-light" href="/blog/<?= e($r['slug']) ?>/" target="_blank">Ver en la web ↗</a></div><?php endif; ?></header>
    <form class="form" method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="post_save"><input type="hidden" name="id" value="<?= $r['id'] ?>">
      <div class="grid-main">
        <section class="card">
          <label>Título<input id="t" name="title" required value="<?= e($r['title']) ?>"></label>
          <label>Dirección en la web <small>/blog/…</small><input name="slug" data-slug-from="#t" value="<?= e($r['slug']) ?>"></label>
          <label>Entradilla <small>(resumen de 1-2 frases)</small><textarea name="excerpt" rows="2"><?= e($r['excerpt']) ?></textarea></label>
          <div class="field-editor"><span class="lbl">Texto del artículo <small>Puedes pegar desde Word o Google Docs: se mantienen negritas, cursivas, títulos, listas y enlaces.</small></span>
            <div class="editor" data-editor="body" style="min-height:480px"><?= render_body($r['body']) ?></div><textarea name="body" hidden><?= e($r['body']) ?></textarea></div>
        </section>
        <aside>
          <section class="card">
            <label class="check"><input type="checkbox" name="published" <?= $r['published'] ? 'checked' : '' ?>> Publicado</label>
            <label>Fecha de publicación <small>(si es futura, se publica ese día)</small><input type="datetime-local" name="published_at" value="<?= e(date('Y-m-d\TH:i', strtotime($r['published_at']))) ?>"></label>
            <button class="btn full">Guardar artículo</button>
          </section>
          <section class="card">
            <h3>Imagen de portada</h3>
            <div class="preview cover" id="cprev"><?php if ($r['cover']): ?><img src="<?= e(img_url($r['cover'])) ?>" alt=""><?php endif; ?></div>
            <label class="drop">Subir imagen<input type="file" name="cover" accept="image/*" data-preview="#cprev"></label>
          </section>
          <section class="card">
            <h3>SEO <small class="muted">(opcional)</small></h3>
            <label>Título para Google<input name="meta_title" maxlength="70" value="<?= e($r['meta_title']) ?>"></label>
            <label>Descripción para Google<textarea name="meta_description" rows="3" maxlength="170"><?= e($r['meta_description']) ?></textarea></label>
          </section>
        </aside>
      </div>
    </form>
    <?php if ($id): ?><form method="post" class="danger-zone"><?= csrf_field() ?><input type="hidden" name="action" value="post_delete"><input type="hidden" name="id" value="<?= $id ?>"><button class="link-danger" data-confirm="¿Eliminar este artículo?">Eliminar artículo</button></form><?php endif;
    layout_end(); break;

/* ---------------- SEO ---------------- */
case 'seo':
    $over = $pdo->query('SELECT * FROM seo_pages')->fetchAll(PDO::FETCH_UNIQUE);
    $edit = $_GET['path'] ?? '';
    layout_start('SEO', 'seo'); ?>
    <header class="head"><h1>SEO de las páginas</h1></header>
    <p class="muted tip">Título y descripción que muestra Google en los resultados. Los trabajos y artículos del blog tienen su propio apartado SEO dentro de cada uno.</p>
    <?php if ($edit && isset(seo_defaults()[$edit])):
      [$name, $dt, $dd] = seo_defaults()[$edit]; $o = $over[$edit] ?? ['title' => '', 'description' => '']; ?>
    <form class="card form" method="post" style="max-width:760px;margin-bottom:18px"><?= csrf_field() ?><input type="hidden" name="action" value="seo_save"><input type="hidden" name="path" value="<?= e($edit) ?>">
      <h2><?= e($name) ?> <small class="muted"><?= e($edit) ?></small></h2>
      <label>Título para Google <small data-count-for="st">(recomendado: 50-60 caracteres)</small><input id="st" name="title" maxlength="80" value="<?= e($o['title']) ?>" placeholder="<?= e($dt) ?>"></label>
      <label>Descripción para Google <small data-count-for="sd">(recomendado: 140-160 caracteres)</small><textarea id="sd" name="description" rows="3" maxlength="200" placeholder="<?= e($dd) ?>"><?= e($o['description']) ?></textarea></label>
      <div class="serp"><small><?= e(parse_url(SITE_URL, PHP_URL_HOST) . rtrim($edit, '/')) ?></small><b data-serp-title><?= e($o['title'] ?: $dt) ?></b><p data-serp-desc><?= e($o['description'] ?: $dd) ?></p></div>
      <button class="btn">Guardar</button> <a href="/admin/?p=seo">Cancelar</a>
    </form>
    <script>
    (() => { const t = document.getElementById('st'), d = document.getElementById('sd');
      const upd = () => {
        document.querySelector('[data-serp-title]').textContent = t.value || t.placeholder;
        document.querySelector('[data-serp-desc]').textContent = d.value || d.placeholder;
        [[t, 60], [d, 160]].forEach(([el, max]) => { const n = (el.value || el.placeholder).length; const c = document.querySelector('[data-count-for=' + el.id + ']'); c.textContent = n + ' caracteres' + (n > max ? ' · algo largo, Google puede cortarlo' : ''); c.style.color = n > max ? '#c62828' : ''; });
      }; t.addEventListener('input', upd); d.addEventListener('input', upd); upd(); })();
    </script>
    <?php endif; ?>
    <div class="card"><table class="table"><thead><tr><th>Página</th><th>Título en Google</th><th></th></tr></thead><tbody>
    <?php foreach (seo_defaults() as $path => [$name, $dt, $dd]): $o = $over[$path] ?? null; ?>
      <tr onclick="location='/admin/?p=seo&path=<?= rawurlencode($path) ?>'"><td><b><?= e($name) ?></b><br><small class="muted"><?= e($path) ?></small></td><td><?= e(($o['title'] ?? '') ?: $dt) ?></td><td class="nowrap"><?= $o && ($o['title'] || $o['description']) ? '<span class="pill s-cliente">Personalizado</span>' : '<span class="pill">Por defecto</span>' ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
    <?php layout_end(); break;

/* ---------------- CUENTA ---------------- */
case 'account':
    layout_start('Mi cuenta'); ?>
    <header class="head"><h1>Mi cuenta</h1><p class="muted"><?= e(user()['email']) ?></p></header>
    <form class="card form narrow" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="account">
      <h2>Cambiar contraseña</h2>
      <label>Contraseña actual<input type="password" name="current" required autocomplete="current-password"></label>
      <label>Nueva contraseña (mín. 10 caracteres)<input type="password" name="new" required minlength="10" autocomplete="new-password"></label>
      <button class="btn">Cambiar</button>
    </form>
    <?php layout_end(); break;

default:
    go('p=dashboard');
}
