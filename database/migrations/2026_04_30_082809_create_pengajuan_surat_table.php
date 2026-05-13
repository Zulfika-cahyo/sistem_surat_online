<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_surat', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pengajuan', 40)->unique();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('jenis_surat_id')
                ->constrained('jenis_surat')
                ->restrictOnDelete();

            $table->text('keperluan');
            $table->json('data_pengajuan')->nullable();

            $table->unsignedInteger('estimated_duration');
            $table->timestamp('arrival_time')->nullable();

            $table->timestamp('validated_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            $table->foreignId('validated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('processed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('finished_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('status', [
                'menunggu_validasi',
                'tervalidasi',
                'diproses',
                'selesai',
                'ditolak',
            ])->default('menunggu_validasi');

            $table->enum('kategori_penolakan', [
                'data_tidak_sesuai',
                'data_tidak_lengkap',
                'data_palsu',
            ])->nullable();

            $table->text('alasan_penolakan')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->string('file_surat')->nullable();

            $table->timestamps();

            $table->index(['status', 'estimated_duration', 'validated_at']);
            $table->index(['user_id', 'status']);
            $table->index('jenis_surat_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_surat');
    }
};
