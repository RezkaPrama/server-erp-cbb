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
        Schema::create('t_accounting_debt_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('debt_id')->constrained('debts')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('coa_id')->comment('Chart of Account ID for payment source');
            $table->date('payment_date');
            $table->decimal('amount', 15, 2);
            $table->decimal('admin_fee', 10, 2)->default(0)->comment('Bank admin fee if applicable');
            $table->enum('payment_method', ['cash', 'transfer', 'check'])->default('cash');
            $table->string('reference_no')->nullable()->comment('Check number, transfer reference, etc');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_accounting_debt_payments');
    }
};
