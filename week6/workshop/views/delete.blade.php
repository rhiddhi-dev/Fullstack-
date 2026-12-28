@extends('layout')

@section('title', 'Delete course | LearnHub')

@section('content')
<main class="container">
    <section class="form-panel confirmation-panel">
      <p class="eyebrow">COURSE CATALOG</p>
      <h1>Delete course</h1>
      @if($error !== '')
        <p class="form-error">{{ $error }}</p>
      @endif
      <p>Are you sure you want to delete
        <strong>{{ $course['title'] }}</strong>?
      </p>
      <p>Any learning resources linked to this course will also be deleted.</p>
      <form method="post" class="form-actions">
        <input type="hidden" name="csrf_token" value="{{ $csrfToken }}">
        <button type="submit" class="button danger-button">Yes, delete</button>
        <a class="button secondary-button" href="index.php">Cancel</a>
      </form>
    </section>
  </main>
@endsection
