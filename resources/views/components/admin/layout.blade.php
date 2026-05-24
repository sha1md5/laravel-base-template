@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title . ' — ' . config('app.name') : config('app.name') }}</title>
    <style>
        :root { color-scheme: light dark; }
        * { box-sizing: border-box; }
        body {
            margin: 0; font: 15px system-ui, -apple-system, sans-serif;
            background: #0f172a; color: #e2e8f0;
            min-height: 100vh; display: grid; place-items: center;
        }

        .card {
            background: #1e293b; padding: 32px;
            border-radius: 12px; width: 100%; max-width: 420px;
            box-shadow: 0 10px 30px rgba(0,0,0,.3);
        }
        .card h1 { margin: 0 0 24px; font-size: 18px; font-weight: 600; }
        .card .subtitle { color: #94a3b8; font-size: 13px; margin-top: -16px; margin-bottom: 24px; }

        label { display: block; margin-bottom: 6px; font-size: 13px; color: #94a3b8; }
        input, select {
            width: 100%; padding: 10px 12px; margin-bottom: 16px;
            background: #0f172a; color: #e2e8f0;
            border: 1px solid #334155; border-radius: 6px;
            font: inherit;
        }
        input:focus, select:focus { outline: none; border-color: #6366f1; }

        button.primary {
            width: 100%; padding: 10px; background: #6366f1; color: white;
            border: none; border-radius: 6px; font: 600 14px inherit; cursor: pointer;
        }
        button.primary:hover { background: #4f46e5; }
        button.ghost {
            width: 100%; padding: 10px; background: transparent; color: #94a3b8;
            border: 1px solid #334155; border-radius: 6px; font: 500 13px inherit; cursor: pointer;
        }
        button.ghost:hover { color: #fecaca; border-color: #7f1d1d; }

        .error {
            background: #7f1d1d; color: #fecaca;
            padding: 10px 12px; border-radius: 6px; margin-bottom: 16px; font-size: 13px;
        }

        .tool {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 16px; background: #0f172a;
            border: 1px solid #334155; border-radius: 8px;
            color: #e2e8f0; text-decoration: none;
            transition: border-color .15s; margin-bottom: 12px;
        }
        .tool:last-child { margin-bottom: 0; }
        .tool:hover { border-color: #6366f1; }
        .tool small { color: #94a3b8; font-size: 12px; }

        .lang-picker { margin: 0; }
        .lang-picker--fixed {
            position: fixed; top: 12px; right: 12px; width: auto;
        }
        .lang-picker--fixed select {
            margin: 0; padding: 6px 10px; background: #1e293b;
            font-size: 13px; font-weight: 500;
        }
    </style>
</head>
<body>
    {{ $slot }}
</body>
</html>
