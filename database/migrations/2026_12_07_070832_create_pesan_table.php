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
        Schema::create('pesan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('pesan')->nullOnDelete();
            $table->foreignId("jenis_pesan_id")->nullable()->constrained('jenis_pesan')->cascadeOnUpdate()->nullOnDelete();
            $table->string('pengirim', 100);
            $table->string('penerima', 100);
            $table->text('isi');
            $table->dateTime('tanggal_pesan');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesan');
    }
};
