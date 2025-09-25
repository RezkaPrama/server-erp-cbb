<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StockBenang\MasterBenang as StockBenangMasterBenang;
use App\Models\StockBenang\StockBenangDetail as StockBenangStockBenangDetail;
use App\Models\StockBenang\StockBenangHeader as StockBenangStockBenangHeader;
use App\Models\StockBenangHeader;
use App\Models\StockBenangDetail;
use Carbon\Carbon;

class StockBenangSeeder extends Seeder
{
    public function run()
    {
        // Data dari Excel yang diberikan
        $benangData = [
            // NYLON 70/2
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'ABU 1016', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'ABU 1016', 'supplier' => 'NIRWANA X TEXFIBRE', 'stok_cones' => 157, 'stok_kg' => 149.79],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'ABU GELAP 1105', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 107, 'stok_kg' => 88.06],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'ABU MUDA 1016 CORAK', 'supplier' => 'VICKY HONG', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'BLUE CHINA', 'supplier' => 'NIRWANA X TEXFIBRE', 'stok_cones' => 3, 'stok_kg' => 3.10],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'BIRU ROYAL', 'supplier' => 'VICKY HONG', 'stok_cones' => 15, 'stok_kg' => 12.69],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'CHINA BLUE', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 7, 'stok_kg' => 5.01],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'COKLAT', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 55, 'stok_kg' => 41.87],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'COKLAT 2001 (BR)', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'COKLAT MUDA 1902 (NC)', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 147, 'stok_kg' => 103.77],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'COKLAT MUDA 1904 (BL)', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 17, 'stok_kg' => 11.74],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'CREAM 118 ( CA )', 'supplier' => 'JIMI', 'stok_cones' => 14, 'stok_kg' => 56.38],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'CHOCOLATO', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 65, 'stok_kg' => 52.59],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'CREAM BEIGE', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'CREAM PEACH 115', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 255, 'stok_kg' => 193.19],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'CREAM TUA', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'GREEN 801 (GT)', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'GREEN SAGE', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'HIJAU ARMY 802 (HC)', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'HIJAU CORAK (SAMPLE)', 'supplier' => 'INDOWARNA X HERO JAYA', 'stok_cones' => 5, 'stok_kg' => 3.72],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'HIJAU DA-781', 'supplier' => 'DUTA BENANG', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'HITAM CELUPAN', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 98, 'stok_kg' => 76.75],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'HITAM', 'supplier' => 'VICKY HONG', 'stok_cones' => 78, 'stok_kg' => 238.98],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'MAROON 1810', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'MOCCA', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 53, 'stok_kg' => 38.78],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'MUSTARD (YM)', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'NAVY BLUE', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 41, 'stok_kg' => 31.15],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'NAVY BLUE', 'supplier' => 'NIRWANA X TEXFIBRE', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'ORANGE ALKATERI', 'supplier' => 'VICKY HONG', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'PINK DUSTY 1707', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 10, 'stok_kg' => 7.41],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'PINK MUDA 2211(PB)', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'PURPLE 1706(UD)', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'PURPLE 1706(UD) (SAMPLE)', 'supplier' => 'INDOWARNA X HERO JAYA', 'stok_cones' => 5, 'stok_kg' => 3.60],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'PUTIH CELUPAN', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'PUTIH 102 (BW)', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 39, 'stok_kg' => 31.23],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'S.K.C SAND CREAM', 'supplier' => 'GULUNGAN', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'S.K.C ABU MUDA 1016', 'supplier' => 'UNKNOWN', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'S.K.C HITAM', 'supplier' => 'UNKNOWN', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'S.K.C PUTIH', 'supplier' => 'UNKNOWN', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'S.K.C ORANGE ALKATERI', 'supplier' => 'UNKNOWN', 'stok_cones' => 0, 'stok_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'SALEM', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 449, 'stok_kg' => 338.29],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'SALEM TUA', 'supplier' => 'VICKY HONG', 'stok_cones' => 66, 'stok_kg' => 265.96],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'SAND CREAM', 'supplier' => 'HONG FU HUA', 'stok_cones' => 44, 'stok_kg' => 159.36],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'SNOW WHITE', 'supplier' => 'VICKY HONG', 'stok_cones' => 104, 'stok_kg' => 327.15],
            
            // NYLON 70/3
            ['jenis_benang' => 'NYLON 70/3', 'warna' => 'LETHER', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_cones' => 82, 'stok_kg' => 59.37],
            
            // PE 20'S
            ['jenis_benang' => 'PE 20\'S', 'warna' => 'HITAM JF128', 'supplier' => 'VICKY HONG', 'stok_cones' => 336, 'stok_kg' => 700.00],
            ['jenis_benang' => 'PE 20\'S', 'warna' => 'HITAM', 'supplier' => 'HONGFU HUA', 'stok_cones' => 552, 'stok_kg' => 1150.00],
            ['jenis_benang' => 'PE 20\'S', 'warna' => 'M-71', 'supplier' => 'YUNIKO', 'stok_cones' => 46, 'stok_kg' => 116.92],
            ['jenis_benang' => 'PE 20\'S', 'warna' => 'M-81', 'supplier' => 'YUNIKO', 'stok_cones' => 149, 'stok_kg' => 377.99],
            
            // PE 30'S
            ['jenis_benang' => 'PE 30\'S', 'warna' => 'HITAM JF128', 'supplier' => 'VICKY HONG', 'stok_cones' => 60, 'stok_kg' => 125.00],
            ['jenis_benang' => 'PE 30\'S', 'warna' => 'PUTIH', 'supplier' => 'VICKY HONG', 'stok_cones' => 12, 'stok_kg' => 25.00],
            ['jenis_benang' => 'PE 30\'S', 'warna' => 'M-71', 'supplier' => 'PT. SENLU', 'stok_cones' => 97, 'stok_kg' => 233.78],
            ['jenis_benang' => 'PE 30\'S', 'warna' => 'M-81', 'supplier' => 'PT. SENLU', 'stok_cones' => 80, 'stok_kg' => 200.79],
            ['jenis_benang' => 'PE 30\'S', 'warna' => 'M6-10', 'supplier' => 'PT. SENLU', 'stok_cones' => 68, 'stok_kg' => 171.44],
            ['jenis_benang' => 'PE 30\'S', 'warna' => 'M6-6', 'supplier' => 'PT. SENLU', 'stok_cones' => 69, 'stok_kg' => 143.77],
            ['jenis_benang' => 'PE 30\'S', 'warna' => 'M2-12', 'supplier' => 'PT. SENLU', 'stok_cones' => 98, 'stok_kg' => 197.19],
            ['jenis_benang' => 'PE 30\'S', 'warna' => 'M5-12', 'supplier' => 'PT. SENLU', 'stok_cones' => 93, 'stok_kg' => 189.87],
            
            // KARET
            ['jenis_benang' => 'KARET', 'warna' => 'HITAM', 'supplier' => 'CHANMOR', 'stok_cones' => 280, 'stok_kg' => 104.82],
            ['jenis_benang' => 'KARET', 'warna' => 'PUTIH', 'supplier' => 'CHARMOR', 'stok_cones' => 240, 'stok_kg' => 96.47],
            
            // SPANDEX
            ['jenis_benang' => 'SPANDEX', 'warna' => 'HITAM', 'supplier' => 'CHARMOR', 'stok_cones' => 80, 'stok_kg' => 125.00],
            ['jenis_benang' => 'SPANDEX', 'warna' => 'PUTIH', 'supplier' => 'CHARMOR', 'stok_cones' => 160, 'stok_kg' => 261.70],
            ['jenis_benang' => 'SPANDEX', 'warna' => 'NYLON 30/70 HITAM', 'supplier' => 'CHARMOR', 'stok_cones' => 57, 'stok_kg' => 49.23],
            ['jenis_benang' => 'SPANDEX', 'warna' => 'NYLON 30/70 PUTIH', 'supplier' => 'CHARMOR', 'stok_cones' => 20, 'stok_kg' => 10.56],
            ['jenis_benang' => 'SPANDEX', 'warna' => 'HITAM', 'supplier' => 'CHARMOR ROTO', 'stok_cones' => 69, 'stok_kg' => 283.19],
            ['jenis_benang' => 'SPANDEX', 'warna' => 'PUTIH', 'supplier' => 'CHARMOR ROTO', 'stok_cones' => 109, 'stok_kg' => 533.69],
            
            // BAMBOO CT
            ['jenis_benang' => 'BAMBOO CT', 'warna' => 'ABU TUA 20SB272', 'supplier' => 'SURYA BARU', 'stok_cones' => 198, 'stok_kg' => 178.78],
            ['jenis_benang' => 'BAMBOO CT', 'warna' => 'BEIGE', 'supplier' => 'INDORAMA', 'stok_cones' => 45, 'stok_kg' => 48.74],
            ['jenis_benang' => 'BAMBOO CT', 'warna' => 'BLUE LOT 19LK013', 'supplier' => 'SURYA BARU', 'stok_cones' => 150, 'stok_kg' => 128.94],
            ['jenis_benang' => 'BAMBOO CT', 'warna' => 'CREAM MENSOCK', 'supplier' => 'INDORAMA', 'stok_cones' => 92, 'stok_kg' => 116.68],
            ['jenis_benang' => 'BAMBOO CT', 'warna' => 'DARK GREY SB 20A189', 'supplier' => 'SURYA BARU', 'stok_cones' => 221, 'stok_kg' => 184.10],
            ['jenis_benang' => 'BAMBOO CT', 'warna' => 'HIJAU DAUN', 'supplier' => 'INDORAMA', 'stok_cones' => 90, 'stok_kg' => 114.42],
            ['jenis_benang' => 'BAMBOO CT', 'warna' => 'HITAM Lot SB 19L362', 'supplier' => 'SURYA BARU', 'stok_cones' => 307, 'stok_kg' => 271.30],
            ['jenis_benang' => 'BAMBOO CT', 'warna' => 'LIGHT GREY M-71 Lot 19LK014', 'supplier' => 'SURYA BARU', 'stok_cones' => 186, 'stok_kg' => 146.59],
            ['jenis_benang' => 'BAMBOO CT', 'warna' => 'MUSTARD Lot SB19L004', 'supplier' => 'SURYA BARU', 'stok_cones' => 220, 'stok_kg' => 157.40],
            ['jenis_benang' => 'BAMBOO CT', 'warna' => 'NAVY SB20A076', 'supplier' => 'SURYA BARU', 'stok_cones' => 171, 'stok_kg' => 137.17],
            ['jenis_benang' => 'BAMBOO CT', 'warna' => 'PUTIH', 'supplier' => 'INDORAMA', 'stok_cones' => 128, 'stok_kg' => 182.97],
            ['jenis_benang' => 'BAMBOO CT', 'warna' => 'RED SALMON', 'supplier' => 'INDORAMA', 'stok_cones' => 35, 'stok_kg' => 39.87],
            ['jenis_benang' => 'BAMBOO CT', 'warna' => 'SALEM MINT', 'supplier' => 'INDORAMA', 'stok_cones' => 72, 'stok_kg' => 88.45],
            ['jenis_benang' => 'BAMBOO CT', 'warna' => 'YELLOW CORAK Lot SB19L005', 'supplier' => 'SURYA BARU', 'stok_cones' => 165, 'stok_kg' => 142.78],
            
            // POLYESTER
            // ['jenis_benang' => 'POLYESTER', 'warna' => 'HITAM', 'supplier' => 'INDO TEKHINDO', 'stok_cones' => 45, 'stok_kg' => 97.50],
            // ['jenis_benang' => 'POLYESTER', 'warna' => 'PUTIH', 'supplier' => 'INDO TEKHINDO', 'stok_cones' => 38, 'stok_kg' => 82.25],
            
            // COTTON
            // ['jenis_benang' => 'COTTON', 'warna' => 'HITAM', 'supplier' => 'SURYA BARU', 'stok_cones' => 125, 'stok_kg' => 165.80],
            // ['jenis_benang' => 'COTTON', 'warna' => 'PUTIH', 'supplier' => 'SURYA BARU', 'stok_cones' => 98, 'stok_kg' => 134.56],
            // ['jenis_benang' => 'COTTON', 'warna' => 'ABU MUDA', 'supplier' => 'SURYA BARU', 'stok_cones' => 67, 'stok_kg' => 89.12],
            // ['jenis_benang' => 'COTTON', 'warna' => 'NAVY', 'supplier' => 'SURYA BARU', 'stok_cones' => 45, 'stok_kg' => 62.75],
        ];

        $this->command->info('Membuat Master Benang...');
        
        // Create Master Benang with progress
        $progress = 0;
        $total = count($benangData);
        
        foreach ($benangData as $data) {
            $progress++;
            $this->command->info("Creating master benang ({$progress}/{$total}): {$data['jenis_benang']} - {$data['warna']}");
            
            StockBenangMasterBenang::firstOrCreate(
                [
                    'jenis_benang' => $data['jenis_benang'],
                    'warna' => $data['warna'],
                    'supplier' => $data['supplier'] ?: 'UNKNOWN'
                ],
                ['is_active' => true]
            );
        }

        $this->command->info('Membuat header stock laporan...');
        
        // Create initial stock report (22 August 2025)
        $header = StockBenangStockBenangHeader::create([
            'tanggal_laporan' => Carbon::parse('2025-08-22'),
            'status' => 'final',
            'created_by' => 'System',
            'finalized_at' => now(),
            'keterangan' => 'Stock awal dari data Excel - Import tanggal ' . now()->format('d-m-Y H:i:s')
        ]);

        $this->command->info('Membuat detail stock benang...');
        
        // Create stock details with progress
        $progress = 0;
        foreach ($benangData as $data) {
            $progress++;
            $this->command->info("Creating stock detail ({$progress}/{$total}): {$data['jenis_benang']} - {$data['warna']}");
            
            $masterBenang = StockBenangMasterBenang::where('jenis_benang', $data['jenis_benang'])
                ->where('warna', $data['warna'])
                ->where('supplier', $data['supplier'] ?: 'UNKNOWN')
                ->first();

            if ($masterBenang) {
                StockBenangStockBenangDetail::create([
                    'header_id' => $header->id,
                    'master_benang_id' => $masterBenang->id,
                    // 'stok_awal_cones' => 0,
                    // 'stok_awal_kg' => 0.00,
                    // 'masuk_supplier_cones' => $data['stok_cones'],
                    // 'masuk_supplier_kg' => $data['stok_kg'],
                    'stok_awal_cones' => $data['stok_cones'],
                    'stok_awal_kg' =>  $data['stok_kg'],
                    'masuk_supplier_cones' => 0,
                    'masuk_supplier_kg' => 0.00,
                    'pengeluaran_cones' => 0,
                    'pengeluaran_kg' => 0.00,
                    'stok_akhir_cones' => $data['stok_cones'],
                    'stok_akhir_kg' => $data['stok_kg']
                ]);
            } else {
                $this->command->warn("Master benang tidak ditemukan untuk: {$data['jenis_benang']} - {$data['warna']} - {$data['supplier']}");
            }
        }

        // Summary
        $totalMasterBenang = StockBenangMasterBenang::count();
        $totalStockDetails = StockBenangStockBenangDetail::where('header_id', $header->id)->count();
        $totalStokCones = array_sum(array_column($benangData, 'stok_cones'));
        $totalStokKg = array_sum(array_column($benangData, 'stok_kg'));

        $this->command->info('========================================');
        $this->command->info('STOCK BENANG SEEDER COMPLETED!');
        $this->command->info('========================================');
        $this->command->info("Total Master Benang Created: {$totalMasterBenang}");
        $this->command->info("Total Stock Details Created: {$totalStockDetails}");
        $this->command->info("Total Stock Cones: {$totalStokCones}");
        $this->command->info("Total Stock KG: " . number_format($totalStokKg, 2));
        $this->command->info("Report Date: 22 August 2025");
        $this->command->info("Header ID: {$header->id}");
        $this->command->info('========================================');
    }
}