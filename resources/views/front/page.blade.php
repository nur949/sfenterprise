@extends('front.layout')

@section('title', $page->title)

@section('content')
<div class="container-xl container">
  <div style="max-width:820px;padding-top:28px">
    <nav class="sf-crumb" aria-label="Breadcrumb" style="padding-top:0;margin-bottom:14px"><a href="{{ route('home') }}">Home</a>{!! icon('chevron-right', 12) !!}<span>{{ $page->title }}</span></nav>
    <h1 class="sf-h2" style="font-size:clamp(34px,4.4vw,52px);margin-bottom:22px">{{ $page->title }}</h1>
    <div class="prose">{!! rich($page->content) !!}</div>
  </div>
</div>
@endsection
