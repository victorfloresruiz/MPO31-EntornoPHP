<?php $user = current_user(); ?>
<!doctype html>
<html lang="ca">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'ReSell') ?> | ReSell</title>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE ?>/css/style.css">
</head>
<body>
<header>
  <a class="logo" href="<?= BASE ?>/">ReSell</a>
  <nav>
    <a href="<?= BASE ?>/">Catàleg</a>
    <?php if ($user): ?>
      <a href="<?= BASE ?>/els_meus.php">Els meus anuncis</a>
      <a href="<?= BASE ?>/perfil.php">El meu perfil</a>
      <?php if ($user['rol'] === 'admin'): ?><a href="<?= BASE ?>/admin/index.php">Administració</a><?php endif; ?>
      <form method="post" action="<?= BASE ?>/logout.php"><?= csrf_field() ?><button class="link">Sortir</button></form>
    <?php else: ?>
      <a href="<?= BASE ?>/login.php">Entrar</a>
      <a class="btn" href="<?= BASE ?>/registre.php">Crear compte</a>
    <?php endif; ?>
  </nav>
</header>
<main>
<?php if (!empty($error)): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
