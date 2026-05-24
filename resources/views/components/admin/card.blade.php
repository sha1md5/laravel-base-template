@props(['title' => null, 'subtitle' => null])

<div {{ $attributes->merge(['class' => 'card']) }}>
    @if ($title)
        <h1>{{ $title }}</h1>
    @endif

    @if ($subtitle)
        <div class="subtitle">{{ $subtitle }}</div>
    @endif

    {{ $slot }}
</div>
