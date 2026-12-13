<?php
$pageTitle = $ticket === null ? 'Tickets' : 'Détail du ticket';
$priorityBadges = [
    'low' => ['Basse', 'secondary'],
    'normal' => ['Normale', 'primary'],
    'high' => ['Haute', 'warning'],
    'urgent' => ['Urgente', 'danger'],
];
$statusBadges = [
    'open' => ['Ouvert', 'primary'],
    'in_progress' => ['En cours', 'info'],
    'waiting' => ['En attente', 'warning'],
    'closed' => ['Fermé', 'success'],
];
require __DIR__ . '/header.php';
?>
<main class="container py-4">
    <h1 class="h2 mb-3">Tickets</h1>

    <?php if ($success !== ''): ?>
        <p class="alert alert-success" role="status"><?= h($success) ?></p>
    <?php endif; ?>

    <div class="row g-4">
        <section class="col-12 col-lg-7">
            <h2 class="h4">Liste des tickets</h2>
            <?php if ($tickets === []): ?>
                <p>Aucun ticket à afficher.</p>
            <?php else: ?>
                <ul class="list-group">
                    <?php foreach ($tickets as $row): ?>
                        <?php
                        [$priorityLabel, $priorityColor] = $priorityBadges[$row['priority']];
                        [$statusLabel, $statusColor] = $statusBadges[$row['status']];
                        ?>
                        <li class="list-group-item d-flex flex-wrap gap-2 justify-content-between">
                            <a href="?id=<?= (int) $row['id'] ?>">
                                #<?= (int) $row['id'] ?> <?= h($row['title']) ?>
                            </a>
                            <div class="d-flex gap-2">
                                <span class="badge text-bg-<?= h($priorityColor) ?>"><?= h($priorityLabel) ?></span>
                                <span class="badge text-bg-<?= h($statusColor) ?>"><?= h($statusLabel) ?></span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="col-12 col-lg-5">
            <?php if ($ticket !== null): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <h2 class="h4">Ticket n°<?= (int) $ticket['id'] ?></h2>
                        <h3 class="h5"><?= h($ticket['title']) ?></h3>
                        <p><?= nl2br(h($ticket['description'])) ?></p>
                        <p class="mb-2">
                            Priorité <?= h($priorityBadges[$ticket['priority']][0]) ?>
                            · Statut <?= h($statusBadges[$ticket['status']][0]) ?>
                        </p>
                        <a href="index.php">Revenir à la liste</a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <p class="alert alert-danger" role="alert"><?= h($error) ?></p>
            <?php endif; ?>

            <?php if ($ticket === null || $canEdit): ?>
                <div class="card">
                    <div class="card-body">
                        <h2 class="h4"><?= $canEdit ? 'Modifier le ticket' : 'Créer un ticket' ?></h2>
                        <?php require __DIR__ . '/ticket-form.php'; ?>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>
</body>
</html>
