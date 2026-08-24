@extends('layouts.site', ['title' => $content['page']['title'], 'site' => $content['site']])

@section('body')
<main class="shell article">
    <a class="back" href="{{ route('home') }}">← Return home</a>
    <div class="signal">Module</div>
    <h1>{{ $content['page']['title'] }}</h1>
    <div class="article-copy">{!! nl2br(e($content['page']['content'])) !!}</div>
</main>
@endsection
