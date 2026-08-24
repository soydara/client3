@extends('layouts.site', ['title' => $content['post']['title'], 'site' => $content['site']])

@section('body')
<main class="shell article">
    <a class="back" href="{{ route('posts.index') }}">← Return to feed</a>
    <div class="signal">Transmission</div>
    <h1>{{ $content['post']['title'] }}</h1>
    @if (!empty($content['post']['published_at']))<p class="date">{{ \Illuminate\Support\Carbon::parse($content['post']['published_at'])->format('Y.m.d') }}</p>@endif
    <div class="article-copy">{!! nl2br(e($content['post']['body'])) !!}</div>
</main>
@endsection
