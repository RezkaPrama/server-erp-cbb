<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('t_accounting_pembayaran_piutang_detail', function (Blueprint $table) {
            $table->id();
            $table->string('no_bayar', 50)->index(); // Reference to payment number
            $table->bigInteger('active_bill_id')->unsigned(); // Reference to t_crm_active_bills
            $table->string('no_faktur', 255); // Invoice number for easy reference
            $table->decimal('jumlah_bayar', 15, 2); // Amount paid for this specific invoice
            $table->decimal('sisa_piutang', 15, 2); // Remaining balance after this payment
            $table->string('status_faktur', 50)->default('BELUM LUNAS'); // LUNAS or BELUM LUNAS
            $table->text('keterangan')->nullable();
            $table->timestamps();
            
            // Foreign key constraints
            // $table->foreign('no_bayar')->references('no_bayar')->on('t_accounting_pembayaran_piutang')->onDelete('cascade');
            $table->foreign('active_bill_id')->references('id')->on('t_crm_active_bills')->onDelete('cascade');
            
            // Indexes for better performance
            $table->index(['no_bayar', 'no_faktur']);
            $table->index('active_bill_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_accounting_pembayaran_piutang_detail');
    }
};