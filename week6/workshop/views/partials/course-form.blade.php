@if($errors)
  <div class="form-errors" role="alert">
    <p>Please fix the following:</p>
    <ul>
      @foreach($errors as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form method="post" enctype="multipart/form-data" class="course-form">
  <input type="hidden" name="csrf_token" value="{{ $csrfToken }}">
  <div class="field">
    <label for="title">Course title</label>
    <input type="text" id="title" name="title" maxlength="150" required
           value="{{ $values['title'] }}">
  </div>

  <div class="field">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" required>{{ $values['description'] }}</textarea>
  </div>

  <div class="field">
    <label for="category_id">Category</label>
    <select id="category_id" name="category_id" required>
      <option value="">Choose a category</option>
      @foreach($categories as $category)
        <option value="{{ (int) $category['category_id'] }}"
          {{ (string) $values['category_id'] === (string) $category['category_id'] ? 'selected' : '' }}>
          {{ $category['category_name'] }}
        </option>
      @endforeach
    </select>
  </div>

  <div class="field">
    <label for="level">Level</label>
    <select id="level" name="level" required>
      <option value="Beginner" {{ $values['level'] === 'Beginner' ? 'selected' : '' }}>Beginner</option>
      <option value="Intermediate" {{ $values['level'] === 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
      <option value="Advanced" {{ $values['level'] === 'Advanced' ? 'selected' : '' }}>Advanced</option>
    </select>
  </div>

  <div class="field">
    <label for="duration_weeks">Duration in weeks</label>
    <input type="number" id="duration_weeks" name="duration_weeks" min="1" max="65535" required
           value="{{ $values['duration_weeks'] }}">
  </div>

  <div class="field">
    <label for="instructor">Instructor</label>
    <input type="text" id="instructor" name="instructor" maxlength="120" required
           value="{{ $values['instructor'] }}">
  </div>

  <div class="field">
    <label for="course_url">Course URL</label>
    <input type="url" id="course_url" name="course_url" maxlength="500" required
           value="{{ $values['course_url'] }}">
  </div>

  
  @if($safeCurrentImage)
    <div class="field current-image">
      <span>Current image</span>
      <img src="{{ $currentImagePath }}"
           alt="{{ $values['image_alt'] }}">
    </div>
  @endif

  <div class="field">
    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
    <small>When editing, leave this blank to keep the current image.</small>
  </div>

  <div class="field">
    <label for="image_alt">Image description</label>
    <input type="text" id="image_alt" name="image_alt" maxlength="255"
           value="{{ $values['image_alt'] }}">
  </div>

  <div class="field">
    <label for="price_label">Price label</label>
    <input type="text" id="price_label" name="price_label" maxlength="80" required
           value="{{ $values['price_label'] }}">
  </div>

  <div class="form-actions">
    <button type="submit" class="button">{{ $submitLabel }}</button>
    <a class="button secondary-button" href="index.php">Cancel</a>
  </div>
</form>
