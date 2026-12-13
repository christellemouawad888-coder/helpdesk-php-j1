<?php
use App\Controllers\TicketController;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/session.php';
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];
$error = '';
$tickets = [];
$ticket = null;
$priorities = ['low', 'normal', 'high', 'urgent'];
$statuses = ['open', 'in_progress', 'waiting', 'closed'];
try {
    $service = new TicketService(new TicketRepository(), new UserRepository());
    $controller = new TicketController($service);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        requirePostToken();
        try {
            $action = formValue('action');
            $id = (int) formValue('id');
            if ($action === 'create') {
                $controller->create(
                    formValue('title'),
                    formValue('description'),
                    formValue('priority'),
                    $user
                );
            } elseif ($action === 'update') {
                $controller->update(
                    $id,
                    formValue('title'),
                    formValue('description'),
                    formValue('priority'),
                    formValue('status'),
                    $user
                );
            } elseif ($action === 'delete') {
                $controller->delete($id, $user);
            } else {
                http_response_code(400);
                exit('Action inconnue.');
            }
            header('Location: index.php');
            exit;
        } catch (InvalidArgumentException $exception) {
            $error = $exception->getMessage();
        }
    }
    $tickets = $controller->index($user);
    if (isset($_GET['id'])) {
        try {
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if (!$id || $id < 1) {
                throw new InvalidArgumentException('Identifiant invalide.');
            }
            $ticket = $controller->show($id, $user);
        } catch (InvalidArgumentException $exception) {
            http_response_code(403);
            $error = $exception->getMessage();
        }
    }
} catch (RuntimeException $exception) {
    $error = 'Opération indisponible.';
}
$canEdit = $ticket !== null
    && ($user['role'] === 'admin' || (int) $ticket['user_id'] === (int) $user['id']);
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Helpdesk</title>
<h1>Helpdesk</h1>
<p>Bonjour <?= h($user['firstname']) ?></p>
<form method="post" action="logout.php">
    <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
    <button>Se déconnecter</button>
</form>
<?php if ($error !== ''): ?>
    <p><?= h($error) ?></p>
<?php endif; ?>

<h2>Liste des tickets</h2>
<ul>
    <?php foreach ($tickets as $row): ?>
        <li>
            <a href="?id=<?= (int) $row['id'] ?>"><?= h($row['title']) ?></a>
            <?= h($row['status']) ?>
        </li>
    <?php endforeach; ?>
</ul>
<?php if ($ticket !== null): ?>
    <h2><?= h($ticket['title']) ?></h2>
    <p><?= h($ticket['description']) ?></p>
    <p>Priorité <?= h($ticket['priority']) ?> · Statut <?= h($ticket['status']) ?></p>
    <a href="index.php">Revenir à la liste et créer un ticket</a>
<?php endif; ?>
<?php if ($ticket === null || $canEdit): ?>
    <h2><?= $canEdit ? 'Modifier le ticket' : 'Créer un ticket' ?></h2>
    <form method="post">
        <input type="hidden" name="action" value="<?= $canEdit ? 'update' : 'create' ?>">
        <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
        <?php if ($canEdit): ?>
            <input type="hidden" name="id" value="<?= (int) $ticket['id'] ?>">
        <?php endif; ?>
        <label>
            Titre
            <input name="title" maxlength="180" value="<?= h($ticket['title'] ?? '') ?>" required>
        </label>
        <label>
            Description
            <textarea name="description" required><?= h($ticket['description'] ?? '') ?></textarea>
        </label>
        <label>
            Priorité
            <select name="priority">
                <?php foreach ($priorities as $priority): ?>
                    <option<?= $priority === ($ticket['priority'] ?? 'normal') ? ' selected' : '' ?>>
                        <?= h($priority) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <?php if ($canEdit): ?>
            <label>
                Statut
                <select name="status">
                    <?php foreach ($statuses as $status): ?>
                        <option<?= $status === $ticket['status'] ? ' selected' : '' ?>>
                            <?= h($status) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>
        <button><?= $canEdit ? 'Enregistrer' : 'Créer' ?></button>
    </form>
<?php endif; ?>
<?php if ($canEdit): ?>
    <form method="post" action="index.php">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="id" value="<?= (int) $ticket['id'] ?>">
        <button>Supprimer</button>
    </form>
<?php endif; ?>
</html>