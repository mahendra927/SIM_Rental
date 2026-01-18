<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Supir;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        return view('admin.peminjaman.index');
    }

    public function render()
    {
        $peminjaman = Peminjaman::with('user', 'transaksi', 'pengembalian')->get();
        $view = [
            'data' => view('admin.peminjaman.render', compact('peminjaman'))->render(),
        ];
        return response()->json($view);
    }

    public function detailPeminjaman($id)
    {
        $data = DetailPeminjaman::with('kendaraan', 'supir')->where('peminjaman_id', $id)->get();
        $result = [];
        foreach ($data as $key => $value) {
            $result += [
                $key => [
                    'no' => $key + 1,
                    'merek' => $value->kendaraan->merek,
                    'tgl_pinjam' => convertDate($value->tgl_pinjam),
                    'tgl_kembali' => convertDate($value->tgl_kembali),
                    'supir' => $value->supir_id != null ? $value->supir->nama : '-',
                ],
            ];
        }
        // dd($result);
        return response()->json($result);
    }

    public function updateStatusPembayaran(Request $request)
    {
        try{
            DB::transaction(function () use ($request) {
                $detail = DetailPeminjaman::where('peminjaman_id', $request->id)->get();
                $data = Transaksi::where('peminjaman_id', $request->id)->first();
                $data->update([
                    'status' => $request->status
                ]);
                
                if ($request->status == true) {
                    Pengembalian::create([
                        'peminjaman_id' => $request->id,
                        'status' => false,
                    ]);
                    Peminjaman::where('id', $request->id)->update([
                        'status' => 1,
                    ]);
                } else {
                    Pengembalian::where('peminjaman_id', $request->id)->delete();
                    Peminjaman::where('id', $request->id)->update([
                        'status' => 0,
                    ]);
                }
                foreach ($detail as $d) {
                    Supir::where('id', $d->supir_id)->update([
                        'status' => 0,
                    ]);
                }
            });
            return response()->json([
                'title' => 'Berhasil',
                'status' => 'success',
                'message' => 'Status pembayaran berhasil diubah'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'title' => 'Gagal',
                'status' => 'error',
                'message' => 'Status pembayaran gagal diubah'
            ]);
        }
    }
}
