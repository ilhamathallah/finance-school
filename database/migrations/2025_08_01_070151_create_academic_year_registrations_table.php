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
        Schema::create('academic_year_registrations', function (Blueprint $table) {
            $table->id();
            $table->integer('academic_year');
            $table->boolean('isWave')->default(false);
            $table->string('wave')->nullable();
            $table->date('registration_from');
            $table->date('registration_until');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_year_registrations');
    }
};
