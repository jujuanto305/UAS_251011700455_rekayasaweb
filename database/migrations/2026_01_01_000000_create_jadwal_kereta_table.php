<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('jadwal_kereta', function (Blueprint $t) {
            $t->id('id_jadwal');
            $t->string('gambar');
            $t->string('nama_kereta', 100);
            $t->string('stasiun_awal', 100);
            $t->string('stasiun_tujuan', 100);
            $t->dateTime('waktu_keberangkatan');
            $t->dateTime('waktu_kedatangan');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('jadwal_kereta'); }
};
