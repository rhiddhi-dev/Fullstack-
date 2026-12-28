<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$username = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrfToken();
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = :username');
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        unset($_SESSION['csrf_token']);
        header('Location: index.php');
        exit;
    }
    $errors[] = 'Invalid username or password.';
}

$registered = isset($_GET['registered']);

require __DIR__ . '/blade.php';
echo $blade->run('login', [
    'username' => $username,
    'errors' => $errors,
    'registered' => $registered,
]);
