<?php
/**
 * Variables fournies par Controller::render()
 * @var string $content  HTML de la vue
 * @var string $title    titre de la page
 */
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(App\Core\Csrf::token()) ?>">
    <meta name="base-url" content="<?= e(url('/')) ?>">
    <title><?= e($title ?? 'Bivouak') ?> · Bivouak</title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
    <?php foreach ($styles ?? [] as $style): ?>
        <link rel="stylesheet" href="<?= e(url('assets/css/' . $style)) ?>">
    <?php endforeach; ?>
</head>
<body>
    <?php require ROOT . '/app/Views/partials/header.php'; ?>
    <main class="container">
        <?= $content ?>
    </main>
    <?php require ROOT . '/app/Views/partials/footer.php'; ?>
    <script src="<?= e(url('assets/js/ajax.js')) ?>"></script>
    <script src="<?= e(url('assets/js/app.js')) ?>"></script>
    <?php /* Chaque vue déclare ses fichiers : <?php $styles = ['espaces.css']; $scripts = ['recherche.js']; ?> */ ?>
    <?php foreach ($scripts ?? [] as $script): ?>
        <script src="<?= e(url('assets/js/' . $script)) ?>"></script>
    <?php endforeach; ?>
</body>
</html>
