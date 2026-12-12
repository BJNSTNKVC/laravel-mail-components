<section>{!! is_string($title) ? e($title, false) : $title !!}</section>

<section>{!! is_string($subtitle) ? e($subtitle, false) : $subtitle !!}</section>

@if(is_string($button))
    <x-mail-components::button
        :title="$button"
        :url="$buttonUrl"
    />
@else
    {{ $button }}
@endif
