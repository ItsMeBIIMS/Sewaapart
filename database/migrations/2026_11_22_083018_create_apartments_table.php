<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apartments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->decimal('price', 15, 2);
            $table->enum('type', ['studio', '1BR', '2BR', '3BR']);
            $table->enum('status', ['available', 'rented', 'maintenance', 'observation'])->default('available');
            $table->integer('floor');
            $table->decimal('area_sqm', 8, 2);
            $table->string('address');
            $table->json('facilities')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apartments');
    }
};
