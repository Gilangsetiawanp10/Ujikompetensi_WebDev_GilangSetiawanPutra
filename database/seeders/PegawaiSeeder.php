<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pegawai')->insert([
            [
                'id_pegawai' => 1,
                'nip' => '123456789',
                'nama' => 'Gilang Setiawan Putra',
                'alamat' => 'Jl. Rose 1 No 5',
                'telp' => '083820503884',
                'jenis_kelamin' => 'Laki-laki',
                'jabatan' => 'Manager',
                'tgl_lahir' => '2002-05-15',
            ],
            [
                'id_pegawai' => 2,
                'nip' => '987654321',
                'nama' => 'Septiani Diah Ayu Pitaloka W',
                'alamat' => 'Komp Griya Bumi Sari, No 8',
                'telp' => '08234567890',
                'jenis_kelamin' => 'Perempuan',
                'jabatan' => 'Staff',
                'tgl_lahir' => '2002-09-10',
            ],
            [
                'id_pegawai' => 3,
                'nip' => '456789123',
                'nama' => 'Putra Aditya',
                'alamat' => 'Komp Bumi Sari Indah Blok A.60',
                'telp' => '08345678901',
                'jenis_kelamin' => 'Laki-Laki',
                'jabatan' => 'HR',
                'tgl_lahir' => '2004-06-03',
            ],
        ]);
    }
}