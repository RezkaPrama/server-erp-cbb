<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //permission for users
        Permission::create(['name' => 'users.index']);
        Permission::create(['name' => 'users.create']);
        Permission::create(['name' => 'users.edit']);
        Permission::create(['name' => 'users.delete']);

        //permission for permissions
        Permission::create(['name' => 'permissions.index']);

        //permission for roles
        Permission::create(['name' => 'roles.index']);
        Permission::create(['name' => 'roles.create']);
        Permission::create(['name' => 'roles.edit']);
        Permission::create(['name' => 'roles.delete']);

        //permission for customer
        Permission::create(['name' => 'master pelanggan.index']);
        Permission::create(['name' => 'master pelanggan.create']);
        Permission::create(['name' => 'master pelanggan.edit']);
        Permission::create(['name' => 'master pelanggan.delete']);

        //permission for warehouse
        Permission::create(['name' => 'master gudang.index']);
        Permission::create(['name' => 'master gudang.create']);
        Permission::create(['name' => 'master gudang.edit']);
        Permission::create(['name' => 'master gudang.delete']);

        //permission for warehouse
        Permission::create(['name' => 'master mesin.index']);
        Permission::create(['name' => 'master mesin.create']);
        Permission::create(['name' => 'master mesin.edit']);
        Permission::create(['name' => 'master mesin.delete']);

        //permission for customer
        // Permission::create(['name' => 'master employee.index']);
        // Permission::create(['name' => 'master employee.create']);
        // Permission::create(['name' => 'master employee.edit']);
        // Permission::create(['name' => 'master employee.delete']);

        //permission for List Tagihan
        Permission::create(['name' => 'listSend.index']);
        Permission::create(['name' => 'listSend.create']);
        Permission::create(['name' => 'listSend.edit']);
        Permission::create(['name' => 'listSend.delete']);

        //permission for List Tagihan
        // Permission::create(['name' => 'pembelian manufaktur.index']);
        // Permission::create(['name' => 'pembelian manufaktur.create']);
        // Permission::create(['name' => 'pembelian manufaktur.edit']);
        // Permission::create(['name' => 'pembelian manufaktur.delete']);
        // Permission::create(['name' => 'pembelian manufaktur.logistics_approval']);
        // Permission::create(['name' => 'pembelian manufaktur.production_director_approval']);
        // Permission::create(['name' => 'pembelian manufaktur.finance_director_approval']);
        
        //permission for List Tagihan
        // Permission::create(['name' => 'sales order.index']);
        // Permission::create(['name' => 'sales order.create']);
        // Permission::create(['name' => 'sales order.edit']);
        // Permission::create(['name' => 'sales order.delete']);
        // Permission::create(['name' => 'sales order.asup_approval']);
        // Permission::create(['name' => 'sales order.rsm_approval']);
        // Permission::create(['name' => 'sales order.admin_approval']);
        // Permission::create(['name' => 'sales order.accounting_approval']);

        // permission for List Retur Pembelian Bahan Baku
        // Permission::create(['name' => 'returpembelian manufaktur.index']);
        // Permission::create(['name' => 'returpembelian manufaktur.create']);
        // Permission::create(['name' => 'returpembelian manufaktur.edit']);
        // Permission::create(['name' => 'returpembelian manufaktur.delete']);

        // permission for Perencanaan produksi
        // Permission::create(['name' => 'perencanaan manufaktur.index']);
        // Permission::create(['name' => 'perencanaan manufaktur.create']);
        // Permission::create(['name' => 'perencanaan manufaktur.edit']);
        // Permission::create(['name' => 'perencanaan manufaktur.delete']);

        // Permission::create(['name' => 'wo knitting.index']);
        // Permission::create(['name' => 'wo knitting.edit']);
        // Permission::create(['name' => 'wo knitting.delete']);

        // Permission::create(['name' => 'wo qc.index']);
        // Permission::create(['name' => 'wo qc.edit']);
        // Permission::create(['name' => 'wo qc.delete']);

        // Permission::create(['name' => 'wo sewing.index']);
        // Permission::create(['name' => 'wo sewing.edit']);
        // Permission::create(['name' => 'wo sewing.delete']);

        // Permission::create(['name' => 'wo setting.index']);
        // Permission::create(['name' => 'wo setting.edit']);
        // Permission::create(['name' => 'wo setting.delete']);

        // Permission::create(['name' => 'wo lipatan.index']);
        // Permission::create(['name' => 'wo lipatan.edit']);
        // Permission::create(['name' => 'wo lipatan.delete']);

        // Permission::create(['name' => 'wo packing.index']);
        // Permission::create(['name' => 'wo packing.edit']);
        // Permission::create(['name' => 'wo packing.delete']);

        // permission for List Retur Pembelian Bahan Baku
        // Permission::create(['name' => 'penerimaan inventory.index']);
        // Permission::create(['name' => 'penerimaan inventory.create']);
        // Permission::create(['name' => 'penerimaan inventory.edit']);
        // Permission::create(['name' => 'penerimaan inventory.delete']);

        // permission for List Retur Pembelian Bahan Baku
        // Permission::create(['name' => 'pengiriman inventory.index']);
        // Permission::create(['name' => 'pengiriman inventory.create']);
        // Permission::create(['name' => 'pengiriman inventory.edit']);
        // Permission::create(['name' => 'pengiriman inventory.delete']);

        // permission for List Retur Pembelian Bahan Baku
        // Permission::create(['name' => 'pengiriman online.index']);
        // Permission::create(['name' => 'pengiriman online.create']);
        // Permission::create(['name' => 'pengiriman online.edit']);
        // Permission::create(['name' => 'pengiriman online.delete']);

        // Permission::create(['name' => 'returpengiriman inventory.index']);
        // Permission::create(['name' => 'returpengiriman inventory.create']);
        // Permission::create(['name' => 'returpengiriman inventory.edit']);
        // Permission::create(['name' => 'returpengiriman inventory.delete']);

        // Permission::create(['name' => 'returpenerimaan inventory.index']);
        // Permission::create(['name' => 'returpenerimaan inventory.create']);
        // Permission::create(['name' => 'returpenerimaan inventory.edit']);
        // Permission::create(['name' => 'returpenerimaan inventory.delete']);

        // Permission::create(['name' => 'stockopname inventory.index']);
        // Permission::create(['name' => 'stockopname inventory.create']);
        // Permission::create(['name' => 'stockopname inventory.edit']);
        // Permission::create(['name' => 'stockopname inventory.delete']);

        // Permission::create(['name' => 'stockopname manufacture.index']);
        // Permission::create(['name' => 'stockopname manufacture.create']);
        // Permission::create(['name' => 'stockopname manufacture.edit']);
        // Permission::create(['name' => 'stockopname manufacture.delete']);

        // Permission::create(['name' => 'stockopname online.index']);
        // Permission::create(['name' => 'stockopname online.create']);
        // Permission::create(['name' => 'stockopname online.edit']);
        // Permission::create(['name' => 'stockopname online.delete']);

        // permission for BOM
        // Permission::create(['name' => 'bill of materials.index']);
        // Permission::create(['name' => 'bill of materials.import']);

        // Permission::create(['name' => 'rekap absensi sales.index']);

        // Permission::create(['name' => 'linimasa.index']);
        // Permission::create(['name' => 'linimasa.maps']);

        // Permission::create(['name' => 'report sales.index']);
        // Permission::create(['name' => 'report sales.excel']);
        // Permission::create(['name' => 'report sales.maps']);

        // Permission::create(['name' => 'tracking mapping sales.index']);
        // Permission::create(['name' => 'tracking mapping sales.maps']);

        // Permission::create(['name' => 'manajemen rak.index']);
        // Permission::create(['name' => 'manajemen rak.create']);
        // Permission::create(['name' => 'manajemen rak.edit']);
        // Permission::create(['name' => 'manajemen rak.delete']);
        // Permission::create(['name' => 'manajemen rak.maps']);

        // Permission::create(['name' => 'jurnal umum.index']);
        // Permission::create(['name' => 'jurnal umum.create']);
        // Permission::create(['name' => 'jurnal umum.edit']);
        // Permission::create(['name' => 'jurnal umum.delete']);
        // Permission::create(['name' => 'jurnal umum.finance_director_approval']);

        // Permission::create(['name' => 'akun perkiraan.index']);
        // Permission::create(['name' => 'akun perkiraan.create']);
        // Permission::create(['name' => 'akun perkiraan.edit']);
        // Permission::create(['name' => 'akun perkiraan.delete']);

        // Permission::create(['name' => 'daftar hutang.index']);
        // Permission::create(['name' => 'daftar hutang.create']);
        // Permission::create(['name' => 'daftar hutang.edit']);
        // Permission::create(['name' => 'daftar hutang.delete']);
        // Permission::create(['name' => 'daftar hutang.payment']);
        // Permission::create(['name' => 'daftar hutang.aging']);

        // Permission::create(['name' => 'pembayaran hutang.index']);

        // Permission::create(['name' => 'input hutang.index']);
        // Permission::create(['name' => 'input hutang.create']);

        // Permission::create(['name' => 'payment verification.index']);
        // Permission::create(['name' => 'payment verification.create']);
        // Permission::create(['name' => 'payment verification.edit']);
        // Permission::create(['name' => 'payment verification.delete']);
        // Permission::create(['name' => 'payment verification.verifikasi']);

        // Permission::create(['name' => 'qc monitoring.index']);
        // Permission::create(['name' => 'qc monitoring.create']);
        // Permission::create(['name' => 'qc monitoring.edit']);
        // Permission::create(['name' => 'qc monitoring.delete']);
        // Permission::create(['name' => 'qc monitoring.print']);

        // Permission::create(['name' => 'sewing monitoring.index']);
        // Permission::create(['name' => 'sewing monitoring.create']);
        // Permission::create(['name' => 'sewing monitoring.edit']);
        // Permission::create(['name' => 'sewing monitoring.delete']);
        // Permission::create(['name' => 'sewing monitoring.print']);

        // Permission::create(['name' => 'setting monitoring.index']);
        // Permission::create(['name' => 'setting monitoring.create']);
        // Permission::create(['name' => 'setting monitoring.edit']);
        // Permission::create(['name' => 'setting monitoring.delete']);
        // Permission::create(['name' => 'setting monitoring.print']);

        // Permission::create(['name' => 'lipatan monitoring.index']);
        // Permission::create(['name' => 'lipatan monitoring.index']);
        // Permission::create(['name' => 'lipatan monitoring.create']);
        // Permission::create(['name' => 'lipatan monitoring.create']);
        // Permission::create(['name' => 'lipatan monitoring.edit']);

        // Permission::create(['name' => 'packing monitoring.edit']);
        // Permission::create(['name' => 'packing monitoring.delete']);
        // Permission::create(['name' => 'packing monitoring.delete']);
        // Permission::create(['name' => 'packing monitoring.print']);
        // Permission::create(['name' => 'packing monitoring.print']);

        // Permission::create(['name' => 'report gudang bahan baku.index']);
        // Permission::create(['name' => 'report gudang bahan baku.create']);
        // Permission::create(['name' => 'report gudang bahan baku.edit']);
        // Permission::create(['name' => 'report gudang bahan baku.delete']);
        // Permission::create(['name' => 'report gudang bahan baku.print']);

        // Permission::create(['name' => 'rekomendasi benang.index']);

    }
}
