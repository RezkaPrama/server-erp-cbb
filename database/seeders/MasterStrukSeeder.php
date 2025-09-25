<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterStrukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        $strukData = [
            ['brand' => null, 'jenis' => 'DUPLEK/STRUK PENDEK', 'kode' => null, 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => 'Struk duplek ukuran pendek'],
            ['brand' => null, 'jenis' => 'DUPLEK/STRUK PANJANG', 'kode' => null, 'isi_per_gepok' => 1, 'min_stock' => 20, 'keterangan' => 'Struk duplek ukuran panjang'],
            ['brand' => null, 'jenis' => 'STRUK PUTIH UK. L', 'kode' => null, 'isi_per_gepok' => 1, 'min_stock' => 50, 'keterangan' => 'Struk putih ukuran L'],
            ['brand' => null, 'jenis' => 'STRUK HITAM UK XL', 'kode' => null, 'isi_per_gepok' => 1, 'min_stock' => 30, 'keterangan' => 'Struk hitam ukuran XL'],
        ];

        // Add timestamps to each record
        foreach ($strukData as &$record) {
            $record['created_at'] = $now;
            $record['updated_at'] = $now;
            $record['is_active'] = 1;
        }

        DB::table('m_struk')->insert($strukData);
    }
}