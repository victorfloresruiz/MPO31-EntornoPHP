<?php
require 'config.php';
$me = require_login();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    try {
        if ($nom === '' || mb_strlen($nom) > 80) throw new RuntimeException('El nom no és vàlid.');
        $new = upload_image('avatar');
        // Sempre l'ID de la sessió: ningú pot tocar un altre perfil
        query('UPDATE usuaris SET nom = ?, avatar = ? WHERE id = ?', [$nom, $new ?? $me['avatar'], $me['id']]);
        if ($new) delete_image($me['avatar']);
        redirect('/perfil.php');
    } catch (RuntimeException $ex) {
        if ($ex instanceof PDOException) throw $ex;
        $error = $ex->getMessage();
    }
}
$title = 'El meu perfil';
require 'includes/header.php';
?>
<form class="panel" method="post" enctype="multipart/form-data">
  <h1>El meu perfil</h1>
  <div class="avatar"><?= photo($me['avatar']) ?></div>
  <p><?= e($me['email']) ?></p>
  <?= csrf_field() ?>
  <label>Nom <input name="nom" maxlength="80" required value="<?= e($me['nom']) ?>"></label>
  <label>Foto de perfil <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp"></label>
  <button class="btn">Desar perfil</button>
</form>
<?php require 'includes/footer.php'; ?>
