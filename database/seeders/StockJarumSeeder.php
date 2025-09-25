<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StockJarumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        // Create header record
        $headerId = DB::table('r_stock_jarum_headers')->insertGetId([
            'tanggal_laporan' => $now->format('Y-m-d'),
            'status' => 'draft',
            'created_by' => 'System',
            'keterangan' => 'Data awal stock jarum dari Excel',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Stock data from Excel (S.AWAL, MASUK, KELUAR, S.AKHIR columns)
        $stockData = [
            // FEIJIAN
            ['jenis' => 'HOFA 71.75 S17- 1', 'stok_awal_gepok' => 500, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'HOFA 71.75 S17- 3', 'stok_awal_gepok' => 367, 'masuk_gepok' => 33, 'keluar_gepok' => 0],
            ['jenis' => 'HOFA 71.75 S17- 4', 'stok_awal_gepok' => 500, 'masuk_gepok' => 0, 'keluar_gepok' => 100],
            ['jenis' => 'HOFA 71.60 S23- 1', 'stok_awal_gepok' => 500, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'HOFA 71.60 S23- 2', 'stok_awal_gepok' => 3700, 'masuk_gepok' => 0, 'keluar_gepok' => 2600],
            ['jenis' => 'HOFA 71.60 S23 -3', 'stok_awal_gepok' => 90, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'HOFA 71.60 S23- 4', 'stok_awal_gepok' => 667, 'masuk_gepok' => 0, 'keluar_gepok' => 500],
            ['jenis' => 'HOFA 71.70 S04- 1', 'stok_awal_gepok' => 1264, 'masuk_gepok' => 0, 'keluar_gepok' => 500],
            ['jenis' => 'HOFA 71.70 S04- 2', 'stok_awal_gepok' => 5299, 'masuk_gepok' => 0, 'keluar_gepok' => 3700],
            ['jenis' => 'HOFA 71.70 S04- 3', 'stok_awal_gepok' => 1800, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'HOFA 71.70 S04- 4', 'stok_awal_gepok' => 1584, 'masuk_gepok' => 0, 'keluar_gepok' => 966],
            ['jenis' => 'HOFA 71.70 S05- 1', 'stok_awal_gepok' => 300, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'HOFA 71.70 S05- 2', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'HOFA 71.70 S05- 3', 'stok_awal_gepok' => 400, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'HOFA 71.70 S05- 4', 'stok_awal_gepok' => 343, 'masuk_gepok' => 0, 'keluar_gepok' => 0],

            // DIAL SINKER
            ['jenis' => 'DAKONG BARU S', 'stok_awal_gepok' => 890, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DAKONG BARU L', 'stok_awal_gepok' => 860, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DEAL SINKER NO.12 RL (0.30)', 'stok_awal_gepok' => 1400, 'masuk_gepok' => 0, 'keluar_gepok' => 300],
            ['jenis' => 'DEAL SINKER NO.12 LL', 'stok_awal_gepok' => 1400, 'masuk_gepok' => 0, 'keluar_gepok' => 300],
            ['jenis' => 'DEAL SINKER NO.12 RS', 'stok_awal_gepok' => 500, 'masuk_gepok' => 0, 'keluar_gepok' => 100],
            ['jenis' => 'DEAL SINKER NO.12 LS', 'stok_awal_gepok' => 500, 'masuk_gepok' => 0, 'keluar_gepok' => 100],
            ['jenis' => 'DEAL SINKER NO.93 RL', 'stok_awal_gepok' => 500, 'masuk_gepok' => 0, 'keluar_gepok' => 200],
            ['jenis' => 'DEAL SINKER NO.93 LL', 'stok_awal_gepok' => 500, 'masuk_gepok' => 0, 'keluar_gepok' => 200],
            ['jenis' => 'DEAL SINKER NO.93 RS', 'stok_awal_gepok' => 400, 'masuk_gepok' => 0, 'keluar_gepok' => 200],
            ['jenis' => 'DEAL SINKER NO.93 LS', 'stok_awal_gepok' => 400, 'masuk_gepok' => 0, 'keluar_gepok' => 200],
            ['jenis' => 'DEAL SINKER DAKONG RL', 'stok_awal_gepok' => 238, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DEAL SINKER DAKONG LL', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DEAL SINKER DAKONG RS', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DEAL SINKER DAKONG LS', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DEAL SINKER DAKONG RL 144N', 'stok_awal_gepok' => 500, 'masuk_gepok' => 0, 'keluar_gepok' => 300],
            ['jenis' => 'DEAL SINKER DAKONG LL 144N', 'stok_awal_gepok' => 500, 'masuk_gepok' => 0, 'keluar_gepok' => 300],
            ['jenis' => 'DEAL SINKER DAKONG RS 144N', 'stok_awal_gepok' => 300, 'masuk_gepok' => 0, 'keluar_gepok' => 300],
            ['jenis' => 'DEAL SINKER DAKONG LS 144N', 'stok_awal_gepok' => 300, 'masuk_gepok' => 0, 'keluar_gepok' => 300],
            ['jenis' => 'DEAL SINKER HONGTEX 132 RL', 'stok_awal_gepok' => 500, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DEAL SINKER HONGTEX 132 LL', 'stok_awal_gepok' => 500, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DEAL SINKER HONGTEX 132 RS', 'stok_awal_gepok' => 500, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DEAL SINKER HONGTEX 132 LS', 'stok_awal_gepok' => 500, 'masuk_gepok' => 0, 'keluar_gepok' => 0],

            // SINKER
            ['jenis' => 'SINKER DAKONG L (30 X 30)', 'stok_awal_gepok' => 400, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SINKER DAKONG S (30 X 30)', 'stok_awal_gepok' => 352, 'masuk_gepok' => 0, 'keluar_gepok' => 5],
            ['jenis' => 'SINKER DAKONG L (30 X 40)', 'stok_awal_gepok' => 295, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SINKER DAKONG S (30 X 40)', 'stok_awal_gepok' => 295, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SINKER NO.112 GL', 'stok_awal_gepok' => 700, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SINKER NO.112 GS', 'stok_awal_gepok' => 519, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DD.SINKER NO.21 L', 'stok_awal_gepok' => 498, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DD.SINKER NO.21 S', 'stok_awal_gepok' => 600, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DD.SINKER NO.22 L', 'stok_awal_gepok' => 200, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DD.SINKER NO.22 S', 'stok_awal_gepok' => 200, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DAKONG BARU NO.41 S', 'stok_awal_gepok' => 620, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DAKONG BARU NO.41 L', 'stok_awal_gepok' => 555, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => '180 DANBU SINKER L', 'stok_awal_gepok' => 100, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => '180 DANBU SINKER S', 'stok_awal_gepok' => 200, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SINKER L (0.35 L)', 'stok_awal_gepok' => 300, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SINKER S (0.35 S)', 'stok_awal_gepok' => 300, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DD.SINKER NO.93 L', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DD.SINKER NO.93 S', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DD.SINKER 195 L', 'stok_awal_gepok' => 170, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DD.SINKER 196 S', 'stok_awal_gepok' => 202, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DD.SINKER 227 S', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SPORT DAKONG L', 'stok_awal_gepok' => 100, 'masuk_gepok' => 0, 'keluar_gepok' => 85],
            ['jenis' => 'SPORT DAKONG S', 'stok_awal_gepok' => 100, 'masuk_gepok' => 0, 'keluar_gepok' => 47],
            ['jenis' => 'DD.SINKER 537 L', 'stok_awal_gepok' => 433, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DD.SINKER 537 S', 'stok_awal_gepok' => 436, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DD.SINKER NO.113 L', 'stok_awal_gepok' => 153, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DD.SINKER NO.113 S', 'stok_awal_gepok' => 93, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SINKER HONGTEX NO.116L (0,40)', 'stok_awal_gepok' => 1000, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SINKER HONGTEX NO.116S (0,40)', 'stok_awal_gepok' => 1000, 'masuk_gepok' => 0, 'keluar_gepok' => 0],

            // SELEKTOR
            ['jenis' => 'SH.18 STEP JACK NO.2', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SH.18 STEP JACK NO.1', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => '16 STEP JACK NO.46 (0.60)', 'stok_awal_gepok' => 250, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'T-16P-216 (0.70)', 'stok_awal_gepok' => 350, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => '18N-B 0.68L', 'stok_awal_gepok' => 410, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => '16N-T (0.68)', 'stok_awal_gepok' => 217, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => '18N-B 0.58 L', 'stok_awal_gepok' => 190, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'KD.16 STEP JACK NO.1', 'stok_awal_gepok' => 339, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'KD.16 STEP JACK NO.2', 'stok_awal_gepok' => 617, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SH.32 STEP JACK NO.5L (0.60)', 'stok_awal_gepok' => 203, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SH.32 STEP JACK NO.5S', 'stok_awal_gepok' => 349, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SH.32 STEP JACK NO.6L', 'stok_awal_gepok' => 318, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SH.32 STEP JACK NO.6HB', 'stok_awal_gepok' => 12, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => '16N-2 0.60 L', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'SH.32 STEP JACK NO.6S (0.66)', 'stok_awal_gepok' => 100, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
            ['jenis' => 'DAKONG BARU UK.8', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0],
        ];

        // Get master jarum IDs
        $masterJarums = DB::table('m_jarum')->get()->keyBy('jenis');

        // Insert stock detail records
        $detailRecords = [];
        foreach ($stockData as $stock) {
            if (isset($masterJarums[$stock['jenis']])) {
                $stokAkhir = $stock['stok_awal_gepok'] + $stock['masuk_gepok'] - $stock['keluar_gepok'];
                
                $detailRecords[] = [
                    'header_id' => $headerId,
                    'master_jarum_id' => $masterJarums[$stock['jenis']]->id,
                    'stok_awal_gepok' => $stock['stok_awal_gepok'],
                    'masuk_gepok' => $stock['masuk_gepok'],
                    'keluar_gepok' => $stock['keluar_gepok'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('r_stock_jarum_details')->insert($detailRecords);
    }
}