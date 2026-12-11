@use('Bjnstnkvc\MailComponents\Helpers\PlainText')

@php($label = Str::squish(PlainText::from($slot->hasActualContent() ? (string) $slot : e($title, false))))

<p>{{ $label }}{{ $label && $url ? ': ' : '' }}{!! e($url, false) !!}</p>
