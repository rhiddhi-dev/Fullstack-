@extends('layout')

@section('title', $pageTitle . ' | LearnHub')

@section('content')
<main class="container">
    <section class="form-panel">
      <p class="eyebrow">COURSE CATALOG</p>
      <h1>{{ $pageTitle }}</h1>
      @include('partials.course-form')
    </section>
  </main>
@endsection
