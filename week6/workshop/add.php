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

$safeCurrentImage = is_string($currentImagePath)
    && preg_match('~^(images|uploads)/[A-Za-z0-9_-][A-Za-z0-9_.-]*$~D', $currentImagePath) === 1;

require __DIR__ . '/blade.php';
echo $blade->run('add', [
    'pageTitle' => $pageTitle,
    'values' => $values,
    'categories' => $categories,
    'currentImagePath' => $currentImagePath,
    'safeCurrentImage' => $safeCurrentImage,
    'errors' => $errors,
    'submitLabel' => $submitLabel,
]);
