<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class JadwalKereta extends Model
{
    protected $table = 'jadwal_kereta';
    protected $primaryKey = 'id_jadwal';
    protected $fillable = ['gambar','nama_kereta','stasiun_awal','stasiun_tujuan','waktu_keberangkatan','waktu_kedatangan'];
    protected $casts = ['waktu_keberangkatan' => 'datetime', 'waktu_kedatangan' => 'datetime'];
}
