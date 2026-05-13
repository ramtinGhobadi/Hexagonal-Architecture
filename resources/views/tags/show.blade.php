@extends('layouts.app')

@section('title', $tag->name)

@section('content')
<div class="container mx-auto mt-6">
    <h1 class="text-2xl font-bold mb-4">پست‌های دارای برچسب "{{ $tag->name }}"</h1>

    @foreach ($posts as $post)
        <div class="mb-4 border-b pb-2">
            <a href="{{ route('posts.show', $post->slug) }}" class="text-blue-600 font-semibold">
                {{ $post->title }}
            </a>
        </div>
    @endforeach

    {{ $posts->links() }}
</div>
@endsection
