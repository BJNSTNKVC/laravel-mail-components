@foreach($rows as $row)
    <section>
        @if($rowIndex)
            <div>#{{ $loop->iteration }}</div>
        @endif
        @foreach($headers as $header)
            <div>{{ $header }}: {{ $row[$loop->index] }}</div>
        @endforeach
    </section>
@endforeach
