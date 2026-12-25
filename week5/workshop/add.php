<?php
require_once __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/course_validation.php';
require __DIR__ . '/image_upload.php';

$categories = $pdo->query(
    'SELECT category_id, category_name FROM categories ORDER BY category_name'
)->fetchAll();

$values = [
    'category_id' => '',
    'title' => '',
    'description' => '',
    'level' => 'Beginner',
    'duration_weeks' => '1',
    'instructor' => '',
    'course_url' => '',
    'image_alt' => '',
    'price_label' => 'Free learning guide',
];
$currentImagePath = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrfToken();
    [$values, $errors] = validateCourseInput($pdo, $_POST);

    if (!$categories) {
        $errors[] = 'Add a category in phpMyAdmin before adding a course.';
    }

    $newImage = null;
    if (!$errors) {
        $newImage = storeCourseImage($_FILES['file'] ?? null, $errors);
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO courses
                    (category_id, title, description, level, duration_weeks,
                     instructor, course_url, image_path, image_alt, price_label)
                 VALUES
                    (:category_id, :title, :description, :level, :duration_weeks,
                     :instructor, :course_url, :image_path, :image_alt, :price_label)'
            );
            $stmt->execute([
                'category_id' => (int) $values['category_id'],
                'title' => $values['title'],
                'description' => $values['description'],
                'level' => $values['level'],
                'duration_weeks' => (int) $values['duration_weeks'],
                'instructor' => $values['instructor'],
                'course_url' => $values['course_url'],
                'image_path' => $newImage['relative_path'] ?? '',
                'image_alt' => $values['image_alt'],
                'price_label' => $values['price_label'],
            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($newImage !== null) {
                removeCourseUpload($newImage['relative_path']);
            }
            error_log($e->getMessage());
            $errors[] = 'The course could not be saved. Check the values and try again.';
        }
    }
}

$submitLabel = 'Add course';
$pageTitle = 'Add a course';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | LearnHub</title>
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
      <p class="eyebrow">COURSE CATALOG</p>
      <h1><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
      <?php if (!$categories): ?>
        <p>No categories are available yet. Add categories in phpMyAdmin first.</p>
      <?php endif; ?>
      <?php require __DIR__ . '/course_form.php'; ?>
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
