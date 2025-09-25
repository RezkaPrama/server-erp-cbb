<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StockStrukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        // Create header record
        $headerId = DB::table('r_stock_struk_headers')->insertGetId([
            'tanggal_laporan' => $now->format('Y-m-d'),
            'status' => 'draft',
            'created_by' => 'System',
            'keterangan' => 'Data awal stock struk',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Stock data dari tabel yang diberikan
        $stockData = [
            ['jenis' => 'DUPLEK/STRUK PENDEK', 'stok_awal_gepok' => 12, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 12],
            ['jenis' => 'DUPLEK/STRUK PANJANG', 'stok_awal_gepok' => 118, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 118],
            ['jenis' => 'STRUK PUTIH UK. L', 'stok_awal_gepok' => 256, 'masuk_gepok' => 100, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 256],
            ['jenis' => 'STRUK HITAM UK XL', 'stok_awal_gepok' => 140, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 140],
        ];

        // Get master struk IDs
        $masterStruk = DB::table('m_struk')->get()->keyBy('jenis');

        // Insert stock detail records
        $detailRecords = [];
        foreach ($stockData as $stock) {
            if (isset($masterStruk[$stock['jenis']])) {
                $detailRecords[] = [
                    'header_id' => $headerId,
                    'master_struk_id' => $masterStruk[$stock['jenis']]->id,
                    'stok_awal_gepok' => $stock['stok_awal_gepok'],
                    'masuk_gepok' => $stock['masuk_gepok'],
                    'keluar_gepok' => $stock['keluar_gepok'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        // Hitung stok akhir berdasarkan rumus: stok_awal + masuk - keluar
        foreach ($detailRecords as &$detail) {
            $detail['stok_akhir_gepok'] = $detail['stok_awal_gepok'] + $detail['masuk_gepok'] - $detail['keluar_gepok'];
        }

        DB::table('r_stock_struk_details')->insert($detailRecords);
    }
}