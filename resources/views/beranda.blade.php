@extends('layouts.app')
@section('hero')
<header class="rel py-4"><div class="container">
  <h1 class="h3">Daftar Jadwal Kereta Api</h1>
  <p class="text-muted">Cari berdasarkan nama kereta atau stasiun.</p>
  <form class="input-group" style="max-width:560px">
    <input name="q" value="{{ $q }}" class="form-control" placeholder="Nama kereta atau stasiun">
    <button class="btn btn-rel px-4">Cari</button>
  </form>
</div></header>
@endsection
@section('isi')
<div class="row g-4">
@forelse($jadwal as $j)
  <div class="col-md-6 col-lg-4"><article class="card h-100 border-0 shadow-sm overflow-hidden">
    <img class="foto" src="{{ asset('storage/'.$j->gambar) }}" alt="Kereta {{ $j->nama_kereta }}">
    <div class="card-body">
      <h2 class="h5 fw-bold">{{ $j->nama_kereta }}</h2>
      <div class="d-flex align-items-center">
        <span class="jam">{{ $j->waktu_keberangkatan->format('H:i') }}</span><span class="jalur"></span>
        <span class="jam">{{ $j->waktu_kedatangan->format('H:i') }}</span>
      </div>
      <div class="d-flex justify-content-between gap-3">
        <div>{{ $j->stasiun_awal }}<br><small class="text-muted">{{ $j->waktu_keberangkatan->format('d/m/Y') }}</small></div>
        <div class="text-end">{{ $j->stasiun_tujuan }}<br><small class="text-muted">{{ $j->waktu_kedatangan->format('d/m/Y') }}</small></div>
      </div>
    </div>
  </article></div>
@empty
  <p class="text-center text-muted py-4">{{ $q ? 'Tidak ada jadwal yang cocok. Coba kata kunci lain.' : 'Belum ada jadwal.' }}</p>
@endforelse
</div>
<div class="mt-4">{{ $jadwal->links('pagination::bootstrap-5') }}</div>
@endsection
