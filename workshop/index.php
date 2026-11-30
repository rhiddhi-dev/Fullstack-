<?php
require_once __DIR__ . '/functions.php';

$featuredCourses = [
    [
        "id" => "course-web",
        "title" => "Introduction to HTML",
        "description" => "Learn how to structure a web page with common HTML elements.",
        "image" => "images/resource-html.svg",
        "alt" => "Illustration of an HTML page and a browser window",
        "url" => "https://developer.mozilla.org/en-US/docs/Learn_web_development",
        "instructor" => "MDN Web Docs",
        "price" => "Free learning guide",
        "category" => [
            "Name" => "Web development",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "id" => "course-data",
        "title" => "Your First Database Table",
        "description" => "Read the basics of creating and working with a database table.",
        "image" => "images/resource-data.svg",
        "alt" => "Illustration of connected data tables and a magnifying glass",
        "url" => "https://dev.mysql.com/doc/refman/8.4/en/create-table.html",
        "instructor" => "MySQL Reference Guide",
        "price" => "Free learning guide",
        "category" => [
            "Name" => "Data and databases",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "id" => "course-design",
        "title" => "Design Thinking Basics",
        "description" => "Explore a simple process for understanding design problems and ideas.",
        "image" => "images/resource-design.svg",
        "alt" => "Illustration of a notebook with an idea sketch and notes",
        "url" => "https://www.nngroup.com/articles/design-thinking/",
        "instructor" => "Nielsen Norman Group",
        "price" => "Free learning guide",
        "category" => [
            "Name" => "Design",
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],
    [
        "id" => "course-javascript",
        "title" => "JavaScript Essentials",
        "description" => "Start learning how JavaScript adds interaction to web pages.",
        "image" => "images/resource-html.svg",
        "alt" => "Illustration of code in a browser window for a JavaScript lesson",
        "url" => "https://developer.mozilla.org/en-US/docs/Learn_web_development/Core/Scripting",
        "instructor" => "MDN Web Docs",
        "price" => "Free learning guide",
        "category" => [
            "Name" => "Web development",
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ]
];

require_once __DIR__ . '/functions.php';

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LearnHub | Online Courses</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <nav class="nav container" aria-label="Main navigation">
      <a class="logo" href="#home">LearnHub</a>
      <ul class="nav-links">
        <li><a href="#categories">Categories</a></li>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#study">Study break</a></li>
      </ul>
      <label class="search-box">
        <span class="visually-hidden">Search courses</span>
        <input type="search" placeholder="Search for anything">
      </label>
      <a class="nav-link" href="#courses">Log in</a>
      <a class="join-button" href="#courses">Join for free</a>
    </nav>
  </header>

  <main id="home" class="container">
    <section class="hero" aria-labelledby="hero-title">
      <div class="hero-copy">
        <p class="eyebrow">LEARN SOMETHING NEW</p>
        <h1>Build skills for your future</h1>
        <p>Explore beginner-friendly courses in web development, databases, and design. Learn at your own pace and practice as you go.</p>
        <a class="button" href="#courses">Browse courses</a>
      </div>
      <figure class="hero-figure">
        <img src="images/hero-study.svg" alt="A student learning at a desk with a laptop, books, and a cup of tea">
        <figcaption>Start with one course and keep going.</figcaption>
      </figure>
    </section>

    <section class="categories section" id="categories" aria-labelledby="categories-title">
      <div class="section-title">
        <div><p class="eyebrow">FIND YOUR NEXT TOPIC</p><h2 id="categories-title">Popular categories</h2></div>
      </div>
      <div class="category-list">
        <a href="#course-web">Web development</a>
        <a href="#course-data">Data and databases</a>
        <a href="#course-design">Design</a>
        <a href="#study">Study skills</a>
        <a href="#beginner">Beginner courses</a>
      </div>
    </section>

    <div class="page-layout">
      <div class="main-content">
        <section class="section courses" id="courses" aria-labelledby="courses-title">
          <div class="section-title">
            <div><p class="eyebrow">POPULAR WITH STUDENTS</p><h2 id="courses-title">Featured courses</h2></div>
            <a class="small-link" href="#categories">View categories</a>
          </div>
          <div class="course-grid">
            <?php foreach ($featuredCourses as $course): ?>
              <article class="course-card" id="<?= htmlspecialchars($course["id"], ENT_QUOTES, "UTF-8") ?>">
                <a class="course-image" href="<?= htmlspecialchars($course["url"], ENT_QUOTES, "UTF-8") ?>" aria-label="Open <?= htmlspecialchars($course["title"], ENT_QUOTES, "UTF-8") ?>">
                  <img src="<?= htmlspecialchars($course["image"], ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($course["alt"], ENT_QUOTES, "UTF-8") ?>" loading="lazy">
                </a>
                <div class="course-info">
                  <p class="course-label"><?= htmlspecialchars(strtoupper($course["category"]["Name"]), ENT_QUOTES, "UTF-8") ?></p>
                  <h3><a href="<?= htmlspecialchars($course["url"], ENT_QUOTES, "UTF-8") ?>"><?= htmlspecialchars($course["title"], ENT_QUOTES, "UTF-8") ?></a></h3>
                  <p class="instructor"><?= htmlspecialchars($course["instructor"], ENT_QUOTES, "UTF-8") ?></p>
                  <p class="level"><?= htmlspecialchars($course["category"]["Level"], ENT_QUOTES, "UTF-8") ?> level · <?= htmlspecialchars(formatDuration((int) $course["category"]["Length"]), ENT_QUOTES, "UTF-8") ?></p>
                  <p class="course-description"><?= htmlspecialchars($course["description"], ENT_QUOTES, "UTF-8") ?></p>
                  <p class="price"><?= htmlspecialchars($course["price"], ENT_QUOTES, "UTF-8") ?></p>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section class="section courses beginner-courses" id="beginner" aria-labelledby="beginner-title">
          <div class="section-title">
            <div>
              <p class="eyebrow">A GOOD PLACE TO START</p>
              <h2 id="beginner-title">Beginner courses</h2>
            </div>
          </div>
          <p class="beginner-intro">These courses are marked as beginner level.</p>
          <div class="course-grid">
            <?php foreach ($beginnerCourses as $course): ?>
              <article class="course-card">
                <a class="course-image" href="<?= htmlspecialchars($course["url"], ENT_QUOTES, "UTF-8") ?>" aria-label="Open <?= htmlspecialchars($course["title"], ENT_QUOTES, "UTF-8") ?>">
                  <img src="<?= htmlspecialchars($course["image"], ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($course["alt"], ENT_QUOTES, "UTF-8") ?>" loading="lazy">
                </a>
                <div class="course-info">
                  <p class="course-label"><?= htmlspecialchars(strtoupper($course["category"]["Name"]), ENT_QUOTES, "UTF-8") ?></p>
                  <h3><a href="<?= htmlspecialchars($course["url"], ENT_QUOTES, "UTF-8") ?>"><?= htmlspecialchars($course["title"], ENT_QUOTES, "UTF-8") ?></a></h3>
                  <p class="instructor"><?= htmlspecialchars($course["instructor"], ENT_QUOTES, "UTF-8") ?></p>
                  <p class="level"><?= htmlspecialchars($course["category"]["Level"], ENT_QUOTES, "UTF-8") ?> level · <?= htmlspecialchars(formatDuration((int) $course["category"]["Length"]), ENT_QUOTES, "UTF-8") ?></p>
                  <p class="course-description"><?= htmlspecialchars($course["description"], ENT_QUOTES, "UTF-8") ?></p>
                  <p class="price"><?= htmlspecialchars($course["price"], ENT_QUOTES, "UTF-8") ?></p>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section class="section course-overview" id="course-overview" aria-labelledby="overview-title">
          <div>
            <p class="eyebrow">PLAN YOUR LEARNING</p>
            <h2 id="overview-title">Course at a glance</h2>
            <ul class="summary-list">
              <?php foreach ($courseSummaries as $summary): ?>
                <li><?= htmlspecialchars($summary, ENT_QUOTES, "UTF-8") ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <p class="total-study-time">Total study time: <?= htmlspecialchars(formatDuration($totalWeeks), ENT_QUOTES, "UTF-8") ?></p>
        </section>

        <section class="section study-section" id="study" aria-labelledby="study-title">
          <div class="section-title">
            <div><p class="eyebrow">TAKE A SHORT BREAK</p><h2 id="study-title">Study room</h2></div>
          </div>
          <div class="study-grid">
            <article class="media-card">
              <h3>A quiet visual reset</h3>
              <p>Look away from your notes for a moment, then come back to your lesson.</p>
              <video controls loop preload="metadata" poster="images/focus-pause-poster.svg" aria-label="A short time-lapse of a flower opening">
                <source src="https://mdn.github.io/shared-assets/videos/flower.mp4" type="video/mp4">
                Your browser does not support video. <a href="https://mdn.github.io/shared-assets/videos/flower.mp4">Open the clip.</a>
              </video>
              <p class="media-credit">Flower video sample from <a href="https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/video">MDN</a>.</p>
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
      </div>

      <aside class="sidebar" aria-label="Learning plan and tips">
        <section class="side-card" aria-labelledby="plan-title">
          <h2 id="plan-title">Your learning plan</h2>
          <p>Make progress with a few small steps.</p>
          <ol>
            <li>Choose a course</li>
            <li>Set aside 20 minutes</li>
            <li>Write down one question</li>
          </ol>
          <a class="small-link" href="#courses">Choose a course</a>
        </section>
        <section class="side-card tip-card" aria-labelledby="tip-title">
          <h2 id="tip-title">Study tip</h2>
          <figure>
            <img src="images/study-corner.svg" alt="A sunny reading corner with books and a plant" loading="lazy">
            <figcaption>Keep your study space comfortable and tidy.</figcaption>
          </figure>
        </section>
      </aside>
    </div>
  </main>

  <footer class="site-footer">
    <div class="container footer-content">
      <a class="logo" href="#home">LearnHub</a>
      <p>Learn at your own pace. Keep building your skills.</p>
      <nav aria-label="Footer navigation">
        <a href="#categories">Categories</a>
        <a href="#courses">Courses</a>
        <a href="#beginner">Beginner courses</a>
        <a href="#study">Study room</a>
      </nav>
    </div>
  </footer>
</body>
</html>
