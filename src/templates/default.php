<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <?php if (!empty($css)): ?>
        <link rel="stylesheet" href="/assets/css/<?= $css ?>.css">
    <?php endif; ?>
    <title><?= isset($title)
                ? $title . " - "
                : "" ?>Gestionnaire de Tâches</title>
</head>

<body>
    <nav class="navbar">
        <a href="/" class="nav-brand">TaskManager</a>
    </nav>
    <main>
        <?= $content ?>
    </main>
    <footer>
        <p>&copy; <?= date("Y") ?> - Gestionnaire de Tâches</p>
    </footer>
</body>

</html>