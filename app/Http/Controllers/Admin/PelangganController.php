<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PelangganRequest;
use App\Models\User;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        return view('admin.pelanggan.index');
    }

    public function render()
    {
        $pelanggan = User::where('is_admin', 0)->get();
        $view = [
            'data' => view('admin.pelanggan.render', compact('pelanggan'))->render()
        ];

        return response()->json($view);
    }

    public function edit($id)
    {
        $pelanggan = User::find($id);
        $view = [
            'data' => view('admin.pelanggan.edit', compact('pelanggan'))->render()
        ];
        return response()->json($view);
    }

    public function update(PelangganRequest $request)
    {
        try {
            $pelanggan = User::find($request->pelanggan_id);
            $data = [
                'nama' => $request->nama,
                'tempat_lahir' => $request->tempat_lahir,
                'tgl_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'telp' => $request->telp,
                'alamat' => $request->alamat,
                'status' => $request->status,
            ];

            if($request->hasFile('foto')) {
                unlink($pelanggan->foto);
                //get filename with extension
                $filenamewithextension = $request->file('foto')->getClientOriginalName();

                //get file extension
                $extension = $request->file('foto')->getClientOriginalExtension();

                //filename to store
                $filenametostore = $request->nama . '-' . time() . '.' . $extension;
                $save_path = 'assets/uploads/users';
            
                $img = Image::make($request->file('foto')->getRealPath());
                $img->resize(512, 512);
                $img->save($save_path . '/' . $filenametostore);

                $data += [
                    'foto' => $save_path . '/' . $filenametostore,
                ];
            }
            $pelanggan->update($data);
            return response()->json([
                'title' => 'Berhasil',
                'status' => 'success',
                'message' => 'Berhasil menambahkan data'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'title' => 'Gagal',
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $pelanggan = User::find($request->id);
            $pelanggan->delete();
            return response()->json([
                'title' => 'Berhasil',
                'status' => 'success',
                'message' => 'Berhasil menghapus data'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'title' => 'Gagal',
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
}
