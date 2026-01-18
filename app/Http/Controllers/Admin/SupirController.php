<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SupirRequest;
use App\Models\Supir;
use Illuminate\Http\Request;
use Image;

class SupirController extends Controller
{
    public function index()
    {
        return view('admin.supir.index');
    }

    public function render()
    {
        $supir = Supir::all();
        $view = [
            'data' => view('admin.supir.render', compact('supir'))->render()
        ];

        return response()->json($view);
    }

    public function create()
    {
        $view = [
            'data' => view('admin.supir.create')->render()
        ];

        return response()->json($view);
    }

    public function store(SupirRequest $request)
    {
        try {
            $data = [
                'nama' => $request->nama,
                'no_ktp' => $request->no_ktp,
                'no_sim' => $request->no_sim,
                'tempat_lahir' => $request->tempat_lahir,
                'tgl_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'telp' => $request->telp,
                'alamat' => $request->alamat,
            ];

            if($request->hasFile('foto')) {
                //get filename with extension
                $filenamewithextension = $request->file('foto')->getClientOriginalName();

                //get file extension
                $extension = $request->file('foto')->getClientOriginalExtension();

                //filename to store
                $filenametostore = $request->nama . '-' . time() . '.' . $extension;
                $save_path = 'assets/uploads/media/supir';

                if (!file_exists($save_path)) {
                    mkdir($save_path, 666, true);
                }
            
                $img = Image::make($request->file('foto')->getRealPath());
                $img->resize(512, 512);
                $img->save($save_path . '/' . $filenametostore);

                $data += [
                    'foto' => $save_path . '/' . $filenametostore,
                ];
            }
            Supir::create($data);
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

    public function edit($id)
    {
        $supir = Supir::find($id);
        $view = [
            'data' => view('admin.supir.edit', compact('supir'))->render()
        ];
        return response()->json($view);
    }

    public function update(SupirRequest $request)
    {
        try {
            $supir = Supir::find($request->supir_id);
            $data = [
                'nama' => $request->nama,
                'no_ktp' => $request->no_ktp,
                'no_sim' => $request->no_sim,
                'tempat_lahir' => $request->tempat_lahir,
                'tgl_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'telp' => $request->telp,
                'alamat' => $request->alamat,
                'status' => $request->status,
            ];

            if($request->hasFile('foto')) {
                unlink($supir->foto);
                //get filename with extension
                $filenamewithextension = $request->file('foto')->getClientOriginalName();

                //get file extension
                $extension = $request->file('foto')->getClientOriginalExtension();

                //filename to store
                $filenametostore = $request->nama . '-' . time() . '.' . $extension;
                $save_path = 'assets/uploads/media/supir';
            
                $img = Image::make($request->file('foto')->getRealPath());
                $img->resize(512, 512);
                $img->save($save_path . '/' . $filenametostore);

                $data += [
                    'foto' => $save_path . '/' . $filenametostore,
                ];
            }
            $supir->update($data);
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
            Supir::where('id', $request->id)->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil dihapus',
                'title' => 'Berhasil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data gagal dihapus',
                'title' => 'Gagal'
            ]);
        }
    }
}
