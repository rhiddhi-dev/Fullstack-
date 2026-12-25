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
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register | LearnHub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <nav class="nav container" aria-label="Main navigation">
      <a class="logo" href="index.php">LearnHub</a>
      <ul class="nav-links"><li><a href="index.php#courses">Courses</a></li></ul>
      <?php require __DIR__ . '/account_nav.php'; ?>
    </nav>
  </header>
  <main class="container">
    <section class="form-panel">
      <h1>Register</h1>
      
      <?php if ($errors): ?>
        <div class="form-errors" role="alert">
          <ul>
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <form method="post" class="course-form">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <div class="field">
          <label for="username">Username</label>
          <input id="username" name="username" maxlength="50" autocomplete="username" required
                 value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autocomplete="new-password" required>
        </div>
        <div class="field">
          <label for="confirm_password">Confirm password</label>
          <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" required>
        </div>
        <div class="form-actions">
          <button class="button" type="submit">Register</button>
          <a class="button secondary-button" href="login.php">Log in</a>
        </div>
      </form>
    </section>
  </main>
</body>
</html>

