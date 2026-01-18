<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Http\Requests\BuktiRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Image;

class MainController extends Controller
{
    public function register()
    {
        return view('auth.register');
    }

    public function registerProses(RegisterRequest $request)
    {
        try {
            $data = [
                'nama' => $request->nama,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat,
                'telp' => $request->telp,
                'username' => $request->username,
                'password' => bcrypt($request->password),
                'is_admin' => 0,
            ];

            if ($request->hasFile('foto')) {
                //get filename with extension
                $filenamewithextension = $request->file('foto')->getClientOriginalName();

                //get file extension
                $extension = $request->file('foto')->getClientOriginalExtension();

                //filename to store
                $filenametostore = time() . '.' . $extension;
                $save_path = 'assets/uploads/users/';

                if (!file_exists($save_path)) {
                    mkdir($save_path, 666, true);
                }
                $img = Image::make($request->file('foto')->getRealPath());
                $img->resize(512, 512);
                $img->save($save_path . '/' . $filenametostore);
                $data['foto'] = $save_path . '/' . $filenametostore;
            }

            User::create($data);
            return response()->json([
                'status' => 'success',
                'message' => 'Berhasil mendaftar',
                'title' => 'Pendaftaran Berhasil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'title' => 'Pendaftaran Gagal'
            ]);
        }
    }

    public function histori()
    {
        $peminjaman = Peminjaman::with('detail')->where('user_id', auth()->user()->id)->get();
        return view('main.pelanggan.peminjaman.index', compact('peminjaman'));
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
                    'supir' => $value->id_supir != null ? $value->supir->nama : '-',
                ],
            ];
        }
        // dd($result);
        return response()->json($result);
    }

    public function unggahBukti(BuktiRequest $request)
    {
        try {
            //get filename with extension
            $filenamewithextension = $request->file('bukti_pembayaran')->getClientOriginalName();

            //get file extension
            $extension = $request->file('bukti_pembayaran')->getClientOriginalExtension();

            //filename to store
            $filenametostore = time() . '.' . $extension;
            $save_path = 'assets/uploads/media/bukti_pembayaran/';

            if (!file_exists($save_path)) {
                mkdir($save_path, 666, true);
            }
            $data = [
                'bukti_pembayaran' => $save_path . '/' . $filenametostore,
                'status' => 0,
            ];
            $img = Image::make($request->file('bukti_pembayaran')->getRealPath());
            $img->resize(512, 512);
            $img->save($save_path . '/' . $filenametostore);
            $transaksi = Transaksi::find($request->id);
            $transaksi->update($data);
            return response()->json([
                'status' => 'success',
                'message' => 'Berhasil mengunggah bukti pembayaran',
                'title' => 'Berhasil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'title' => 'Bukti Gagal'
            ]);
        }
    }
}
