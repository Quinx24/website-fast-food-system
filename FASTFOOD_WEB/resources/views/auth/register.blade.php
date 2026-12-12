@extends('layouts.main')

@section('content')

<link rel="stylesheet" href="{{ asset('css/auth.css') }}">

<div class="register-wrapper">

    <div class="register-card">

        <h2>Đăng ký</h2>

        <form method="POST" action="/register">
            @csrf

            <!-- HỌ TÊN -->
            <input
                type="text"
                name="name"
                placeholder="Họ tên"
                value="{{ old('name') }}">

            @error('name')
            <p class="error">{{ $message }}</p>
            @enderror

            <!-- SỐ ĐIỆN THOẠI -->
            <input
                type="text"
                name="phone"
                placeholder="Số điện thoại"
                value="{{ old('phone') }}">

            @error('phone')
            <p class="error">{{ $message }}</p>
            @enderror

            <!-- NGÀY SINH -->
            <input
                type="date"
                name="NgaySinh"
                value="{{ old('NgaySinh') }}">

            @error('NgaySinh')
            <p class="error">{{ $message }}</p>
            @enderror

            <!-- ĐỊA CHỈ -->
            <input
                type="text"
                name="DiaChi"
                placeholder="Địa chỉ"
                value="{{ old('DiaChi') }}">

            @error('DiaChi')
            <p class="error">{{ $message }}</p>
            @enderror

            <!-- EMAIL -->
            <input
                type="email"
                name="email"
                placeholder="Email"
                value="{{ old('email') }}">

            @error('email')
            <p class="error">{{ $message }}</p>
            @enderror

            <!-- MẬT KHẨU -->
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

            <!-- NÚT ĐĂNG KÝ -->
            <button type="submit" class="auth-button">
                Đăng ký
            </button>

            <p class="auth-links">
                Đã có tài khoản?
                <a href="{{ route('login') }}">Đăng nhập ngay</a>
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