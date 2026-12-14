<?php
require_once 'config.php'; // config.php ya hace session_start()

// Si ya hay una sesión iniciada, va directo a sus personajes
if (isset($_SESSION['id'])) {
    header('Location: inicio.php');
    exit;
}

$missatge = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['correu'] ?? '';
    $contrasenya = $_POST['contrasenya'] ?? '';

    if ($email === '' || $contrasenya === '') {
        $missatge = 'Tots els camps són obligatoris.';
    } else {
        $pdo = db();

        $sql = 'SELECT id, nom, email, contrasenya
                FROM usuaris
                WHERE email = :email';

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email]);
        $usuari = $stmt->fetch(PDO::FETCH_ASSOC);

        // password_verify compara la contraseña escrita con el hash guardado
        if ($usuari && password_verify($contrasenya, $usuari['contrasenya'])) {
            session_regenerate_id(true); // evita la fijación de sesión

            $_SESSION['id'] = $usuari['id'];
            $_SESSION['nom'] = $usuari['nom'];
            $_SESSION['email'] = $usuari['email'];

            // Redirige para que al recargar no se reenvíe el formulario
            header('Location: inicio.php');
            exit;
        }

        // Mismo mensaje si falla el email o la contraseña
        $missatge = 'Correu o contrasenya incorrectes.';
    }
}
?>

<h1>LOGIN DAW</h1>

<?php if ($missatge !== ''): ?>
    <p><?= ($missatge) ?></p>
<?php endif; ?>

<form method="post">
    Email <input type="email" name="correu" required>
    Contrasenya <input type="password" name="contrasenya" required>
    <button type="submit">LOGIN</button>
</form>

<a href="registre.php">NO TINC CAP COMPTE</a>