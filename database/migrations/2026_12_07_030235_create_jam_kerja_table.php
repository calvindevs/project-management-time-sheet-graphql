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
        Schema::create('jam_kerja', function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_profile_id")->constrained('users_profile')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('no_wbs', 50);
            $table->string('kode_proyek', 50);
            $table->foreignId('proyek_id')->constrained('proyek')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('aktivitas_id')->constrained('aktivitas')->cascadeOnUpdate()->cascadeOnDelete();
            $table->date('tanggal');
            $table->decimal('jumlah_jam', 5, 2);
            $table->text('keterangan');
            $table->foreignId('status_jam_kerja_id')->nullable()->constrained('status_jam_kerja')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('mode_id')->nullable()->constrained('mode_jam_kerja')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /** 
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jam_kerja');
    }
};
