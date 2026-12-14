<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['correu'];
    $contrasenya = $_POST['contrasenya'];

    if ($nom === '' || $email === '' || $contrasenya === '') {
        echo 'Tots els camps són obligatoris.';
    } else {
        $pdo = db();

        $sql = 'INSERT INTO usuaris (nom, email, contrasenya)
                VALUES (:nom, :email, :contrasenya)';

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'nom' => $nom,
            'email' => $email,
            'contrasenya' => password_hash($contrasenya, PASSWORD_DEFAULT)
        ]);

        echo 'Usuari registrat correctament.';
    }
}
?>

<h1>REGISTRO DAW</h1>

<form method="post">
    Nom <input type="text" name="nom" required>
    Email <input type="email" name="correu" required>
    Contrasenya <input type="password" name="contrasenya" required minlength="8">
    <button type="submit">REGISTER</button>
</form>

<a href="login.php">JA TINC UN COMPTE CREAT</a>
