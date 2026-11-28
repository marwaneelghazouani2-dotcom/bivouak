<?php $compte = App\Core\Auth::compte(); ?>
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="<?= e(url('/')) ?>">Bivouak</a>
        <nav class="nav">
            <a href="<?= e(url('/recherche')) ?>">Explorer</a>
            <?php if ($compte === null): ?>
                <a href="<?= e(url('/inscription')) ?>">Créer un compte</a>
                <a class="btn" href="<?= e(url('/connexion')) ?>">Se connecter</a>
            <?php else: ?>
                <span><?= e($compte['surnom']) ?></span>
            <?php endif; ?>
        </nav>
    </div>
</header>
