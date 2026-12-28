@extends('layout')

@section('title', $pageTitle . ' | LearnHub')

@section('content')
<main class="container">
    <section class="form-panel">
      <p class="eyebrow">COURSE CATALOG</p>
      <h1>{{ $pageTitle }}</h1>
      @if(!$categories)
        <p>No categories are available yet. Add categories in phpMyAdmin first.</p>
      @endif
      @include('partials.course-form')
    </section>
  </main>
@endsection
