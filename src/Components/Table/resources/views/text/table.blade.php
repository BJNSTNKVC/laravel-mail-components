@foreach($columns as $column)
    <section>
        @if($rowIndex)
            <div>#{{ $loop->iteration }}</div>
        @endif
        @foreach($headers as $header)
            <div>{{ Str::ucfirst(str_replace(['_'], [' '], $header)) }}: {{ $model ? $column[$header] : (is_string($column) ? $column : $column[$loop->index]) }}</div>
        @endforeach
    </section>
@endforeach
