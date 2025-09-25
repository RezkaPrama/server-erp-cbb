<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StockKarungSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        // Create header record
        $headerId = DB::table('r_stock_karung_headers')->insertGetId([
            'tanggal_laporan' => $now->format('Y-m-d'),
            'status' => 'draft',
            'created_by' => 'System',
            'keterangan' => 'Data awal stock karung',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Stock data dari tabel yang diberikan
        $stockData = [
            ['jenis' => 'KARUNG KECIL', 'stok_awal_gepok' => 1709, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1709],
            ['jenis' => 'KARUNG SEDANG', 'stok_awal_gepok' => 895, 'masuk_gepok' => 0, 'keluar_gepok' => 6, 'stok_akhir_gepok' => 889],
            ['jenis' => 'KARUNG TANGGUNG', 'stok_awal_gepok' => 545, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 545],
            ['jenis' => 'KARUNG BESAR', 'stok_awal_gepok' => 1201, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1201],
        ];

        // Get master karung IDs
        $masterKarung = DB::table('m_karung')->get()->keyBy('jenis');

        // Insert stock detail records
        $detailRecords = [];
        foreach ($stockData as $stock) {
            if (isset($masterKarung[$stock['jenis']])) {
                $detailRecords[] = [
                    'header_id' => $headerId,
                    'master_karung_id' => $masterKarung[$stock['jenis']]->id,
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

        DB::table('r_stock_karung_details')->insert($detailRecords);
    }
}