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
        Schema::create('registration_forms', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id');
            $table->foreignId('year_id');
            // forms
            $table->string('first_name')->require();
            $table->string('middle_name')->require();
            $table->string('last_name')->require();
            $table->string('nama_wali')->require();
            $table->string('nik')->require();
            $table->enum('kelamin', ['male', 'female'])->require();
            $table->date('birthdate')->require();
            $table->enum('jenjang', ['SMP', 'SMA'])->require();
            $table->string('kelas')->require();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_forms');
    }
};
