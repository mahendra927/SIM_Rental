<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class SupirRequest extends FormRequest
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
            'nama' => 'required',
            'no_ktp' => 'required|unique:supir,no_ktp,' . Request::instance()->supir_id,
            'no_sim' => 'required|unique:supir,no_sim,' . Request::instance()->supir_id,
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'telp' => 'required',
            'alamat' => 'required',
        ];

        if (!Request::instance()->has('supir_id')) {
            $rules += [
                'foto' => 'required',
                'foto.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ];
        } else {
            $rules += [
                'foto' => 'nullable',
                'foto.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'status' => 'required',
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
            'nama' => 'Nama',
            'no_ktp' => 'No KTP',
            'no_sim' => 'No SIM',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'jeni_kelamin' => 'Jenis Kelamin',
            'telp' => 'Telp',
            'alamat' => 'Alamat',
            'foto' => 'Foto',
            'status' => 'Status'
        ];
    }
}