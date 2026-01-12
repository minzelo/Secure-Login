@extends('layouts.auth')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>
    <p class="subtitle">Selamat datang, {{ auth()->user()->name }}.</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn" type="submit">Logout</button>
    </form>
@endsection
