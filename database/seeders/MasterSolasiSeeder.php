<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterSolasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        $solasiData = [
            ['brand' => 'DAYMARU', 'jenis' => 'OPP TAPE 12X72 BENING (ISOLASI KECIL)', 'kode' => 'DAYMARU', 'isi_per_gepok' => 1, 'min_stock' => 50, 'keterangan' => 'Isolasi kecil 12x72 bening'],
            ['brand' => 'OPP', 'jenis' => 'D OPP 48 X 90 Y TAN (LAKBAN BESAR)', 'kode' => 'OTD04890Y0', 'isi_per_gepok' => 1, 'min_stock' => 50, 'keterangan' => 'Lakban besar 48x90 warna tan'],
            ['brand' => 'OPP', 'jenis' => 'OPP TAPE 48X90 BENING', 'kode' => 'OCD0890Y0', 'isi_per_gepok' => 1, 'min_stock' => 50, 'keterangan' => 'OPP tape 48x90 bening'],
        ];

        // Add timestamps to each record
        foreach ($solasiData as &$record) {
            $record['created_at'] = $now;
            $record['updated_at'] = $now;
            $record['is_active'] = 1;
        }

        DB::table('m_solasi')->insert($solasiData);
    }
}