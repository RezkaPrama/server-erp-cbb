<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StockBanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        // Create header record
        $headerId = DB::table('r_stock_ban_headers')->insertGetId([
            'tanggal_laporan' => $now->format('Y-m-d'),
            'status' => 'draft',
            'created_by' => 'System',
            'keterangan' => 'Data awal stock ban dari Excel',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Stock data from Excel (S.AWAL/GEPOK, MASUK, KELUAR, S.AKHIR columns)
        $stockData = [
            // ISOCK
            ['jenis_ban' => 'ISOCK MUSLIM (IMJ)', 'stok_awal_gepok' => 96, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 96],
            ['jenis_ban' => 'ISOCK SD PANJANG 33-35', 'stok_awal_gepok' => 6, 'masuk_gepok' => 0, 'keluar_gepok' => 2, 'stok_akhir_gepok' => 6],
            ['jenis_ban' => 'ISOCK SD PANJANG 35-37', 'stok_awal_gepok' => 8, 'masuk_gepok' => 0, 'keluar_gepok' => 2, 'stok_akhir_gepok' => 8],
            ['jenis_ban' => 'ISOCK SD PENDEK 33-35', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 2, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'ISOCK SD PENDEK 35-37', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 2, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'ISOCK SMP PANJANG', 'stok_awal_gepok' => 4, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 4],
            ['jenis_ban' => 'ISOCK SMP PENDEK', 'stok_awal_gepok' => 4, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 4],
            ['jenis_ban' => 'ISOCK SMA PANJANG', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'ISOCK SMA PENDEK', 'stok_awal_gepok' => 4, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 4],
            
            // AME
            ['jenis_ban' => 'AME ANTISLIP', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'AME BASIC', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'AME PREMIUM', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'AME PREMIUM SERIES (NON JARI)', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'AME WUDHU BASIC', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'AME WUDHU JEMPOL', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'AME TELAPAK', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            
            // BAN SEKOLAH
            ['jenis_ban' => 'BAN SEKOLAH 3 PASANG KSE', 'stok_awal_gepok' => 27, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 27],
            ['jenis_ban' => 'BAN SEKOLAH 3 PASANG KSS', 'stok_awal_gepok' => 39, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 39],
            
            // FATIYA
            ['jenis_ban' => 'FATIYA BASIC (FJB)', 'stok_awal_gepok' => 4, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 4],
            ['jenis_ban' => 'FATIYA MUSLIMAH JEMPOL TELAPAK (FJP-FJT)', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'FATIYA MUSLIMAH WUDHU BASIC (FWD)', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'FATIYA MUSLIMAH WUDHU JEMPOL (FWJ)', 'stok_awal_gepok' => 6, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 6],
            ['jenis_ban' => 'FATIYA MUSLIMAH ANTI SLIP', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'FATIYA MUSLIMAH JEMPOL', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'FATIYA BAN KOTAK COLOUR SERIES', 'stok_awal_gepok' => 42, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 42],
            ['jenis_ban' => 'FATIYA BAN KUBAH', 'stok_awal_gepok' => 4, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 4],
            
            // HAWRA
            ['jenis_ban' => 'HAWRA BASIC', 'stok_awal_gepok' => 27, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 27],
            ['jenis_ban' => 'HAWRA PREMIUM SERIES', 'stok_awal_gepok' => 4, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 4],
            ['jenis_ban' => 'HAWRA LONGSOCK', 'stok_awal_gepok' => 6, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 6],
            ['jenis_ban' => 'HAWRA ANTISLIP', 'stok_awal_gepok' => 4, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 4],
            ['jenis_ban' => 'HAWRA WUDHU', 'stok_awal_gepok' => 5, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 5],
            
            // ILAYYA
            ['jenis_ban' => 'ILAYYA KIDS TELAPAK BAN', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            ['jenis_ban' => 'ILAYYA KIDS JEMPOL BAN', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            ['jenis_ban' => 'ILAYYA BAN ANTI SLIP', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'ILAYYA BAN BASIC', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 1, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'ILAYYA BAN DIRTYFREE (IJT)', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'ILAYYA BAN PREMIUM', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 1, 'stok_akhir_gepok' => 1],
            ['jenis_ban' => 'ILAYYA BAN PREMIUM SIGNATURE', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'ILAYYA BAN WUDHU', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'ILAYYA BAN WUPOL', 'stok_awal_gepok' => 4, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 4],
            ['jenis_ban' => 'ILAYYA IMARA SERIES', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'ILAYYA LONGSOCK', 'stok_awal_gepok' => 5, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 5],
            
            // MY FOOT
            ['jenis_ban' => 'MY FOOT BIRU POLOS', 'stok_awal_gepok' => 68, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 68],
            ['jenis_ban' => 'MY FOOT BIRU TELAPAK', 'stok_awal_gepok' => 31, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 31],
            ['jenis_ban' => 'MY FOOT PUTIH (ME)', 'stok_awal_gepok' => 36, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 36],
            ['jenis_ban' => 'MY FOOT TELAPAK ANTI KOTOR', 'stok_awal_gepok' => 25, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 25],
            
            // NAYLA
            ['jenis_ban' => 'NAYLA 37 - 40 JEMPOL COLOUR SERIES (NJP)', 'stok_awal_gepok' => 56, 'masuk_gepok' => 0, 'keluar_gepok' => 4, 'stok_akhir_gepok' => 56],
            ['jenis_ban' => 'NAYLA BAN ANTI SLIP 37-40', 'stok_awal_gepok' => 24, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 24],
            ['jenis_ban' => 'NAYLA BAN WUDHU', 'stok_awal_gepok' => 39, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 39],
            ['jenis_ban' => 'NAYLA BAN LONGSOCK', 'stok_awal_gepok' => 21, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 21],
            ['jenis_ban' => 'NAYLA MIDLE', 'stok_awal_gepok' => 20, 'masuk_gepok' => 0, 'keluar_gepok' => 3, 'stok_akhir_gepok' => 20],
            ['jenis_ban' => 'NAYLA ONLINE NJA', 'stok_awal_gepok' => 6, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 6],
            ['jenis_ban' => 'NAYLA ONLINE NJP', 'stok_awal_gepok' => 9, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 9],
            ['jenis_ban' => 'NAYLA ONLINE NJT', 'stok_awal_gepok' => 9, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 9],
            ['jenis_ban' => 'NAYLA ONLINE NTC(essential)', 'stok_awal_gepok' => 8, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 8],
            ['jenis_ban' => 'NAYLA ONLINE NWD', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'NAYLA ONLINE NWJ', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'NAYLA SHORT', 'stok_awal_gepok' => 42, 'masuk_gepok' => 0, 'keluar_gepok' => 3, 'stok_akhir_gepok' => 42],
            ['jenis_ban' => 'NEW STARWAIY (KSS)', 'stok_awal_gepok' => 21, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 21],
            
            // PARKER
            ['jenis_ban' => 'PARKER BAMBOO', 'stok_awal_gepok' => 7, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 7],
            ['jenis_ban' => 'PARKER HIDDEN', 'stok_awal_gepok' => 27, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 27],
            ['jenis_ban' => 'PARKER HIDDDEN BANDED 3', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'PARKER HIDDEN SOCK', 'stok_awal_gepok' => 12, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 12],
            ['jenis_ban' => 'PARKER HIDDEN COKELAT', 'stok_awal_gepok' => 35, 'masuk_gepok' => 0, 'keluar_gepok' => 4, 'stok_akhir_gepok' => 35],
            ['jenis_ban' => 'PARKER HIDDEN PUTIH', 'stok_awal_gepok' => 21, 'masuk_gepok' => 0, 'keluar_gepok' => 4, 'stok_akhir_gepok' => 21],
            
            // HANDSOCK SIZE VARIANTS
            // NHJ (NAYLA HANDSOCK JEMPOL)
            ['jenis_ban' => 'NHJ BAN S', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'NHJ BAN M', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'NHJ BAN L', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'NHJ BAN XL', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            
            // NHC (NAYLA HANDSOCK CINCIN)
            ['jenis_ban' => 'NHC BAN S', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'NHC BAN M', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'NHC BAN L', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'NHC BAN XL', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            
            // NHP02 (NAYLA HANDSOCK BASIC POLOS 02)
            ['jenis_ban' => 'NHP02 BAN S', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'NHP02 BAN M', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'NHP02 BAN L', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'NHP02 BAN XL', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            
            // NHP03 (NAYLA HANDSOCK BASIC POLOS 03)
            ['jenis_ban' => 'NHP03 BAN S', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'NHP03 BAN M', 'stok_awal_gepok' => 4, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 4],
            ['jenis_ban' => 'NHP03 BAN L', 'stok_awal_gepok' => 4, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 4],
            ['jenis_ban' => 'NHP03 BAN XL', 'stok_awal_gepok' => 5, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 5],
            
            // NHS (NAYLA HANDSOCK SAMBUNG)
            ['jenis_ban' => 'NHS BAN S', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'NHS BAN M', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'NHS BAN L', 'stok_awal_gepok' => 12, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 12],
            ['jenis_ban' => 'NHS BAN XL', 'stok_awal_gepok' => 11, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 11],
            
            // NHM 02 (NAYLA HANDSOCK MOTIF 02)
            ['jenis_ban' => 'NHM 02 BAN S', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'NHM 02 BAN M', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            ['jenis_ban' => 'NHM 02 BAN L', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            ['jenis_ban' => 'NHM 02 BAN XL', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            
            // NHM 03 (NAYLA HANDSOCK MOTIF 03)
            ['jenis_ban' => 'NHM 03 BAN S', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'NHM 03 BAN M', 'stok_awal_gepok' => 4, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 4],
            ['jenis_ban' => 'NHM 03 BAN L', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'NHM 03 BAN XL', 'stok_awal_gepok' => 4, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 4],
            
            // FHJ (FATIYA HANDSOCK JEMPOL)
            ['jenis_ban' => 'FHJ BAN S', 'stok_awal_gepok' => 4, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 4],
            ['jenis_ban' => 'FHJ BAN M', 'stok_awal_gepok' => 5, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 5],
            ['jenis_ban' => 'FHJ BAN L', 'stok_awal_gepok' => 5, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 5],
            ['jenis_ban' => 'FHJ BAN XL', 'stok_awal_gepok' => 5, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 5],
            
            // FHS 03 (FATIYA HANDSOCK SAMBUNG 03)
            ['jenis_ban' => 'FHS 03 BAN S', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            ['jenis_ban' => 'FHS 03 BAN M', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'FHS 03 BAN L', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'FHS 03 BAN XL', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            
            // FHM (FATIYA HANDSOCK MOTIF)
            ['jenis_ban' => 'FHM BAN S', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'FHM BAN M', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'FHM BAN L', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'FHM BAN XL', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            
            // IHF (ILAYYA HANDSOCK FINGERLESS)
            ['jenis_ban' => 'IHF BAN S', 'stok_awal_gepok' => 8, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 8],
            ['jenis_ban' => 'IHF BAN M', 'stok_awal_gepok' => 8, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 8],
            ['jenis_ban' => 'IHF BAN L', 'stok_awal_gepok' => 6, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 6],
            ['jenis_ban' => 'IHF BAN XL', 'stok_awal_gepok' => 8, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 8],
            
            // IHB (ILAYYA HANDSOCK BASIC)
            ['jenis_ban' => 'IHB BAN S', 'stok_awal_gepok' => 6, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 6],
            ['jenis_ban' => 'IHB BAN M', 'stok_awal_gepok' => 4, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 4],
            ['jenis_ban' => 'IHB BAN L', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'IHB BAN XL', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'IHB BAN S (IZZA)', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'IHB BAN M (IZZA)', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'IHB BAN L (IZZA)', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'IHB BAN XL (IZZA)', 'stok_awal_gepok' => 0, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 0],
            ['jenis_ban' => 'IHB BAN XXL', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            
            // IHC (ILAYYA HANDSOCK CINCIN/LACE)
            ['jenis_ban' => 'IHC BAN S', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            ['jenis_ban' => 'IHC BAN M', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            ['jenis_ban' => 'IHC BAN L', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            ['jenis_ban' => 'IHC BAN XL', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            
            // AHJ02 (AME HANDSOCK JEMPOL 02)
            ['jenis_ban' => 'AHJ02 BAN S', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'AHJ02 BAN M', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'AHJ02 BAN L', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'AHJ02 BAN XL', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            
            // AHJ03 (AME HANDSOCK JEMPOL 03)
            ['jenis_ban' => 'AHJ03 BAN S', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            ['jenis_ban' => 'AHJ03 BAN M', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            ['jenis_ban' => 'AHJ03 BAN L', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            ['jenis_ban' => 'AHJ03 BAN XL', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            
            // AHS02 (AME HANDSOCK SAMBUNG SIKU 02)
            ['jenis_ban' => 'AHS02 BAN S', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'AHS02 BAN M', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'AHS02 BAN L', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            ['jenis_ban' => 'AHS02 BAN XL', 'stok_awal_gepok' => 3, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 3],
            
            // AHS03 (AME HANDSOCK SAMBUNG LENGAN 03)
            ['jenis_ban' => 'AHS03 BAN S', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            ['jenis_ban' => 'AHS03 BAN M', 'stok_awal_gepok' => 1, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 1],
            ['jenis_ban' => 'AHS03 BAN L', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
            ['jenis_ban' => 'AHS03 BAN XL', 'stok_awal_gepok' => 2, 'masuk_gepok' => 0, 'keluar_gepok' => 0, 'stok_akhir_gepok' => 2],
        ];

        // Get master ban IDs
        $masterBans = DB::table('m_ban')->get()->keyBy('jenis_ban');

        // Insert stock detail records
        $detailRecords = [];
        foreach ($stockData as $stock) {
            if (isset($masterBans[$stock['jenis_ban']])) {
                $detailRecords[] = [
                    'header_id' => $headerId,
                    'master_ban_id' => $masterBans[$stock['jenis_ban']]->id,
                    'stok_awal_gepok' => $stock['stok_awal_gepok'],
                    'masuk_gepok' => $stock['masuk_gepok'],
                    'keluar_gepok' => $stock['keluar_gepok'],
                    'stok_akhir_gepok' => $stock['stok_akhir_gepok'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('r_stock_ban_details')->insert($detailRecords);
    }
}