<?php
require 'config.php';
$user = require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
$a = query('SELECT * FROM anuncis WHERE id = ?', [(int)($_POST['id'] ?? 0)])->fetch();
if ($a) {
    if ($a['usuari_id'] != $user['id'] && $user['rol'] !== 'admin') forbidden();
    query('DELETE FROM anuncis WHERE id = ?', [$a['id']]);
    delete_image($a['imatge']);
}
redirect('/els_meus.php');
