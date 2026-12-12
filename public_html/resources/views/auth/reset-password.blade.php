@extends('layouts.auth')

@section('title', 'Atur ulang kata sandi')

@section('content')
    <div class="auth-header">
        <h1>Atur ulang kata sandi</h1>
        <p>Buat kata sandi baru untuk akun sekolah Anda.</p>
    </div>

    <form class="auth-form" method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="auth-field">
            <label for="email">Email</label>
            <input class="auth-input" id="email" name="email" type="email" value="{{ old('email', $request->email) }}"
                   autocomplete="username" autocapitalize="none" spellcheck="false" required
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p class="auth-error" id="email-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password">Kata sandi baru</label>
            <input class="auth-input" id="password" name="password" type="password" autocomplete="new-password" required
                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            @error('password')
                <p class="auth-error" id="password-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password_confirmation">Konfirmasi kata sandi baru</label>
            <input class="auth-input" id="password_confirmation" name="password_confirmation" type="password"
                   autocomplete="new-password" required>
        </div>

        <button class="auth-submit" type="submit">Simpan kata sandi baru</button>
    </form>

    <a class="auth-back" href="{{ route('login') }}">Kembali ke halaman masuk</a>
@endsection
