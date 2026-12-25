<?php
require_once __DIR__ . '/auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/course_validation.php';
require __DIR__ . '/image_upload.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT course_id, category_id, title, description, level, duration_weeks,
            instructor, course_url, image_path, image_alt, price_label
     FROM courses
     WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    http_response_code(404);
    exit('Course not found.');
}

$categories = $pdo->query(
    'SELECT category_id, category_name FROM categories ORDER BY category_name'
)->fetchAll();

$values = [
    'category_id' => (string) $course['category_id'],
    'title' => $course['title'],
    'description' => $course['description'],
    'level' => $course['level'],
    'duration_weeks' => (string) $course['duration_weeks'],
    'instructor' => $course['instructor'],
    'course_url' => $course['course_url'],
    'image_alt' => $course['image_alt'] ?? '',
    'price_label' => $course['price_label'],
];
$currentImagePath = $course['image_path'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrfToken();
    [$values, $errors] = validateCourseInput($pdo, $_POST);

    $newImage = null;
    if (!$errors) {
        $newImage = storeCourseImage($_FILES['file'] ?? null, $errors);
    }

    if (!$errors) {
        try {
            $update = $pdo->prepare(
                'UPDATE courses
                 SET category_id = :category_id,
                     title = :title,
                     description = :description,
                     level = :level,
                     duration_weeks = :duration_weeks,
                     instructor = :instructor,
                     course_url = :course_url,
                     image_path = COALESCE(:image_path, image_path),
                     image_alt = :image_alt,
                     price_label = :price_label
                 WHERE course_id = :id'
            );
            $update->execute([
                'category_id' => (int) $values['category_id'],
                'title' => $values['title'],
                'description' => $values['description'],
                'level' => $values['level'],
                'duration_weeks' => (int) $values['duration_weeks'],
                'instructor' => $values['instructor'],
                'course_url' => $values['course_url'],
                'image_path' => $newImage['relative_path'] ?? null,
                'image_alt' => $values['image_alt'],
                'price_label' => $values['price_label'],
                'id' => $id,
            ]);

            if ($newImage !== null) {
                removeCourseUpload($course['image_path'] ?? '');
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($newImage !== null) {
                removeCourseUpload($newImage['relative_path']);
            }
            error_log($e->getMessage());
            $errors[] = 'The course could not be updated. Check the values and try again.';
        }
    }
}

$submitLabel = 'Save changes';
$pageTitle = 'Edit course';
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
