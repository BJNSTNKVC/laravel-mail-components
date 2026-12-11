@if($show)
    <section>{{ $slot }}</section>

    <p>{{ $email }}</p>

    <p>{{ $fullAddress }}{{ $fullAddress && $phone ? ' • ' : '' }}{{ $phone }}</p>

    @if($showCopyright)
        <p>Copyright © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    @endif
@endif
