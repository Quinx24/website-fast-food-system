<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function __construct()
    {
        if (!session()->has('user_id')) {
            redirect('/login')->send();
        }
    }
    public function index()
    {
        $khachHang = DB::table('khachhang')
            ->where('TaiKhoanID', session('user_id'))
            ->first();

        $khachHangID = $khachHang->KhachHangID;

        $gioHang = DB::table('giohang')
            ->where('KhachHangID', $khachHangID)
            ->first();

        if (!$gioHang) {
            return view('cart', ['items' => []]);
        }

        $items = DB::table('giohangchitiet')
            ->join('chitietsanpham', 'giohangchitiet.ChiTietSanPhamID', '=', 'chitietsanpham.ChiTietSanPhamID')
            ->join('sanpham', 'chitietsanpham.SanPhamID', '=', 'sanpham.SanPhamID')
            ->where('giohangchitiet.GioHangID', $gioHang->GioHangID)
            ->select(
                'giohangchitiet.*',
                'sanpham.GiaSanPham',
                'sanpham.TenSanPham',
                'sanpham.DuongDanAnh'
            )
            ->get();

        return view('cart', compact('items'));
    }

    public function delete(Request $request)
    {
        DB::table('giohangchitiet')
            ->where('GioHangChiTietID', $request->id)
            ->delete();

        return redirect('/cart');
    }

    public function addToCart(Request $request)
    {
        $khachHang = DB::table('khachhang')
            ->where('TaiKhoanID', session('user_id'))
            ->first();

        $khachHangID = $khachHang->KhachHangID;

        $gioHang = DB::table('giohang')
            ->where('KhachHangID', $khachHangID)
            ->first();

        if (!$gioHang) {
            DB::table('giohang')->insert([
                'KhachHangID' => $khachHangID,
                'NgayTao' => now()
            ]);

            $gioHangID = DB::getPdo()->lastInsertId();
        } else {
            $gioHangID = $gioHang->GioHangID;
        }

        $chiTietSanPham = DB::table('chitietsanpham')
            ->where('SanPhamID', $request->SanPhamID)
            ->first();

        if (!$chiTietSanPham) {
            return redirect()->back()->with('error', 'Không tìm thấy chi tiết sản phẩm');
        }

        $exist = DB::table('giohangchitiet')
            ->where('GioHangID', $gioHangID)
            ->where('ChiTietSanPhamID', $chiTietSanPham->ChiTietSanPhamID)
            ->first();

        if ($exist) {
            DB::table('giohangchitiet')
                ->where('GioHangChiTietID', $exist->GioHangChiTietID)
                ->update([
                    'SoLuong' => $exist->SoLuong + $request->SoLuong
                ]);
        } else {
            DB::table('giohangchitiet')->insert([
                'GioHangID' => $gioHangID,
                'ChiTietSanPhamID' => $chiTietSanPham->ChiTietSanPhamID,
                'SoLuong' => $request->SoLuong,
                'ThanhTien' => $request->SoLuong * $chiTietSanPham->Gia
            ]);
        }

        return redirect('/cart');
    }

    public function update(Request $request)
    {
        $soLuong = max(1, min(10, $request->SoLuong));

        DB::table('giohangchitiet')
            ->where('GioHangChiTietID', $request->id)
            ->update([
                'SoLuong' => $soLuong
            ]);

        return redirect('/cart');
    }
}
