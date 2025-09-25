<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterHangtagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        $hangtagData = [
            ['brand' => 'ALEA', 'jenis_hangtag' => 'ALEA KOTAK', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'ALEA', 'jenis_hangtag' => 'ALEA INNER HIJAB', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => 5, 'keterangan' => 'PACKAGING'],
            ['brand' => 'ALEA', 'jenis_hangtag' => 'ZIPPER LOCK ALEA', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => 5, 'keterangan' => null],
            
            ['brand' => 'AME', 'jenis_hangtag' => 'AME', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 8, 'keterangan' => null],
            ['brand' => 'AME', 'jenis_hangtag' => 'AME KIDS', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 5, 'keterangan' => null],
            
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA 3 SAYAP (MUSLIM JARI)', 'kode' => null, 'isi_per_gepok' => 242, 'min_stock' => 20, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA 3 SAYAP (MUSLIM STOCKING)', 'kode' => null, 'isi_per_gepok' => 243, 'min_stock' => 20, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA HANGTAG (DESAIN BARU)', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 8, 'keterangan' => 'ONLINE'],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA HANGTAG FJT,FJP,FWJ,FWD', 'kode' => null, 'isi_per_gepok' => 150, 'min_stock' => 8, 'keterangan' => 'ONLINE'],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA KOTAK COLOUR SERIES', 'kode' => 'KLP3-KLW3', 'isi_per_gepok' => 250, 'min_stock' => 15, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA KUBAH EMAS', 'kode' => 'SP-KNJ3', 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA NISAN', 'kode' => 'KLG3-KLW3', 'isi_per_gepok' => 232, 'min_stock' => 8, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA PANJANG COLOUR SERIES', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA SAYAP', 'kode' => 'KLG3-KLW3', 'isi_per_gepok' => 233, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA HANDSOCK (DESAIN BARU)', 'kode' => null, 'isi_per_gepok' => 125, 'min_stock' => 8, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA PACKAGING CIPUT SINGLE', 'kode' => null, 'isi_per_gepok' => 25, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA PACKAGING CIPUT DOUBLE', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'ZIPPER LOCK FATIYA', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => 0, 'keterangan' => null],
            
            ['brand' => 'PARKER', 'jenis_hangtag' => 'HANGTAG PARKER BAMBOO', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'PARKER', 'jenis_hangtag' => 'HANGTAG PARKER HIDDEN SOCKS', 'kode' => 'Q-PSH', 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'PARKER', 'jenis_hangtag' => 'HANGTAG PARKER MID CALF SOCKS', 'kode' => 'Q-PSM', 'isi_per_gepok' => 200, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'PARKER', 'jenis_hangtag' => 'HANGTAG PARKER QUARTER SOCKS', 'kode' => 'Q-PSQ', 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            
            ['brand' => 'HAWRA', 'jenis_hangtag' => 'HAWRA', 'kode' => 'HJP,HJB', 'isi_per_gepok' => 250, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'HAWRA', 'jenis_hangtag' => 'PACKAGING PREMIUM HANDSOCK', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'HAWRA', 'jenis_hangtag' => 'HAWRA STIKER ANTI SLIP', 'kode' => null, 'isi_per_gepok' => 150, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'HAWRA', 'jenis_hangtag' => 'HAWRA STIKER STOCKING JARI', 'kode' => null, 'isi_per_gepok' => 150, 'min_stock' => 0, 'keterangan' => null],
            
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA HANGTAG ANTI SLIP', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA HANGTAG PREMIUM', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA HANGTAG PREMIUM SIGNATURE', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA HANGTAG WUDHU', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 8, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA HANGTAG WUPOL', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA HANGTAG DIRTYFREE (IJT)', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA LONGSOCK', 'kode' => null, 'isi_per_gepok' => 150, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA IMARA SERIES', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA SOCK MUSLIMAH KIDS', 'kode' => null, 'isi_per_gepok' => 100, 'min_stock' => 2, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA THANK YOU CARD IZZA', 'kode' => null, 'isi_per_gepok' => 150, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA THANK YOU CARD BASIC PENDEK', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA THANK YOU CARD ILMA', 'kode' => null, 'isi_per_gepok' => 125, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA THANK YOU CARD CINCIN PENDEK', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA THANK YOU CARD JEMPOL PANJANG', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 0, 'keterangan' => null],
            
            ['brand' => 'ISOCK', 'jenis_hangtag' => 'ISOCK SCHOOL', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 15, 'keterangan' => 'MALAYSIA'],
            ['brand' => 'ISOCK', 'jenis_hangtag' => 'SD', 'kode' => null, 'isi_per_gepok' => 625, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'ISOCK', 'jenis_hangtag' => 'SMP', 'kode' => null, 'isi_per_gepok' => 625, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'ISOCK', 'jenis_hangtag' => 'SMA', 'kode' => null, 'isi_per_gepok' => 625, 'min_stock' => 8, 'keterangan' => null],
            
            ['brand' => 'MY FOOT', 'jenis_hangtag' => 'MY FOOT BIRU', 'kode' => 'MP&MT', 'isi_per_gepok' => 250, 'min_stock' => 8, 'keterangan' => null],
            ['brand' => 'MY FOOT', 'jenis_hangtag' => 'MY FOOT PRAMUKA', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 8, 'keterangan' => null],
            ['brand' => 'MY FOOT', 'jenis_hangtag' => 'MY FOOT PUTIH', 'kode' => 'ME', 'isi_per_gepok' => 300, 'min_stock' => 12, 'keterangan' => null],
            
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA KIDS', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA KOTAK PREMIUM COLOUR SERIES', 'kode' => 'NJP-NJA-NWD-NJT-NWJ', 'isi_per_gepok' => 250, 'min_stock' => 15, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA KOTAK UNGU', 'kode' => 'NTC', 'isi_per_gepok' => 250, 'min_stock' => 15, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA HANDSOCK SAMBUNG,MOTIF,POLOS', 'kode' => 'NHS, NHP, NHM', 'isi_per_gepok' => 250, 'min_stock' => 12, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA HANDSOCK JEMPOL', 'kode' => 'NHJ', 'isi_per_gepok' => 200, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA HANDSOCK CINCIN', 'kode' => 'NHC', 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA ONLINE NJA', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 0, 'keterangan' => 'ONLINE'],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA ONLINE NJP', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA ONLINE NJT', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA ONLINE NWD', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA ONLINE NWJ', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NEW STAIRWAY', 'kode' => 'KSS', 'isi_per_gepok' => 300, 'min_stock' => 5, 'keterangan' => null],
            
            ['brand' => 'PARKER', 'jenis_hangtag' => 'PARKER BAMBOO BANDED 3 BARU', 'kode' => null, 'isi_per_gepok' => 100, 'min_stock' => 5, 'keterangan' => 'PESANAN BAMBO'],
            ['brand' => 'PARKER', 'jenis_hangtag' => 'PARKER MAN SOCK 3 BARU', 'kode' => 'SP-PKB3/SP-PKM3', 'isi_per_gepok' => 200, 'min_stock' => 8, 'keterangan' => null],
            ['brand' => 'PARKER', 'jenis_hangtag' => 'PARKER HIDDEN BANDED 3', 'kode' => 'SP-PKM H (BS PSH)', 'isi_per_gepok' => 200, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'PARKER', 'jenis_hangtag' => 'PARKER COKELAT', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 20, 'keterangan' => 'CASUAL DAILY ACTIVITY'],
            ['brand' => 'PARKER', 'jenis_hangtag' => 'PARKER PUTIH', 'kode' => null, 'isi_per_gepok' => 300, 'min_stock' => 15, 'keterangan' => 'ESSENTIALS (BUSINESS ACTIVITIES)'],
            
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA KOTAK COLOUR CERIES', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE TELAPAK POLOS', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => 5, 'keterangan' => 'PACKAGING'],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE POLOS', 'kode' => 'STP', 'isi_per_gepok' => 50, 'min_stock' => 2, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE JEMPOL', 'kode' => 'SJP', 'isi_per_gepok' => 50, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE HANDSOCK JEMPOL', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => 0, 'keterangan' => 'PACKAGING'],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE HANDSOCK SAMBUNG', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => 5, 'keterangan' => 'PACKAGING'],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE ANTISLIP', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => 5, 'keterangan' => 'PACKAGING'],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE WUDHU JEMPOL', 'kode' => 'SWJ', 'isi_per_gepok' => 50, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE WUDHU BASIC', 'kode' => 'SWD', 'isi_per_gepok' => 50, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA CIPUT POLOS', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA CIPUT TALI', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'ZIPPER LOCK SALMA', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA PANJANG', 'kode' => 'LP3-LW3', 'isi_per_gepok' => 228, 'min_stock' => 20, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA PANJANG COLOUR SERIES', 'kode' => null, 'isi_per_gepok' => 249, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA SAYAP', 'kode' => 'LG3', 'isi_per_gepok' => 229, 'min_stock' => 15, 'keterangan' => null],
            
            ['brand' => 'SCHOOL', 'jenis_hangtag' => 'SCHOOL STAIRWAY', 'kode' => 'SE', 'isi_per_gepok' => 250, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'SCHOOL', 'jenis_hangtag' => 'SCHOOL STAIRWAY BARU', 'kode' => 'KSS-MIX', 'isi_per_gepok' => 250, 'min_stock' => 8, 'keterangan' => null],
            ['brand' => 'SCHOOL', 'jenis_hangtag' => 'SEKOLAH 3 PASANG KSE', 'kode' => 'SP-KSE', 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'SCHOOL', 'jenis_hangtag' => 'STAIRWAY CASUAL BIRU BARU', 'kode' => 'SP-KSC', 'isi_per_gepok' => 200, 'min_stock' => 15, 'keterangan' => null],
            ['brand' => 'SCHOOL', 'jenis_hangtag' => 'STARWAY 3', 'kode' => 'USK-MX', 'isi_per_gepok' => 205, 'min_stock' => 2, 'keterangan' => null],
            ['brand' => 'SCHOOL', 'jenis_hangtag' => 'STARWAY 3 SAYAP', 'kode' => null, 'isi_per_gepok' => 241, 'min_stock' => 5, 'keterangan' => null],
            
            ['brand' => 'SPORT', 'jenis_hangtag' => 'WA', 'kode' => 'WA2', 'isi_per_gepok' => 250, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'SPORT', 'jenis_hangtag' => 'WA 09', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'SPORT', 'jenis_hangtag' => 'WA 200', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'SPORT', 'jenis_hangtag' => 'WA 202', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'SPORT', 'jenis_hangtag' => 'WA 201', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'SPORT', 'jenis_hangtag' => 'WA KONTER', 'kode' => 'KWA', 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
        ];

        // Add timestamps to each record
        foreach ($hangtagData as &$record) {
            $record['created_at'] = $now;
            $record['updated_at'] = $now;
            $record['is_active'] = 1;
        }

        DB::table('m_hantag')->insert($hangtagData);
    }
}