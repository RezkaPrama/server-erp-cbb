<?php

namespace Database\Seeders;

use App\Models\StockAksesoris\MasterPlastik;
use App\Models\StockAksesoris\StockPlastikDetail;
use App\Models\StockAksesoris\StockPlastikHeader;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StockPlastikSeeder extends Seeder
{
    public function run()
    {
        try {
            // Disable foreign key checks temporarily
            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            $this->command->info('Starting Stock Plastik Seeder...');
            
            // Data dari Excel yang diberikan
            $plastikData = [
                // Jenis DP
                ['jenis_plastik' => 'DP', 'ukuran' => '8.5 X 20.5 + 2 X 04', 'stok_awal_kg' => 14.00, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 14.00, 'min_stock' => 60, 'keterangan' => ''],
                ['jenis_plastik' => 'DP', 'ukuran' => '8.5 X 24 + 2 X 04', 'stok_awal_kg' => 24.00, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 24.00, 'min_stock' => 60, 'keterangan' => ''],
                ['jenis_plastik' => 'DP', 'ukuran' => '9.5 X 24 + 2 X 04', 'stok_awal_kg' => 28.00, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 28.00, 'min_stock' => 60, 'keterangan' => ''],
                ['jenis_plastik' => 'DP', 'ukuran' => '9.5 X 26 + 2 X 04', 'stok_awal_kg' => 29.00, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 29.00, 'min_stock' => 60, 'keterangan' => ''],
                ['jenis_plastik' => 'DP', 'ukuran' => '9.5 X 38 + 2 X 04', 'stok_awal_kg' => 78.00, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 78.00, 'min_stock' => 60, 'keterangan' => ''],
                ['jenis_plastik' => 'DP', 'ukuran' => '10.5 X 28 + 2 X 04', 'stok_awal_kg' => 22.00, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 22.00, 'min_stock' => 60, 'keterangan' => ''],
                ['jenis_plastik' => 'DP', 'ukuran' => '10.5 X 29 + 2 X 04', 'stok_awal_kg' => 12.00, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 12.00, 'min_stock' => 60, 'keterangan' => ''],
                
                // Jenis OPP
                ['jenis_plastik' => 'OPP', 'ukuran' => '9 X 22.5 + 2 X 04', 'stok_awal_kg' => 110.70, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 110.70, 'min_stock' => 60, 'keterangan' => 'NKJ,NKT, SEKOLAH 5 DAN 6'],
                ['jenis_plastik' => 'OPP', 'ukuran' => '10 X 26 + 2 X 04', 'stok_awal_kg' => 34.40, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 34.40, 'min_stock' => 60, 'keterangan' => 'SEKOLAH 4-02 DAN 3-02'],
                ['jenis_plastik' => 'OPP', 'ukuran' => '10 X 30 + 2 X 04', 'stok_awal_kg' => 68.50, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 68.50, 'min_stock' => 60, 'keterangan' => 'SEKOLAH 4-01 DAN 3-01'],
                ['jenis_plastik' => 'OPP', 'ukuran' => '10 X 44 + 2 + 04', 'stok_awal_kg' => 95.30, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 95.30, 'min_stock' => 60, 'keterangan' => 'SEKOLAH 03'],
                ['jenis_plastik' => 'OPP', 'ukuran' => '11 X 26 + 2 X 04', 'stok_awal_kg' => 0.00, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 0.00, 'min_stock' => 60, 'keterangan' => 'MUSLIM 01, PSQ, WA-09, PSH'],
                ['jenis_plastik' => 'OPP', 'ukuran' => '11 X 30 + 2 X 04', 'stok_awal_kg' => 0.00, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 0.00, 'min_stock' => 60, 'keterangan' => 'MUSLIM 02, PSM, WA-01, WA-02'],
                ['jenis_plastik' => 'OPP', 'ukuran' => '11 X 40 + 2 X 04', 'stok_awal_kg' => 81.40, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 81.40, 'min_stock' => 60, 'keterangan' => ''],
                ['jenis_plastik' => 'OPP', 'ukuran' => '12 X 26 + 3 X 04', 'stok_awal_kg' => 72.20, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 72.20, 'min_stock' => 60, 'keterangan' => 'HANSOCK 02'],
                ['jenis_plastik' => 'OPP', 'ukuran' => '12 X 30 + 2 X 04', 'stok_awal_kg' => 57.50, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 57.50, 'min_stock' => 60, 'keterangan' => 'HANSOCK 03'],
                ['jenis_plastik' => 'OPP', 'ukuran' => '12 X 40 +2 X 04', 'stok_awal_kg' => 112.60, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 112.60, 'min_stock' => 60, 'keterangan' => 'BOLA'],
                ['jenis_plastik' => 'OPP', 'ukuran' => '13 X 30 +2 X 04', 'stok_awal_kg' => 66.30, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 66.30, 'min_stock' => 60, 'keterangan' => 'SP 01/02'],
                ['jenis_plastik' => 'OPP', 'ukuran' => '15 X 30 +2 X 04', 'stok_awal_kg' => 68.60, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 68.60, 'min_stock' => 60, 'keterangan' => ''],
                ['jenis_plastik' => 'OPP', 'ukuran' => '12 X 59 +2 X 04', 'stok_awal_kg' => 0.00, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 0.00, 'min_stock' => 0, 'keterangan' => ''],
                
                // Jenis PP
                ['jenis_plastik' => 'PP', 'ukuran' => '23 X 40 X 05', 'stok_awal_kg' => 87.82, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 87.82, 'min_stock' => 60, 'keterangan' => 'BOLA'],
                ['jenis_plastik' => 'PP', 'ukuran' => '26 X 40 X 05', 'stok_awal_kg' => 21.76, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 21.76, 'min_stock' => 60, 'keterangan' => 'NKJ,NKT, SEKOLAH 5 DAN 6'],
                ['jenis_plastik' => 'PP', 'ukuran' => '26 X 50 X 05', 'stok_awal_kg' => 73.50, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 73.50, 'min_stock' => 60, 'keterangan' => 'SEKOLAHAN 4-01, SEKOLAHAN 4-02'],
                ['jenis_plastik' => 'PP', 'ukuran' => '28 X 40 X 05', 'stok_awal_kg' => 50.70, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 50.70, 'min_stock' => 60, 'keterangan' => 'HAWRA, SEKOLAHAN 4-02'],
                ['jenis_plastik' => 'PP', 'ukuran' => '30 X 40 X 05', 'stok_awal_kg' => 41.76, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 41.76, 'min_stock' => 60, 'keterangan' => 'WA-02, WA-09, MUSLIM 01 PANJANG, PSQ'],
                ['jenis_plastik' => 'PP', 'ukuran' => '35 X 60 X 05', 'stok_awal_kg' => 50.20, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 50.20, 'min_stock' => 60, 'keterangan' => 'MUSLIM 02, PSM, SEKOLAH -01, WA-01 PENDEK, HAWRA'],
                ['jenis_plastik' => 'PP', 'ukuran' => '35 X 70 X 05', 'stok_awal_kg' => 0.00, 'in_kg' => 0.00, 'out_kg' => 0.00, 'stok_akhir_kg' => 0.00, 'min_stock' => 0, 'keterangan' => 'BOLA'],
            ];

            $this->command->info('Membuat Master Plastik...');
            
            // Create Master Plastik with progress
            $progress = 0;
            $total = count($plastikData);
            
            foreach ($plastikData as $data) {
                $progress++;
                $this->command->info("Creating master plastik ({$progress}/{$total}): {$data['jenis_plastik']} - {$data['ukuran']}");
                
                MasterPlastik::firstOrCreate(
                    [
                        'jenis_plastik' => $data['jenis_plastik'],
                        'ukuran' => $data['ukuran'],
                    ],
                    [
                        'min_stock' => $data['min_stock'],
                        'keterangan' => $data['keterangan'],
                        'is_active' => true
                    ]
                );
            }

            $this->command->info('Membuat header stock plastik laporan...');
            
            // Create initial stock report (22 August 2025)
            $header = StockPlastikHeader::create([
                'tanggal_laporan' => Carbon::parse('2025-08-22'),
                'status' => 'final',
                'created_by' => 'System',
                'finalized_at' => now(),
                'keterangan' => 'Stock awal plastik dari data Excel - Import tanggal ' . now()->format('d-m-Y H:i:s')
            ]);

            $this->command->info("Header created with ID: {$header->id}");
            $this->command->info('Membuat detail stock plastik...');
            
            // Create stock details with progress
            $progress = 0;
            $createdDetails = 0;
            
            foreach ($plastikData as $data) {
                $progress++;
                $this->command->info("Creating stock plastik detail ({$progress}/{$total}): {$data['jenis_plastik']} - {$data['ukuran']}");
                
                $masterPlastik = MasterPlastik::where('jenis_plastik', $data['jenis_plastik'])
                    ->where('ukuran', $data['ukuran'])
                    ->first();

                if ($masterPlastik) {
                    try {
                        $detail = new StockPlastikDetail();
                        $detail->header_id = $header->id;
                        $detail->master_plastik_id = $masterPlastik->id;
                        $detail->stok_awal_kg = $data['stok_awal_kg'];
                        $detail->masuk_supplier_kg = $data['in_kg'];
                        $detail->pengeluaran_kg = $data['out_kg'];
                        $detail->stok_akhir_kg = $data['stok_akhir_kg'];
                        $detail->keterangan = $data['keterangan'] ?? '';
                        
                        // Set default values for fields that might be required
                        if (method_exists($detail, 'setAttribute')) {
                            $detail->setAttribute('stok_awal_cones', 0);
                            $detail->setAttribute('masuk_supplier_cones', 0);
                            $detail->setAttribute('pengeluaran_cones', 0);
                            $detail->setAttribute('stok_akhir_cones', 0);
                        }
                        
                        $detail->save();
                        $createdDetails++;
                        
                    } catch (\Exception $e) {
                        $this->command->error("Error creating detail for {$data['jenis_plastik']} - {$data['ukuran']}: " . $e->getMessage());
                        
                        // Try with raw SQL as fallback
                        $this->command->info("Trying alternative method...");
                        try {
                            DB::table('r_stock_plastik_details')->insert([
                                'header_id' => $header->id,
                                'master_plastik_id' => $masterPlastik->id,
                                'stok_awal_kg' => $data['stok_awal_kg'],
                                'masuk_supplier_kg' => $data['in_kg'],
                                'pengeluaran_kg' => $data['out_kg'],
                                'stok_akhir_kg' => $data['stok_akhir_kg'],
                                'keterangan' => $data['keterangan'] ?? '',
                                'stok_awal_cones' => 0,
                                'masuk_supplier_cones' => 0,
                                'pengeluaran_cones' => 0,
                                'stok_akhir_cones' => 0,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                            $createdDetails++;
                            $this->command->info("Successfully created using raw SQL");
                        } catch (\Exception $e2) {
                            $this->command->error("Raw SQL also failed: " . $e2->getMessage());
                        }
                    }
                } else {
                    $this->command->warn("Master plastik tidak ditemukan untuk: {$data['jenis_plastik']} - {$data['ukuran']}");
                }
            }

            // Summary
            $totalMasterPlastik = MasterPlastik::count();
            $totalStockDetails = $createdDetails;
            $totalStokAwalKg = array_sum(array_column($plastikData, 'stok_awal_kg'));
            $totalStokAkhirKg = array_sum(array_column($plastikData, 'stok_akhir_kg'));
            $totalInKg = array_sum(array_column($plastikData, 'in_kg'));
            $totalOutKg = array_sum(array_column($plastikData, 'out_kg'));

            // Count by jenis_plastik
            $dpCount = count(array_filter($plastikData, function($item) { return $item['jenis_plastik'] === 'DP'; }));
            $oppCount = count(array_filter($plastikData, function($item) { return $item['jenis_plastik'] === 'OPP'; }));
            $ppCount = count(array_filter($plastikData, function($item) { return $item['jenis_plastik'] === 'PP'; }));

            $this->command->info('========================================');
            $this->command->info('STOCK PLASTIK SEEDER COMPLETED!');
            $this->command->info('========================================');
            $this->command->info("Total Master Plastik Created: {$totalMasterPlastik}");
            $this->command->info("- DP: {$dpCount} items");
            $this->command->info("- OPP: {$oppCount} items");
            $this->command->info("- PP: {$ppCount} items");
            $this->command->info("Total Stock Details Created: {$totalStockDetails}");
            $this->command->info("Total Stock Awal KG: " . number_format($totalStokAwalKg, 2));
            $this->command->info("Total IN KG: " . number_format($totalInKg, 2));
            $this->command->info("Total OUT KG: " . number_format($totalOutKg, 2));
            $this->command->info("Total Stock Akhir KG: " . number_format($totalStokAkhirKg, 2));
            $this->command->info("Report Date: 22 August 2025");
            $this->command->info("Header ID: {$header->id}");
            $this->command->info('========================================');

        } catch (\Exception $e) {
            $this->command->error('Seeder failed with error: ' . $e->getMessage());
            $this->command->error('Stack trace: ' . $e->getTraceAsString());
        } finally {
            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }
}