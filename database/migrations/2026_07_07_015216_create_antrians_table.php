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
       Schema::create('antrians', function (Blueprint $table) {
    $table->id();

    $table->date('tanggal');

    $table->integer('nomor_urut');

    $table->string('nomor_antrian', 10);
    // Contoh: A001, A002, A100
    $table->integer('loket')->nullable();

    $table->unsignedBigInteger('loket_id')->nullable();

    $table->enum('status', [
        'waiting',
        'calling',
        'serving',
        'done',
        'cancel'
    ])->default('waiting');

    
    $table->timestamps();

    $table->unique(['tanggal', 'nomor_urut']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrians');
    }
};
