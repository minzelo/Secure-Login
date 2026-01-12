@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <h1>Create account</h1>
    <p class="subtitle">Daftar untuk mulai menggunakan aplikasi.</p>

    @if ($errors->any())
        <div class="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register.perform') }}">
        @csrf

        <label for="name">Nama</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <label for="password_confirmation">Konfirmasi password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required>

        <div class="row">
            <span class="checkbox">Sudah punya akun?</span>
            <a class="link" href="{{ route('login') }}">Login</a>
        </div>

        <button class="btn" type="submit">Register</button>
    </form>
@endsection
