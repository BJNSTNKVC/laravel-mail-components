@use('Bjnstnkvc\MailComponents\Helpers\Translation')

@if($show)
    <table
        {{ $attributes->merge([
            'class' => 'footer',
            'style' => 'width: 100%; table-layout: fixed;',
        ]) }}
        role="presentation"
        width="100%"
        cellpadding="0"
        cellspacing="0"
        border="0"
    >
        <tr>
            <td
                align="center"
                valign="top"
            >
                <x-mail-components::spacer />

                @if($slot->hasActualContent())
                    <x-mail-components::content>
                        {{ $slot }}
                    </x-mail-components::content>

                    @if($email || $fullAddress || $phone)
                        <x-mail-components::spacer />
                    @endif
                @endif

                @if($email)
                    <x-mail-components::content>
                        <a
                            class="footer__link"
                            href="mailto:{!! e($email, false) !!}"
                            style="color: inherit; text-decoration: none;"
                        >{!! e($email, false) !!}</a>
                    </x-mail-components::content>
                @endif

                @if($fullAddress || $phone)
                    <x-mail-components::content>
                        @if($fullAddress)
                            <a
                                class="footer__link"
                                href="{{ $mapUrl }}"
                                style="color: inherit; text-decoration: none;"
                            >{!! e($fullAddress, false) !!}</a>
                        @endif

                        @if($fullAddress && $phone)
                            <span aria-hidden="true">•</span>
                        @endif

                        @if($phone)
                            <a
                                class="footer__link"
                                href="{{ $phoneUrl }}"
                                dir="ltr"
                                style="color: inherit; text-decoration: none;"
                            >{!! e($phone, false) !!}</a>
                        @endif
                    </x-mail-components::content>
                @endif

                @if($showCopyright)
                    @if($slot->hasActualContent() || $email || $fullAddress || $phone)
                        <x-mail-components::spacer />
                    @endif

                    <x-mail-components::content>
                        {{ Translation::line('footer.copyright', ['year' => date('Y'), 'app' => config('app.name')]) }}
                    </x-mail-components::content>
                @endif

                <x-mail-components::spacer />
            </td>
        </tr>
    </table>
@endif
