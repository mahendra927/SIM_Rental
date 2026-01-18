<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Models\DetailPeminjaman;
use App\Models\Kendaraan;
use App\Models\Peminjaman;
use App\Models\Supir;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Image;

class MainController extends Controller
{
    public function index()
    {
        $kendaraan = Kendaraan::all();
        // $kendaraan = DB::table('kendaraan')->paginate(6);
        $data = [];
        foreach ($kendaraan as $k) {
            $data[] = [
                'id' => $k->id,
                'merek' => $k->merek,
                'bahan_bakar' => $k->bahan_bakar,
                'kapasitas' => $k->kapasitas,
                'harga_sewa' => $k->harga_sewa,
                'jenis' => $k->jenis,
                'foto' => json_decode($k->foto)[0]->foto,
            ];
        }
        // dd($data);
        return view('main.index')->with([
            'data' => $this->paginate($data)
        ]);
    }

    public function paginate($items, $perPage = 6, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }

    public function detail($id)
    {
        $kendaraanById = Kendaraan::find($id);
        $data = [
            'id' => $kendaraanById->id,
            'merek' => $kendaraanById->merek,
            'bahan_bakar' => $kendaraanById->bahan_bakar,
            'kapasitas' => $kendaraanById->kapasitas,
            'deskripsi' => $kendaraanById->deskripsi,
            'harga_sewa' => $kendaraanById->harga_sewa,
            'jenis' => $kendaraanById->jenis,
            'foto' => json_decode($kendaraanById->foto)[0]->foto,
            'kategori_id' => $kendaraanById->kategori_id,
            'kategori' => $kendaraanById->kategori->nama,
        ];
        $kendaraan = Kendaraan::with('kategori')->where('kategori_id', $data['kategori_id'])->take(3)->get();
        $arrKendaraan = [];
        foreach ($kendaraan as $k) {
            if($data['id'] != $k->id) {
                $arrKendaraan[] = [
                    'id' => $k->id,
                    'merek' => $k->merek,
                    'bahan_bakar' => $k->bahan_bakar,
                    'kapasitas' => $k->kapasitas,
                    'harga_sewa' => $k->harga_sewa,
                    'jenis' => $k->jenis,
                    'foto' => json_decode($k->foto)[0]->foto,
                ];
            }
            
        }
        return view('main.detail')->with([
            'data' => $data,
            'kendaraan' => $arrKendaraan,
        ]);
    }

    public function ketersediaan($start, $end, $id_kendaraan){
        // $stok = Peminjaman::with('detail')->where('tgl_pinjam', '>=', $start)->where('tgl_kembali', '<=', $end)->get();
        $stok = DetailPeminjaman::where('tgl_pinjam', '>=', $start)->whereOr('tgl_kembali', '<=', $end)->get();
        $data = [];
        foreach ($stok as $s) {
            // foreach ($s->detail as $d) {
                $data[] = [
                    'id_kendaraan' => $s->kendaraan_id,
                ];
            // }
        }
        // dd($stok);
        $cek = searchAvaibility($data, 'id_kendaraan',$id_kendaraan);
        if($start == $end){
            $tanggal = convertDate($start);
        } else {
            $tanggal = convertDate($start) . ' sampai ' . convertDate($end);
        }
        if($cek == true){
            return response()->json([
                'status' => 'error',
                'message' => 'Mobil tidak tersedia pada tanggal '. $tanggal,
                'title' => 'Info'
            ]);
        }else{
            return response()->json([
                'status' => 'success',
                'message' => 'Mobil tersedia pada tanggal '. $tanggal,
                'title' => 'Berhasil'
            ]);
        }
        // dd(searchAvaibility($data, 'id_kendaraan',$id_kendaraan));
    }

