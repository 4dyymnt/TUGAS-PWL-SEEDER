<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('dosen')->insert([
            ['nidn' => 'D001', 'nama' => 'Pak Budi'],
            ['nidn' => 'D002', 'nama' => 'Pak Safri'],
            

    ]);
    }
}
