@foreach(array_slice([$one ?: $slot, $two, $three, $four], 0, max(1, (int) $columns)) as $column)
    <section>{{ $column }}</section>
@endforeach
