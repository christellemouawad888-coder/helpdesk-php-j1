<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> · Helpdesk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <header class="bg-white border-bottom">
        <nav class="container py-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <a class="fw-semibold text-decoration-none text-dark" href="index.php">Helpdesk</a>
            <?php if (isset($_SESSION['user'])): ?>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <a href="index.php">Liste des tickets</a>
                    <form method="post" action="logout.php" class="m-0">
                        <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
                        <button class="btn btn-sm btn-outline-secondary">Se déconnecter</button>
                    </form>
                </div>
            <?php endif; ?>
        </nav>
    </header>
