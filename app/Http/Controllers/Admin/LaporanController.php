<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $bulan = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];
        return view('admin.laporan.index', compact('bulan'));
    }

    // public function render($bulan, $tahun)
    // {
    //     if($bulan == null || $tahun == null) {
    //         $data = DetailPeminjaman::with('peminjaman', 'supir', 'kendaraan')->whereMonth('tgl_pinjam', date('m'))->whereYear('tgl_pinjam', date('Y'))->get();
    //     } else {
    //         $data = DetailPeminjaman::with('peminjaman', 'supir', 'kendaraan')->whereMonth('tgl_pinjam', $bulan)->whereYear('tgl_pinjam', $tahun)->get();
    //     }

    //     $view = [
    //         'data' =>  view('admin.laporan.render', compact('data'))->render()
    //     ];

    //     return response()->json($view);
    // }
    public function render($start, $end)
    {
        $data = DetailPeminjaman::with('peminjaman', 'supir', 'kendaraan')->whereBetween('tgl_pinjam', [$start, $end])->get();

        $view = [
            'data' =>  view('admin.laporan.render', compact('data'))->render()
        ];

        return response()->json($view);
    }

    public function cetak($start, $end)
    {
        $data = DetailPeminjaman::with('peminjaman', 'supir', 'kendaraan')->whereBetween('tgl_pinjam', [$start, $end])->get();
        $view = [
            'data' =>  view('admin.laporan.print')->with([
                'data' => $data,
                'start' => $start,
                'end' => $end,
                // 'tahun' => $tahun
            ])->render()
        ];

        return response()->json($view);
    }
}
