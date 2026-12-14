<?php
require 'config.php';
$me = require_login();
$anuncis = query(SQL_ANUNCIS . ' WHERE a.usuari_id = ? ORDER BY a.creat DESC, a.id DESC', [$me['id']])->fetchAll();
$title = 'Els meus anuncis';
require 'includes/header.php';
?>
<h1>Els meus anuncis (<?= count($anuncis) ?>)</h1>
<p><a class="btn" href="<?= BASE ?>/form_anunci.php">Publicar anunci</a></p>
<?php if (!$anuncis): ?><p>Encara no has publicat res.</p><?php endif; ?>
<div class="grid"><?php foreach ($anuncis as $a) card($a, true); ?></div>
<?php require 'includes/footer.php'; ?>
