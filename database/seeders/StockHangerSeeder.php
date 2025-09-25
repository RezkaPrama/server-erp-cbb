<?php

namespace Database\Seeders;

use App\Models\StockAksesoris\MasterHanger;
use App\Models\StockAksesoris\StockHangerDetail;
use App\Models\StockAksesoris\StockHangerHeader;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class StockHangerSeeder extends Seeder
{
    public function run()
    {
        // Data dari Excel yang diberikan
        $hangerData = [
            // HANGER data - asumsi semua dari supplier yang sama
            ['jenis_hanger' => 'HANGER', 'warna' => 'BENING', 'supplier' => 'UNKNOWN', 'stok_awal_kg' => 72.00, 'in_kg' => 0.00, 'out_kg' => 5.00, 'stok_akhir_kg' => 67.00],
            ['jenis_hanger' => 'HANGER', 'warna' => 'HITAM JAMBUL', 'supplier' => 'UNKNOWN', 'stok_awal_kg' => 109.04, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 109.04],
            ['jenis_hanger' => 'HANGER', 'warna' => 'HITAM GUNDUL', 'supplier' => 'UNKNOWN', 'stok_awal_kg' => 73.55, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 73.55],
            ['jenis_hanger' => 'HANGER', 'warna' => 'BEBEK', 'supplier' => 'UNKNOWN', 'stok_awal_kg' => 47.90, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 47.90],
        ];

        $this->command->info('Membuat Master Hanger...');
        
        // Create Master Hanger with progress
        $progress = 0;
        $total = count($hangerData);
        
        foreach ($hangerData as $data) {
            $progress++;
            $this->command->info("Creating master hanger ({$progress}/{$total}): {$data['jenis_hanger']} - {$data['warna']}");
            
            MasterHanger::firstOrCreate(
                [
                    'jenis_hanger' => $data['jenis_hanger'],
                    'warna' => $data['warna'],
                    'supplier' => $data['supplier']
                ],
                [
                    'min_stock' => 0,
                    'is_active' => true
                ]
            );
        }

        $this->command->info('Membuat header stock hanger laporan...');
        
        // Create initial stock report (22 August 2025)
        $header = StockHangerHeader::create([
            'tanggal_laporan' => Carbon::parse('2025-08-22'),
            'status' => 'final',
            'created_by' => 'System',
            'finalized_at' => now(),
            'keterangan' => 'Stock awal hanger dari data Excel - Import tanggal ' . now()->format('d-m-Y H:i:s')
        ]);

        $this->command->info('Membuat detail stock hanger...');
        
        // Create stock details with progress
        $progress = 0;
        foreach ($hangerData as $data) {
            $progress++;
            $this->command->info("Creating stock hanger detail ({$progress}/{$total}): {$data['jenis_hanger']} - {$data['warna']}");
            
            $masterHanger = MasterHanger::where('jenis_hanger', $data['jenis_hanger'])
                ->where('warna', $data['warna'])
                ->where('supplier', $data['supplier'])
                ->first();

            if ($masterHanger) {
                // Hitung stok awal cones (asumsi 1 kg = 1 cone, bisa disesuaikan)
                $stokAwalCones = (int) round($data['stok_awal_kg']);
                $masukCones = (int) round($data['in_kg']);
                $pengeluaranCones = (int) round($data['out_kg']);
                $stokAkhirCones = (int) round($data['stok_akhir_kg']);
                
                StockHangerDetail::create([
                    'header_id' => $header->id,
                    'master_hanger_id' => $masterHanger->id,
                    'stok_awal_cones' => $stokAwalCones,
                    'stok_awal_kg' => $data['stok_awal_kg'],
                    'masuk_supplier_cones' => $masukCones,
                    'masuk_supplier_kg' => $data['in_kg'],
                    'pengeluaran_cones' => $pengeluaranCones,
                    'pengeluaran_kg' => $data['out_kg'],
                    'stok_akhir_cones' => $stokAkhirCones,
                    'stok_akhir_kg' => $data['stok_akhir_kg']
                ]);
            } else {
                $this->command->warn("Master hanger tidak ditemukan untuk: {$data['jenis_hanger']} - {$data['warna']} - {$data['supplier']}");
            }
        }

        // Summary
        $totalMasterHanger = MasterHanger::count();
        $totalStockDetails = StockHangerDetail::where('header_id', $header->id)->count();
        $totalStokAwalKg = array_sum(array_column($hangerData, 'stok_awal_kg'));
        $totalStokAkhirKg = array_sum(array_column($hangerData, 'stok_akhir_kg'));
        $totalInKg = array_sum(array_column($hangerData, 'in_kg'));
        $totalOutKg = array_sum(array_column($hangerData, 'out_kg'));

        $this->command->info('========================================');
        $this->command->info('STOCK HANGER SEEDER COMPLETED!');
        $this->command->info('========================================');
        $this->command->info("Total Master Hanger Created: {$totalMasterHanger}");
        $this->command->info("Total Stock Details Created: {$totalStockDetails}");
        $this->command->info("Total Stock Awal KG: " . number_format($totalStokAwalKg, 2));
        $this->command->info("Total IN KG: " . number_format($totalInKg, 2));
        $this->command->info("Total OUT KG: " . number_format($totalOutKg, 2));
        $this->command->info("Total Stock Akhir KG: " . number_format($totalStokAkhirKg, 2));
        $this->command->info("Report Date: 22 August 2025");
        $this->command->info("Header ID: {$header->id}");
        $this->command->info('========================================');
    }
}