@if(isset($ads) && $ads->count())
    @foreach($ads as $ad)
        <div class="ads">
            <a href="{{ $ad->link_url }}" target="_blank">
                <img src="{{ $ad->image_url }}" alt="{{ $ad->title }}" style="max-width:100%; border-radius:6px;">
                <p>{{ $ad->title }}</p>
            </a>
        </div>
    @endforeach
@endif
