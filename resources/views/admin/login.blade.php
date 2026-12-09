@extends('layouts.admin-auth')

@section('title', 'Login Administrator')

@section('content')

<div class="admin-login-wrapper">
    <div class="admin-login-card">
        <div class="text-center">
            <img
                src="{{ asset('images/logomki.png') }}"
                alt="Logo Master Kuliner Indonesia"
                class="admin-login-logo"
            >

            <h4 class="admin-login-title">Administrator</h4>
            <p class="admin-login-subtitle">PT Master Kuliner Indonesia</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success admin-login-alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger admin-login-alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger admin-login-alert">
                {{ session('error') }}
            </div>
        @endif

        <form
            action="{{ route('admin.login.process') }}"
            method="POST"
            class="admin-login-form"
        >
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Administrator</label>
                <input
                    type="email"
                    name="email"
                    class="admin-login-input @error('email') is-invalid @enderror"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="admin-login-input"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <div class="mb-3" style="font-size: 11px; color: #999; text-align: center;">
                <small>
                    Demo Login<br>
                    Email : adminmki@gmail.com | Password : MKIadmin2026
                </small>
            </div>

            <button type="submit" class="admin-login-button">
                Login
            </button>
        </form>

        <div class="text-center">
            <a href="/" class="admin-login-back">
                &larr; Kembali ke Website
            </a>
        </div>
    </div>
</div>

@endsection