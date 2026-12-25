<?php
require_once __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/image_upload.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, title, image_path FROM courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    http_response_code(404);
    exit('Course not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrfToken();
    try {
        $delete = $pdo->prepare('DELETE FROM courses WHERE course_id = :id');
        $delete->execute(['id' => $id]);
        removeCourseUpload($course['image_path'] ?? '');
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This course could not be deleted.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Delete course | LearnHub</title>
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
    <section class="form-panel confirmation-panel">
      <p class="eyebrow">COURSE CATALOG</p>
      <h1>Delete course</h1>
      <?php if ($error !== ''): ?>
        <p class="form-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
      <?php endif; ?>
      <p>Are you sure you want to delete
        <strong><?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?></strong>?
      </p>
      <p>Any learning resources linked to this course will also be deleted.</p>
      <form method="post" class="form-actions">
        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
        <button type="submit" class="button danger-button">Yes, delete</button>
        <a class="button secondary-button" href="index.php">Cancel</a>
      </form>
    </section>
  </main>
  <footer class="site-footer">
    <div class="container footer-content">
      <a class="logo" href="index.php">LearnHub</a>
      <p>Learn at your own pace. Keep building your skills.</p>
      <nav aria-label="Footer navigation"><a href="index.php#courses">Courses</a></nav>
    </div>
  </footer>
</body>
</html>
