<x-admin.layout :title="__('admin.sign_in_title')">
    <x-admin.card :title="__('admin.sign_in_title')">
        <form method="POST" action="{{ route('admin.login.attempt') }}" autocomplete="off">
            @csrf

            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <label for="email">{{ __('admin.email') }}</label>
            <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}">

            <label for="password">{{ __('admin.password') }}</label>
            <input id="password" name="password" type="password" required>

            <button type="submit" class="primary">{{ __('admin.sign_in_button') }}</button>
        </form>
    </x-admin.card>

    <x-admin.language-picker fixed />
</x-admin.layout>
