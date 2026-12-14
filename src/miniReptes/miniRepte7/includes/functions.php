<?php
// Escapa la sortida (XSS)
function e($text) { return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8'); }

function redirect($url) { header("Location: " . BASE . $url); exit; }

// Consulta preparada
function query($sql, $params = []) {
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// Es llegeix de la BBDD a cada petició: un canvi de rol s'aplica a l'instant
function current_user() {
    if (empty($_SESSION['user_id'])) return null;
    return query('SELECT * FROM usuaris WHERE id = ?', [$_SESSION['user_id']])->fetch() ?: null;
}
function require_login() { return current_user() ?? redirect('/login.php'); }
function require_admin() {
    $u = require_login();
    if ($u['rol'] !== 'admin') forbidden();
    return $u;
}
function forbidden() { http_response_code(403); exit('403 - No tens permís.'); }

function csrf_field() {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function csrf_check() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Petició no vàlida (CSRF o fitxer massa gran). Torna enrere i recarrega.');
    }
}

// Retorna el nom del fitxer, null si no se n'ha enviat cap, o llança un error
function upload_image($field) {
    $f = $_FILES[$field] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > 2 * 1024 * 1024)
        throw new RuntimeException('La imatge no pot superar els 2 MB.');
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']); // tipus real
    if (!isset($types[$mime])) throw new RuntimeException('Només JPG, PNG o WEBP.');
    $name = bin2hex(random_bytes(16)) . '.' . $types[$mime];
    if (!move_uploaded_file($f['tmp_name'], __DIR__ . "/../uploads/$name"))
        throw new RuntimeException("No s'ha pogut desar la imatge.");
    return $name;
}
function delete_image($name) {
    if ($name) @unlink(__DIR__ . '/../uploads/' . basename($name));
}

function photo($name) {
    return $name ? '<img class="photo" src="' . BASE . '/uploads/' . e($name) . '" alt="">'
                 : '<div class="photo empty">Sense foto</div>';
}

// Targeta d'un anunci; $manage afegeix els botons d'editar i eliminar
function card($a, $manage = false) { ?>
<article class="card">
  <a href="<?= BASE ?>/anunci.php?id=<?= (int)$a['id'] ?>">
    <?= photo($a['imatge']) ?>
    <h2><?= e($a['titol']) ?></h2>
  </a>
  <span class="price"><?= number_format($a['preu'], 2, ',', '.') ?> €</span>
  <p class="desc"><?= e($a['descripcio']) ?></p>
  <p class="meta"><?= e($a['categoria']) ?>, de <?= e($a['propietari']) ?></p>
  <?php if ($manage) actions($a['id']); ?>
</article>
<?php }

function actions($id) { ?>
<div class="actions">
  <a class="btn" href="<?= BASE ?>/form_anunci.php?id=<?= (int)$id ?>">Editar</a>
  <form method="post" action="<?= BASE ?>/eliminar.php" onsubmit="return confirm('Segur que vols eliminar l\'anunci?')">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$id ?>">
    <button class="btn danger">Eliminar</button>
  </form>
</div>
<?php }

const SQL_ANUNCIS = 'SELECT a.*, c.nom AS categoria, u.nom AS propietari FROM anuncis a
    JOIN categories c ON c.id = a.categoria_id JOIN usuaris u ON u.id = a.usuari_id';
