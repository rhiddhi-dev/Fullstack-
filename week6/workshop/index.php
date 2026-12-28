<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$searchInput = $_GET['q'] ?? '';
$search = is_string($searchInput) ? trim($searchInput) : '';

$filterInput = $_GET['filter'] ?? '';
$filterValue = is_string($filterInput) ? trim($filterInput) : '';
$filterId = filter_var($filterValue, FILTER_VALIDATE_INT);

$pageInput = $_GET['page'] ?? '1';
$pageValue = is_string($pageInput) ? filter_var($pageInput, FILTER_VALIDATE_INT) : false;
$page = ($pageValue === false || $pageValue < 1) ? 1 : $pageValue;

$perPage = 10;
$categories = $pdo->query(
    'SELECT category_id, category_name FROM categories ORDER BY category_name'
)->fetchAll();

$categoryIds = array_map(
    static fn($category) => (int) $category['category_id'],
    $categories
);
$filter = ($filterId !== false && in_array($filterId, $categoryIds, true))
    ? $filterId
    : '';

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.title LIKE :search';
    $params['search'] = [
        'value' => '%' . $search . '%',
        'type' => PDO::PARAM_STR,
    ];
}

if ($filter !== '') {
    $where[] = 'c.category_id = :filter';
    $params['filter'] = [
        'value' => $filter,
        'type' => PDO::PARAM_INT,
    ];
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM courses AS c
             LEFT JOIN categories AS cat
                ON cat.category_id = c.category_id';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
foreach ($params as $name => $parameter) {
    $count->bindValue(':' . $name, $parameter['value'], $parameter['type']);
}
$count->execute();

$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT
            c.course_id,
            c.title,
            c.description,
            c.level,
            c.duration_weeks,
            c.instructor,
            c.course_url,
            c.image_path,
            c.image_alt,
            c.price_label,
            cat.category_name'
     . $fromSql
     . $whereSql
     . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $name => $parameter) {
    $stmt->bindValue(':' . $name, $parameter['value'], $parameter['type']);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

foreach ($courses as &$course) {
    $imagePath = $course['image_path'] ?? '';
    $course['show_image'] = is_string($imagePath)
        && preg_match('~^(images|uploads)/[A-Za-z0-9_-][A-Za-z0-9_.-]*$~D', $imagePath) === 1;
    $url = $course['course_url'] ?? '';
    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    $course['show_course_url'] = filter_var($url, FILTER_VALIDATE_URL) !== false
        && in_array($scheme, ['http', 'https'], true);
}
unset($course);

$pages = [];
for ($number = 1; $number <= $totalPages; $number++) {
    $params = ['page' => $number];
    if ($search !== '') {
        $params['q'] = $search;
    }
    if ($filter !== '') {
        $params['filter'] = $filter;
    }
    $pages[] = [
        'number' => $number,
        'current' => $number === $page,
        'url' => 'index.php?' . http_build_query($params),
    ];
}

require __DIR__ . '/blade.php';
echo $blade->run('index', [
    'courses' => $courses,
    'categories' => $categories,
    'search' => $search,
    'filter' => $filter,
    'pages' => $pages,
]);
