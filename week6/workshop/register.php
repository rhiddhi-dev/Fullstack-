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
    $confirm = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';

    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/D', $username)) {
        $errors[] = 'Use 3 to 50 letters, numbers or underscores for your username.';
    }
    if (strlen($password) < 8 || strlen($password) > 72 || strpos($password, "\0") !== false) {
        $errors[] = 'Use a password between 8 and 72 bytes.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username');
        $stmt->execute(['username' => $username]);
        if ($stmt->fetch()) {
            $errors[] = 'That username is already taken.';
        } else {
            try {
                $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (:username, :password)');
                $stmt->execute([
                    'username' => $username,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                ]);
                header('Location: login.php?registered=1');
                exit;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    $errors[] = 'That username is already taken.';
                } else {
                    error_log($e->getMessage());
                    $errors[] = 'Registration could not be completed. Please try again.';
                }
            }
        }
    }
}

require __DIR__ . '/blade.php';
echo $blade->run('register', [
    'username' => $username,
    'errors' => $errors,
]);
