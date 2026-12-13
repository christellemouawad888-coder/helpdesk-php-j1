<?php
$pageTitle = 'Connexion';
require __DIR__ . '/header.php';
?>
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-9 col-md-6 col-lg-5">
            <section class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="h3 mb-3">Connexion</h1>
                    <?php if ($error !== ''): ?>
                        <p class="alert alert-danger" role="alert"><?= h($error) ?></p>
                    <?php endif; ?>
                    <form method="post">
                        <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
                        <div class="mb-3">
                            <label class="form-label" for="email">E-mail</label>
                            <input class="form-control" id="email" type="email" name="email" autocomplete="username" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Mot de passe</label>
                            <input class="form-control" id="password" type="password" name="password" autocomplete="current-password" required>
                        </div>
                        <button class="btn btn-primary">Se connecter</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</main>
</body>
</html>
