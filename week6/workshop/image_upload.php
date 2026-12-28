<?php

function storeCourseImage($file, array &$errors): ?array
{
    if ($file === null) {
        return null;
    }

    if (!is_array($file)) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }

    $uploadError = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($uploadError === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($uploadError !== UPLOAD_ERR_OK) {
        $errors[] = 'The upload failed. Please try again.';
        return null;
    }

    $temporaryFile = $file['tmp_name'] ?? '';
    if (!is_string($temporaryFile) || $temporaryFile === '' || !is_uploaded_file($temporaryFile)) {
        $errors[] = 'The uploaded file could not be read.';
        return null;
    }

    $maxSize = 2 * 1024 * 1024;
    $actualSize = filesize($temporaryFile);
    $reportedSize = $file['size'] ?? null;

    if (
        $actualSize === false
        || !is_numeric($reportedSize)
        || $actualSize > $maxSize
        || (int) $reportedSize > $maxSize
    ) {
        $errors[] = 'File is too large (maximum 2 MB).';
        return null;
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($temporaryFile);

    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        return null;
    }

    try {
        $fileName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $errors[] = 'The upload could not be processed. Please try again.';
        return null;
    }

    $uploadDirectory = __DIR__ . '/uploads';
    if (!is_dir($uploadDirectory) || !is_writable($uploadDirectory)) {
        $errors[] = 'The upload folder is not available.';
        return null;
    }

    $absolutePath = $uploadDirectory . '/' . $fileName;
    if (!move_uploaded_file($temporaryFile, $absolutePath)) {
        $errors[] = 'The image could not be saved.';
        return null;
    }

    return [
        'relative_path' => 'uploads/' . $fileName,
        'absolute_path' => $absolutePath,
    ];
}

function removeCourseUpload($relativePath): void
{
    if (
        !is_string($relativePath)
        || preg_match('~^uploads/([A-Za-z0-9_-][A-Za-z0-9_.-]*)$~D', $relativePath, $matches) !== 1
    ) {
        return;
    }

    $absolutePath = __DIR__ . '/uploads/' . $matches[1];
    if (is_file($absolutePath) && !is_link($absolutePath)) {
        unlink($absolutePath);
    }
}
