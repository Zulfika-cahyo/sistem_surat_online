<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 16)->nullable()->unique()->after('id');
            $table->text('alamat')->nullable()->after('email');
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable()->after('alamat');

            $table->string('jabatan', 100)->nullable()->after('jenis_kelamin');
            $table->string('nip', 50)->nullable()->unique()->after('jabatan');
            $table->string('no_telp', 20)->nullable()->after('nip');

            $table->enum('role', ['admin', 'user'])->default('user')->after('password');
            $table->enum('status', ['pending', 'active', 'rejected', 'inactive'])->default('pending')->after('role');

            $table->text('alasan_penolakan')->nullable()->after('status');

            $table->foreignId('verified_by')
                ->nullable()
                ->after('alasan_penolakan')
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable()->after('verified_by');

            $table->softDeletes();

            $table->index(['role', 'status']);
            $table->index('nik');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);

            $table->dropIndex(['role', 'status']);
            $table->dropIndex(['nik']);

            $table->dropColumn([
                'nik',
                'alamat',
                'jenis_kelamin',
                'jabatan',
                'nip',
                'no_telp',
                'role',
                'status',
                'alasan_penolakan',
                'verified_by',
                'verified_at',
                'deleted_at',
            ]);
        });
    }
};
