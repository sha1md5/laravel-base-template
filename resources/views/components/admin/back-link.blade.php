@props(['variant' => 'pill'])

@php
    $href = route('admin.dashboard');
    $label = __('admin.back_to_dashboard');
@endphp

@if ($variant === 'sidebar')
    <div style="padding:10px 15px;">
        <a href="{{ $href }}"
           style="display:inline-flex;align-items:center;gap:6px;opacity:.7;font-size:13px;color:#fff;text-decoration:none;">
            &larr; {{ $label }}
        </a>
    </div>
@else
    <a href="{{ $href }}"
       style="position:fixed;top:12px;left:12px;z-index:99999;background:#1e293b;color:#e2e8f0;padding:8px 14px;border-radius:6px;font:600 13px system-ui,-apple-system,sans-serif;text-decoration:none;border:1px solid #334155;box-shadow:0 2px 8px rgba(0,0,0,.2);">
        &larr; {{ $label }}
    </a>
@endif
