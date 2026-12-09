<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beasiswa_programs', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique(); // SNBP, SNBT, HINTERLAND
            $table->string('kode_referensi', 30)->nullable(); // SNBP-01, SNBT-02, HTL-03
            $table->string('nama_program');
            $table->string('subjudul')->nullable();
            $table->string('kategori_badge', 60)->nullable();
            $table->string('warna', 20)->default('green'); // green, blue, amber
            $table->text('deskripsi')->nullable();
            $table->string('nominal_bantuan');
            $table->unsignedInteger('kuota')->default(100);
            $table->date('tanggal_buka')->nullable();
            $table->date('tanggal_tutup')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('persyaratan')->nullable();
            $table->json('dokumen_schema')->nullable();
            $table->timestamps();
        });

        Schema::table('pengajuans', function (Blueprint $table) {
            if (!Schema::hasColumn('pengajuans', 'beasiswa_program_id')) {
                $table->foreignId('beasiswa_program_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('beasiswa_programs')
                    ->nullOnDelete();
            }
            if (!Schema::hasColumn('pengajuans', 'verified_by')) {
                $table->foreignId('verified_by')
                    ->nullable()
                    ->after('xai_data')
                    ->constrained('users')
                    ->nullOnDelete();
            }
            if (!Schema::hasColumn('pengajuans', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('verified_by');
            }
            if (!Schema::hasColumn('pengajuans', 'decided_by')) {
                $table->foreignId('decided_by')
                    ->nullable()
                    ->after('verified_at')
                    ->constrained('users')
                    ->nullOnDelete();
            }
            if (!Schema::hasColumn('pengajuans', 'decided_at')) {
                $table->timestamp('decided_at')->nullable()->after('decided_by');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });

        Schema::table('pengajuans', function (Blueprint $table) {
            foreach (['decided_by', 'verified_by', 'beasiswa_program_id'] as $fkCol) {
                if (Schema::hasColumn('pengajuans', $fkCol)) {
                    $table->dropConstrainedForeignId($fkCol);
                }
            }
            foreach (['verified_at', 'decided_at'] as $tsCol) {
                if (Schema::hasColumn('pengajuans', $tsCol)) {
                    $table->dropColumn($tsCol);
                }
            }
        });

        Schema::dropIfExists('beasiswa_programs');
    }
};
