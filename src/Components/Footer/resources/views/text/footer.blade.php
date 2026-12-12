@use('Bjnstnkvc\MailComponents\Helpers\Translation')

@if($show)
    <section>{{ $slot }}</section>

    <p>{!! e($email, false) !!}</p>

    <p>{!! e($fullAddress, false) !!}{{ $fullAddress && $phone ? ' • ' : '' }}{!! e($phone, false) !!}</p>

    @if($showCopyright)
        <p>{{ Translation::line('footer.copyright', ['year' => date('Y'), 'app' => config('app.name')]) }}</p>
    @endif
@endif
