@if($asSection)
    <x-mail-components::content>
        <img
            {{ $attributes->merge([
                'class' => 'img'.($isResponsive ? ' img--responsive' : ''),
                'style' => 'display: block; max-width: 100%; border: 0;',
            ]) }}
            src="{{ $src }}"
            width="{{ $width }}"
            height="{{ $height }}"
            border="0"
            alt="{{ $alt }}"
        >
    </x-mail-components::content>
@else
    <img
        {{ $attributes->merge([
            'class' => 'img'.($isResponsive ? ' img--responsive' : ''),
            'style' => 'display: block; max-width: 100%; border: 0;',
        ]) }}
        src="{{ $src }}"
        width="{{ $width }}"
        height="{{ $height }}"
        border="0"
        alt="{{ $alt }}"
    >
@endif
