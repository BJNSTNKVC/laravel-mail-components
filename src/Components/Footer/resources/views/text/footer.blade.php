@use('Bjnstnkvc\MailComponents\Helpers\Translation')

@if($show)
    <section>{{ $slot }}</section>

    <p>{{ $email }}</p>

    <p>{{ $fullAddress }}{{ $fullAddress && $phone ? ' • ' : '' }}{{ $phone }}</p>

    @if($showCopyright)
        <p>{{ Translation::line('footer.copyright', ['year' => date('Y'), 'app' => config('app.name')]) }}</p>
    @endif
@endif
