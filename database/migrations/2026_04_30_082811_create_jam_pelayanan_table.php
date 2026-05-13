<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jam_pelayanan', function (Blueprint $table) {
            $table->id();

            $table->unsignedTinyInteger('urutan_hari');
            $table->string('nama_hari', 20);

            $table->time('jam_buka')->nullable();
            $table->time('jam_tutup')->nullable();

            $table->enum('status', ['buka', 'tutup'])->default('buka');

            $table->timestamps();

            $table->unique('urutan_hari');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jam_pelayanan');
    }
};
