@if($showLogo)
    <p>{{ config('app.name') }}{{ $appUrl ? ': ' : '' }}{!! e($appUrl, false) !!}</p>
@endif

<section>{{ $slot }}</section>
