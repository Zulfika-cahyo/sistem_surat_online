<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_surat', function (Blueprint $table) {
            $table->id();
            $table->string('kode_surat', 30)->unique();
            $table->string('nama_surat', 150);
            $table->string('slug', 150)->unique();
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('estimasi_menit');
            $table->text('persyaratan')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();

            $table->index(['status', 'estimasi_menit']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_surat');
    }
};
