<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'required' => 'Vui lòng nhập đầy đủ thông tin.',
            'email.email' => 'Vui lòng nhập đúng định dạng email.',
        ]);

        $user = DB::table('taikhoan')
        ->where('Email', $request->email)
        ->where('MatKhau', $request->password)
        ->first();

        if ($user) {

            session([
                'user_id' => $user->TaiKhoanID,
                'user_name' => $user->HoTen,
                'vaitro' => $user->VaiTroID
            ]);

            // ADMIN
            if($user->VaiTroID == 1)
            {
                return redirect()->route('admin.dashboard');
            }

            // KHÁCH HÀNG
            return redirect('/');
        }

        return back()->with(
            'error',
            'Vui lòng kiểm tra lại email hoặc mật khẩu.'
        );
    }

    public function register(Request $request)
    {
        $request->validate([
        'name' => ['required', 'regex:/^[\pL\s]+$/u'],
        'phone' => ['required', 'regex:/^[0-9]{10}$/'],
        'email' => ['required', 'email', 'unique:taikhoan,Email'],
        'password' => ['required', 'min:6'],
        'NgaySinh' => ['required'],
        'DiaChi' => ['required'],
        ], [
            'required' => 'Vui lòng nhập đầy đủ thông tin.',
            'name.regex' => 'Vui lòng nhập họ tên hợp lệ.',
            'phone.regex' => 'Vui lòng nhập số điện thoại hợp lệ.',
            'email.email' => 'Vui lòng nhập đúng định dạng email.',
            'email.unique' => 'Email đã được sử dụng. Vui lòng nhập email khác.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
        ]);

        // lưu tài khoản
        DB::table('taikhoan')->insert([

            'VaiTroID' => 2,
            'HoTen' => $request->name,
            'Email' => $request->email,
            'MatKhau' => $request->password,
            'NgayTao' => now()

        ]);

        $taikhoanID = DB::getPdo()->lastInsertId();

        // lưu khách hàng
        DB::table('khachhang')->insert([

            'TaiKhoanID' => $taikhoanID,
            'HoTen' => $request->name,
            'Email' => $request->email,
            'SoDienThoai' => $request->phone,
            'NgaySinh' => $request->NgaySinh,
            'DiaChi' => $request->DiaChi,
            'NgayTao' => now()

        ]);

        return redirect('/login')
            ->with('success', 'Đăng ký thành công!');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}








