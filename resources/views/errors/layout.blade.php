<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') — Track My Phone</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            color: #51647e;
            background:
                radial-gradient(900px 500px at 85% -10%, rgba(8, 123, 255, 0.35), transparent 60%),
                radial-gradient(700px 420px at 0% 110%, rgba(8, 123, 255, 0.22), transparent 55%),
                linear-gradient(160deg, #071b33 0%, #0a2647 55%, #03101f 100%);
        }
        .wrap { width: 100%; max-width: 560px; text-align: center; }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 26px;
            color: #ffffff;
            font-weight: 800;
            letter-spacing: 0.04em;
            font-size: 15px;
            text-decoration: none;
        }
        .brand-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #4ca0ff, #087bff);
            box-shadow: 0 12px 30px -8px rgba(8, 123, 255, 0.6);
        }
        .card {
            background: #ffffff;
            border-radius: 26px;
            padding: 40px 28px 34px;
            box-shadow: 0 30px 80px -30px rgba(0, 0, 0, 0.55);
        }
        .code {
            margin: 0;
            font-size: 84px;
            line-height: 1;
            font-weight: 800;
            letter-spacing: -0.05em;
            background: linear-gradient(135deg, #071b33 10%, #087bff 90%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        h1 {
            margin: 14px 0 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #071b33;
        }
        .msg {
            margin: 12px auto 0;
            max-width: 420px;
            font-size: 15px;
            line-height: 1.65;
            color: #51647e;
        }
        .actions {
            margin-top: 28px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.15s ease, background 0.15s ease;
        }
        .btn:hover { transform: translateY(-1px); }
        .btn-primary {
            background: #087bff;
            color: #ffffff;
            box-shadow: 0 16px 34px -14px rgba(8, 123, 255, 0.75);
        }
        .btn-primary:hover { background: #0066db; }
        .btn-ghost {
            background: #ffffff;
            color: #071b33;
            border: 1px solid #d9e3ef;
        }
        .btn-ghost:hover { background: #f4f7fb; }
        .foot {
            margin: 22px 0 0;
            font-size: 12px;
            line-height: 1.6;
            color: rgba(226, 232, 240, 0.65);
        }
        @media (max-width: 480px) {
            .card { padding: 32px 20px 28px; border-radius: 22px; }
            .code { font-size: 64px; }
            h1 { font-size: 21px; }
        }
    </style>
</head>
<body>
    <main class="wrap">
        <a href="{{ url('/') }}" class="brand">
            <span class="brand-mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="2" width="12" height="20" rx="2.5"/><path d="M11 18h2"/></svg>
            </span>
            TRACK MY PHONE
        </a>

        <div class="card">
            <p class="code">@yield('code')</p>
            <h1>@yield('heading')</h1>
            <p class="msg">@yield('message')</p>
            <div class="actions">
                <a href="{{ url('/') }}" class="btn btn-primary">Back to homepage</a>
                <a href="javascript:history.back()" class="btn btn-ghost">Go back</a>
            </div>
        </div>

        <p class="foot">Track My Phone is an instant phone-tracking demo platform. It does not track real phones or real people.</p>
    </main>
</body>
</html>
