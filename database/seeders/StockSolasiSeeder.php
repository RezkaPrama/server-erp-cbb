<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StockSolasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        // Create header record
        $headerId = DB::table('r_stock_solasi_headers')->insertGetId([
            'tanggal_laporan' => $now->format('Y-m-d'),
            'status' => 'draft',
            'created_by' => 'System',
            'keterangan' => 'Data awal stock solasi',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Stock data dari tabel yang diberikan
        $stockData = [
            ['jenis' => 'OPP TAPE 12X72 BENING (ISOLASI KECIL)', 'stok_awal_gepok' => 606, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 606],
            ['jenis' => 'D OPP 48 X 90 Y TAN (LAKBAN BESAR)', 'stok_awal_gepok' => 420, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 420],
            ['jenis' => 'OPP TAPE 48X90 BENING', 'stok_awal_gepok' => 445, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 445],
        ];

        // Get master solasi IDs
        $masterSolasi = DB::table('m_solasi')->get()->keyBy('jenis');

        // Insert stock detail records
        $detailRecords = [];
        foreach ($stockData as $stock) {
            if (isset($masterSolasi[$stock['jenis']])) {
                $detailRecords[] = [
                    'header_id' => $headerId,
                    'master_solasi_id' => $masterSolasi[$stock['jenis']]->id,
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

        DB::table('r_stock_solasi_details')->insert($detailRecords);
    }
}