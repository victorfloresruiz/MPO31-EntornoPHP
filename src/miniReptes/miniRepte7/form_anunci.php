<?php
// Serveix per crear (sense id) i per editar (amb ?id=)
require 'config.php';
$user = require_login();
$id = (int)($_GET['id'] ?? 0);
$a = ['titol' => '', 'descripcio' => '', 'preu' => '', 'categoria_id' => 0, 'imatge' => null];
if ($id) {
    $a = query('SELECT * FROM anuncis WHERE id = ?', [$id])->fetch();
    if (!$a) { http_response_code(404); exit('Anunci no trobat.'); }
    if ($a['usuari_id'] != $user['id'] && $user['rol'] !== 'admin') forbidden();
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['titol', 'descripcio', 'preu', 'categoria_id'] as $k) $a[$k] = trim($_POST[$k] ?? '');
    $cat = query('SELECT id FROM categories WHERE id = ?', [$a['categoria_id']])->fetch();
    if ($a['titol'] === '' || mb_strlen($a['titol']) > 120 || $a['descripcio'] === '' || !$cat
        || !is_numeric($a['preu']) || $a['preu'] < 0.01 || $a['preu'] > 99999999) {
        $error = 'Omple tots els camps. El títol admet 120 caràcters i el preu ha de ser positiu.';
    } else {
        try {
            $new = upload_image('imatge');
            $data = [$a['titol'], $a['descripcio'], $a['preu'], $a['categoria_id'], $new ?? $a['imatge']];
            if ($id) {
                query('UPDATE anuncis SET titol=?, descripcio=?, preu=?, categoria_id=?, imatge=? WHERE id=?', [...$data, $id]);
                if ($new) delete_image($a['imatge']);
            } else {
                // El propietari surt de la sessió, mai del formulari
                query('INSERT INTO anuncis (titol, descripcio, preu, categoria_id, imatge, usuari_id) VALUES (?,?,?,?,?,?)', [...$data, $user['id']]);
                $id = $pdo->lastInsertId();
            }
            redirect("/anunci.php?id=$id");
        } catch (RuntimeException $ex) {
            if ($ex instanceof PDOException) throw $ex;
            $error = $ex->getMessage();
        }
    }
}
$categories = query('SELECT * FROM categories ORDER BY nom')->fetchAll();
$title = $id ? 'Editar anunci' : 'Publicar anunci';
require 'includes/header.php';
?>
<form class="panel" method="post" enctype="multipart/form-data">
  <h1><?= $title ?></h1>
  <?= csrf_field() ?>
  <label>Títol <input name="titol" maxlength="120" required value="<?= e($a['titol']) ?>"></label>
  <label>Descripció <textarea name="descripcio" rows="5" required><?= e($a['descripcio']) ?></textarea></label>
  <label>Preu (€) <input type="number" name="preu" step="0.01" min="0.01" required value="<?= e($a['preu']) ?>"></label>
  <label>Categoria
    <select name="categoria_id" required>
      <option value="">Tria una categoria</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $a['categoria_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Fotografia (màxim 2 MB) <input type="file" name="imatge" accept="image/jpeg,image/png,image/webp"></label>
  <button class="btn">Desar anunci</button>
</form>
<?php require 'includes/footer.php'; ?>
