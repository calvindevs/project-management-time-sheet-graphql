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
        Schema::create('jam_per_tanggal', function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_profile_id")->constrained('users_profile')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('proyek_id')->constrained('proyek')->cascadeOnUpdate()->cascadeOnDelete();
            $table->date('tanggal');
            $table->decimal('jam', 5, 2);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jam_per_tanggal');
    }
};
