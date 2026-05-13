<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lampiran_pengajuan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pengajuan_surat_id')
                ->constrained('pengajuan_surat')
                ->cascadeOnDelete();

            $table->string('nama_file', 180);
            $table->string('file_path');
            $table->string('file_type', 50)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->timestamps();

            $table->index('pengajuan_surat_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lampiran_pengajuan');
    }
};
