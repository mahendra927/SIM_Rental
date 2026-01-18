<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KendaraanRequest;
use App\Http\Requests\UpdateFotoRequest;
use App\Models\Kategori;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Image;
use Path\To\DOMDocument;

class KendaraanController extends Controller
{
    public function index()
    {
        return view('admin.kendaraan.index');
    }

    public function render()
    {
        $kendaraan = Kendaraan::with('kategori')->get();

        $view = [
            'data' => view('admin.kendaraan.render', compact('kendaraan'))->render()
        ];

        return response()->json($view);
    }

    public function create()
    {
        $kategori = Kategori::pluck('nama', 'id')->prepend('Pilih Kategori', '');

        $view = [
            'data' => view('admin.kendaraan.create', compact('kategori'))->render()
        ];

        return response()->json($view);
    }

    public function store(KendaraanRequest $request)
    {
        try {
            $data = [
                'kategori_id' => $request->kategori,
                'nama' => $request->nama,
                'no_polisi' => $request->nopol,
                'jenis' => $request->jenis,
                'merek' => $request->merek,
                'bahan_bakar' => $request->bahan_bakar,
                'kapasitas' => $request->kapasitas,
                'harga_sewa' => preg_replace('/[^0-9]/', '', $request->harga_sewa),
                // 'deskripsi' => $request->deskripsi,
            ];
            $foto = array();
            if($request->hasFile('foto')) {
                for($i = 0; $i < count($request->file('foto')); $i++) {
                    //get filename with extension
                    $filenamewithextension = $request->file('foto')[$i]->getClientOriginalName();

                    //get file extension
                    $extension = $request->file('foto')[$i]->getClientOriginalExtension();

                    //filename to store
                    $filenametostore = $request->merek . '-' . ($i + 1) . '-' . time() . '.' . $extension;
                    $save_path = 'assets/uploads/media/kendaraan';

                    if (!file_exists($save_path)) {
                        mkdir($save_path, 666, true);
                    }
                    $foto[] = [
                        // [
                            'id' => ($i + 1),
                            'foto' => $save_path . '/' . $filenametostore,
                        // ]
                    ];

                    $img = Image::make($request->file('foto')[$i]->getRealPath());
                    $img->resize(512, 512);
                    $img->save($save_path . '/' . $filenametostore);
                }
                $newData = json_encode($foto);
                $data['foto'] = $newData;

                $contentPath = public_path('assets/uploads/media/content');
                $dom = new \DOMDocument();
                libxml_use_internal_errors(true);
                $dom->loadHTML($request->deskripsi, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NOIMPLIED);
                libxml_clear_errors();
                $images = $dom->getElementsByTagName('img');
                foreach($images as $img) {
                    $src = $img->getAttribute('src');
                    if(preg_match('/data:image/', $src)) {
                        //get the mimetype
                        preg_match('/data:image\/(?<mime>.*?)\;/', $src, $groups);
                        $mimetype = $groups['mime'];

                        //Generating a random filename
                        $filename = uniqid();
                        $filepath = "/assets/uploads/media/content/$filename.$mimetype";

                        // @see http://image.intervention.io/api/
                        $image = Image::make($src)
                            // resize if required
                            ->resize(600, 600)
                            ->encode($mimetype, 100)  // encode file to the specified mimetype
                            ->save(public_path($filepath));
                        $new_src = asset($filepath);
                        $img->removeAttribute('src');
                        $img->setAttribute('src', $new_src);
                        $img->setAttribute('class', 'img-responsive');
                    }
                }
                $data['deskripsi'] = $dom->saveHTML();
                Kendaraan::create($data);
            }

            // Kendaraan::create([
            //     'nama' => $request->nama,
            //     'kategori_id' => $request->kategori_id,
            // ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil tersimpan',
                'title' => 'Berhasil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'title' => 'Gagal'
            ]);
        }
    }

    public function updateImage(UpdateFotoRequest $request)
    {
        try {
            $kendaraan = Kendaraan::find($request->kendaraan_id);
            
            if($request->hasFile('foto')){
                $foto = json_decode($kendaraan->foto);
                foreach($foto as $key => $value){
                    if($value->id == $request->foto_id){
                        unlink($value->foto);
                        //get filename with extension
                        $filenamewithextension = $request->file('foto')->getClientOriginalName();

                        //get file extension
                        $extension = $request->file('foto')->getClientOriginalExtension();

                        //filename to store
                        $filenametostore = $kendaraan->merek . '-' . $request->foto_id . '-' . time() . '.' . $extension;
                        $save_path = 'assets/uploads/media/kendaraan';
                        $value->foto = $save_path . '/' . $filenametostore;
                        
                        $img = Image::make($request->file('foto')->getRealPath());
                        $img->resize(300, 300);
                        $img->save($save_path . '/' . $filenametostore);
                    }
                }
                $newData = json_encode($foto);
                $kendaraan->update([
                    'foto' => $newData
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil tersimpan',
                'title' => 'Berhasil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'title' => 'Gagal'
            ]);
        }
    }

    public function edit($id)
    {
        $kendaraan = Kendaraan::find($id);
        $kategori = Kategori::pluck('nama', 'id')->prepend('Pilih Kategori', '');

        $view = [
            'data' => view('admin.kendaraan.edit', compact('kendaraan', 'kategori'))->render()
        ];

        return response()->json($view);
    }

    public function update(KendaraanRequest $request)
    {
        try {
            $kendaraan = Kendaraan::find($request->kendaraan_id);
            $data = [
                'kategori_id' => $request->kategori,
                'nama' => $request->nama,
                'no_polisi' => $request->nopol,
                'jenis' => $request->jenis,
                'merek' => $request->merek,
                'bahan_bakar' => $request->bahan_bakar,
                'kapasitas' => $request->kapasitas,
                'harga_sewa' => preg_replace('/[^0-9]/', '', $request->harga_sewa),
                // 'deskripsi' => $request->deskripsi,
            ];
            $contentPath = public_path('assets/uploads/media/content');
            $dom = new \DOMDocument();
            libxml_use_internal_errors(true);
            $dom->loadHTML($request->deskripsi, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NOIMPLIED);
            libxml_clear_errors();
            $images = $dom->getElementsByTagName('img');
            foreach($images as $img) {
                $src = $img->getAttribute('src');
                if(preg_match('/data:image/', $src)) {
                    //get the mimetype
                    preg_match('/data:image\/(?<mime>.*?)\;/', $src, $groups);
                    $mimetype = $groups['mime'];

                    //Generating a random filename
                    $filename = uniqid();
                    $filepath = "/assets/uploads/media/content/$filename.$mimetype";

                    // @see http://image.intervention.io/api/
                    $image = Image::make($src)
                        // resize if required
                        ->resize(600, 600)
                        ->encode($mimetype, 100)  // encode file to the specified mimetype
                        ->save(public_path($filepath));
                    $new_src = asset($filepath);
                    $img->removeAttribute('src');
                    $img->setAttribute('src', $new_src);
                    $img->setAttribute('class', 'img-responsive');
                }
            }
            $data['deskripsi'] = $dom->saveHTML();
            $kendaraan->update($data);

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil tersimpan',
                'title' => 'Berhasil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'title' => 'Gagal'
            ]);
        }
    }

    public function delete(Request $request)
    {
        try {
            $kendaraan = Kendaraan::find($request->id);
            $foto = json_decode($kendaraan->foto);
            foreach($foto as $key => $value){
                unlink($value->foto);
            }
            $kendaraan->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil dihapus',
                'title' => 'Berhasil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'title' => 'Gagal'
            ]);
        }
    }
}
