<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StockHangtagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        // Create header record
        $headerId = DB::table('r_stock_hangtag_headers')->insertGetId([
            'tanggal_laporan' => $now->format('Y-m-d'),
            'status' => 'draft',
            'created_by' => 'System',
            'keterangan' => 'Data awal stock hangtag dari Excel',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Stock data from Excel - berdasarkan kolom S.AWAL/GEPOK, IN (IKAT & PCS), OUT (IKAT & PCS)
        $stockData = [
            // ALEA Brand
            ['jenis_hangtag' => 'ALEA KOTAK', 'stok_awal_gepok' => 68, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ALEA INNER HIJAB', 'stok_awal_gepok' => 13, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ZIPPER LOCK ALEA', 'stok_awal_gepok' => 14, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            
            // AME Brand
            ['jenis_hangtag' => 'AME', 'stok_awal_gepok' => 31, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'AME KIDS', 'stok_awal_gepok' => 3, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            
            // FATIYA Brand
            ['jenis_hangtag' => 'FATIYA 3 SAYAP (MUSLIM JARI)', 'stok_awal_gepok' => 180, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'FATIYA 3 SAYAP (MUSLIM STOCKING)', 'stok_awal_gepok' => 142, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'FATIYA HANGTAG (DESAIN BARU)', 'stok_awal_gepok' => 19, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'FATIYA HANGTAG FJT,FJP,FWJ,FWD', 'stok_awal_gepok' => 18, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'FATIYA KOTAK COLOUR SERIES', 'stok_awal_gepok' => 111, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'FATIYA KUBAH EMAS', 'stok_awal_gepok' => 9, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'FATIYA NISAN', 'stok_awal_gepok' => 21, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'FATIYA PANJANG COLOUR SERIES', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'FATIYA SAYAP', 'stok_awal_gepok' => 9, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'FATIYA HANDSOCK (DESAIN BARU)', 'stok_awal_gepok' => 31, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 2, 'keluar_pcs' => 250],
            ['jenis_hangtag' => 'FATIYA PACKAGING CIPUT SINGLE', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'FATIYA PACKAGING CIPUT DOUBLE', 'stok_awal_gepok' => 19, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ZIPPER LOCK FATIYA', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            
            // PARKER Brand
            ['jenis_hangtag' => 'HANGTAG PARKER BAMBOO', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'HANGTAG PARKER HIDDEN SOCKS', 'stok_awal_gepok' => 7, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'HANGTAG PARKER MID CALF SOCKS', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'HANGTAG PARKER QUARTER SOCKS', 'stok_awal_gepok' => 8, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 5, 'keluar_pcs' => 1000],
            
            // HAWRA Brand
            ['jenis_hangtag' => 'HAWRA', 'stok_awal_gepok' => 12, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'PACKAGING PREMIUM HANDSOCK', 'stok_awal_gepok' => 15, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'HAWRA STIKER ANTI SLIP', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'HAWRA STIKER STOCKING JARI', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            
            // ILAYYA Brand
            ['jenis_hangtag' => 'ILAYYA HANGTAG ANTI SLIP', 'stok_awal_gepok' => 3, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ILAYYA HANGTAG PREMIUM', 'stok_awal_gepok' => 5, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 1, 'keluar_pcs' => 200],
            ['jenis_hangtag' => 'ILAYYA HANGTAG PREMIUM SIGNATURE', 'stok_awal_gepok' => 3, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ILAYYA HANGTAG WUDHU', 'stok_awal_gepok' => 14, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ILAYYA HANGTAG WUPOL', 'stok_awal_gepok' => 3, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ILAYYA HANGTAG DIRTYFREE (IJT)', 'stok_awal_gepok' => 3, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ILAYYA LONGSOCK', 'stok_awal_gepok' => 4, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ILAYYA IMARA SERIES', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ILAYYA SOCK MUSLIMAH KIDS', 'stok_awal_gepok' => 1, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ILAYYA THANK YOU CARD IZZA', 'stok_awal_gepok' => 5, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ILAYYA THANK YOU CARD BASIC PENDEK', 'stok_awal_gepok' => 4, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ILAYYA THANK YOU CARD ILMA', 'stok_awal_gepok' => 2, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 2, 'keluar_pcs' => 250],
            ['jenis_hangtag' => 'ILAYYA THANK YOU CARD CINCIN PENDEK', 'stok_awal_gepok' => 4, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ILAYYA THANK YOU CARD JEMPOL PANJANG', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            
            // ISOCK Brand
            ['jenis_hangtag' => 'ISOCK SCHOOL', 'stok_awal_gepok' => 47, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SD', 'stok_awal_gepok' => 9, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 6, 'keluar_pcs' => 3750],
            ['jenis_hangtag' => 'SMP', 'stok_awal_gepok' => 24, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SMA', 'stok_awal_gepok' => 20, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            
            // MY FOOT Brand
            ['jenis_hangtag' => 'MY FOOT BIRU', 'stok_awal_gepok' => 7, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 5, 'keluar_pcs' => 1250],
            ['jenis_hangtag' => 'MY FOOT PRAMUKA', 'stok_awal_gepok' => 25, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'MY FOOT PUTIH', 'stok_awal_gepok' => 125, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 10, 'keluar_pcs' => 3000],
            
            // NAYLA Brand
            ['jenis_hangtag' => 'NAYLA KIDS', 'stok_awal_gepok' => 5, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'NAYLA KOTAK PREMIUM COLOUR SERIES', 'stok_awal_gepok' => 50, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 20, 'keluar_pcs' => 5000],
            ['jenis_hangtag' => 'NAYLA KOTAK UNGU', 'stok_awal_gepok' => 95, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 11, 'keluar_pcs' => 2750],
            ['jenis_hangtag' => 'NAYLA HANDSOCK SAMBUNG,MOTIF,POLOS', 'stok_awal_gepok' => 26, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 7, 'keluar_pcs' => 1750],
            ['jenis_hangtag' => 'NAYLA HANDSOCK JEMPOL', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'NAYLA HANDSOCK CINCIN', 'stok_awal_gepok' => 3, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'NAYLA ONLINE NJA', 'stok_awal_gepok' => 5, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'NAYLA ONLINE NJP', 'stok_awal_gepok' => 3, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 1, 'keluar_pcs' => 200],
            ['jenis_hangtag' => 'NAYLA ONLINE NJT', 'stok_awal_gepok' => 4, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'NAYLA ONLINE NWD', 'stok_awal_gepok' => 5, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'NAYLA ONLINE NWJ', 'stok_awal_gepok' => 4, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'NEW STAIRWAY', 'stok_awal_gepok' => 9, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            
            // PARKER Brand (Additional)
            ['jenis_hangtag' => 'PARKER BAMBOO BANDED 3 BARU', 'stok_awal_gepok' => 10, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'PARKER MAN SOCK 3 BARU', 'stok_awal_gepok' => 25, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'PARKER HIDDEN BANDED 3', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'PARKER COKELAT', 'stok_awal_gepok' => 150, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 7, 'keluar_pcs' => 1400],
            ['jenis_hangtag' => 'PARKER PUTIH', 'stok_awal_gepok' => 54, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 5, 'keluar_pcs' => 1500],
            
            // SALMA Brand
            ['jenis_hangtag' => 'SALMA KOTAK COLOUR CERIES', 'stok_awal_gepok' => 6, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SALMA ONLINE TELAPAK POLOS', 'stok_awal_gepok' => 14, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SALMA ONLINE POLOS', 'stok_awal_gepok' => 2, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SALMA ONLINE JEMPOL', 'stok_awal_gepok' => 14, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SALMA ONLINE HANDSOCK JEMPOL', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SALMA ONLINE HANDSOCK SAMBUNG', 'stok_awal_gepok' => 8, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 2, 'keluar_pcs' => 100],
            ['jenis_hangtag' => 'SALMA ONLINE ANTISLIP', 'stok_awal_gepok' => 13, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SALMA ONLINE WUDHU JEMPOL', 'stok_awal_gepok' => 10, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SALMA ONLINE WUDHU BASIC', 'stok_awal_gepok' => 10, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SALMA CIPUT POLOS', 'stok_awal_gepok' => 6, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SALMA CIPUT TALI', 'stok_awal_gepok' => 6, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'ZIPPER LOCK SALMA', 'stok_awal_gepok' => 2, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 5, 'keluar_pcs' => 250],
            ['jenis_hangtag' => 'SALMA PANJANG', 'stok_awal_gepok' => 166, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SALMA PANJANG COLOUR SERIES', 'stok_awal_gepok' => 38, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SALMA SAYAP', 'stok_awal_gepok' => 77, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            
            // SCHOOL Brand
            ['jenis_hangtag' => 'SCHOOL STAIRWAY', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SCHOOL STAIRWAY BARU', 'stok_awal_gepok' => 13, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SEKOLAH 3 PASANG KSE', 'stok_awal_gepok' => 8, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'STAIRWAY CASUAL BIRU BARU', 'stok_awal_gepok' => 111, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'STARWAY 3', 'stok_awal_gepok' => 2, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'STARWAY 3 SAYAP', 'stok_awal_gepok' => 5, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            
            // SPORT Brand
            ['jenis_hangtag' => 'WA', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SP WA 09', 'stok_awal_gepok' => 0, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SP WA 200', 'stok_awal_gepok' => 10, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SP WA 202', 'stok_awal_gepok' => 4, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'SP WA 201', 'stok_awal_gepok' => 4, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
            ['jenis_hangtag' => 'WA KONTER', 'stok_awal_gepok' => 4, 'masuk_ikat' => 0, 'masuk_pcs' => 0, 'keluar_ikat' => 0, 'keluar_pcs' => 0],
        ];

        // Get master hangtag IDs
        $masterHangtags = DB::table('m_hantag')->get()->keyBy('jenis_hangtag');

        // Insert stock detail records
        $detailRecords = [];
        foreach ($stockData as $stock) {
            if (isset($masterHangtags[$stock['jenis_hangtag']])) {
                $masterHangtag = $masterHangtags[$stock['jenis_hangtag']];
                
                // Calculate masuk_gepok from masuk_ikat and masuk_pcs
                $masuk_gepok = 0;
                if ($stock['masuk_ikat'] > 0 || $stock['masuk_pcs'] > 0) {
                    $total_masuk_pcs = ($stock['masuk_ikat'] * $masterHangtag->isi_per_gepok) + $stock['masuk_pcs'];
                    $masuk_gepok = ceil($total_masuk_pcs / $masterHangtag->isi_per_gepok);
                }
                
                // Calculate keluar_gepok from keluar_ikat and keluar_pcs
                $keluar_gepok = 0;
                if ($stock['keluar_ikat'] > 0 || $stock['keluar_pcs'] > 0) {
                    $total_keluar_pcs = ($stock['keluar_ikat'] * $masterHangtag->isi_per_gepok) + $stock['keluar_pcs'];
                    $keluar_gepok = ceil($total_keluar_pcs / $masterHangtag->isi_per_gepok);
                }
                
                // Calculate stok_akhir_gepok
                $stok_akhir_gepok = $stock['stok_awal_gepok'] + $masuk_gepok - $keluar_gepok;
                
                $detailRecords[] = [
                    'header_id' => $headerId,
                    'master_hangtag_id' => $masterHangtag->id,
                    'stok_awal_gepok' => $stock['stok_awal_gepok'],
                    'masuk_gepok' => $masuk_gepok,
                    'keluar_gepok' => $keluar_gepok,
                    'stok_akhir_gepok' => $stok_akhir_gepok,
                    'kumulatif_masuk' => $masuk_gepok,
                    'kumulatif_keluar' => $keluar_gepok,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('r_stock_hangtag_details')->insert($detailRecords);
    }
}