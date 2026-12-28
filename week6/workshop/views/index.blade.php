@extends('layout')

@section('title', 'LearnHub | Courses')

@section('content')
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
        @if ($currentUser)
          <a class="small-link" href="add.php">Add a course</a>
        @endif
      </div>

      <form method="get" action="index.php" class="search-filter-form">
        <div class="filter-field">
          <label for="q">Search courses</label>
          <input type="search" id="q" name="q" placeholder="Enter a course title"
                 value="{{ $search }}">
        </div>
        <div class="filter-field">
          <label for="filter">Category</label>
          <select id="filter" name="filter">
            <option value="">All categories</option>
            @foreach($categories as $category)
              <option value="{{ (int) $category['category_id'] }}"
                {{ (string) $filter === (string) $category['category_id'] ? 'selected' : '' }}>
                {{ $category['category_name'] }}
              </option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="button">Search</button>
        <a class="button secondary-button" href="index.php">Reset</a>
      </form>

      <div class="course-grid">
          @forelse ($courses as $course)
            @include('partials.course-card', ['course' => $course])
          @empty
            <p>No courses match your search.</p>
          @endforelse
        </div>

        @if (count($pages) > 1)
        <nav class="pagination" aria-label="Course pages">
          @foreach ($pages as $pageLink)
            <a class="page-link{{ $pageLink['current'] ? ' active' : '' }}"
               href="{{ $pageLink['url'] }}"
               @if ($pageLink['current']) aria-current="page" @endif>
              {{ $pageLink['number'] }}
            </a>
          @endforeach
        </nav>
      @endif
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
@endsection
