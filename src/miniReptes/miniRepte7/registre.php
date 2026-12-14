<?php
require 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($nom === '' || mb_strlen($nom) > 80 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
        $error = 'Cal un nom, un correu vàlid i una contrasenya de 8 caràcters o més.';
    } elseif (query('SELECT id FROM usuaris WHERE email = ?', [$email])->fetch()) {
        $error = 'Aquest correu ja està registrat.';
    } else {
        // El rol no s'envia: MySQL posa 'usuari' per defecte
        query('INSERT INTO usuaris (nom, email, password) VALUES (?,?,?)', [$nom, $email, password_hash($pass, PASSWORD_DEFAULT)]);
        redirect('/login.php');
    }
}
$title = 'Crear compte';
require 'includes/header.php';
?>
<form class="panel" method="post">
  <h1>Crear compte</h1>
  <?= csrf_field() ?>
  <label>Nom <input name="nom" maxlength="80" required></label>
  <label>Correu electrònic <input type="email" name="email" maxlength="150" required></label>
  <label>Contrasenya <input type="password" name="password" minlength="8" required></label>
  <button class="btn">Crear compte</button>
</form>
<?php require 'includes/footer.php'; ?>
