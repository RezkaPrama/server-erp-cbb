<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterJarumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        $jarumData = [
            // FEIJIAN
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.75 S17- 1', 'kode' => null, 'mesin' => 'TK SPORT 144 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.75 S17- 3', 'kode' => null, 'mesin' => 'TK SPORT 144 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.75 S17- 4', 'kode' => null, 'mesin' => 'TK SPORT 144 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.60 S23- 1', 'kode' => null, 'mesin' => 'TK 200 N.K.TYPE & DK', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.60 S23- 2', 'kode' => null, 'mesin' => 'TK 200 N.K.TYPE & DK', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.60 S23 -3', 'kode' => null, 'mesin' => 'TK 200 N.K.TYPE & DK', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.60 S23- 4', 'kode' => null, 'mesin' => 'TK 200 N.K.TYPE & DK', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.70 S04- 1', 'kode' => null, 'mesin' => 'DAKONG 144 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.70 S04- 2', 'kode' => null, 'mesin' => 'DAKONG 144 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.70 S04- 3', 'kode' => null, 'mesin' => 'DAKONG 144 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.70 S04- 4', 'kode' => null, 'mesin' => 'DAKONG 144 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.70 S05- 1', 'kode' => null, 'mesin' => 'SOOSAN 144 & K.TYPE/120TK', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.70 S05- 2', 'kode' => null, 'mesin' => '120TK', 'isi_per_gepok' => 1, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.70 S05- 3', 'kode' => null, 'mesin' => 'SOOSAN 144 & K.TYPE/120TK', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'FEIJIAN', 'jenis' => 'HOFA 71.70 S05- 4', 'kode' => null, 'mesin' => '120TK', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],

            // DIAL SINKER
            ['brand' => 'DAKONG', 'jenis' => 'DAKONG BARU S', 'kode' => 'S', 'mesin' => null, 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DAKONG', 'jenis' => 'DAKONG BARU L', 'kode' => 'L', 'mesin' => null, 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER NO.12 RL (0.30)', 'kode' => null, 'mesin' => 'PLAIN 120 - 168 N(SPORT,DK 144,144,KYD,120 TK )', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER NO.12 LL', 'kode' => null, 'mesin' => 'PLAIN 120 - 168 N(SPORT,DK 144,144,KYD,120 TK )', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER NO.12 RS', 'kode' => null, 'mesin' => 'PLAIN 120 - 168 N(SPORT,DK 144,144,KYD,120 TK )', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER NO.12 LS', 'kode' => null, 'mesin' => 'PLAIN 120 - 168 N(SPORT,DK 144,144,KYD,120 TK )', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER NO.93 RL', 'kode' => null, 'mesin' => 'PLAIN 180 - 200 N(TK 200,200 KYD,DK 168)', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER NO.93 LL', 'kode' => null, 'mesin' => 'PLAIN 180 - 200 N(TK 200,200 KYD,DK 168)', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER NO.93 RS', 'kode' => null, 'mesin' => 'PLAIN 180 - 200 N(TK 200,200 KYD,DK 168)', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER NO.93 LS', 'kode' => null, 'mesin' => 'PLAIN 180 - 200 N(TK 200,200 KYD,DK 168)', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER DAKONG RL', 'kode' => null, 'mesin' => 'PLAIN 168 N (168 DK)(0.25)', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER DAKONG LL', 'kode' => null, 'mesin' => 'PLAIN 168 N (168 DK)', 'isi_per_gepok' => 1, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER DAKONG RS', 'kode' => null, 'mesin' => 'PLAIN 168 N (168 DK)', 'isi_per_gepok' => 1, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER DAKONG LS', 'kode' => null, 'mesin' => 'PLAIN 168 N (168 DK)', 'isi_per_gepok' => 1, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER DAKONG RL 144N', 'kode' => null, 'mesin' => 'PLAIN 144 N (144 DK) 0,30-2', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER DAKONG LL 144N', 'kode' => null, 'mesin' => 'PLAIN 144 N (144 DK) 0,30-2', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER DAKONG RS 144N', 'kode' => null, 'mesin' => 'PLAIN 144 N (144 DK) 0,30-2', 'isi_per_gepok' => 1, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'DEAL SINKER', 'jenis' => 'DEAL SINKER DAKONG LS 144N', 'kode' => null, 'mesin' => 'PLAIN 144 N (144 DK) 0,30-2', 'isi_per_gepok' => 1, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'HONGTEX', 'jenis' => 'DEAL SINKER HONGTEX 132 RL', 'kode' => null, 'mesin' => 'DIAL SINKER 132 RL', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'HONGTEX', 'jenis' => 'DEAL SINKER HONGTEX 132 LL', 'kode' => null, 'mesin' => 'DIAL SINKER 132 LL', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'HONGTEX', 'jenis' => 'DEAL SINKER HONGTEX 132 RS', 'kode' => null, 'mesin' => 'DIAL SINKER 132 RS', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'HONGTEX', 'jenis' => 'DEAL SINKER HONGTEX 132 LS', 'kode' => null, 'mesin' => 'DIAL SINKER 132 LS', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],

            // SINKER
            ['brand' => 'DAKONG', 'jenis' => 'SINKER DAKONG L (30 X 30)', 'kode' => null, 'mesin' => '168 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DAKONG', 'jenis' => 'SINKER DAKONG S (30 X 30)', 'kode' => null, 'mesin' => '168 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DAKONG', 'jenis' => 'SINKER DAKONG L (30 X 40)', 'kode' => null, 'mesin' => '144 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DAKONG', 'jenis' => 'SINKER DAKONG S (30 X 40)', 'kode' => null, 'mesin' => '144 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'SINKER', 'jenis' => 'SINKER NO.112 GL', 'kode' => null, 'mesin' => '120 - 132 N TK', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'SINKER', 'jenis' => 'SINKER NO.112 GS', 'kode' => null, 'mesin' => '120 - 132 N TK', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DD SINKER', 'jenis' => 'DD.SINKER NO.21 L', 'kode' => null, 'mesin' => 'SOOSAN 180 - 200 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DD SINKER', 'jenis' => 'DD.SINKER NO.21 S', 'kode' => null, 'mesin' => 'SOOSAN 180 - 200 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DD SINKER', 'jenis' => 'DD.SINKER NO.22 L', 'kode' => null, 'mesin' => 'SOOSAN 120 - 168 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DD SINKER', 'jenis' => 'DD.SINKER NO.22 S', 'kode' => null, 'mesin' => 'SOOSAN 120 - 168 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DAKONG', 'jenis' => 'DAKONG BARU NO.41 S', 'kode' => null, 'mesin' => 'NO.41 S', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DAKONG', 'jenis' => 'DAKONG BARU NO.41 L', 'kode' => null, 'mesin' => 'NO.41 L', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DANBU', 'jenis' => '180 DANBU SINKER L', 'kode' => null, 'mesin' => 'KYUNGDUK 180 - 200 N', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DANBU', 'jenis' => '180 DANBU SINKER S', 'kode' => null, 'mesin' => 'KYUNGDUK 180 - 200 N', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'SINKER', 'jenis' => 'SINKER L (0.35 L)', 'kode' => null, 'mesin' => '0.35 (160, 180)', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'SINKER', 'jenis' => 'SINKER S (0.35 S)', 'kode' => null, 'mesin' => '0.35 (160, 180)', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DD SINKER', 'jenis' => 'DD.SINKER NO.93 L', 'kode' => null, 'mesin' => 'KYUNGDUK SPORT', 'isi_per_gepok' => 1, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'DD SINKER', 'jenis' => 'DD.SINKER NO.93 S', 'kode' => null, 'mesin' => 'KYUNGDUK SPORT', 'isi_per_gepok' => 1, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'DD SINKER', 'jenis' => 'DD.SINKER 195 L', 'kode' => null, 'mesin' => 'SOOSAN SPORT', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DD SINKER', 'jenis' => 'DD.SINKER 196 S', 'kode' => null, 'mesin' => 'SOOSAN SPORT', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DD SINKER', 'jenis' => 'DD.SINKER 227 S', 'kode' => null, 'mesin' => 'SOOSAN SPORT', 'isi_per_gepok' => 1, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'DAKONG', 'jenis' => 'SPORT DAKONG L', 'kode' => null, 'mesin' => 'SPORT DAKONG', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DAKONG', 'jenis' => 'SPORT DAKONG S', 'kode' => null, 'mesin' => 'SPORT DAKONG', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DD SINKER', 'jenis' => 'DD.SINKER 537 L', 'kode' => null, 'mesin' => 'TK SPORT 144 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DD SINKER', 'jenis' => 'DD.SINKER 537 S', 'kode' => null, 'mesin' => 'TK SPORT 144 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DD SINKER', 'jenis' => 'DD.SINKER NO.113 L', 'kode' => null, 'mesin' => 'TK 200 N', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'DD SINKER', 'jenis' => 'DD.SINKER NO.113 S', 'kode' => null, 'mesin' => 'TK 200 N', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'HONGTEX', 'jenis' => 'SINKER HONGTEX NO.116L (0,40)', 'kode' => null, 'mesin' => null, 'isi_per_gepok' => 1, 'min_stock' => 20, 'keterangan' => null],
            ['brand' => 'HONGTEX', 'jenis' => 'SINKER HONGTEX NO.116S (0,40)', 'kode' => null, 'mesin' => null, 'isi_per_gepok' => 1, 'min_stock' => 20, 'keterangan' => null],

            // SELEKTOR
            ['brand' => 'SHINHAN', 'jenis' => 'SH.18 STEP JACK NO.2', 'kode' => null, 'mesin' => 'SHINHAN', 'isi_per_gepok' => 1, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'SHINHAN', 'jenis' => 'SH.18 STEP JACK NO.1', 'kode' => null, 'mesin' => 'TK 200 N', 'isi_per_gepok' => 1, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'SELEKTOR', 'jenis' => '16 STEP JACK NO.46 (0.60)', 'kode' => null, 'mesin' => 'SELEKTOR DAKONG 168', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'SELEKTOR', 'jenis' => 'T-16P-216 (0.70)', 'kode' => null, 'mesin' => 'SELEKTOR DAKONG 144 (16 STEPJACK NO.34)', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'SELEKTOR', 'jenis' => '18N-B 0.68L', 'kode' => null, 'mesin' => 'TK 132 N/SPORT TK', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'SELEKTOR', 'jenis' => '16N-T (0.68)', 'kode' => null, 'mesin' => 'TK 144 SPORT', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'SELEKTOR', 'jenis' => '18N-B 0.58 L', 'kode' => null, 'mesin' => 'TK 120,132, 144 NON SPORT', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'KYUNGDUK', 'jenis' => 'KD.16 STEP JACK NO.1', 'kode' => null, 'mesin' => 'SOOSAN 180 - 200 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'KYUNGDUK', 'jenis' => 'KD.16 STEP JACK NO.2', 'kode' => null, 'mesin' => 'SOOSAN 120 - 168 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'SHINHAN', 'jenis' => 'SH.32 STEP JACK NO.5L (0.60)', 'kode' => null, 'mesin' => 'KYUNGDUK 180 - 200 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'SHINHAN', 'jenis' => 'SH.32 STEP JACK NO.5S', 'kode' => null, 'mesin' => 'KYUNGDUK 180 - 200 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'SHINHAN', 'jenis' => 'SH.32 STEP JACK NO.6L', 'kode' => null, 'mesin' => 'KYUNGDUK 120 - 168 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'SHINHAN', 'jenis' => 'SH.32 STEP JACK NO.6HB', 'kode' => null, 'mesin' => 'KYUNGDUK 120 - 168 N MANUAL', 'isi_per_gepok' => 1, 'min_stock' => 5, 'keterangan' => null],
            ['brand' => 'SELEKTOR', 'jenis' => '16N-2 0.60 L', 'kode' => null, 'mesin' => null, 'isi_per_gepok' => 1, 'min_stock' => 0, 'keterangan' => null],
            ['brand' => 'SHINHAN', 'jenis' => 'SH.32 STEP JACK NO.6S (0.66)', 'kode' => null, 'mesin' => 'KYUNGDUK 120-168 N', 'isi_per_gepok' => 1, 'min_stock' => 10, 'keterangan' => null],
            ['brand' => 'DAKONG', 'jenis' => 'DAKONG BARU UK.8', 'kode' => 'UK.8', 'mesin' => null, 'isi_per_gepok' => 1, 'min_stock' => 0, 'keterangan' => null],
        ];

        // Add timestamps to each record
        foreach ($jarumData as &$record) {
            $record['created_at'] = $now;
            $record['updated_at'] = $now;
            $record['is_active'] = 1;
        }

        DB::table('m_jarum')->insert($jarumData);
    }
}