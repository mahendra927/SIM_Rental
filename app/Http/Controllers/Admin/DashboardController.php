<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPeminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [];
        for($i = 1; $i <= 12; $i++) {
            $data[$i] = DetailPeminjaman::whereMonth('tgl_pinjam', $i)->whereYear('tgl_pinjam', 2022)->count();
        }
        // dd($data);
        return view('admin.dashboard.index');
    }

    public function chart($tahun)
    {
        $data = [];
        for($i = 1; $i <= 12; $i++) {
            $data[$i] = DetailPeminjaman::whereMonth('tgl_pinjam', $i)->whereYear('tgl_pinjam', $tahun)->count();
        }
        return response()->json($data);
    }
}
