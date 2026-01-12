@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <h1>Welcome back</h1>
    <p class="subtitle">Masuk untuk melanjutkan ke dashboard.</p>

    @if ($errors->any())
        <div class="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <div class="row">
            <label class="checkbox">
                <input type="checkbox" name="remember">
                Remember me
            </label>
            <a class="link" href="{{ route('register') }}">Daftar akun</a>
        </div>

        <button class="btn" type="submit">Login</button>
    </form>
@endsection
