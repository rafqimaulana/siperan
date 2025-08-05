<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LokasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        \App\Models\User::create([
            'username' => 'Super Admin',
            'email' => 'admin@amkd.test',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
            'jurusan_id' => $jurusan->id,
            'prodi_id' => $prodi1->id,
            'no_telepon' => '081234567890',
            'nik' => '1234567890123456',
            'status' => 'aktif',
            'alamat' => 'Alamat Super Admin'
        ]);

        \App\Models\User::create([
            'username' => 'Kepala Unit',
            'email' => 'kepala@amkd.test',
            'password' => bcrypt('password'),
            'role' => 'kepala_unit',
            'jurusan_id' => $jurusan->id,
            'prodi_id' => $prodi2->id,
            'no_telepon' => '081234567891',
            'nik' => '1234567890123457',
            'status' => 'aktif',
            'alamat' => 'Alamat Kepala Unit'
        ]);

        \App\Models\User::create([
            'username' => 'Pegawai',
            'email' => 'pegawai@amkd.test',
            'password' => bcrypt('password'),
            'role' => 'pegawai',
            'jurusan_id' => $jurusan2->id,
            'prodi_id' => null,
            'no_telepon' => '081234567892',
            'nik' => '1234567890123458',
            'status' => 'aktif',
            'alamat' => 'Alamat Pegawai'
        ]);
    }
}
