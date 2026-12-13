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
$success = $_SESSION['success'] ?? '';
unset($_SESSION['success']);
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
            $id = filter_var(formValue('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

            if (in_array($action, ['update', 'delete'], true) && $id === false) {
                throw new InvalidArgumentException('Identifiant invalide.');
            }

            if ($action === 'create') {
                $newId = $controller->create(
                    formValue('title'),
                    formValue('description'),
                    formValue('priority'),
                    $user
                );
                $_SESSION['success'] = 'Ticket n°' . $newId . ' créé.';
            } elseif ($action === 'update') {
                $controller->update(
                    $id,
                    formValue('title'),
                    formValue('description'),
                    formValue('priority'),
                    formValue('status'),
                    $user
                );
                $_SESSION['success'] = 'Ticket modifié.';
            } elseif ($action === 'delete') {
                if (!$controller->delete($id, $user)) {
                    throw new InvalidArgumentException('Le ticket est déjà supprimé.');
                }
                $_SESSION['success'] = 'Ticket supprimé.';
            } else {
                http_response_code(400);
                exit('Action inconnue.');
            }
            header('Location: index.php');
            exit;
        } catch (InvalidArgumentException $exception) {
            http_response_code(422);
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
            http_response_code(404);
            $error = $exception->getMessage();
        }
    }
} catch (RuntimeException $exception) {
    http_response_code(503);
    $error = 'Le service est indisponible. Réessaie dans un instant.';
}
$canEdit = $ticket !== null
    && ($user['role'] === 'admin' || (int) $ticket['user_id'] === (int) $user['id']);
require __DIR__ . '/../views/tickets.php';
