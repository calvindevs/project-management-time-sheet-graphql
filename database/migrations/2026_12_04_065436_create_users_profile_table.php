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
        Schema::create('users_profile', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onUpdate('cascade')->restrictOnDelete();
            $table->string('nama_lengkap', 100);
            $table->string("nrp", 20)->unique();
            $table->string('alamat', 255)->nullable();
            $table->string('foto', 255)->nullable();
            $table->foreignId('bagian_id')->nullable()->constrained('bagian')->onUpdate('cascade')->nullOnDelete();
            $table->foreignId('level_id')->nullable()->constrained('level')->onUpdate('cascade')->nullOnDelete();
            $table->foreignId('status_id')->nullable()->constrained('status')->onUpdate('cascade')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users_profile');
    }
};
