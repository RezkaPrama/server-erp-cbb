<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterKarungSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        $karungData = [
            ['brand' => null, 'jenis' => 'KARUNG KECIL', 'kode' => '45X75', 'isi_per_gepok' => 1, 'min_stock' => 100, 'keterangan' => 'Ukuran 45 x 75 cm'],
            ['brand' => null, 'jenis' => 'KARUNG SEDANG', 'kode' => '56X90', 'isi_per_gepok' => 1, 'min_stock' => 100, 'keterangan' => 'Ukuran 56 x 90 cm'],
            ['brand' => null, 'jenis' => 'KARUNG TANGGUNG', 'kode' => '75X115', 'isi_per_gepok' => 1, 'min_stock' => 100, 'keterangan' => 'Ukuran 75 x 115 cm'],
            ['brand' => null, 'jenis' => 'KARUNG BESAR', 'kode' => '90X125', 'isi_per_gepok' => 1, 'min_stock' => 100, 'keterangan' => 'Ukuran 90 x 125 cm'],
        ];

        // Add timestamps to each record
        foreach ($karungData as &$record) {
            $record['created_at'] = $now;
            $record['updated_at'] = $now;
            $record['is_active'] = 1;
        }

        DB::table('m_karung')->insert($karungData);
    }
}