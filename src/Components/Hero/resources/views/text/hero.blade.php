<section>{!! $title !!}</section>

<section>{!! $subtitle !!}</section>

@if(is_string($button))
    <x-mail-components::button title="{!! $button !!}" url="{{ $buttonUrl }}" />
@else
    {!! $button !!}
@endif
