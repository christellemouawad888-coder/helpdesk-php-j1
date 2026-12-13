<form method="post">
    <input type="hidden" name="action" value="<?= $canEdit ? 'update' : 'create' ?>">
    <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
    <?php if ($canEdit): ?>
        <input type="hidden" name="id" value="<?= (int) $ticket['id'] ?>">
    <?php endif; ?>

    <div class="mb-3">
        <label class="form-label" for="title">Titre</label>
        <input class="form-control" id="title" name="title" maxlength="180"
               value="<?= h($ticket['title'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="description">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3"
                  minlength="10" required><?= h($ticket['description'] ?? '') ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label" for="priority">Priorité</label>
        <select class="form-select" id="priority" name="priority">
            <?php foreach ($priorities as $priority): ?>
                <option value="<?= h($priority) ?>"<?= $priority === ($ticket['priority'] ?? 'normal') ? ' selected' : '' ?>>
                    <?= h($priorityBadges[$priority][0]) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <?php if ($canEdit): ?>
        <div class="mb-3">
            <label class="form-label" for="status">Statut</label>
            <select class="form-select" id="status" name="status">
                <?php foreach ($statuses as $status): ?>
                    <option value="<?= h($status) ?>"<?= $status === $ticket['status'] ? ' selected' : '' ?>>
                        <?= h($statusBadges[$status][0]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>

    <button class="btn btn-primary"><?= $canEdit ? 'Enregistrer' : 'Créer' ?></button>
</form>

<?php if ($canEdit): ?>
    <form method="post" action="index.php" class="mt-3">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="id" value="<?= (int) $ticket['id'] ?>">
        <button class="btn btn-outline-danger">Supprimer</button>
    </form>
<?php endif; ?>
