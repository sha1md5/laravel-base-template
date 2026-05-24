@props(['fixed' => false, 'label' => null])

@inject('locales', 'App\Services\Locale\Registry')

<form method="POST" action="{{ route('admin.preferences.locale') }}"
      class="lang-picker {{ $fixed ? 'lang-picker--fixed' : '' }}">
    @csrf

    @if ($label && ! $fixed)
        <label for="locale-select">{{ $label }}</label>
    @endif

    <select id="locale-select" name="locale" onchange="this.form.submit()">
        @foreach ($locales->available() as $code => $meta)
            <option value="{{ $code }}" @selected(app()->getLocale() === $code)>
                {{ $meta['flag'] }} {{ $meta['name'] }}
            </option>
        @endforeach
    </select>
</form>
