@extends('layouts.app')

@section('title', $post->title . ' - مجله دانایی')
@section('meta_description', $post->excerpt)

@section('content')

<article class="card" style="line-height:1.9;">

    {{-- عنوان و اطلاعات پست --}}
    <header style="margin-bottom:1rem;">
        <h1 style="font-size:1.8rem; color:#222;">{{ $post->title }}</h1>
        <p style="color:#888; font-size:0.9rem;">
            منتشر شده در {{ jdate($post->published_at)->format('j F Y') }}
            توسط <strong>{{ $post->user->name }}</strong>
        </p>
    </header>

    {{-- تصویر شاخص در صورت وجود --}}
    @if($post->thumbnail)
        <img src="{{ asset($post->thumbnail) }}" alt="{{ $post->title }}" style="width:100%; border-radius:10px; margin-bottom:1rem;">
    @endif

    {{-- محتوای اصلی پست --}}
    <section>
        {!! nl2br(e($post->content)) !!}
    </section>

    {{-- برچسب‌ها --}}
    <div style="margin-top:1.5rem;">
        <h4>برچسب‌ها:</h4>
        @foreach($post->tags as $tag)
            <a href="{{ route('tags.show', $tag->slug) }}" style="margin:3px; display:inline-block; background:#f0f0f0; padding:5px 8px; border-radius:5px;">
                {{ $tag->name }}
            </a>
        @endforeach
    </div>

</article>

{{-- پست‌های مرتبط --}}
@if(isset($relatedPosts) && $relatedPosts->count())
<div class="card" style="margin-top:2rem;">
    <h3>مطالب مرتبط</h3>
    <ul style="list-style:none; padding:0;">
        @foreach($relatedPosts as $related)
            <li style="margin:0.5rem 0;">
                <a href="{{ route('posts.show', $related->slug) }}">{{ $related->title }}</a>
            </li>
        @endforeach
    </ul>
</div>
@endif

{{-- نظرات --}}
@include('posts.comments', ['comments' => $comments, 'post' => $post])

@endsection
