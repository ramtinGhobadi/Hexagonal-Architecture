<div class="sidebar">
    @include('partials.ads')

    <h3>دسته‌بندی‌ها</h3>
    <ul>
        @foreach($categories as $category)
            <li><a href="{{ route('categories.show', $category->slug) }}">{{ $category->name }}</a></li>
        @endforeach
    </ul>

    <h3>برچسب‌ها</h3>
    <div>
        @foreach($tags as $tag)
            <a href="{{ route('tags.show', $tag->slug) }}" style="margin:2px; display:inline-block; background:#f0f0f0; padding:5px 8px; border-radius:5px;">
                {{ $tag->name }}
            </a>
        @endforeach
    </div>
</div>
