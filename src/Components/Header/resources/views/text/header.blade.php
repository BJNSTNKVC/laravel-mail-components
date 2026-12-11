@if($showLogo)
    <p>{{ config('app.name') }}{{ $appUrl ? ': ' : '' }}{{ $appUrl }}</p>
@endif

<section>{{ $slot }}</section>
