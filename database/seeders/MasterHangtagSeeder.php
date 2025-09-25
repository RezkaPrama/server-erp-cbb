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
            // ALEA Brand
            ['brand' => 'ALEA', 'jenis_hangtag' => 'ALEA KOTAK', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'ALEA', 'jenis_hangtag' => 'ALEA INNER HIJAB', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => 'PACKAGING'],
            ['brand' => 'ALEA', 'jenis_hangtag' => 'ZIPPER LOCK ALEA', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => null],
            
            // AME Brand
            ['brand' => 'AME', 'jenis_hangtag' => 'AME', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'AME', 'jenis_hangtag' => 'AME KIDS', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => null],
            
            // FATIYA Brand
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA 3 SAYAP (MUSLIM JARI)', 'kode' => null, 'isi_per_gepok' => 242, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA 3 SAYAP (MUSLIM STOCKING)', 'kode' => null, 'isi_per_gepok' => 243, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA HANGTAG (DESAIN BARU)', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => 'ONLINE'],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA HANGTAG FJT,FJP,FWJ,FWD', 'kode' => null, 'isi_per_gepok' => 150, 'min_stock' => null, 'keterangan' => 'ONLINE'],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA KOTAK COLOUR SERIES', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => 'KLP3-KLW3'],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA KUBAH EMAS', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => 'SP-KNJ3'],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA NISAN', 'kode' => null, 'isi_per_gepok' => 232, 'min_stock' => null, 'keterangan' => 'KLG3-KLW3'],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA PANJANG COLOUR SERIES', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA SAYAP', 'kode' => null, 'isi_per_gepok' => 233, 'min_stock' => null, 'keterangan' => 'KLG3-KLW3'],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA HANDSOCK (DESAIN BARU)', 'kode' => null, 'isi_per_gepok' => 125, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA PACKAGING CIPUT SINGLE', 'kode' => null, 'isi_per_gepok' => 25, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'FATIYA PACKAGING CIPUT DOUBLE', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_hangtag' => 'ZIPPER LOCK FATIYA', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => null],
            
            // PARKER Brand
            ['brand' => 'PARKER', 'jenis_hangtag' => 'HANGTAG PARKER BAMBOO', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'PARKER', 'jenis_hangtag' => 'HANGTAG PARKER HIDDEN SOCKS', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => 'Q-PSH'],
            ['brand' => 'PARKER', 'jenis_hangtag' => 'HANGTAG PARKER MID CALF SOCKS', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => 'Q-PSM'],
            ['brand' => 'PARKER', 'jenis_hangtag' => 'HANGTAG PARKER QUARTER SOCKS', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => 'Q-PSQ'],
            
            // HAWRA Brand
            ['brand' => 'HAWRA', 'jenis_hangtag' => 'HAWRA', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => 'HJP,HJB'],
            ['brand' => 'HAWRA', 'jenis_hangtag' => 'PACKAGING PREMIUM HANDSOCK', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'HAWRA', 'jenis_hangtag' => 'HAWRA STIKER ANTI SLIP', 'kode' => null, 'isi_per_gepok' => 150, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'HAWRA', 'jenis_hangtag' => 'HAWRA STIKER STOCKING JARI', 'kode' => null, 'isi_per_gepok' => 150, 'min_stock' => null, 'keterangan' => null],
            
            // ILAYYA Brand
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA HANGTAG ANTI SLIP', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA HANGTAG PREMIUM', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA HANGTAG PREMIUM SIGNATURE', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA HANGTAG WUDHU', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA HANGTAG WUPOL', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA HANGTAG DIRTYFREE (IJT)', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA LONGSOCK', 'kode' => null, 'isi_per_gepok' => 150, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA IMARA SERIES', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA SOCK MUSLIMAH KIDS', 'kode' => null, 'isi_per_gepok' => 100, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA THANK YOU CARD IZZA', 'kode' => null, 'isi_per_gepok' => 150, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA THANK YOU CARD BASIC PENDEK', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA THANK YOU CARD ILMA', 'kode' => null, 'isi_per_gepok' => 125, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA THANK YOU CARD CINCIN PENDEK', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_hangtag' => 'ILAYYA THANK YOU CARD JEMPOL PANJANG', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => null],
            
            // ISOCK Brand
            ['brand' => 'ISOCK', 'jenis_hangtag' => 'ISOCK SCHOOL', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => 'MALAYSIA'],
            ['brand' => 'ISOCK', 'jenis_hangtag' => 'SD', 'kode' => null, 'isi_per_gepok' => 625, 'min_stock' => 54, 'keterangan' => null],
            ['brand' => 'ISOCK', 'jenis_hangtag' => 'SMP', 'kode' => null, 'isi_per_gepok' => 625, 'min_stock' => 54, 'keterangan' => null],
            ['brand' => 'ISOCK', 'jenis_hangtag' => 'SMA', 'kode' => null, 'isi_per_gepok' => 625, 'min_stock' => 54, 'keterangan' => null],
            
            // MY FOOT Brand
            ['brand' => 'MY FOOT', 'jenis_hangtag' => 'MY FOOT BIRU', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 134, 'keterangan' => 'MP&MT'],
            ['brand' => 'MY FOOT', 'jenis_hangtag' => 'MY FOOT PRAMUKA', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 168, 'keterangan' => null],
            ['brand' => 'MY FOOT', 'jenis_hangtag' => 'MY FOOT PUTIH', 'kode' => null, 'isi_per_gepok' => 300, 'min_stock' => 112, 'keterangan' => 'ME'],
            
            // NAYLA Brand
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA KIDS', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA KOTAK PREMIUM COLOUR SERIES', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 134, 'keterangan' => 'NJP-NJA-NWD-NJT-NWJ'],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA KOTAK UNGU', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 134, 'keterangan' => 'NTC'],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA HANDSOCK SAMBUNG,MOTIF,POLOS', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => 'NHS, NHP, NHM'],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA HANDSOCK JEMPOL', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => 'NHJ'],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA HANDSOCK CINCIN', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => 'NHC'],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA ONLINE NJA', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => 'ONLINE'],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA ONLINE NJP', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA ONLINE NJT', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA ONLINE NWD', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NAYLA ONLINE NWJ', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_hangtag' => 'NEW STAIRWAY', 'kode' => null, 'isi_per_gepok' => 300, 'min_stock' => null, 'keterangan' => 'KSS'],
            
            // PARKER Brand (Additional)
            ['brand' => 'PARKER', 'jenis_hangtag' => 'PARKER BAMBOO BANDED 3 BARU', 'kode' => null, 'isi_per_gepok' => 100, 'min_stock' => null, 'keterangan' => 'PESANAN BAMBO'],
            ['brand' => 'PARKER', 'jenis_hangtag' => 'PARKER MAN SOCK 3 BARU', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => 'SP-PKB3/SP-PKM3'],
            ['brand' => 'PARKER', 'jenis_hangtag' => 'PARKER HIDDEN BANDED 3', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => 'SP-PKM H (BS PSH)'],
            ['brand' => 'PARKER', 'jenis_hangtag' => 'PARKER COKELAT', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 168, 'keterangan' => 'COKELAT'],
            ['brand' => 'PARKER', 'jenis_hangtag' => 'PARKER PUTIH', 'kode' => null, 'isi_per_gepok' => 300, 'min_stock' => 112, 'keterangan' => 'PUTIH'],
            
            // SALMA Brand
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA KOTAK COLOUR CERIES', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE TELAPAK POLOS', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => 'PACKAGING'],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE POLOS', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => 'STP'],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE JEMPOL', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => 'SJP'],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE HANDSOCK JEMPOL', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => 'PACKAGING'],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE HANDSOCK SAMBUNG', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => 'PACKAGING'],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE ANTISLIP', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => 'PACKAGING'],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE WUDHU JEMPOL', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => 'SWJ'],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA ONLINE WUDHU BASIC', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => 'SWD'],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA CIPUT POLOS', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA CIPUT TALI', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'ZIPPER LOCK SALMA', 'kode' => null, 'isi_per_gepok' => 50, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA PANJANG', 'kode' => null, 'isi_per_gepok' => 228, 'min_stock' => null, 'keterangan' => 'LP3-LW3'],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA PANJANG COLOUR SERIES', 'kode' => null, 'isi_per_gepok' => 249, 'min_stock' => null, 'keterangan' => null],
            ['brand' => 'SALMA', 'jenis_hangtag' => 'SALMA SAYAP', 'kode' => null, 'isi_per_gepok' => 229, 'min_stock' => null, 'keterangan' => 'LG3'],
            
            // SCHOOL Brand
            ['brand' => 'SCHOOL', 'jenis_hangtag' => 'SCHOOL STAIRWAY', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => 'SE'],
            ['brand' => 'SCHOOL', 'jenis_hangtag' => 'SCHOOL STAIRWAY BARU', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => 'KSS-MIX'],
            ['brand' => 'SCHOOL', 'jenis_hangtag' => 'SEKOLAH 3 PASANG KSE', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => 'SP-KSE'],
            ['brand' => 'SCHOOL', 'jenis_hangtag' => 'STAIRWAY CASUAL BIRU BARU', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => 'SP-KSC'],
            ['brand' => 'SCHOOL', 'jenis_hangtag' => 'STARWAY 3', 'kode' => null, 'isi_per_gepok' => 205, 'min_stock' => null, 'keterangan' => 'USK-MX'],
            ['brand' => 'SCHOOL', 'jenis_hangtag' => 'STARWAY 3 SAYAP', 'kode' => null, 'isi_per_gepok' => 241, 'min_stock' => null, 'keterangan' => null],
            
            // SPORT Brand
            ['brand' => 'SPORT', 'jenis_hangtag' => 'WA', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 134, 'keterangan' => 'WA2'],
            ['brand' => 'SPORT', 'jenis_hangtag' => 'SP WA 09', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => 'HIDDEN'],
            ['brand' => 'SPORT', 'jenis_hangtag' => 'SP WA 200', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => 'SNEAKER'],
            ['brand' => 'SPORT', 'jenis_hangtag' => 'SP WA 202', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => 'QUARTER'],
            ['brand' => 'SPORT', 'jenis_hangtag' => 'SP WA 201', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => null, 'keterangan' => 'MEDIUM'],
            ['brand' => 'SPORT', 'jenis_hangtag' => 'WA KONTER', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => null, 'keterangan' => 'KWA'],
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