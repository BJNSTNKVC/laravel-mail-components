@use('Illuminate\Support\Str')

@php($markdown = fn (mixed $text): string => Str::inlineMarkdown(e($text), ['allow_unsafe_links' => false]))
@php($color = match ($level) { 'success' => 'green', 'error' => 'red', default => null })

<x-mail-components::layout :title="$subject">
    <x-mail-components::header />

    <x-mail-components::content>
        <h1 style="margin: 16px 0; font-size: 32px; font-weight: 700;">
            {!! $markdown(empty($greeting) ? ($level === 'error' ? __('Whoops!') : __('Hello!')) : $greeting) !!}
        </h1>

        @foreach($introLines as $line)
            <p style="margin: 16px 0;">
                {!! $markdown($line) !!}
            </p>
        @endforeach

        @isset($actionText)
            <x-mail-components::button
                :url="$actionUrl"
                :title="$actionText"
                :color="$color"
            />
        @endisset

        @foreach($outroLines as $line)
            <p style="margin: 16px 0;">
                {!! $markdown($line) !!}
            </p>
        @endforeach

        <p style="margin: 16px 0;">
            @if(empty($salutation))
                {{ __('Regards,') }}<br>
                {{ config('app.name') }}
            @else
                {!! $markdown($salutation) !!}
            @endif
        </p>
    </x-mail-components::content>

    @isset($actionText)
        <x-mail-components::subcopy>
            {{ __("If you're having trouble clicking the \":actionText\" button, copy and paste the URL below\ninto your web browser:", ['actionText' => $actionText]) }}
            <a
                class="notification__link"
                href="{{ $actionUrl }}"
                style="color: inherit; word-break: break-all;"
            >{{ $displayableActionUrl }}</a>
        </x-mail-components::subcopy>
    @endisset

    <x-mail-components::footer />
</x-mail-components::layout>
