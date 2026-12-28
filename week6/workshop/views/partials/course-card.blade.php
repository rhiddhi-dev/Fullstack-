<article class="course-card">
  @if ($course['show_image'])
    <div class="course-image">
      <img src="{{ $course['image_path'] }}" alt="{{ $course['image_alt'] ?? '' }}" loading="lazy">
    </div>
  @endif
  <div class="course-info">
    <p class="course-label">{{ $course['category_name'] ?? 'Uncategorized' }}</p>
    <h3>{{ $course['title'] }}</h3>
    <p class="instructor">{{ $course['instructor'] }}</p>
    <p class="level">{{ $course['level'] }} level, {{ (int) $course['duration_weeks'] }} weeks</p>
    <p class="course-description">{{ $course['description'] ?? '' }}</p>
    <p class="price">{{ $course['price_label'] }}</p>
    <div class="card-actions">
      @if ($course['show_course_url'])
        <a class="small-link" href="{{ $course['course_url'] }}" target="_blank" rel="noopener noreferrer">Open course</a>
      @endif
      @if ($currentUser)
        <a class="small-link" href="edit.php?id={{ (int) $course['course_id'] }}">Edit</a>
        <a class="small-link danger-link" href="delete.php?id={{ (int) $course['course_id'] }}">Delete</a>
      @endif
    </div>
  </div>
</article>
