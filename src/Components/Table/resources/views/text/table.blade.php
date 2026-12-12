@foreach($rows as $row)
    <section>
        @if($rowIndex)
            <div>#{{ $loop->iteration }}</div>
        @endif
        @foreach($row as $value)
            @continue($value === '')
            <div>{{ filled($headers[$loop->index] ?? '') ? $headers[$loop->index].': ' : '' }}{{ $value }}</div>
        @endforeach
    </section>
@endforeach
