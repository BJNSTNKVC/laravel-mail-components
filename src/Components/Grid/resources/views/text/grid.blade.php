@foreach(array_slice([$one->hasActualContent() ? $one : $slot, $two, $three, $four], 0, $columns) as $column)
    <section>{{ $column }}</section>
@endforeach
