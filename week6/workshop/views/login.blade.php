@extends('layout')

@section('title', 'Log in | LearnHub')

@section('content')
<main class="container">
    <section class="form-panel">
      <h1>Log in</h1>
      @if($registered)
        <p>Account created. You can log in now.</p>
      @endif
      @if($errors)
        <div class="form-errors" role="alert">
          <ul>
            @foreach($errors as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      <form method="post" class="course-form">
        <input type="hidden" name="csrf_token" value="{{ $csrfToken }}">
        <div class="field">
          <label for="username">Username</label>
          <input id="username" name="username" maxlength="50" autocomplete="username" required
                 value="{{ $username }}">
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        
        <div class="form-actions">
          <button class="button" type="submit">Log in</button>
          <a class="button secondary-button" href="register.php">Create an account</a>
        </div>
      </form>
    </section>
  </main>
@endsection
