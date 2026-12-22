<div class="reviews-layout">
    <div>
        <h3>{{ count($comments) }} {{ __('Reviews For The Product') }}</h3>
        @forelse($comments as $comment)
            <x-comment-item :comment="$comment"></x-comment-item>
        @empty
            <p class="muted">{{ __('No reviews yet') }}</p>
        @endforelse
    </div>
    <div class="review-form">
        @if (session()->has('message'))
            <div class="empty-state">{{ session('message') }}</div>
        @endif
        <form wire:submit="save">
            @csrf
            <h3>{{ __('Leave comment') }}</h3>
            <label>
                {{ __('Name') }}
                <input wire:model.live="form.name" type="text">
                @error('form.name') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>
                {{ __('Email') }}
                <input wire:model.live="form.email" type="text">
                @error('form.email') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>
                {{ __('Grade') }}
                <select wire:model.live="form.rating">
                    <option selected>{{ __('Rate this product') }}</option>
                    <option value="5">5</option>
                    <option value="4">4</option>
                    <option value="3">3</option>
                    <option value="2">2</option>
                    <option value="1">1</option>
                </select>
                @error('form.rating') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <label>
                {{ __('Leave comment') }}
                <textarea wire:model.live="form.body" rows="3"></textarea>
                @error('form.body') <span class="field-error">{{ $message }}</span> @enderror
            </label>
            <button type="submit" class="btn btn-primary">{{ __('Send') }}</button>
        </form>
    </div>
</div>
