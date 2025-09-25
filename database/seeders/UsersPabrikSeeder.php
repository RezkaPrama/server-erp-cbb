<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UsersPabrikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data users berdasarkan departemen
        $users = [
            // OPERATOR KNITTING
            ['name' => 'ENTIN', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            ['name' => 'ANISA', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            ['name' => 'YANI', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            ['name' => 'ETI', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            ['name' => 'SANTI', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            ['name' => 'MIA', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            ['name' => 'NIKO', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            ['name' => 'TINI', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            ['name' => 'ANGGI', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            ['name' => 'DINI', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            ['name' => 'SILVI', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            ['name' => 'RIA', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            ['name' => 'TEDY', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            ['name' => 'SITI', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            ['name' => 'ADIF', 'iddept' => 'D-008', 'idjab' => 'O-043'],
            
            // QC
            ['name' => 'KINTANI', 'iddept' => 'D-008', 'idjab' => 'O-044'],
            ['name' => 'CINAMI', 'iddept' => 'D-008', 'idjab' => 'O-044'],
            ['name' => 'RIA', 'iddept' => 'D-008', 'idjab' => 'O-044'],
            ['name' => 'ALVIANITA', 'iddept' => 'D-008', 'idjab' => 'O-044'],
            ['name' => 'YUYUN', 'iddept' => 'D-008', 'idjab' => 'O-044'],
            ['name' => 'WULAN', 'iddept' => 'D-008', 'idjab' => 'O-044'],
            ['name' => 'ANISA QC', 'iddept' => 'D-008', 'idjab' => 'O-044'], // Dibedakan dengan ANISA knitting
            
            // SEWING
            ['name' => 'RISKA', 'iddept' => 'D-008', 'idjab' => 'O-045'],
            ['name' => 'FITRI', 'iddept' => 'D-008', 'idjab' => 'O-045'],
            ['name' => 'MIRA', 'iddept' => 'D-008', 'idjab' => 'O-045'],
            ['name' => 'ATIS', 'iddept' => 'D-008', 'idjab' => 'O-045'],
            ['name' => 'MELINA', 'iddept' => 'D-008', 'idjab' => 'O-045'],
            ['name' => 'IIS', 'iddept' => 'D-008', 'idjab' => 'O-045'],
            ['name' => 'ITA J', 'iddept' => 'D-008', 'idjab' => 'O-045'],
            ['name' => 'TEJA', 'iddept' => 'D-008', 'idjab' => 'O-045'],
            ['name' => 'DEDEH', 'iddept' => 'D-008', 'idjab' => 'O-045'],
            ['name' => 'UPIAH', 'iddept' => 'D-008', 'idjab' => 'O-045'],
            
            // SETTING
            ['name' => 'INDRA', 'iddept' => 'D-008', 'idjab' => 'O-046'],
            ['name' => 'ENCAM', 'iddept' => 'D-008', 'idjab' => 'O-046'],
            ['name' => 'YADI', 'iddept' => 'D-008', 'idjab' => 'O-046'],
            ['name' => 'JOHAN', 'iddept' => 'D-008', 'idjab' => 'O-046'],
            ['name' => 'ADIFIA', 'iddept' => 'D-008', 'idjab' => 'O-046'],
            ['name' => 'ADI WIGUNA', 'iddept' => 'D-008', 'idjab' => 'O-046'],
            
            // LIPATAN
            ['name' => 'SINTIA','iddept' => 'D-008', 'idjab' => 'O-047'],
            ['name' => 'NARTI','iddept' => 'D-008', 'idjab' => 'O-047'],
            ['name' => 'PUTRI','iddept' => 'D-008', 'idjab' => 'O-047'],
            ['name' => 'WIWI','iddept' => 'D-008', 'idjab' => 'O-047'],
            ['name' => 'WIDA','iddept' => 'D-008', 'idjab' => 'O-047'],
            ['name' => 'HERAWATI','iddept' => 'D-008', 'idjab' => 'O-047'],
            ['name' => 'TUTI','iddept' => 'D-008', 'idjab' => 'O-047'],
            ['name' => 'SITI YULIANTI','iddept' => 'D-008', 'idjab' => 'O-047'],
            
            // JAHIT
            ['name' => 'ITA HANDAYANI', 'iddept' => 'D-008','idjab' => 'O-048'],
            ['name' => 'APONG', 'iddept' => 'D-008','idjab' => 'O-048'],
            
            // RETUR
            ['name' => 'AYU', 'iddept' => 'D-008', 'idjab' => 'O-049'],
            ['name' => 'SARINAH', 'iddept' => 'D-008', 'idjab' => 'O-049'],
            ['name' => 'ANITA', 'iddept' => 'D-008', 'idjab' => 'O-049'],
            ['name' => 'NOVITA', 'iddept' => 'D-008', 'idjab' => 'O-049'],
            ['name' => 'SITI', 'iddept' => 'D-008', 'idjab' => 'O-049'],
            ['name' => 'SUSI', 'iddept' => 'D-008', 'idjab' => 'O-049'],
            ['name' => 'DIAH', 'iddept' => 'D-008', 'idjab' => 'O-049'],
            
            // PACKING
            ['name' => 'WIWIN', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'YULIANI', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'INA', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'NANAH', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'SARIDAH', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'ENI', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'RISMA', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'MIRA A', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'MARCHINDA', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'MUSRINTEN', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'DESI', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'JUWITA', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'DINI PACKING', 'iddept' => 'D-008','idjab' => 'O-050'], // Dibedakan dengan DINI knitting
            ['name' => 'INTAN', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'NURHAENI', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'EVA AFIFAH', 'iddept' => 'D-008','idjab' => 'O-050'],
            ['name' => 'ELSA', 'iddept' => 'D-008','idjab' => 'O-050'],
        ];

        // Ambil role dengan ID 15
        $role = Role::find(15);
        
        if (!$role) {
            $this->command->error('Role dengan ID 15 tidak ditemukan!');
            return;
        }

        $this->command->info('Mulai membuat users...');
        $created = 0;
        $skipped = 0;

        foreach ($users as $userData) {
            // Generate username dari nama (lowercase, replace space dengan underscore)
            $username = strtolower(str_replace(' ', '_', $userData['name']));
            
            // Generate email dari username
            $email = $username . '@company.com';
            
            // Cek apakah user sudah ada berdasarkan email atau username
            $existingUser = User::where('email', $email)
                              ->orWhere('username', $username)
                              ->first();
            
            if ($existingUser) {
                $this->command->warn("User {$userData['name']} sudah ada, dilewati.");
                $skipped++;
                continue;
            }

            try {
                // Buat user baru
                $user = User::create([
                    'name' => $userData['name'],
                    'email' => $email,
                    'username' => $username,
                    'password' => Hash::make('stairway202020'),
                    'image' => null,
                    'id_employee' => null, // Sesuaikan jika ada mapping employee
                ]);

                // Assign role
                $user->assignRole($role);
                
                $this->command->info("User {$userData['name']} berhasil dibuat dengan role {$role->name}");
                $created++;
                
            } catch (\Exception $e) {
                $this->command->error("Gagal membuat user {$userData['name']}: " . $e->getMessage());
            }
        }

        $this->command->info("Selesai! {$created} user berhasil dibuat, {$skipped} user dilewati.");
    }
}