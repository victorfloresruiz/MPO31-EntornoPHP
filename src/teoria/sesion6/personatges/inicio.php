<?php
require_once 'config.php'; // config.php ya hace session_start()

// Solo pueden entrar usuarios con sesión iniciada
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

$pdo = db();

$sql = '
SELECT
    p.id,
    p.nom,
    p.imatge,
    v.nom AS videojoc
FROM personatges AS p
JOIN videojocs AS v
    ON v.id = p.videojoc_id
WHERE p.usuari_id = :usuari_id
ORDER BY p.id DESC
';

$stmt = $pdo->prepare($sql);
$stmt->execute(['usuari_id' => $_SESSION['id']]);
$personatges = $stmt->fetchAll();
?>
<!doctype html>
<html lang="ca">
<head>
    <meta charset="utf-8">
    <title>Els meus personatges</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Els meus personatges</h1>
    <p><a href="crear_personaje.php">+ Crear nou personatge</a></p>
    <p>
        Benvingut/da, <?= htmlspecialchars($_SESSION['nom']) ?> |
        <a href="logout.php">Tancar sessió</a>
    </p>

    <?php if (empty($personatges)): ?>
        <p>Encara no has creat cap personatge.</p>
    <?php else: ?>
        <?php foreach ($personatges as $personatge): ?>
            <article>
                <h2>
                    <a href="detalle_personaje.php?id=<?= $personatge['id'] ?>">
                        <?= htmlspecialchars($personatge['nom']) ?>
                    </a>
                </h2>

                <?php if (!empty($personatge['imatge'])): ?>
                    <img src="<?= htmlspecialchars($personatge['imatge']) ?>" alt="<?= htmlspecialchars($personatge['nom']) ?>">
                <?php endif; ?>

                <p><strong>Videojoc:</strong> <?= htmlspecialchars($personatge['videojoc']) ?></p>

                <div>
                    <a href="detalle_personaje.php?id=<?= $personatge['id'] ?>">Veure detall</a> |
                    <a href="editar_personaje.php?id=<?= $personatge['id'] ?>">Editar</a> |

                    <form action="eliminar_personaje.php" method="post" style="display: inline;" onsubmit="return confirm('Segur que vols eliminar aquest personatge?');">
                        <input type="hidden" name="id" value="<?= $personatge['id'] ?>">
                        <button type="submit">Eliminar</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>