<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPeminjaman;
use App\Models\Pengembalian;
use App\Models\Supir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    public function updateStatusPengembalian(Request $request)
    {
        try{
            $detail = DetailPeminjaman::where('peminjaman_id', $request->id)->get();
            Pengembalian::where('peminjaman_id', $request->id)->update([
                'status' => $request->status,
            ]);
            if($request->status == 1) {
                foreach ($detail as $d) {
                    Supir::where('id', $d->supir_id)->update([
                        'status' => 1,
                    ]);
                }
            } else {
                foreach ($detail as $d) {
                    Supir::where('id', $d->supir_id)->update([
                        'status' => 0,
                    ]);
                }
            }
            return response()->json([
                'title' => 'Berhasil',
                'status' => 'success',
                'message' => 'Status pengembalian berhasil diubah'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'title' => 'Gagal',
                'status' => 'error',
                'message' => 'Status pengembalian gagal diubah'
            ]);
        }
    }
}
