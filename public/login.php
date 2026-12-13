<?php
use App\Repositories\UserRepository;
use App\Services\AuthService;
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/session.php';
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePostToken();
    $password = $_POST['password'] ?? '';
    try {
        $auth = new AuthService(new UserRepository());
        $user = $auth->authenticate(
            formValue('email'),
            is_string($password) ? $password : ''
        );
        if ($user !== null) {
            session_regenerate_id(true);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'firstname' => $user['firstname'],
                'lastname' => $user['lastname'],
                'email' => $user['email'],
                'role' => $user['role'],
            ];
            header('Location: index.php');
            exit;
        }
        http_response_code(422);
        $error = 'Identifiants incorrects.';
    } catch (RuntimeException $exception) {
        http_response_code(503);
        $error = 'La connexion est indisponible. Réessaie dans un instant.';
    }
}
require __DIR__ . '/../views/login.php';
