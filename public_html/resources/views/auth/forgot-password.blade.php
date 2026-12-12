@extends('layouts.auth')

@section('title', 'Lupa kata sandi')

@section('content')
    <div class="auth-header">
        <h1>Lupa kata sandi?</h1>
        <p>Masukkan email akun sekolah untuk meminta tautan reset kata sandi.</p>
    </div>

    @if (session('status'))
        <p class="auth-feedback" role="status">{{ session('status') }}</p>
    @endif

    <form class="auth-form" method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="auth-field">
            <label for="email">Email</label>
            <input class="auth-input" id="email" name="email" type="email" value="{{ old('email') }}"
                   autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="255" required
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p class="auth-error" id="email-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <button class="auth-submit" type="submit">Kirim tautan reset</button>
    </form>

    <a class="auth-back" href="{{ route('login') }}">Kembali ke halaman masuk</a>
@endsection
