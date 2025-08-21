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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->text('roles_name');
            $table->enum('role_as', ['0', '1', '2']);
            $table->string('gender');
            $table->string('Status',10);
            $table->unsignedBigInteger('blood_type_id')->nullable();
            $table->unsignedBigInteger('gov_id')->nullable();
            $table->unsignedBigInteger('hospital_id')->nullable();
            $table->date('last_donation_date')->nullable();
            $table->text('health_status')->nullable();
            $table->timestamps();

            $table->foreign('gov_id')->references('id')->on('govs');
            $table->foreign('hospital_id')->references('id')->on('hospitals');

            $table->foreign('blood_type_id')->references('id')->on('blood_types');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
