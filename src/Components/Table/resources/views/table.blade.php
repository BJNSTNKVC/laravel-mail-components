@use('Bjnstnkvc\MailComponents\Helpers\Theme')
@aware(['fontFamily' => config('mail_components.theme.font'), 'dir' => 'ltr'])

@php($cell = "padding: 8px 16px; font-family: $fontFamily, sans-serif; font-size: 14px; line-height: 20px; white-space: nowrap;")

<table
    class="table-content"
    role="presentation"
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="width: 100%; table-layout: fixed;"
>
    <tr>
        <td>
            <x-mail-components::new-line />
        </td>
    </tr>
    <tr>
        <td
            class="content__body"
            align="center"
            valign="top"
            style="padding: 8px;"
        >
            <div style="overflow-x: auto;">
                <table
                    @class(['table table__small', $dark => $dark])
                    align="center"
                    cellpadding="0"
                    cellspacing="0"
                    border="0"
                    @if($background !== 'transparent') bgcolor="{{ Theme::hex($background) }}" @endif
                    style="background-color: {{ $background }};"
                >
                    <thead>
                        <tr>
                            @if($rowIndex)
                                <th
                                    scope="col"
                                    @if($darkHeader || $darkBorder) class="{{ trim("$darkHeader $darkBorder") }}" @endif
                                    align="center"
                                    @if($headerBackground !== 'transparent') bgcolor="{{ Theme::hex($headerBackground) }}" @endif
                                    style="{{ $cell }} background-color: {{ $headerBackground }}; border-bottom: 2px solid {{ $borderColor }};"
                                >#</th>
                            @endif
                            @foreach($headers as $header)
                                <th
                                    scope="col"
                                    @if($darkHeader || $darkBorder) class="{{ trim("$darkHeader $darkBorder") }}" @endif
                                    align="center"
                                    @if($headerBackground !== 'transparent') bgcolor="{{ Theme::hex($headerBackground) }}" @endif
                                    style="{{ $cell }} background-color: {{ $headerBackground }}; border-bottom: 2px solid {{ $borderColor }};"
                                >{{ Str::ucfirst(str_replace(['_'], [' '], $header)) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($columns as $column)
                            <tr>
                                @if($rowIndex)
                                    <td
                                        @if($darkBorder) class="{{ $darkBorder }}" @endif
                                        align="{{ $dir === 'rtl' ? 'right' : 'left' }}"
                                        style="{{ $cell }} border-bottom: 1px solid {{ $borderColor }};"
                                    >{{ $loop->iteration }}</td>
                                @endif
                                @foreach($headers as $header)
                                    <td
                                        @if($darkBorder) class="{{ $darkBorder }}" @endif
                                        align="{{ $dir === 'rtl' ? 'right' : 'left' }}"
                                        style="{{ $cell }} border-bottom: 1px solid {{ $borderColor }};"
                                    >{{ $model ? $column[$header] : (is_string($column) ? $column : $column[$loop->index]) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </td>
    </tr>
    <tr>
        <td>
            <x-mail-components::new-line />
        </td>
    </tr>
</table>
