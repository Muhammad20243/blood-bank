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
        Schema::create('donation_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hospital_id');
              $table->unsignedBigInteger('gov_id');
            $table->unsignedBigInteger('blood_type_id');
            $table->integer('quantity_needed');
            $table->text('description')->nullable();
            $table->date('donation_date');
            $table->softDeletes();
            $table->boolean('urgent')->default(false);
            $table->decimal('latitude', 10, 6)->nullable();
            $table->decimal('longitude', 10, 6)->nullable();
            $table->timestamps();

            $table->foreign('hospital_id')->references('id')->on('hospitals');
                        $table->foreign('gov_id')->references('id')->on('govs');
            $table->foreign('blood_type_id')->references('id')->on('blood_types');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donation_requests');
    }
};
