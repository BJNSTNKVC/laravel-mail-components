@use('Bjnstnkvc\MailComponents\Helpers\PlainText')

@php($label = Str::squish(PlainText::from((string) ($slot != '' ? $slot : $title))))

<p>{{ $label }}{{ $label && $url ? ': ' : '' }}{!! e($url, false) !!}</p>
