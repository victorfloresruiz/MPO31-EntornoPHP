<?php
require 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$a = $id ? query(SQL_ANUNCIS . ' WHERE a.id = ?', [$id])->fetch() : false;
if (!$a) http_response_code(404);
$title = $a ? $a['titol'] : 'No trobat';
require 'includes/header.php';
if (!$a): ?>
  <p>Aquest anunci no existeix. <a href="<?= BASE ?>/">Torna al catàleg</a></p>
<?php else: ?>
  <div class="detail">
    <?= photo($a['imatge']) ?>
    <div>
      <h1><?= e($a['titol']) ?></h1>
      <span class="price"><?= number_format($a['preu'], 2, ',', '.') ?> €</span>
      <p><?= nl2br(e($a['descripcio'])) ?></p>
      <p class="meta">Categoria: <?= e($a['categoria']) ?><br>Publicat per <?= e($a['propietari']) ?></p>
      <?php if ($user && ($user['id'] == $a['usuari_id'] || $user['rol'] === 'admin')) actions($a['id']); ?>
    </div>
  </div>
<?php endif;
require 'includes/footer.php';
