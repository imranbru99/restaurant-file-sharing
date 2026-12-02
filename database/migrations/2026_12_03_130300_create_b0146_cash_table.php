<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0146_cash', function (Blueprint $table) {
            $table->id();
            $table->string('money_title');
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->string('reference_code');
            $table->boolean('receipt_sent')->default(false);
            $table->string('currency_code');
            $table->boolean('approved_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0146_cash');
    }
};
