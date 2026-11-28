<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_settings', function (Blueprint $table) {
            $table->id();
            $table->string('email')->default('info@sewaapart.com');
            $table->string('phone', 50)->default('(021) 1234-5678');
            $table->string('whatsapp', 50)->nullable()->default('081234567890');
            $table->string('address')->default('Jakarta, Indonesia');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_settings');
    }
};
