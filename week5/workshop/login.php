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
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Log in | LearnHub</title>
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
      <h1>Log in</h1>
      <?php if (isset($_GET['registered'])): ?>
        <p>Account created. You can log in now.</p>
      <?php endif; ?>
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
          <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        
        <div class="form-actions">
          <button class="button" type="submit">Log in</button>
          <a class="button secondary-button" href="register.php">Create an account</a>
        </div>
      </form>
    </section>
  </main>
</body>
</html>

