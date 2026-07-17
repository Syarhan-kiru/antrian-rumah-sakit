<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah status jadi string agar fleksibel:
        // waiting, calling, skipped, done
        DB::statement("ALTER TABLE antrians MODIFY status VARCHAR(20) NOT NULL DEFAULT 'waiting'");

        Schema::table('antrians', function (Blueprint $table) {
            if (Schema::hasColumn('antrians', 'waktu_panggil')) {
                $table->dropColumn('waktu_panggil');
            }

            if (Schema::hasColumn('antrians', 'waktu_selesai')) {
                $table->dropColumn('waktu_selesai');
            }

            if (Schema::hasColumn('antrians', 'panggil_ulang_setelah')) {
                $table->dropColumn('panggil_ulang_setelah');
            }
        });
    }

    public function down(): void
    {
        Schema::table('antrians', function (Blueprint $table) {
            $table->timestamp('waktu_panggil')->nullable();
            $table->timestamp('waktu_selesai')->nullable();
            $table->integer('panggil_ulang_setelah')->nullable();
        });
    }
};