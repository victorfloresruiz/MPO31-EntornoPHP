<?php
require '../config.php';
require_admin();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    try {
        if (isset($_POST['eliminar'])) query('DELETE FROM categories WHERE id = ?', [$id]);
        elseif ($nom === '' || mb_strlen($nom) > 60) throw new RuntimeException('Nom no vàlid.');
        elseif ($id) query('UPDATE categories SET nom = ? WHERE id = ?', [$nom, $id]);
        else query('INSERT INTO categories (nom) VALUES (?)', [$nom]);
        redirect('/admin/categories.php');
    } catch (PDOException $ex) {
        $error = "No es pot fer: el nom ja existeix o la categoria té anuncis.";
    } catch (RuntimeException $ex) {
        $error = $ex->getMessage();
    }
}
$categories = query('SELECT c.id, c.nom, COUNT(a.id) AS total, AVG(a.preu) AS mitjana FROM categories c
    LEFT JOIN anuncis a ON a.categoria_id = c.id GROUP BY c.id, c.nom ORDER BY c.nom')->fetchAll();
$title = 'Categories';
require '../includes/header.php';
?>
<h1>Categories</h1>
<form class="row" method="post">
  <?= csrf_field() ?><input name="nom" maxlength="60" placeholder="Nova categoria" required>
  <button class="btn">Crear</button>
</form>
<?php foreach ($categories as $c): ?>
  <form class="row" method="post">
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= $c['id'] ?>">
    <input name="nom" maxlength="60" value="<?= e($c['nom']) ?>" aria-label="Nom">
    <span><?= $c['total'] ?> anuncis, mitjana <?= number_format((float)$c['mitjana'], 2, ',', '.') ?> €</span>
    <button class="btn">Desar</button>
    <button class="btn danger" name="eliminar" onclick="return confirm('Eliminar la categoria?')">Eliminar</button>
  </form>
<?php endforeach;
require '../includes/footer.php';
