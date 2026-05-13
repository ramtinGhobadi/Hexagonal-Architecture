@extends('layouts.app')

@section('title', 'خانه – مجله دانایی')
@section('meta_description', 'جدیدترین مقالات فارسی درباره تکنولوژی، زندگی، سلامت و فرهنگ را در مجله دانایی بخوانید.')

@section('content')
<section class="mb-10">
    {{-- بنر ویژه --}}
    <div class="card mb-8 p-0 overflow-hidden relative">
        @if ($featured = $posts->first())
            <a href="{{ route('posts.show', $featured->slug) }}">
                <img src="{{ $featured->thumbnail ?? asset('images/default-banner.jpg') }}"
                     alt="{{ $featured->title }}"
                     class="w-full h-60 object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent flex items-end p-6">
                    <h2 class="text-3xl text-white font-bold">{{ $featured->title }}</h2>
                </div>
            </a>
        @endif
    </div>
</section>

<section class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach ($posts->skip(1) as $post)
        <article class="card hover:shadow-lg transition">
            <a href="{{ route('posts.show', $post->slug) }}">
                <img src="{{ $post->thumbnail ?? asset('images/default-thumb.jpg') }}"
                     alt="{{ $post->title }}"
                     class="w-full h-40 object-cover rounded-t-xl">
                <div class="p-4">
                    <h3 class="text-xl font-semibold mb-2">{{ $post->title }}</h3>
                    <p class="text-gray-600 text-sm mb-3">
                        {{ Str::limit(strip_tags($post->excerpt ?? $post->content), 100) }}
                    </p>
                    <div class="flex justify-between items-center text-xs text-gray-500">
                        <span>{{ optional($post->user)->name ?? 'ناشناس' }}</span>
                        <span>{{ \Morilog\Jalali\Jalalian::forge($post->published_at)->format('j F Y') }}</span>
                    </div>
                </div>
            </a>
        </article>
    @endforeach
</section>

<div class="mt-10 text-center">
    {{ $posts->links() }}
</div>
@endsection
