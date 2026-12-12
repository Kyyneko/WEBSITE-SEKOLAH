@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="auth-header">
        <h1>Masuk ke dashboard</h1>
        <p>Gunakan akun sekolah yang diberikan oleh admin.</p>
    </div>

    @if (session('status'))
        <p class="auth-feedback" role="status">{{ session('status') }}</p>
    @endif

    @if (session('error'))
        <p class="auth-feedback" role="alert">{{ session('error') }}</p>
    @endif

    <form class="auth-form" method="POST" action="{{ route('login') }}">
        @csrf

        <div class="auth-field">
            <label for="email">Email atau nama pengguna</label>
            <input class="auth-input" id="email" name="email" type="text" value="{{ old('email') }}"
                   autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="255" required
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p class="auth-error" id="email-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password">Kata sandi</label>
            <div class="auth-password">
                <input class="auth-input" id="password" name="password" type="password" autocomplete="current-password" required
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                <button class="auth-toggle" id="password-toggle" type="button" aria-controls="password"
                        aria-label="Tampilkan kata sandi" aria-pressed="false" hidden>Lihat</button>
            </div>
            @error('password')
                <p class="auth-error" id="password-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="auth-options">
            <label>
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Ingat saya
            </label>
            <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
        </div>

        <button class="auth-submit" type="submit">Masuk</button>
    </form>

    <a class="auth-back" href="{{ url('/') }}">Kembali ke beranda</a>
@endsection

@section('scripts')
    <script>
        const password = document.getElementById('password');
        const toggle = document.getElementById('password-toggle');

        toggle.hidden = false;
        toggle.addEventListener('click', () => {
            const visible = password.type === 'password';
            password.type = visible ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', String(visible));
            toggle.textContent = visible ? 'Sembunyi' : 'Lihat';
        });
    </script>
@endsection
