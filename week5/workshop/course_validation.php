<?php

function validateCourseInput(PDO $pdo, array $input): array
{
    $fields = [
        'category_id',
        'title',
        'description',
        'level',
        'duration_weeks',
        'instructor',
        'course_url',
        'image_alt',
        'price_label',
    ];

    $values = [];
    foreach ($fields as $field) {
        $value = $input[$field] ?? '';
        $values[$field] = is_string($value) ? trim($value) : '';
    }

    $errors = [];

    if ($values['title'] === '' || mb_strlen($values['title']) > 150) {
        $errors[] = 'Title is required and must be no longer than 150 characters.';
    }

    if ($values['description'] === '') {
        $errors[] = 'Description is required.';
    }

    $allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];
    if (!in_array($values['level'], $allowedLevels, true)) {
        $errors[] = 'Choose a valid course level.';
    }

    $weeks = filter_var($values['duration_weeks'], FILTER_VALIDATE_INT);
    if ($weeks === false || $weeks < 1 || $weeks > 65535) {
        $errors[] = 'Duration must be a whole number from 1 to 65535.';
    }

    if ($values['instructor'] === '' || mb_strlen($values['instructor']) > 120) {
        $errors[] = 'Instructor is required and must be no longer than 120 characters.';
    }

    $urlScheme = strtolower((string) parse_url($values['course_url'], PHP_URL_SCHEME));
    if (
        $values['course_url'] === ''
        || mb_strlen($values['course_url']) > 500
        || filter_var($values['course_url'], FILTER_VALIDATE_URL) === false
        || !in_array($urlScheme, ['http', 'https'], true)
    ) {
        $errors[] = 'Enter a valid http or https course URL (up to 500 characters).';
    }

    if (mb_strlen($values['image_alt']) > 255) {
        $errors[] = 'Image description must be no longer than 255 characters.';
    }

    if ($values['price_label'] === '' || mb_strlen($values['price_label']) > 80) {
        $errors[] = 'Price label is required and must be no longer than 80 characters.';
    }

    $categoryId = filter_var($values['category_id'], FILTER_VALIDATE_INT);
    if ($categoryId === false || $categoryId < 1) {
        $errors[] = 'Choose a category.';
    } else {
        $categoryCheck = $pdo->prepare(
            'SELECT category_id FROM categories WHERE category_id = :category_id'
        );
        $categoryCheck->execute(['category_id' => $categoryId]);

        if (!$categoryCheck->fetch()) {
            $errors[] = 'That category does not exist.';
        } else {
            $values['category_id'] = (string) $categoryId;
        }
    }

    return [$values, $errors];
}
