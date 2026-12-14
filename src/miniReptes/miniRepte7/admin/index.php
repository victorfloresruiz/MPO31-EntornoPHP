<?php
require '../config.php';
require_admin();
$usuaris = query('SELECT u.id, u.nom, u.email, u.rol, COUNT(a.id) AS total FROM usuaris u
    LEFT JOIN anuncis a ON a.usuari_id = u.id GROUP BY u.id ORDER BY u.id')->fetchAll();
$anuncis = query(SQL_ANUNCIS . ' ORDER BY a.creat DESC, a.id DESC')->fetchAll();
$title = 'Administració';
require '../includes/header.php';
?>
<h1>Administració</h1>
<p><a class="btn" href="<?= BASE ?>/admin/categories.php">Gestionar categories</a></p>
<h2>Usuaris</h2>
<div class="scroll"><table>
  <tr><th>Nom</th><th>Correu</th><th>Rol</th><th>Anuncis</th></tr>
  <?php foreach ($usuaris as $u): ?>
    <tr><td><?= e($u['nom']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['rol']) ?></td><td><?= $u['total'] ?></td></tr>
  <?php endforeach; ?>
</table></div>
<h2>Tots els anuncis</h2>
<div class="grid"><?php foreach ($anuncis as $a) card($a, true); ?></div>
<?php require '../includes/footer.php'; ?>
