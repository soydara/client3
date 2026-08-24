@extends('layouts.site', [
    'title' => $content['home']['title'] ?? $content['site']['name'],
    'site' => $content['site'],
])

@section('body')
<main>
    <section class="hero shell">
        <div class="signal">Signal / {{ now()->format('Y.m.d') }}</div>
        <h1>{{ $content['home']['title'] ?? $content['site']['name'] }}</h1>
        <div class="hero-bottom">
            <div class="hero-copy">{!! nl2br(e($content['home']['content'] ?? 'Ideas engineered into vivid digital experiences.')) !!}</div>
            <a class="orb" href="{{ route('posts.index') }}"><span>Enter feed</span><b>↘</b></a>
        </div>
    </section>

    <section class="marquee" aria-hidden="true"><div>CREATE / EXPERIMENT / SHIP / REPEAT / CREATE / EXPERIMENT / SHIP / REPEAT /</div></section>

    @if (!empty($content['navigation']))
        <section class="shell block">
            <div class="block-label">Explore the system</div>
            <div class="bento pages-bento">
                @foreach ($content['navigation'] as $page)
                    <a class="tile page-tile tile-{{ ($loop->index % 3) + 1 }}" href="{{ route('pages.show', $page['slug']) }}"><span>0{{ $loop->iteration }}</span><h2>{{ $page['title'] }}</h2><b>↗</b></a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="shell block">
        <div class="block-label split"><span>Latest transmissions</span><a href="{{ route('posts.index') }}">Full feed →</a></div>
        <div class="bento story-bento">
            @forelse ($content['latest_posts'] as $post)
                <article class="tile story-tile {{ $loop->first ? 'story-featured' : '' }}">
                    <span class="tag">Post / {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h2><a href="{{ route('posts.show', $post['slug']) }}">{{ $post['title'] }}</a></h2>
                    <p>{{ $post['excerpt'] }}</p>
                    <a class="corner" href="{{ route('posts.show', $post['slug']) }}">↗</a>
                </article>
            @empty
                <div class="tile empty">Waiting for the first published transmission.</div>
            @endforelse
        </div>
    </section>

    @if (!empty($content['files']))
        <section class="shell block">
            <div class="block-label">Asset drop</div>
            <div class="file-grid">
                @foreach ($content['files'] as $file)
                    <a href="{{ $file['url'] }}"><span>{{ $file['name'] }}</span><small>{{ number_format($file['size'] / 1024, 1) }} KB</small><b>↓</b></a>
                @endforeach
            </div>
        </section>
    @endif
</main>
@endsection
