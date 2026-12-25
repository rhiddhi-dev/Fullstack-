<?php if ($errors): ?>
  <div class="form-errors" role="alert">
    <p>Please fix the following:</p>
    <ul>
      <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="course-form">
  <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
  <div class="field">
    <label for="title">Course title</label>
    <input type="text" id="title" name="title" maxlength="150" required
           value="<?= htmlspecialchars($values['title'], ENT_QUOTES, 'UTF-8') ?>">
  </div>

  <div class="field">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" required><?= htmlspecialchars($values['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
  </div>

  <div class="field">
    <label for="category_id">Category</label>
    <select id="category_id" name="category_id" required>
      <option value="">Choose a category</option>
      <?php foreach ($categories as $category): ?>
        <option value="<?= (int) $category['category_id'] ?>"
          <?= (string) $values['category_id'] === (string) $category['category_id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($category['category_name'], ENT_QUOTES, 'UTF-8') ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="field">
    <label for="level">Level</label>
    <select id="level" name="level" required>
      <option value="Beginner" <?= $values['level'] === 'Beginner' ? 'selected' : '' ?>>Beginner</option>
      <option value="Intermediate" <?= $values['level'] === 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
      <option value="Advanced" <?= $values['level'] === 'Advanced' ? 'selected' : '' ?>>Advanced</option>
    </select>
  </div>

  <div class="field">
    <label for="duration_weeks">Duration in weeks</label>
    <input type="number" id="duration_weeks" name="duration_weeks" min="1" max="65535" required
           value="<?= htmlspecialchars($values['duration_weeks'], ENT_QUOTES, 'UTF-8') ?>">
  </div>

  <div class="field">
    <label for="instructor">Instructor</label>
    <input type="text" id="instructor" name="instructor" maxlength="120" required
           value="<?= htmlspecialchars($values['instructor'], ENT_QUOTES, 'UTF-8') ?>">
  </div>

  <div class="field">
    <label for="course_url">Course URL</label>
    <input type="url" id="course_url" name="course_url" maxlength="500" required
           value="<?= htmlspecialchars($values['course_url'], ENT_QUOTES, 'UTF-8') ?>">
  </div>

  <?php
    $safeCurrentImage = is_string($currentImagePath)
        && preg_match('~^(images|uploads)/[A-Za-z0-9_-][A-Za-z0-9_.-]*$~D', $currentImagePath) === 1;
  ?>
  <?php if ($safeCurrentImage): ?>
    <div class="field current-image">
      <span>Current image</span>
      <img src="<?= htmlspecialchars($currentImagePath, ENT_QUOTES, 'UTF-8') ?>"
           alt="<?= htmlspecialchars($values['image_alt'], ENT_QUOTES, 'UTF-8') ?>">
    </div>
  <?php endif; ?>

  <div class="field">
    <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
    <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
    <small>When editing, leave this blank to keep the current image.</small>
  </div>

  <div class="field">
    <label for="image_alt">Image description</label>
    <input type="text" id="image_alt" name="image_alt" maxlength="255"
           value="<?= htmlspecialchars($values['image_alt'], ENT_QUOTES, 'UTF-8') ?>">
  </div>

  <div class="field">
    <label for="price_label">Price label</label>
    <input type="text" id="price_label" name="price_label" maxlength="80" required
           value="<?= htmlspecialchars($values['price_label'], ENT_QUOTES, 'UTF-8') ?>">
  </div>

  <div class="form-actions">
    <button type="submit" class="button"><?= htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8') ?></button>
    <a class="button secondary-button" href="index.php">Cancel</a>
  </div>
</form>
