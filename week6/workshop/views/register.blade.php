@extends('layout')

@section('title', 'Register | LearnHub')

@section('content')
<main class="container">
    <section class="form-panel">
      <h1>Register</h1>
      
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
          <input type="password" id="password" name="password" autocomplete="new-password" required>
        </div>
        <div class="field">
          <label for="confirm_password">Confirm password</label>
          <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" required>
        </div>
        <div class="form-actions">
          <button class="button" type="submit">Register</button>
          <a class="button secondary-button" href="login.php">Log in</a>
        </div>
      </form>
    </section>
  </main>
@endsection
