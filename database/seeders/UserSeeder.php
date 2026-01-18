<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->delete();

        $data = [
            'nama' => 'Admin',
            'username' => 'yogatrans',
            'password' => bcrypt('12345678'),
            'telp' => '081234567890',
            'alamat' => 'Jl. Kebon Kacang No.1',
            'tempat_lahir' => 'Denpasar',
            'tanggal_lahir' => '1990-01-01',
            'jenis_kelamin' => true,
            'is_admin' => true,
            'foto' => 'assets/uploads/media/users/blank.png',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        DB::table('users')->insert($data);
    }
}
