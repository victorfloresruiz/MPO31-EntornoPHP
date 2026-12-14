<?php
require 'config.php';
$cat = filter_input(INPUT_GET, 'categoria', FILTER_VALIDATE_INT) ?: 0;
$sql = SQL_ANUNCIS . ($cat ? ' WHERE a.categoria_id = :cat' : '') . ' ORDER BY a.creat DESC, a.id DESC';
$stmt = $pdo->prepare($sql);
if ($cat) $stmt->bindValue(':cat', $cat, PDO::PARAM_INT);
$stmt->execute();
$anuncis = $stmt->fetchAll();
$categories = query('SELECT * FROM categories ORDER BY nom')->fetchAll();
$title = 'Catàleg';
require 'includes/header.php';
?>
<h1>Coses amb una segona vida</h1>
<form class="filter">
  <select name="categoria" aria-label="Categoria">
    <option value="">Totes les categories</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= $c['id'] ?>" <?= $cat === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn">Filtrar</button>
</form>
<?php if (!$anuncis): ?><p>Encara no hi ha anuncis aquí.</p><?php endif; ?>
<div class="grid"><?php foreach ($anuncis as $a) card($a); ?></div>
<?php require 'includes/footer.php'; ?>
