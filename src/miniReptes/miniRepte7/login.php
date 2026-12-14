<?php
require 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = query('SELECT * FROM usuaris WHERE email = ?', [trim($_POST['email'] ?? '')])->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true); // evita la fixació de sessió
        $_SESSION['user_id'] = $u['id'];
        redirect('/els_meus.php');
    }
    $error = 'Correu o contrasenya incorrectes.';
}
$title = 'Entrar';
require 'includes/header.php';
?>
<form class="panel" method="post">
  <h1>Entrar</h1>
  <?= csrf_field() ?>
  <label>Correu electrònic <input type="email" name="email" required></label>
  <label>Contrasenya <input type="password" name="password" required></label>
  <button class="btn">Entrar</button>
</form>
<?php require 'includes/footer.php'; ?>
