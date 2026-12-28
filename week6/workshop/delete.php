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

require __DIR__ . '/blade.php';
echo $blade->run('delete', [
    'course' => $course,
    'error' => $error,
]);
