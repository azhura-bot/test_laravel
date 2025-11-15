<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PegawaiTestingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('data_pegawai_asli')->insert([
            'nama'              => 'User Testing',
            'email'             => 'test@example.com',
            'password'          => Hash::make('123456'),
            'status'            => 1,
            'no_telp'           => '08123456789',
            'id_bidang'         => 5,  
            'id_sub_bidang'     => 6,
            'id_golongan'       => 2,
            'posisi'            => 'Staff Testing',
        ]);
    }
}
