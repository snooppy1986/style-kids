<div class="review-item">
    <div class="review-top">
        <strong>{{ $comment->name }}</strong>
        <span>{{ $comment->created_at->format('d.m.Y H:i') }}</span>
    </div>
    <div class="review-stars">
        @for($i = 1; $i <= 5; $i++)
            <span class="{{ $i <= $comment->rating ? 'on' : '' }}">★</span>
        @endfor
    </div>
    <p>{{ $comment->body }}</p>
</div>
