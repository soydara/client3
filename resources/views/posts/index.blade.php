@extends('layouts.site', ['title' => 'Feed', 'site' => $content['site']])

@section('body')
<main class="shell block archive">
    <div class="signal">Content stream</div><h1>THE FEED</h1>
    <div class="bento story-bento">
        @forelse ($content['posts'] as $post)
            <article class="tile story-tile {{ $loop->first ? 'story-featured' : '' }}"><span class="tag">Post / {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h2><a href="{{ route('posts.show', $post['slug']) }}">{{ $post['title'] }}</a></h2><p>{{ $post['excerpt'] }}</p><a class="corner" href="{{ route('posts.show', $post['slug']) }}">↗</a></article>
        @empty
            <div class="tile empty">No transmissions published yet.</div>
        @endforelse
    </div>
</main>
@endsection
