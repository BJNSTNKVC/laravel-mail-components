@use('Bjnstnkvc\MailComponents\Helpers\Theme')
@aware(['fontFamily' => config('mail_components.theme.font'), 'dir' => 'ltr'])

@php($cell = "padding: 8px 16px; font-family: $fontFamily, sans-serif; font-size: 14px; line-height: 20px; white-space: nowrap;")
@php($start = $dir === 'rtl' ? 'right' : 'left')
{{-- A header color of its own stays light on the row, so its cells keep their readable text. --}}
@php($keep = $darkHeader === 'dark-keep')
@php($headerClass = implode(' ', array_filter([$keep ? '' : $darkHeader, $darkHeaderText, $darkBorder])))
@php($cellClass = implode(' ', array_filter([$darkText, $darkBorder])))

@if($headers || $rows)
    <table
        {{ $attributes->merge([
            'class' => 'table',
            'style' => 'width: 100%; table-layout: fixed;',
        ]) }}
        role="presentation"
        width="100%"
        cellpadding="0"
        cellspacing="0"
        border="0"
    >
        <tr>
            <td>
                <x-mail-components::spacer />
            </td>
        </tr>
        <tr>
            <td
                class="table__body"
                align="center"
                valign="top"
                style="padding: 8px;"
            >
                <div style="overflow-x: auto;">
                    <table
                        @class(['table__data', $dark => $dark])
                        align="center"
                        cellpadding="0"
                        cellspacing="0"
                        border="0"
                        @if($background !== 'transparent') bgcolor="{{ Theme::hex($background) }}" @endif
                        style="background-color: {{ $background }};"
                    >
                        @if($headers)
                            <thead>
                                <tr @if($keep) class="dark-keep" @endif>
                                    @if($rowIndex)
                                        <th
                                            scope="col"
                                            @if($headerClass) class="{{ $headerClass }}" @endif
                                            align="center"
                                            @if($headerBackground !== 'transparent') bgcolor="{{ Theme::hex($headerBackground) }}" @endif
                                            style="{{ $cell }} background-color: {{ $headerBackground }};{{ $headerColor ? " color: $headerColor;" : '' }} border-bottom: 2px solid {{ $borderColor }};"
                                        >#</th>
                                    @endif
                                    @foreach($headers as $header)
                                        <th
                                            scope="col"
                                            @if($headerClass) class="{{ $headerClass }}" @endif
                                            align="center"
                                            @if($headerBackground !== 'transparent') bgcolor="{{ Theme::hex($headerBackground) }}" @endif
                                            style="{{ $cell }} background-color: {{ $headerBackground }};{{ $headerColor ? " color: $headerColor;" : '' }} border-bottom: 2px solid {{ $borderColor }};"
                                        >{{ $header }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                        @endif
                        <tbody>
                            @foreach($rows as $row)
                                <tr>
                                    @if($rowIndex)
                                        <td
                                            @if($cellClass) class="{{ $cellClass }}" @endif
                                            align="{{ $start }}"
                                            style="{{ $cell }}{{ $color ? " color: $color;" : '' }} border-bottom: 1px solid {{ $borderColor }};"
                                        >{{ $loop->iteration }}</td>
                                    @endif
                                    @foreach($row as $value)
                                        <td
                                            @if($cellClass) class="{{ $cellClass }}" @endif
                                            align="{{ $start }}"
                                            style="{{ $cell }}{{ $color ? " color: $color;" : '' }} border-bottom: 1px solid {{ $borderColor }};"
                                        >{{ $value }}</td>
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
                <x-mail-components::spacer />
            </td>
        </tr>
    </table>
@endif
