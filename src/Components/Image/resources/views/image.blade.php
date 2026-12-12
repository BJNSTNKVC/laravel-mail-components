@if($asSection)
    <x-mail-components::content>
        <x-mail-components::image
            :attributes="$attributes"
            :src="$src"
            :alt="$alt"
            :width="$width"
            :height="$height"
            :is-responsive="$isResponsive"
            :as-section="false"
        />
    </x-mail-components::content>
@else
    <img
        {{ $attributes->merge([
            'class' => $isResponsive ? 'img img--responsive' : 'img',
            'style' => "display: block; width: {$width}px; max-width: 100%; height: auto; border: 0;",
        ]) }}
        src="{!! e($src, false) !!}"
        alt="{!! e($alt, false) !!}"
        width="{{ $width }}"
        @if($height) height="{{ $height }}" @endif
        border="0"
    >
@endif
