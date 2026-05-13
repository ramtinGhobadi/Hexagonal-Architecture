<div class="card" style="margin-top:2rem;">
    <h3>دیدگاه‌ها</h3>

    @if($comments->isEmpty())
        <p>هنوز دیدگاهی ثبت نشده است.</p>
    @else
        @foreach($comments as $comment)
            <div style="border-bottom:1px solid #eee; margin-bottom:0.8rem; padding-bottom:0.5rem;">
                <p style="margin:0;"><strong>{{ $comment->name }}</strong> گفت:</p>
                <p style="margin:0.3rem 0;">{{ $comment->content }}</p>
                <small style="color:#888;">{{ jdate($comment->created_at)->format('j F Y') }}</small>
            </div>
        @endforeach
    @endif

    {{-- فرم ثبت دیدگاه --}}
    <form action="{{ route('comments.store', $post->id) }}" method="POST" style="margin-top:1rem;">
        @csrf
        <label>نام:</label>
        <input type="text" name="name" required class="form-control" style="width:100%; margin-bottom:0.5rem;">
        
        <label>ایمیل:</label>
        <input type="email" name="email" required class="form-control" style="width:100%; margin-bottom:0.5rem;">
        
        <label>دیدگاه شما:</label>
        <textarea name="content" rows="4" required class="form-control" style="width:100%; margin-bottom:0.5rem;"></textarea>

        <button type="submit" style="background:#0066cc; color:white; border:none; padding:8px 16px; border-radius:5px;">
            ارسال دیدگاه
        </button>
    </form>
</div>
