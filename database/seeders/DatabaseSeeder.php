<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $this->call(RolesTableSeeder::class);
        // $this->call(PermissionsTableSeeder::class);
        // $this->call(UserTableSeeder::class);
        // $this->call(UsersPabrikSeeder::class);
        // $this->call(StockBenangSeeder::class);
        // $this->call(StockBenangOdbSeeder::class);
        // $this->call(StockHangerSeeder::class);
        $this->call(StockPlastikSeeder::class);
        // $this->call(MasterHangtagSeeder::class);
        // $this->call(StockHangtagSeeder::class);
        // $this->call(MasterKarungSeeder::class);
        // $this->call(StockKarungSeeder::class);
        // $this->call(MasterSolasiSeeder::class);
        // $this->call(StockSolasiSeeder::class);
        // $this->call(MasterJarumSeeder::class);
        // $this->call(StockJarumSeeder::class);
        // $this->call(MasterStrukSeeder::class);
        // $this->call(StockStrukSeeder::class);
        // $this->call(MasterBanSeeder::class);
        // $this->call(StockBanSeeder::class);

        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
