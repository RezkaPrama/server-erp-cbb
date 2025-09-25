<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterBanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        $banData = [
            // ISOCK
            ['brand' => 'ISOCK', 'jenis_ban' => 'ISOCK MUSLIM (IMJ)', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'ISOCK', 'jenis_ban' => 'ISOCK SD PANJANG 33-35', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => '168'],
            ['brand' => 'ISOCK', 'jenis_ban' => 'ISOCK SD PANJANG 35-37', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => '168'],
            ['brand' => 'ISOCK', 'jenis_ban' => 'ISOCK SD PENDEK 33-35', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => '168'],
            ['brand' => 'ISOCK', 'jenis_ban' => 'ISOCK SD PENDEK 35-37', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => '168'],
            ['brand' => 'ISOCK', 'jenis_ban' => 'ISOCK SMP PANJANG', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 3, 'keterangan' => '134'],
            ['brand' => 'ISOCK', 'jenis_ban' => 'ISOCK SMP PENDEK', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 3, 'keterangan' => '134'],
            ['brand' => 'ISOCK', 'jenis_ban' => 'ISOCK SMA PANJANG', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 3, 'keterangan' => '134'],
            ['brand' => 'ISOCK', 'jenis_ban' => 'ISOCK SMA PENDEK', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 3, 'keterangan' => '134'],
            
            // AME
            ['brand' => 'AME', 'jenis_ban' => 'AME ANTISLIP', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 2, 'keterangan' => null],
            ['brand' => 'AME', 'jenis_ban' => 'AME BASIC', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 2, 'keterangan' => null],
            ['brand' => 'AME', 'jenis_ban' => 'AME PREMIUM', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 2, 'keterangan' => null],
            ['brand' => 'AME', 'jenis_ban' => 'AME PREMIUM SERIES (NON JARI)', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 2, 'keterangan' => null],
            ['brand' => 'AME', 'jenis_ban' => 'AME WUDHU BASIC', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 2, 'keterangan' => null],
            ['brand' => 'AME', 'jenis_ban' => 'AME WUDHU JEMPOL', 'kode' => null, 'isi_per_gepok' => 150, 'min_stock' => 2, 'keterangan' => null],
            ['brand' => 'AME', 'jenis_ban' => 'AME TELAPAK', 'kode' => null, 'isi_per_gepok' => 150, 'min_stock' => 0, 'keterangan' => null],
            
            // BAN SEKOLAH
            ['brand' => 'SCHOOL', 'jenis_ban' => 'BAN SEKOLAH 3 PASANG KSE', 'kode' => 'SP-KSE', 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'SCHOOL', 'jenis_ban' => 'BAN SEKOLAH 3 PASANG KSS', 'kode' => 'SP-KSS MIX', 'isi_per_gepok' => 250, 'min_stock' => 8, 'keterangan' => null],
            
            // FATIYA
            ['brand' => 'FATIYA', 'jenis_ban' => 'FATIYA BASIC (FJB)', 'kode' => null, 'isi_per_gepok' => 500, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FATIYA MUSLIMAH JEMPOL TELAPAK (FJP-FJT)', 'kode' => null, 'isi_per_gepok' => 500, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FATIYA MUSLIMAH WUDHU BASIC (FWD)', 'kode' => null, 'isi_per_gepok' => 500, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FATIYA MUSLIMAH WUDHU JEMPOL (FWJ)', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FATIYA MUSLIMAH ANTI SLIP', 'kode' => 'FJA', 'isi_per_gepok' => 250, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FATIYA MUSLIMAH JEMPOL', 'kode' => null, 'isi_per_gepok' => 500, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FATIYA BAN KOTAK COLOUR SERIES', 'kode' => 'KNJP,KNJA,KNTP,KNPT', 'isi_per_gepok' => 708, 'min_stock' => 20, 'keterangan' => null],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FATIYA BAN KUBAH', 'kode' => 'SP-KNJ', 'isi_per_gepok' => 250, 'min_stock' => 3, 'keterangan' => null],
            
            // HAWRA
            ['brand' => 'HAWRA', 'jenis_ban' => 'HAWRA BASIC', 'kode' => 'HJB', 'isi_per_gepok' => 250, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'HAWRA', 'jenis_ban' => 'HAWRA PREMIUM SERIES', 'kode' => 'HJP', 'isi_per_gepok' => 500, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'HAWRA', 'jenis_ban' => 'HAWRA LONGSOCK', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'HAWRA', 'jenis_ban' => 'HAWRA ANTISLIP', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'HAWRA', 'jenis_ban' => 'HAWRA WUDHU', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 3, 'keterangan' => null],
            
            // ILAYYA
            ['brand' => 'ILAYYA', 'jenis_ban' => 'ILAYYA KIDS TELAPAK BAN', 'kode' => 'IKT', 'isi_per_gepok' => 50, 'min_stock' => 1, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'ILAYYA KIDS JEMPOL BAN', 'kode' => 'IKJ', 'isi_per_gepok' => 50, 'min_stock' => 1, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'ILAYYA BAN ANTI SLIP', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'ILAYYA BAN BASIC', 'kode' => '102', 'isi_per_gepok' => 200, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'ILAYYA BAN DIRTYFREE (IJT)', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 2, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'ILAYYA BAN PREMIUM', 'kode' => '40', 'isi_per_gepok' => 200, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'ILAYYA BAN PREMIUM SIGNATURE', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'ILAYYA BAN WUDHU', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'ILAYYA BAN WUPOL', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'ILAYYA IMARA SERIES', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'ILAYYA LONGSOCK', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 3, 'keterangan' => null],
            
            // MY FOOT
            ['brand' => 'MY FOOT', 'jenis_ban' => 'MY FOOT BIRU POLOS', 'kode' => 'MP', 'isi_per_gepok' => 788, 'min_stock' => 43, 'keterangan' => null],
            ['brand' => 'MY FOOT', 'jenis_ban' => 'MY FOOT BIRU TELAPAK', 'kode' => 'MPT', 'isi_per_gepok' => 740, 'min_stock' => 45, 'keterangan' => null],
            ['brand' => 'MY FOOT', 'jenis_ban' => 'MY FOOT PUTIH (ME)', 'kode' => 'ME', 'isi_per_gepok' => 709, 'min_stock' => 47, 'keterangan' => null],
            ['brand' => 'MY FOOT', 'jenis_ban' => 'MY FOOT TELAPAK ANTI KOTOR', 'kode' => 'MT', 'isi_per_gepok' => 742, 'min_stock' => 45, 'keterangan' => null],
            
            // NAYLA
            ['brand' => 'NAYLA', 'jenis_ban' => 'NAYLA 37 - 40 JEMPOL COLOUR SERIES (NJP)', 'kode' => 'NJP, NJT', 'isi_per_gepok' => 755, 'min_stock' => 45, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NAYLA BAN ANTI SLIP 37-40', 'kode' => 'NJA', 'isi_per_gepok' => 645, 'min_stock' => 52, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NAYLA BAN WUDHU', 'kode' => null, 'isi_per_gepok' => 752, 'min_stock' => 45, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NAYLA BAN LONGSOCK', 'kode' => 'NJP03', 'isi_per_gepok' => 200, 'min_stock' => 168, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NAYLA MIDLE', 'kode' => 'NTC', 'isi_per_gepok' => 537, 'min_stock' => 63, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NAYLA ONLINE NJA', 'kode' => null, 'isi_per_gepok' => 250, 'min_stock' => 3, 'keterangan' => 'ONLINE'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NAYLA ONLINE NJP', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => 'ONLINE'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NAYLA ONLINE NJT', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => 'ONLINE'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NAYLA ONLINE NTC(essential)', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => 'ONLINE'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NAYLA ONLINE NWD', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 2, 'keterangan' => 'ONLINE'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NAYLA ONLINE NWJ', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 0, 'keterangan' => 'ONLINE'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NAYLA SHORT', 'kode' => null, 'isi_per_gepok' => 710, 'min_stock' => 47, 'keterangan' => null],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NEW STARWAIY (KSS)', 'kode' => 'KSS', 'isi_per_gepok' => 669, 'min_stock' => 10, 'keterangan' => null],
            
            // PARKER
            ['brand' => 'PARKER', 'jenis_ban' => 'PARKER BAMBOO', 'kode' => null, 'isi_per_gepok' => 200, 'min_stock' => 3, 'keterangan' => null],
            ['brand' => 'PARKER', 'jenis_ban' => 'PARKER HIDDEN', 'kode' => null, 'isi_per_gepok' => 834, 'min_stock' => 15, 'keterangan' => null],
            ['brand' => 'PARKER', 'jenis_ban' => 'PARKER HIDDDEN BANDED 3', 'kode' => 'SP PKM H', 'isi_per_gepok' => 200, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'PARKER', 'jenis_ban' => 'PARKER HIDDEN SOCK', 'kode' => 'KPSH', 'isi_per_gepok' => 200, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'PARKER', 'jenis_ban' => 'PARKER HIDDEN COKELAT', 'kode' => 'PSH', 'isi_per_gepok' => 500, 'min_stock' => 67, 'keterangan' => null],
            ['brand' => 'PARKER', 'jenis_ban' => 'PARKER HIDDEN PUTIH', 'kode' => 'PSH', 'isi_per_gepok' => 500, 'min_stock' => 67, 'keterangan' => null],
            
            // HANDSOCK BRANDS - Size variations
            // NHJ (NAYLA HANDSOCK JEMPOL)
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHJ BAN S', 'kode' => 'NHJ-S', 'isi_per_gepok' => 200, 'min_stock' => 194, 'keterangan' => 'NAYLA HANDSOCK JEMPOL (03) Size S'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHJ BAN M', 'kode' => 'NHJ-M', 'isi_per_gepok' => 80, 'min_stock' => 196, 'keterangan' => 'NAYLA HANDSOCK JEMPOL (03) Size M'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHJ BAN L', 'kode' => 'NHJ-L', 'isi_per_gepok' => 80, 'min_stock' => 192, 'keterangan' => 'NAYLA HANDSOCK JEMPOL (03) Size L'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHJ BAN XL', 'kode' => 'NHJ-XL', 'isi_per_gepok' => 120, 'min_stock' => 40, 'keterangan' => 'NAYLA HANDSOCK JEMPOL (03) Size XL'],
            
            // NHC (NAYLA HANDSOCK CINCIN)
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHC BAN S', 'kode' => 'NHC-S', 'isi_per_gepok' => 200, 'min_stock' => 194, 'keterangan' => 'NAYLA HANDSOCK CINCIN (03) Size S'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHC BAN M', 'kode' => 'NHC-M', 'isi_per_gepok' => 80, 'min_stock' => 196, 'keterangan' => 'NAYLA HANDSOCK CINCIN (03) Size M'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHC BAN L', 'kode' => 'NHC-L', 'isi_per_gepok' => 80, 'min_stock' => 192, 'keterangan' => 'NAYLA HANDSOCK CINCIN (03) Size L'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHC BAN XL', 'kode' => 'NHC-XL', 'isi_per_gepok' => 80, 'min_stock' => 40, 'keterangan' => 'NAYLA HANDSOCK CINCIN (03) Size XL'],
            
            // NHP02 (NAYLA HANDSOCK BASIC POLOS 02)
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHP02 BAN S', 'kode' => 'NHP02-S', 'isi_per_gepok' => 149, 'min_stock' => 149, 'keterangan' => 'NAYLA HANDSOCK BASIC POLOS (02) Size S'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHP02 BAN M', 'kode' => 'NHP02-M', 'isi_per_gepok' => 500, 'min_stock' => 200, 'keterangan' => 'NAYLA HANDSOCK BASIC POLOS (02) Size M'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHP02 BAN L', 'kode' => 'NHP02-L', 'isi_per_gepok' => 500, 'min_stock' => 352, 'keterangan' => 'NAYLA HANDSOCK BASIC POLOS (02) Size L'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHP02 BAN XL', 'kode' => 'NHP02-XL', 'isi_per_gepok' => 500, 'min_stock' => 438, 'keterangan' => 'NAYLA HANDSOCK BASIC POLOS (02) Size XL'],
            
            // NHP03 (NAYLA HANDSOCK BASIC POLOS 03)
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHP03 BAN S', 'kode' => 'NHP03-S', 'isi_per_gepok' => 500, 'min_stock' => 149, 'keterangan' => 'NAYLA HANDSOCK BASIC POLOS (03) Size S'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHP03 BAN M', 'kode' => 'NHP03-M', 'isi_per_gepok' => 414, 'min_stock' => 200, 'keterangan' => 'NAYLA HANDSOCK BASIC POLOS (03) Size M'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHP03 BAN L', 'kode' => 'NHP03-L', 'isi_per_gepok' => 250, 'min_stock' => 352, 'keterangan' => 'NAYLA HANDSOCK BASIC POLOS (03) Size L'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHP03 BAN XL', 'kode' => 'NHP03-XL', 'isi_per_gepok' => 250, 'min_stock' => 438, 'keterangan' => 'NAYLA HANDSOCK BASIC POLOS (03) Size XL'],
            
            // NHS (NAYLA HANDSOCK SAMBUNG)
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHS BAN S', 'kode' => 'NHS-S', 'isi_per_gepok' => 200, 'min_stock' => 72, 'keterangan' => 'NAYLA HANDSOCK SAMBUNG (03) Size S'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHS BAN M', 'kode' => 'NHS-M', 'isi_per_gepok' => 414, 'min_stock' => 0, 'keterangan' => 'NAYLA HANDSOCK SAMBUNG (03) Size M'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHS BAN L', 'kode' => 'NHS-L', 'isi_per_gepok' => 300, 'min_stock' => 110, 'keterangan' => 'NAYLA HANDSOCK SAMBUNG (03) Size L'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHS BAN XL', 'kode' => 'NHS-XL', 'isi_per_gepok' => 215, 'min_stock' => 78, 'keterangan' => 'NAYLA HANDSOCK SAMBUNG (03) Size XL'],
            
            // NHM 02 (NAYLA HANDSOCK MOTIF 02)
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHM 02 BAN S', 'kode' => 'NHM02-S', 'isi_per_gepok' => 200, 'min_stock' => 38, 'keterangan' => 'NAYLA HANDSOCK MOTIF (02) Size S'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHM 02 BAN M', 'kode' => 'NHM02-M', 'isi_per_gepok' => 150, 'min_stock' => 71, 'keterangan' => 'NAYLA HANDSOCK MOTIF (02) Size M'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHM 02 BAN L', 'kode' => 'NHM02-L', 'isi_per_gepok' => 124, 'min_stock' => 87, 'keterangan' => 'NAYLA HANDSOCK MOTIF (02) Size L'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHM 02 BAN XL', 'kode' => 'NHM02-XL', 'isi_per_gepok' => 50, 'min_stock' => 16, 'keterangan' => 'NAYLA HANDSOCK MOTIF (02) Size XL'],
            
            // NHM 03 (NAYLA HANDSOCK MOTIF 03)
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHM 03 BAN S', 'kode' => 'NHM03-S', 'isi_per_gepok' => 200, 'min_stock' => 0, 'keterangan' => 'NAYLA HANDSCOK MOTIF (03) Size S'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHM 03 BAN M', 'kode' => 'NHM03-M', 'isi_per_gepok' => 414, 'min_stock' => 0, 'keterangan' => 'NAYLA HANDSCOK MOTIF (03) Size M'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHM 03 BAN L', 'kode' => 'NHM03-L', 'isi_per_gepok' => 414, 'min_stock' => 0, 'keterangan' => 'NAYLA HANDSCOK MOTIF (03) Size L'],
            ['brand' => 'NAYLA', 'jenis_ban' => 'NHM 03 BAN XL', 'kode' => 'NHM03-XL', 'isi_per_gepok' => 414, 'min_stock' => 0, 'keterangan' => 'NAYLA HANDSCOK MOTIF (03) Size XL'],
            
            // FHJ (FATIYA HANDSOCK JEMPOL)
            ['brand' => 'FATIYA', 'jenis_ban' => 'FHJ BAN S', 'kode' => 'FHJ-S', 'isi_per_gepok' => 240, 'min_stock' => 0, 'keterangan' => 'FATIYA HANDSOCK JEMPOL Size S'],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FHJ BAN M', 'kode' => 'FHJ-M', 'isi_per_gepok' => 240, 'min_stock' => 0, 'keterangan' => 'FATIYA HANDSOCK JEMPOL Size M'],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FHJ BAN L', 'kode' => 'FHJ-L', 'isi_per_gepok' => 240, 'min_stock' => 0, 'keterangan' => 'FATIYA HANDSOCK JEMPOL Size L'],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FHJ BAN XL', 'kode' => 'FHJ-XL', 'isi_per_gepok' => 240, 'min_stock' => 100, 'keterangan' => 'FATIYA HANDSOCK JEMPOL Size XL'],
            
            // FHS 03 (FATIYA HANDSOCK SAMBUNG 03)
            ['brand' => 'FATIYA', 'jenis_ban' => 'FHS 03 BAN S', 'kode' => 'FHS03-S', 'isi_per_gepok' => 250, 'min_stock' => 78, 'keterangan' => 'FATIYA HANDSOCK SAMBUNG (03) Size S'],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FHS 03 BAN M', 'kode' => 'FHS03-M', 'isi_per_gepok' => 250, 'min_stock' => 80, 'keterangan' => 'FATIYA HANDSOCK SAMBUNG (03) Size M'],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FHS 03 BAN L', 'kode' => 'FHS03-L', 'isi_per_gepok' => 250, 'min_stock' => 80, 'keterangan' => 'FATIYA HANDSOCK SAMBUNG (03) Size L'],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FHS 03 BAN XL', 'kode' => 'FHS03-XL', 'isi_per_gepok' => 250, 'min_stock' => 80, 'keterangan' => 'FATIYA HANDSOCK SAMBUNG (03) Size XL'],
            
            // FHM (FATIYA HANDSOCK MOTIF)
            ['brand' => 'FATIYA', 'jenis_ban' => 'FHM BAN S', 'kode' => 'FHM-S', 'isi_per_gepok' => 200, 'min_stock' => 180, 'keterangan' => 'FATIYA HANDSOCK MOTIF Size S'],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FHM BAN M', 'kode' => 'FHM-M', 'isi_per_gepok' => 200, 'min_stock' => 180, 'keterangan' => 'FATIYA HANDSOCK MOTIF Size M'],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FHM BAN L', 'kode' => 'FHM-L', 'isi_per_gepok' => 200, 'min_stock' => 180, 'keterangan' => 'FATIYA HANDSOCK MOTIF Size L'],
            ['brand' => 'FATIYA', 'jenis_ban' => 'FHM BAN XL', 'kode' => 'FHM-XL', 'isi_per_gepok' => 200, 'min_stock' => 180, 'keterangan' => 'FATIYA HANDSOCK MOTIF Size XL'],
            
            // IHF (ILAYYA HANDSOCK FINGERLESS)
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHF BAN S', 'kode' => 'IHF-S', 'isi_per_gepok' => 200, 'min_stock' => 0, 'keterangan' => 'ILAYYA HANDSOCK FINGERLESS Size S'],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHF BAN M', 'kode' => 'IHF-M', 'isi_per_gepok' => 200, 'min_stock' => 0, 'keterangan' => 'ILAYYA HANDSOCK FINGERLESS Size M'],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHF BAN L', 'kode' => 'IHF-L', 'isi_per_gepok' => 200, 'min_stock' => 0, 'keterangan' => 'ILAYYA HANDSOCK FINGERLESS Size L'],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHF BAN XL', 'kode' => 'IHF-XL', 'isi_per_gepok' => 200, 'min_stock' => 0, 'keterangan' => 'ILAYYA HANDSOCK FINGERLESS Size XL'],
            
            // IHB (ILAYYA HANDSOCK BASIC)
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHB BAN S', 'kode' => 'IHB-S', 'isi_per_gepok' => 150, 'min_stock' => 0, 'keterangan' => 'ILAYYA BASIC HANDSOCK Size S'],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHB BAN M', 'kode' => 'IHB-M', 'isi_per_gepok' => 175, 'min_stock' => 75, 'keterangan' => 'ILAYYA BASIC HANDSOCK Size M'],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHB BAN L', 'kode' => 'IHB-L', 'isi_per_gepok' => 125, 'min_stock' => 0, 'keterangan' => 'ILAYYA BASIC HANDSOCK Size L'],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHB BAN XL', 'kode' => 'IHB-XL', 'isi_per_gepok' => 125, 'min_stock' => 80, 'keterangan' => 'ILAYYA BASIC HANDSOCK Size XL'],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHB BAN S (IZZA)', 'kode' => 'IHB-S-I', 'isi_per_gepok' => 60, 'min_stock' => 0, 'keterangan' => 'ILAYYA IZZA HANDSOCK Size S'],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHB BAN M (IZZA)', 'kode' => 'IHB-M-I', 'isi_per_gepok' => 60, 'min_stock' => 75, 'keterangan' => 'ILAYYA IZZA HANDSOCK Size M'],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHB BAN L (IZZA)', 'kode' => 'IHB-L-I', 'isi_per_gepok' => 60, 'min_stock' => 0, 'keterangan' => 'ILAYYA IZZA HANDSOCK Size L'],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHB BAN XL (IZZA)', 'kode' => 'IHB-XL-I', 'isi_per_gepok' => 60, 'min_stock' => 0, 'keterangan' => 'ILAYYA IZZA HANDSOCK Size XL'],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHB BAN XXL', 'kode' => 'IHB-XXL', 'isi_per_gepok' => 60, 'min_stock' => 80, 'keterangan' => 'ILAYYA IZZA HANDSOCK Size XXL'],
            
            // IHC (ILAYYA HANDSOCK CINCIN/LACE)
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHC BAN S', 'kode' => 'IHC-S', 'isi_per_gepok' => 64, 'min_stock' => 0, 'keterangan' => 'ILAYYA CINCIN/LACE HANDSOCK Size S'],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHC BAN M', 'kode' => 'IHC-M', 'isi_per_gepok' => 96, 'min_stock' => 75, 'keterangan' => 'ILAYYA CINCIN/LACE HANDSOCK Size M'],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHC BAN L', 'kode' => 'IHC-L', 'isi_per_gepok' => 96, 'min_stock' => 0, 'keterangan' => 'ILAYYA CINCIN/LACE HANDSOCK Size L'],
            ['brand' => 'ILAYYA', 'jenis_ban' => 'IHC BAN XL', 'kode' => 'IHC-XL', 'isi_per_gepok' => 64, 'min_stock' => 80, 'keterangan' => 'ILAYYA CINCIN/LACE HANDSOCK Size XL'],
            
            // AHJ02 (AME HANDSOCK JEMPOL 02)
            ['brand' => 'AME', 'jenis_ban' => 'AHJ02 BAN S', 'kode' => 'AHJ02-S', 'isi_per_gepok' => 125, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK JEMPOL (02) Size S'],
            ['brand' => 'AME', 'jenis_ban' => 'AHJ02 BAN M', 'kode' => 'AHJ02-M', 'isi_per_gepok' => 125, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK JEMPOL (02) Size M'],
            ['brand' => 'AME', 'jenis_ban' => 'AHJ02 BAN L', 'kode' => 'AHJ02-L', 'isi_per_gepok' => 125, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK JEMPOL (02) Size L'],
            ['brand' => 'AME', 'jenis_ban' => 'AHJ02 BAN XL', 'kode' => 'AHJ02-XL', 'isi_per_gepok' => 125, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK JEMPOL (02) Size XL'],
            
            // AHJ03 (AME HANDSOCK JEMPOL 03)
            ['brand' => 'AME', 'jenis_ban' => 'AHJ03 BAN S', 'kode' => 'AHJ03-S', 'isi_per_gepok' => 100, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK JEMPOL (03) Size S'],
            ['brand' => 'AME', 'jenis_ban' => 'AHJ03 BAN M', 'kode' => 'AHJ03-M', 'isi_per_gepok' => 100, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK JEMPOL (03) Size M'],
            ['brand' => 'AME', 'jenis_ban' => 'AHJ03 BAN L', 'kode' => 'AHJ03-L', 'isi_per_gepok' => 125, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK JEMPOL (03) Size L'],
            ['brand' => 'AME', 'jenis_ban' => 'AHJ03 BAN XL', 'kode' => 'AHJ03-XL', 'isi_per_gepok' => 125, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK JEMPOL (03) Size XL'],
            
            // AHS02 (AME HANDSOCK SAMBUNG SIKU 02)
            ['brand' => 'AME', 'jenis_ban' => 'AHS02 BAN S', 'kode' => 'AHS02-S', 'isi_per_gepok' => 125, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK SAMBUNG SIKU (02) Size S'],
            ['brand' => 'AME', 'jenis_ban' => 'AHS02 BAN M', 'kode' => 'AHS02-M', 'isi_per_gepok' => 125, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK SAMBUNG SIKU (02) Size M'],
            ['brand' => 'AME', 'jenis_ban' => 'AHS02 BAN L', 'kode' => 'AHS02-L', 'isi_per_gepok' => 125, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK SAMBUNG SIKU (02) Size L'],
            ['brand' => 'AME', 'jenis_ban' => 'AHS02 BAN XL', 'kode' => 'AHS02-XL', 'isi_per_gepok' => 125, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK SAMBUNG SIKU (02) Size XL'],
            
            // AHS03 (AME HANDSOCK SAMBUNG LENGAN 03)
            ['brand' => 'AME', 'jenis_ban' => 'AHS03 BAN S', 'kode' => 'AHS03-S', 'isi_per_gepok' => 100, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK SAMBUNG LENGAN (03) Size S'],
            ['brand' => 'AME', 'jenis_ban' => 'AHS03 BAN M', 'kode' => 'AHS03-M', 'isi_per_gepok' => 125, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK SAMBUNG LENGAN (03) Size M'],
            ['brand' => 'AME', 'jenis_ban' => 'AHS03 BAN L', 'kode' => 'AHS03-L', 'isi_per_gepok' => 150, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK SAMBUNG LENGAN (03) Size L'],
            ['brand' => 'AME', 'jenis_ban' => 'AHS03 BAN XL', 'kode' => 'AHS03-XL', 'isi_per_gepok' => 175, 'min_stock' => 0, 'keterangan' => 'AME HANDSOCK SAMBUNG LENGAN (03) Size XL'],
        ];

        // Add timestamps to each record
        foreach ($banData as &$record) {
            $record['created_at'] = $now;
            $record['updated_at'] = $now;
            $record['is_active'] = 1;
        }

        DB::table('m_ban')->insert($banData);
    }
}