@extends('layouts.app')
@section('isi')
<div class="card border-0 shadow-sm mx-auto overflow-hidden" style="max-width:640px">
  <img src="{{ asset('storage/'.$jadwal->gambar) }}" alt="{{ $jadwal->nama_kereta }}" class="w-100">
  <dl class="card-body row mb-0">
  @foreach(['ID Jadwal'=>$jadwal->id_jadwal, 'Nama Kereta'=>$jadwal->nama_kereta, 'Stasiun Awal'=>$jadwal->stasiun_awal,
    'Stasiun Tujuan'=>$jadwal->stasiun_tujuan, 'Keberangkatan'=>$jadwal->waktu_keberangkatan->format('d/m/Y H:i'),
    'Kedatangan'=>$jadwal->waktu_kedatangan->format('d/m/Y H:i')] as $k => $v)
    <dt class="col-5">{{ $k }}</dt><dd class="col-7">{{ $v }}</dd>
  @endforeach
  </dl>
</div>
<p class="text-center mt-3"><a href="{{ route('jadwal.index') }}">Kembali ke daftar</a></p>
@endsection
