<!doctype html>
<meta charset="utf-8">
<style>body{font-family:DejaVu Sans;font-size:11px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #999;padding:5px}th{background:#14304a;color:#fff}</style>
<h2>Laporan Jadwal Kereta Api</h2>
<p>Dicetak {{ now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
<table>
<tr><th>ID</th><th>Gambar</th><th>Nama Kereta</th><th>Stasiun Awal</th><th>Stasiun Tujuan</th><th>Keberangkatan</th><th>Kedatangan</th></tr>
@forelse($jadwal as $j)
<tr><td>{{ $j->id_jadwal }}</td>
<td><img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->path($j->gambar) }}" width="70"></td>
<td>{{ $j->nama_kereta }}</td><td>{{ $j->stasiun_awal }}</td><td>{{ $j->stasiun_tujuan }}</td>
<td>{{ $j->waktu_keberangkatan->format('d/m/Y H:i') }}</td><td>{{ $j->waktu_kedatangan->format('d/m/Y H:i') }}</td></tr>
@empty
<tr><td colspan="7">Belum ada data.</td></tr>
@endforelse
</table>