    public function addCart(Request $request)
    {
        $kendaraan = Kendaraan::find($request->id_kendaraan);
        $id_kendaraan = $request->id_kendaraan;
        $tgl_pinjam = $request->start;
        $tgl_kembali = $request->end;
        $harga = $kendaraan->harga_sewa;
        $user = auth()->user()->id;
        $supir = Supir::where('status', true)->get();

        if(\Cart::session($user)->get($id_kendaraan)){
            return response()->json([
                'status' => 'error',
                'message' => 'Mobil sudah ada di dalam keranjang',
                'title' => 'Info'
            ]);
        } else {
            // if($supir->count() > 0){
                // if(cartTotalQuantity() > 0) {
                //     foreach ($supir as $s) {
                //         $cek = searchSupir('id_supir', $s->id);
                //         if($cek == true){
                //             $id_supir = 0;
                //         } else {
                //             $id_supir = $s->id;
                //             break;
                //         }
                //     }
                // } else {
                //     $id_supir = $supir[0]->id;
                // }
                \Cart::session($user)->add([
                    'id' => $id_kendaraan,
                    'name' => $kendaraan->merek,
                    'price' => $harga,
                    'quantity' => 1,
                    'attributes' => [
                        'tgl_pinjam' => $tgl_pinjam,
                        'tgl_kembali' => $tgl_kembali,
                        // 'id_supir' => $id_supir,
                        'id_supir' => null,
                        'biaya_supir' => 0,
                    ],
                    'associatedModel' => [
                        'kendaraan' => $kendaraan,
                        // 'supir' => $supir,
                    ],
                ]);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Mobil berhasil ditambahkan ke keranjang',
                    'title' => 'Berhasil'
                ]);
            // } else {
            //     return response()->json([
            //         'status' => 'error',
            //         'message' => 'Tidak ada Supir yang tersedia',
            //         'title' => 'Info'
            //     ]);
            // }
        }
    }

    public function cart()
    {
        $user = auth()->user()->id;
        $cart = \Cart::session($user)->getContent();
        // dd($cart);
        return view('main.cart', compact('cart'));
    }

    public function removeCart($id)
    {
        $user = auth()->user()->id;
        \Cart::session($user)->remove($id);
        $cart = \Cart::session($user)->getContent();
        return response()->json([
            'data' => view('main.partials.cart-update', compact('cart'))->render(),
            'status' => 'success',
            'message' => 'Mobil berhasil dihapus dari keranjang',
            'title' => 'Berhasil'
        ]);
    }

    public function checkout(Request $request)
    {
        try {
            $data = \Cart::session(auth()->user()->id)->getContent();
            DB::transaction(function () use ($data, $request) {
                //get filename with extension
                $filenamewithextension = $request->file('ktp')->getClientOriginalName();

                //get file extension
                $extension = $request->file('ktp')->getClientOriginalExtension();

                //filename to store
                $filenametostore = time() . '.' . $extension;
                $save_path = 'assets/uploads/media/ktp/';
                $img = Image::make($request->file('ktp')->getRealPath());
                $img->resize(512, 512);
                $img->save($save_path . '/' . $filenametostore);

                if (!file_exists($save_path)) {
                    mkdir($save_path, 666, true);
                }
                $peminjaman = Peminjaman::create([
                    'user_id' => auth()->user()->id,
                    'subtotal' => preg_replace('/[^0-9]/', '', cartTotal()),
                    'status' => 0,
                ]);
                foreach ($data as $d) {
                    // if($d->attributes['id_supir'] != 0){
                        $detail = DetailPeminjaman::create([
                            'peminjaman_id' => $peminjaman->id,
                            'kendaraan_id' => $d->id,
                            'tgl_pinjam' => $d->attributes['tgl_pinjam'],
                            'tgl_kembali' => $d->attributes['tgl_kembali'],
                            'supir_id' => $d->attributes['id_supir'],
                        ]);

                        Supir::where('id', $d->attributes['id_supir'])->update([
                            'status' => false,
                        ]);
                    // }
                }
                $transaksi = Transaksi::create([
                    'peminjaman_id' => $peminjaman->id,
                    'bayar' => auth()->user()->id,
                    'status' => 0,
                    'ktp' => $save_path . '/' . $filenametostore,
                ]);
                \Cart::session(auth()->user()->id)->clear();
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Peminjaman berhasil diproses',
                'title' => 'Berhasil'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                // 'message' => 'Peminjaman gagal diproses',
                'message' => $e->getMessage(),
                'title' => 'Gagal'
            ]);
        }
    }

    public function remove()
    {
        $user = auth()->user()->id;
        // dd(\Cart::session($user)->getContent());
        \Cart::session($user)->clear();
    }

    public function addDriver(Request $request)
    {
        $user = auth()->user()->id;
        $supir = Supir::where('status', true)->get();

        if($supir->count() > 0){
            if(cartTotalQuantity() > 0) {
                foreach ($supir as $s) {
                    $cek = searchSupir('id_supir', $s->id);
                    if($cek == true){
                        $id_supir = null;
                    } else {
                        $id_supir = $s->id;
                        break;
                    }
                }
            } else {
                $id_supir = $supir[0]->id;
            }
            if($id_supir != 0) {
                $data = \Cart::session($user)->getContent($request->id);
                \Cart::session($user)->update($request->id, [
                    'attributes' => [
                        'tgl_pinjam' => $data[1]->attributes['tgl_pinjam'],
                        'tgl_kembali' => $data[1]->attributes['tgl_kembali'],
                        'id_supir' => $id_supir,
                        'biaya_supir' => 100000
                    ],
                ]);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Supir berhasil ditambahkan',
                    'title' => 'Berhasil'
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tidak ada Supir yang tersedia',
                    'title' => 'Info'
                ]);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak ada Supir yang tersedia',
                'title' => 'Info'
            ]);
        }
    }

    public function removeDriver(Request $request)
    {
        $user = auth()->user()->id;
        $data = \Cart::session($user)->getContent($request->id);
        \Cart::session($user)->update($request->id, [
            'attributes' => [
                'tgl_pinjam' => $data[1]->attributes['tgl_pinjam'],
                'tgl_kembali' => $data[1]->attributes['tgl_kembali'],
                'id_supir' => null,
                'biaya_supir' => 0,
            ],
        ]);
        $cart = \Cart::session($user)->getContent();
        return response()->json([
            'status' => 'success',
            'message' => 'Supir berhasil dihapus',
            'title' => 'Berhasil'
        ]);
    }
}
