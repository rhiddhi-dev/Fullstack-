<div class="account-nav">
  <?php if (!empty($_SESSION['user_id'])): ?>
    <span><?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></span>
    <a class="join-button" href="add.php">Add a course</a>
    <form method="post" action="logout.php">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <button class="button secondary-button" type="submit">Log out</button>
    </form>
  <?php else: ?>
    <a class="nav-link" href="login.php">Log in</a>
    <a class="join-button" href="register.php">Register</a>
  <?php endif; ?>
</div>
