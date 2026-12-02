<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0146_party', function (Blueprint $table) {
            $table->id();
            $table->string('guest_name');
            $table->string('favourite_dish');
            $table->unsignedInteger('cover_count')->default(0);
            $table->string('contact_name');
            $table->decimal('open_balance', 12, 2)->default(0);
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0146_party');
    }
};
