@props(['href', 'name', 'description' => null])

<a class="tool" href="{{ $href }}">
    <span>
        <strong>{{ $name }}</strong>
        @if ($description)
            <br><small>{{ $description }}</small>
        @endif
    </span>
    <span>→</span>
</a>
