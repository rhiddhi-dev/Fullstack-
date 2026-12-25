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
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LearnHub | Courses</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <nav class="nav container" aria-label="Main navigation">
      <a class="logo" href="index.php">LearnHub</a>
      <ul class="nav-links">
        <li><a href="#courses">Courses</a></li>
        <li><a href="#study">Study room</a></li>
      </ul>
      <?php require __DIR__ . '/account_nav.php'; ?>
    </nav>
  </header>

  <main id="home" class="container">
    <section class="hero" aria-labelledby="hero-title">
      <div class="hero-copy">
        <p class="eyebrow">YOUR LEARNING LIBRARY</p>
        <h1 id="hero-title">Build skills for your future</h1>
        <p>Browse courses saved in your project database and keep learning at your own pace.</p>
        <a class="button" href="#courses">Browse courses</a>
      </div>
      <figure class="hero-figure">
        <img src="images/hero-study.svg" alt="A student learning at a desk with a laptop, books, and a cup of tea">
        <figcaption>Start with one course and keep going.</figcaption>
      </figure>
    </section>

    <section class="section courses" id="courses" aria-labelledby="courses-title">
      <div class="section-title">
        <div>
          <p class="eyebrow">FROM YOUR DATABASE</p>
          <h2 id="courses-title">Courses</h2>
        </div>
        <a class="small-link" href="add.php">Add a course</a>
      </div>

      <form method="get" action="index.php" class="search-filter-form">
        <div class="filter-field">
          <label for="q">Search courses</label>
          <input type="search" id="q" name="q" placeholder="Enter a course title"
                 value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="filter-field">
          <label for="filter">Category</label>
          <select id="filter" name="filter">
            <option value="">All categories</option>
            <?php foreach ($categories as $category): ?>
              <option value="<?= (int) $category['category_id'] ?>"
                <?= (string) $filter === (string) $category['category_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8') ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="button">Search</button>
        <a class="button secondary-button" href="index.php">Reset</a>
      </form>

      <?php if (!$courses): ?>
        <p>No records found.</p>
      <?php else: ?>
        <div class="course-grid">
          <?php foreach ($courses as $course): ?>
            <?php
              $imagePath = $course['image_path'] ?? '';
              $showImage = is_string($imagePath)
                  && preg_match('~^(images|uploads)/[A-Za-z0-9_-][A-Za-z0-9_.-]*$~D', $imagePath) === 1;

              $courseUrl = $course['course_url'] ?? '';
              $urlScheme = strtolower((string) parse_url($courseUrl, PHP_URL_SCHEME));
              $showCourseUrl = filter_var($courseUrl, FILTER_VALIDATE_URL) !== false
                  && in_array($urlScheme, ['http', 'https'], true);
            ?>
            <article class="course-card">
              <?php if ($showImage): ?>
                <div class="course-image">
                  <img src="<?= htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') ?>"
                       alt="<?= htmlspecialchars($course['image_alt'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                       loading="lazy">
                </div>
              <?php endif; ?>

              <div class="course-info">
                <p class="course-label">
                  <?= htmlspecialchars($course['category_name'] ?? 'Uncategorized', ENT_QUOTES, 'UTF-8') ?>
                </p>
                <h3><?= htmlspecialchars($course['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="instructor"><?= htmlspecialchars($course['instructor'], ENT_QUOTES, 'UTF-8') ?></p>
                <p class="level">
                  <?= htmlspecialchars($course['level'], ENT_QUOTES, 'UTF-8') ?> level,
                  <?= (int) $course['duration_weeks'] ?> weeks
                </p>
                <p class="course-description">
                  <?= htmlspecialchars($course['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                </p>
                <p class="price"><?= htmlspecialchars($course['price_label'], ENT_QUOTES, 'UTF-8') ?></p>

                <div class="card-actions">
                  <?php if ($showCourseUrl): ?>
                    <a class="small-link"
                       href="<?= htmlspecialchars($courseUrl, ENT_QUOTES, 'UTF-8') ?>"
                       target="_blank" rel="noopener noreferrer">Open course</a>
                  <?php endif; ?>
                  <a class="small-link"
                     href="edit.php?id=<?= (int) $course['course_id'] ?>">Edit</a>
                  <a class="small-link danger-link"
                     href="delete.php?id=<?= (int) $course['course_id'] ?>">Delete</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Course pages">
          <?php for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++): ?>
            <?php
              $linkParams = ['page' => $pageNumber];
              if ($search !== '') {
                  $linkParams['q'] = $search;
              }
              if ($filter !== '') {
                  $linkParams['filter'] = $filter;
              }
              $pageUrl = 'index.php?' . http_build_query($linkParams);
              $isCurrentPage = $pageNumber === $page;
            ?>
            <a class="page-link<?= $isCurrentPage ? ' active' : '' ?>"
               href="<?= htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8') ?>"
               <?= $isCurrentPage ? 'aria-current="page"' : '' ?>>
              <?= $pageNumber ?>
            </a>
          <?php endfor; ?>
        </nav>
      <?php endif; ?>
    </section>

    <section class="section study-section" id="study" aria-labelledby="study-title">
      <div class="section-title">
        <div>
          <p class="eyebrow">TAKE A SHORT BREAK</p>
          <h2 id="study-title">Study room</h2>
        </div>
      </div>
      <div class="study-grid">
        <article class="media-card">
          <h3>A quiet visual reset</h3>
          <p>Look away from your notes for a moment, then come back to your lesson.</p>
          <video controls loop preload="metadata" poster="images/focus-pause-poster.svg"
                 aria-label="A short time-lapse of a flower opening">
            <source src="https://mdn.github.io/shared-assets/videos/flower.mp4" type="video/mp4">
            Your browser does not support video.
          </video>
          <p class="media-credit">Flower video sample from
            <a href="https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/video">MDN</a>.
          </p>
        </article>
        <article class="media-card audio-card">
          <div class="audio-image" role="img" aria-label="Sound wave illustration"></div>
          <h3>Focus chime</h3>
          <p>A short sound cue for your next study session.</p>
          <audio controls preload="metadata" aria-label="A seven-second ambient focus chime">
            <source src="media/focus-chime.wav" type="audio/wav">
            Your browser does not support audio.
          </audio>
        </article>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-content">
      <a class="logo" href="index.php">LearnHub</a>
      <p>Learn at your own pace. Keep building your skills.</p>
      <nav aria-label="Footer navigation">
        <a href="#courses">Courses</a>
        <a href="add.php">Add a course</a>
        <a href="#study">Study room</a>
      </nav>
    </div>
  </footer>
</body>
</html>
