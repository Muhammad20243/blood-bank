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
        Schema::create('govs', function (Blueprint $table) {
            $table->id();

            $table->string('name')->nullable();
            $table->string('name_ar')->nullable();
            $table->decimal('shape_leng', 18, 9)->nullable();
            $table->decimal('shape_le_1', 18, 9)->nullable();
            $table->decimal('shape_area', 18, 9)->nullable();
            $table->string('type')->nullable();
            $table->json('geometry')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('govs');
    }
};
