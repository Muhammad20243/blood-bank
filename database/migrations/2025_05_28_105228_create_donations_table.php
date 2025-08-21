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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
              // علاقة مع جدول المتبرعين
            $table->foreignId('donor_id')->constrained('users')->onDelete('cascade');

            // علاقة مع جدول طلبات الدم
            $table->foreignId('donation_requests_id')->constrained('donation_requests')->onDelete('cascade');

            // علاقة مع جدول المستشفيات
            $table->foreignId('hospital_id')->constrained('hospitals')->onDelete('cascade');

            // تاريخ التبرع
            $table->date('date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
