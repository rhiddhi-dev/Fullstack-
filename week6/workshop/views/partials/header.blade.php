<header class="site-header">
  <nav class="nav container" aria-label="Main navigation">
    <a class="logo" href="index.php">LearnHub</a>
    <ul class="nav-links">
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="index.php#study">Study room</a></li>
    </ul>
    <div class="account-nav">
      @if ($currentUser)
        <span>{{ $currentUser }}</span>
        <a class="join-button" href="add.php">Add a course</a>
        <form method="post" action="logout.php">
          <input type="hidden" name="csrf_token" value="{{ $csrfToken }}">
          <button class="button secondary-button" type="submit">Log out</button>
        </form>
      @else
        <a class="nav-link" href="login.php">Log in</a>
        <a class="join-button" href="register.php">Register</a>
      @endif
    </div>
  </nav>
</header>
