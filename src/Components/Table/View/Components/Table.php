<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Components\Table\View\Components;

use Bjnstnkvc\MailComponents\Concerns\FallsBackToConfig;
use Bjnstnkvc\MailComponents\Helpers\Theme;
use Illuminate\Container\Attributes\Config;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Stringable;

class Table extends Component
{
    use FallsBackToConfig;

    /**
     * Class for the background in dark mode.
     */
    public readonly string $dark;

    /**
     * Class for the header background in dark mode.
     */
    public readonly string $darkHeader;

    /**
     * Class for the lines between rows in dark mode.
     */
    public readonly string $darkBorder;

    /**
     * Text color readable on the background, if it has one.
     */
    public readonly ?string $color;

    /**
     * Class for the text color in dark mode.
     */
    public readonly string $darkText;

    /**
     * Text color readable on the header background, if any.
     */
    public readonly ?string $headerColor;

    /**
     * Class for the header text color in dark mode.
     */
    public readonly string $darkHeaderText;

    /**
     * Create a new component instance.
     *
     * @param  string  $background  Background color, or the name of a theme color.
     * @param  string  $headerBackground  Background color of the header row.
     * @param  string  $borderColor  Color of the lines between rows.
     * @param  bool|string  $rowIndex  Whether to number the rows.
     * @param  Arrayable<array-key, mixed>|array<array-key, mixed>|null  $model  Records whose keys become the headers.
     * @param  array<array-key, mixed>|string|null  $headers  Headers, as a comma-separated list or an array.
     * @param  array<array-key, mixed>|string|null  $rows  Rows, as a comma-separated list or an array.
     */
    public function __construct(
        #[Config('mail_components.table.background')]
        public string $background = 'surface',
        #[Config('mail_components.table.header_background')]
        public string $headerBackground = 'muted',
        #[Config('mail_components.table.border_color')]
        public string $borderColor = 'border',
        #[Config('mail_components.table.row_index')]
        public bool|string $rowIndex = false,
        public readonly Arrayable|array|null $model = null,
        public array|string|null $headers = null,
        public array|string|null $rows = null,
    ) {
        $this->background = Theme::color($background);
        $this->dark = Theme::dark('bg', $background);
        $this->headerBackground = Theme::color($headerBackground);
        $this->darkHeader = Theme::dark('bg', $headerBackground);
        $this->borderColor = Theme::color($borderColor);
        $this->darkBorder = Theme::dark('border', $borderColor);
        $this->rowIndex = filter_var($rowIndex, FILTER_VALIDATE_BOOLEAN);

        [$this->color, $this->darkText] = $this->text($background);
        [$this->headerColor, $this->darkHeaderText] = $this->text($this->headerBackground === 'transparent' ? $background : $headerBackground);

        if ($model !== null) {
            $records = array_map($this->record(...), array_values($model instanceof Arrayable ? $model->toArray() : $model));
            $keys = array_values(array_unique(array_merge(...array_map(array_keys(...), $records))));

            $headers = array_map(strval(...), $keys);
            $rows = array_map(fn (array $record): array => array_map(fn (int|string $key): mixed => $record[$key] ?? null, $keys), $records);
        }

        $headers = is_string($headers) ? array_map($this->decode(...), $this->split($headers)) : array_map($this->cell(...), array_values($headers ?? []));
        $rows = is_string($rows) ? array_map($this->row(...), $this->split($rows)) : array_map($this->cells(...), array_values($rows ?? []));

        $count = max([count($headers), ...array_map(count(...), $rows)]);

        $this->headers = $headers === [] ? [] : array_map(
            fn (string $header): string => Str::ucfirst(str_replace('_', ' ', $header)),
            array_pad($headers, $count, ''),
        );
        $this->rows = array_map(fn (array $row): array => array_pad($row, $count, ''), $rows);
    }

    /**
     * Get the view that represents the component.
     */
    public function render(): View
    {
        return view('mail-components::table');
    }

    /**
     * Text color and its dark class readable on a background.
     *
     * @return array{string|null, string}
     */
    private function text(string $background): array
    {
        if (Theme::color($background) === 'transparent') {
            return [null, ''];
        }

        $named = $background.'_text';
        $text = is_string(config('mail_components.theme.'.$named))
            ? $named
            : Theme::readable([config()->string('mail_components.layout.color', 'text'), '#000000', '#ffffff'], $background);

        // Only theme colors turn dark, so only their text needs a dark color.
        $dark = str_starts_with(Theme::dark('bg', $background), 'dark-bg-') ? (Theme::dark('text', $named) ?: Theme::dark('text', 'text')) : '';

        return [Theme::color($text), $dark];
    }

    /**
     * Turn a record into an array of its values.
     *
     * @return array<array-key, mixed>
     */
    private function record(mixed $record): array
    {
        return $record instanceof Arrayable ? $record->toArray() : (array) $record;
    }

    /**
     * Turn a row written as text into its cells.
     *
     * @return list<string>
     */
    private function row(string $row): array
    {
        // Anything before the first colon names the row and is left out.
        return array_map($this->decode(...), explode('|', Str::contains($row, ':') ? Str::after($row, ':') : $row));
    }

    /**
     * Turn a row given as an array or a value into cells.
     *
     * @return list<string>
     */
    private function cells(mixed $row): array
    {
        return array_map($this->cell(...), is_array($row) ? array_values($row) : [$row]);
    }

    /**
     * Turn a value into the text of its cell.
     */
    private function cell(mixed $value): string
    {
        return is_scalar($value) || $value instanceof Stringable ? (string) $value : '';
    }

    /**
     * Trim text and undo the escaping Blade gives attributes.
     */
    private function decode(string $text): string
    {
        return html_entity_decode(trim($text), ENT_QUOTES | ENT_HTML5);
    }

    /**
     * Split a list at its commas, leaving blank parts out.
     *
     * @return list<string>
     */
    private function split(string $text): array
    {
        return array_values(array_filter(array_map(trim(...), explode(',', $text)), fn (string $part): bool => $part !== ''));
    }
}
