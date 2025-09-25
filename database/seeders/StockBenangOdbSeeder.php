<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StockBenang\MasterBenangOdb as StockBenangMasterBenang;
use App\Models\StockBenang\StockBenangOdbDetail as StockBenangStockBenangDetail;
use App\Models\StockBenang\StockBenangOdbHeader as StockBenangStockBenangHeader;
use Carbon\Carbon;

class StockBenangOdbSeeder extends Seeder
{
    public function run()
    {
        // Data dari Excel yang sudah diperbaiki dan disesuaikan
        $benangData = [
            // NYLON 70/2
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'ABU 1016', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 7, 'stok_awal_kg' => 7.20, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'ABU TUA 1105', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 4, 'stok_awal_kg' => 2.64, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'CHINA BLUE', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 65, 'stok_awal_kg' => 7.54, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'CHOCOLATO', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 19, 'stok_awal_kg' => 1.72, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'COKELAT', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 10, 'stok_awal_kg' => 7.88, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'COKLAT MUDA 1902 (NC)', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 0, 'stok_awal_kg' => 0.00, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'COKLAT MUDA 1904 (BL)', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 11, 'stok_awal_kg' => 5.28, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'CREAM 118 ( CA )', 'supplier' => 'JIMI', 'stok_awal_cones' => 6, 'stok_awal_kg' => 14.71, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'CREAM BEIGE', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 2, 'stok_awal_kg' => 1.37, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'CREAM PEACH 115', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 4, 'stok_awal_kg' => 2.64, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'CREAM TUA', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 21, 'stok_awal_kg' => 16.13, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'HITAM', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 11, 'stok_awal_kg' => 8.83, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'HITAM', 'supplier' => 'VICKY HONG', 'stok_awal_cones' => 4, 'stok_awal_kg' => 16.00, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'LETHER', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 5, 'stok_awal_kg' => 3.64, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'MOCCA', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 28, 'stok_awal_kg' => 22.55, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'NAVY BLUE', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 0, 'stok_awal_kg' => 0.00, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'ORANGE ALKATERI', 'supplier' => 'VICKY HONG', 'stok_awal_cones' => 0, 'stok_awal_kg' => 0.00, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'PINK DUSTY 1707', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 0, 'stok_awal_kg' => 0.00, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'SALEM', 'supplier' => 'INDOWARNA X TEXFIBRE', 'stok_awal_cones' => 10, 'stok_awal_kg' => 8.74, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'SALEM TUA', 'supplier' => 'VICKY HONG', 'stok_awal_cones' => 14, 'stok_awal_kg' => 11.25, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'SAND CREAM', 'supplier' => 'HONG FU HUA', 'stok_awal_cones' => 0, 'stok_awal_kg' => 0.00, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'NYLON 70/2', 'warna' => 'SNOW WHITE', 'supplier' => 'VICKY HONG', 'stok_awal_cones' => 4, 'stok_awal_kg' => 19.76, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            
            // PE 20'S
            ['jenis_benang' => 'PE 20\'S', 'warna' => 'PUTIH', 'supplier' => 'HONG FU HUA', 'stok_awal_cones' => 0, 'stok_awal_kg' => 0.00, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'PE 20\'S', 'warna' => 'HITAM', 'supplier' => 'HONG FU HUA', 'stok_awal_cones' => 0, 'stok_awal_kg' => 0.00, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'PE 20\'S', 'warna' => 'M71', 'supplier' => 'APOLLO', 'stok_awal_cones' => 11, 'stok_awal_kg' => 29.58, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'PE 20\'S', 'warna' => 'M81', 'supplier' => 'APOLLO', 'stok_awal_cones' => 15, 'stok_awal_kg' => 37.50, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'PE 20\'S', 'warna' => 'NAVY', 'supplier' => 'VICKY HONG', 'stok_awal_cones' => 0, 'stok_awal_kg' => 0.00, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            
            // PE 30'S
            ['jenis_benang' => 'PE 30\'S', 'warna' => 'PUTIH', 'supplier' => 'VICKY HONG', 'stok_awal_cones' => 5, 'stok_awal_kg' => 8.39, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'PE 30\'S', 'warna' => 'HITAM', 'supplier' => 'VICKY HONG', 'stok_awal_cones' => 17, 'stok_awal_kg' => 35.16, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'PE 30\'S', 'warna' => 'M71', 'supplier' => 'APOLLO', 'stok_awal_cones' => 9, 'stok_awal_kg' => 23.44, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'PE 30\'S', 'warna' => 'M81', 'supplier' => 'APOLLO', 'stok_awal_cones' => 12, 'stok_awal_kg' => 30.24, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            
            // SPANDEX
            ['jenis_benang' => 'SPANDEK', 'warna' => 'PUTIH', 'supplier' => 'CHARMOR', 'stok_awal_cones' => 6, 'stok_awal_kg' => 9.88, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'SPANDEK', 'warna' => 'HITAM', 'supplier' => 'CHARMOR', 'stok_awal_cones' => 0, 'stok_awal_kg' => 0.00, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'SPANDEK', 'warna' => 'ROTO PUTIH', 'supplier' => 'CHARMOR', 'stok_awal_cones' => 0, 'stok_awal_kg' => 0.00, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'SPANDEK', 'warna' => 'ROTO HITAM', 'supplier' => 'CHARMOR', 'stok_awal_cones' => 2, 'stok_awal_kg' => 4.17, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            
            // SPANDEX NYLON
            ['jenis_benang' => 'SPANDEK NILON', 'warna' => 'PUTIH', 'supplier' => 'CHARMOR', 'stok_awal_cones' => 0, 'stok_awal_kg' => 0.00, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'SPANDEK NILON', 'warna' => 'HITAM', 'supplier' => 'CHARMOR', 'stok_awal_cones' => 0, 'stok_awal_kg' => 0.00, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            
            // KARET
            ['jenis_benang' => 'KARET', 'warna' => 'PUTIH', 'supplier' => 'CHARMOR', 'stok_awal_cones' => 17, 'stok_awal_kg' => 8.69, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
            ['jenis_benang' => 'KARET', 'warna' => 'HITAM', 'supplier' => 'CHARMOR', 'stok_awal_cones' => 33, 'stok_awal_kg' => 16.20, 'masuk_cones' => 0, 'masuk_kg' => 0.00, 'keluar_cones' => 0, 'keluar_kg' => 0.00],
        ];

        $this->command->info('Membuat Master Benang...');
        
        // Create Master Benang with progress
        $progress = 0;
        $total = count($benangData);
        
        foreach ($benangData as $data) {
            $progress++;
            $this->command->info("Creating master benang ({$progress}/{$total}): {$data['jenis_benang']} - {$data['warna']} - {$data['supplier']}");
            
            StockBenangMasterBenang::firstOrCreate(
                [
                    'jenis_benang' => $data['jenis_benang'],
                    'warna' => $data['warna'],
                    'supplier' => $data['supplier']
                ],
                ['is_active' => true]
            );
        }

        $this->command->info('Membuat header stock laporan...');
        
        // Create initial stock report
        $header = StockBenangStockBenangHeader::create([
            'tanggal_laporan' => Carbon::now()->format('Y-m-d'), // atau sesuaikan dengan tanggal yang diinginkan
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
            $this->command->info("Creating stock detail ({$progress}/{$total}): {$data['jenis_benang']} - {$data['warna']} - {$data['supplier']}");
            
            $masterBenang = StockBenangMasterBenang::where('jenis_benang', $data['jenis_benang'])
                ->where('warna', $data['warna'])
                ->where('supplier', $data['supplier'])
                ->first();

            if ($masterBenang) {
                // Hitung stok akhir berdasarkan rumus: Stok Awal + Masuk - Keluar
                $stokAkhirCones = $data['stok_awal_cones'] + $data['masuk_cones'] - $data['keluar_cones'];
                $stokAkhirKg = $data['stok_awal_kg'] + $data['masuk_kg'] - $data['keluar_kg'];

                StockBenangStockBenangDetail::create([
                    'header_id' => $header->id,
                    'master_benang_id' => $masterBenang->id,
                    'stok_awal_cones' => $data['stok_awal_cones'],
                    'stok_awal_kg' => $data['stok_awal_kg'],
                    'masuk_supplier_cones' => $data['masuk_cones'],
                    'masuk_supplier_kg' => $data['masuk_kg'],
                    'pengeluaran_cones' => $data['keluar_cones'],
                    'pengeluaran_kg' => $data['keluar_kg'],
                    'stok_akhir_cones' => $stokAkhirCones,
                    'stok_akhir_kg' => $stokAkhirKg
                ]);
            } else {
                $this->command->warn("Master benang tidak ditemukan untuk: {$data['jenis_benang']} - {$data['warna']} - {$data['supplier']}");
            }
        }

        // Summary
        $totalMasterBenang = StockBenangMasterBenang::count();
        $totalStockDetails = StockBenangStockBenangDetail::where('header_id', $header->id)->count();
        $totalStokAwalCones = array_sum(array_column($benangData, 'stok_awal_cones'));
        $totalStokAwalKg = array_sum(array_column($benangData, 'stok_awal_kg'));
        $totalStokAkhirCones = $totalStokAwalCones; // Karena tidak ada masuk dan keluar
        $totalStokAkhirKg = $totalStokAwalKg;

        $this->command->info('========================================');
        $this->command->info('STOCK BENANG SEEDER COMPLETED!');
        $this->command->info('========================================');
        $this->command->info("Total Master Benang Created: {$totalMasterBenang}");
        $this->command->info("Total Stock Details Created: {$totalStockDetails}");
        $this->command->info("Total Stok Awal Cones: {$totalStokAwalCones}");
        $this->command->info("Total Stok Awal KG: " . number_format($totalStokAwalKg, 2));
        $this->command->info("Total Stok Akhir Cones: {$totalStokAkhirCones}");
        $this->command->info("Total Stok Akhir KG: " . number_format($totalStokAkhirKg, 2));
        $this->command->info("Report Date: " . $header->tanggal_laporan);
        $this->command->info("Header ID: {$header->id}");
        $this->command->info('========================================');
    }
}