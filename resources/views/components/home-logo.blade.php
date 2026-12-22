@props(['light' => false])
<svg {{ $attributes->class(['brand-logo', 'light' => $light]) }} viewBox="0 0 176 40" role="img" aria-label="Style Kids">
    <circle class="face" cx="18" cy="20" r="14.2"/>
    <circle class="eye" cx="13.4" cy="16.6" r="1.9"/>
    <circle class="eye" cx="22.6" cy="16.6" r="1.9"/>
    <path class="smile" d="M12.2 23.4c2.2 2.8 9.4 2.8 11.6 0"/>
    <text class="word" x="40" y="27" font-family="Manrope, sans-serif" font-size="22" font-weight="800" letter-spacing="-0.8">style</text>
    <text class="word-accent" x="102" y="27" font-family="Manrope, sans-serif" font-size="22" font-weight="800" letter-spacing="-0.8">kids</text>
</svg>
