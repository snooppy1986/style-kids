@php
    if (! isset($scrollTo)) {
        $scrollTo = 'body';
    }

    $scrollIntoViewJsSnippet = ($scrollTo !== false)
        ? <<<JS
           (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
        JS
        : '';
@endphp

@if($paginator->hasPages())
    <nav class="pager" aria-label="Page navigation">
        @if($paginator->onFirstPage())
            <span class="chip is-disabled">{{ __('Previous') }}</span>
        @else
            <button type="button" class="chip" wire:click="previousPage" wire:loading.attr="disabled" x-on:click="{{ $scrollIntoViewJsSnippet }}">
                {{ __('Previous') }}
            </button>
        @endif

        @foreach($elements as $element)
            @if(is_string($element))
                <span class="chip is-disabled">{{ $element }}</span>
            @endif
            @if(is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="chip active">{{ $page }}</span>
                    @else
                        <button type="button" class="chip" x-on:click="{{ $scrollIntoViewJsSnippet }}" wire:click="gotoPage({{ $page }})">{{ $page }}</button>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if($paginator->hasMorePages())
            <button type="button" class="chip" wire:click="nextPage" wire:loading.attr="disabled" x-on:click="{{ $scrollIntoViewJsSnippet }}">
                {{ __('Next') }}
            </button>
        @else
            <span class="chip is-disabled">{{ __('Next') }}</span>
        @endif
    </nav>
@endif
