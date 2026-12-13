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
        $error = 'Identifiants incorrects.';
    } catch (RuntimeException $exception) {
        $error = 'Connexion indisponible.';
    }
}
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title>Connexion Helpdesk</title>
<h1>Connexion Helpdesk</h1>
<?php if ($error !== ''): ?>
    <p><?= h($error) ?></p>
<?php endif; ?>
<form method="post">
    <input type="hidden" name="csrf_token" value="<?= h($_SESSION['csrf_token']) ?>">
    <label>E-mail <input type="email" name="email" required></label>
    <label>Mot de passe <input type="password" name="password" required></label>
    <button>Se connecter</button>
</form>
</html>