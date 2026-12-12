<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') | SMPN 14 Bulukumba</title>
    <link rel="icon" type="image/png" href="{{ asset('image/Logo.png') }}">

    <style>
        :root {
            color-scheme: light;
            font-family: system-ui, -apple-system, sans-serif;
            color: #14243a;
            background: #f3f6fa;
        }

        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; }

        .auth-page {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            min-height: 100vh;
            min-height: 100dvh;
        }

        .auth-brand {
            display: flex;
            align-items: flex-end;
            padding: clamp(2rem, 5vw, 5rem);
            background: linear-gradient(180deg, rgba(18, 39, 66, .18), rgba(12, 28, 48, .92)),
                #183657 url("{{ asset('image/homePic/3.jpg') }}") center / cover no-repeat;
            color: #fff;
        }

        .auth-school {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: clamp(1rem, 2vw, 1.5rem);
            font-weight: 750;
            line-height: 1.2;
        }

        .auth-school img { flex-shrink: 0; object-fit: contain; }

        .auth-main {
            display: grid;
            align-items: center;
            padding: clamp(1.5rem, 5vw, 4rem);
        }

        .auth-card {
            width: 100%;
            max-width: 28rem;
            min-width: 0;
            margin-inline: auto;
            padding: clamp(1.25rem, 4vw, 2.5rem);
            border: 1px solid #dde5ed;
            border-radius: 1.125rem;
            background: #fff;
            box-shadow: 0 12px 32px rgba(23, 52, 78, .08);
        }

        .auth-header { margin-bottom: 1.5rem; }
        .auth-header h1 {
            margin: 0 0 .45rem;
            font-size: clamp(1.65rem, 3vw, 2.25rem);
            line-height: 1.15;
            letter-spacing: -.03em;
        }

        .auth-header p { margin: 0; color: #4b5c70; line-height: 1.5; }
        .auth-form { display: grid; gap: 1rem; }

        .auth-field label {
            display: block;
            margin-bottom: .375rem;
            font-size: .9rem;
            font-weight: 650;
        }

        .auth-input {
            width: 100%;
            min-height: 3rem;
            padding: .625rem .75rem;
            border: 1px solid #8798ab;
            border-radius: .5rem;
            background: #fff;
            color: inherit;
            font: inherit;
        }

        .auth-input[aria-invalid="true"] { border-color: #a12424; }

        :where(a, button, input):focus-visible {
            outline: 3px solid #2262c3;
            outline-offset: 2px;
        }

        .auth-password { position: relative; }
        .auth-password .auth-input { padding-inline-end: 6.25rem; }

        .auth-toggle {
            position: absolute;
            inset-block-start: 50%;
            inset-inline-end: .25rem;
            transform: translateY(-50%);
            min-height: 2.75rem;
            padding: .375rem .5rem;
            border: 0;
            border-radius: .35rem;
            background: #fff;
            color: #1d5298;
            cursor: pointer;
            font: 650 .875rem system-ui, sans-serif;
        }

        .auth-error {
            margin: .375rem 0 0;
            color: #9a2424;
            font-size: .875rem;
            overflow-wrap: anywhere;
        }

        .auth-feedback { margin: 0 0 1.25rem; padding: .75rem; border-radius: .5rem; }
        .auth-feedback[role="status"] { color: #155a42; background: #ecf8f1; }
        .auth-feedback[role="alert"] { color: #9a2424; background: #fff0f0; }

        .auth-options {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: .125rem .75rem;
            font-size: .875rem;
        }

        .auth-options label, .auth-options a, .auth-back {
            display: inline-flex;
            align-items: center;
            min-height: 2.75rem;
        }

        .auth-options label { gap: .45rem; cursor: pointer; }
        .auth-options input { width: 1rem; height: 1rem; margin: 0; accent-color: #1c5297; }

        .auth-submit {
            min-height: 3rem;
            padding: .625rem .875rem;
            border: 0;
            border-radius: .5rem;
            background: #1c5297;
            color: #fff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .auth-submit:hover { background: #173f76; }

        .auth-options a, .auth-back {
            color: #1d5298;
            font-weight: 650;
            text-underline-offset: .18em;
        }

        .auth-back { margin-top: .75rem; font-size: .875rem; }

        @media (max-width: 48rem) {
            .auth-page { grid-template-columns: minmax(0, 1fr); grid-template-rows: auto 1fr; }
            .auth-brand { padding: .875rem 1.25rem; background: #183657; }
            .auth-school img { width: 38px; height: 38px; }
            .auth-main { align-items: start; padding: 1.25rem 1rem; }
        }
    </style>
</head>
<body>
    <div class="auth-page">
        <header class="auth-brand">
            <div class="auth-school">
                <img src="{{ asset('image/Logo.png') }}" width="56" height="56" alt="">
                <span>UPT SPF SMPN 14 Bulukumba</span>
            </div>
        </header>

        <main class="auth-main">
            <div class="auth-card">
                @yield('content')
            </div>
        </main>
    </div>

    @yield('scripts')
</body>
</html>
