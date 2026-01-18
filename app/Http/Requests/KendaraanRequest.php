<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class KendaraanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'jenis' => 'required',
            'kategori' => 'required',
            'merek' => 'required',
            'nopol' => 'required|unique:kendaraan,no_polisi,' . Request::instance()->kendaraan_id,
            'kapasitas' => 'required',
            'harga_sewa' => 'required',
            // 'harga_sewa' => 'required|numeric',
            'bahan_bakar' => 'required',
            'deskripsi' => 'required',
            // 'foto' => 'required',
            // 'foto.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];

        if (!Request::instance()->has('kendaraan_id')) {
            $rules += [
                'foto' => 'required',
                'foto.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ];
        } else {
            $rules += [
                'foto' => 'nullable',
                'foto.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'unique' => ':attribute sudah tersedia',
            'numeric' => ':attribute harus berupa angka',
            'image' => ':attribute harus berupa gambar',
            'mimes' => ':attribute harus berupa gambar',
            'max' => ':attribute tidak boleh lebih dari 2MB',
        ];
    }

    public function attributes()
    {
        return [
            'jenis' => 'Jenis kendaraan',
            'kategori' => 'Kategori kendaraan',
            'merek' => 'Merek kendaraan',
            'nopol' => 'Nomor polisi kendaraan',
            'kapasitas' => 'Kapasitas kendaraan',
            'harga_sewa' => 'Harga sewa kendaraan',
            'bahan_bakar' => 'Bahan bakar kendaraan',
            'deskripsi' => 'Deskripsi kendaraan',
            'foto' => 'Foto kendaraan',
        ];
    }
}