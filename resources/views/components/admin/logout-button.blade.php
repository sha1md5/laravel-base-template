<form method="POST" action="{{ route('admin.logout') }}">
    @csrf
    <button type="submit" class="ghost">{{ $slot->isEmpty() ? __('admin.sign_out') : $slot }}</button>
</form>
