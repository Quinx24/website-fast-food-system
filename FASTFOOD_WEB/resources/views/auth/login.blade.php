@extends('layouts.main')

@section('content')

<link rel="stylesheet" href="{{ asset('css/auth.css') }}">

<div class="register-wrapper">

    <div class="register-card">

        <h2>Đăng nhập</h2>

        <!-- THÔNG BÁO -->
        @if(session('success'))
            <p style="color: green; text-align:center;">
                {{ session('success') }}
            </p>
        @endif

        @if(session('error'))
            <p class="error" style="text-align:center;">
                {{ session('error') }}
            </p>
        @endif

        <!-- FORM -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- EMAIL -->
            <input 
                type="email" 
                name="email" 
                placeholder="Email" 
                value="{{ old('email') }}">

            @error('email')
            <p class="error">{{ $message }}</p>
            @enderror
            
            <!-- PASSWORD -->
            <div class="password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Mật khẩu">

                <button type="button" class="toggle-password" onclick="togglePassword()">
                    <i id="eyeIcon" class="fa-solid fa-eye"></i>
                </button>
            </div>
                            
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit" class="auth-button">
                Đăng nhập
            </button>

            <!-- LINK -->
            <p class="auth-links">
                Bạn chưa có tài khoản?
                <a href="{{ route('register') }}">Đăng ký ngay</a>
            </p>

        </form>
    </div>
</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            eyeIcon.className = 'fa-solid fa-eye-slash';
        } else {
            password.type = 'password';
            eyeIcon.className = 'fa-solid fa-eye';
        }
    }
</script>

@endsection