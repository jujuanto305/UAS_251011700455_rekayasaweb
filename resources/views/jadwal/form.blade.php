@extends('layouts.app')
@section('isi')
<form method="post" enctype="multipart/form-data" novalidate class="card border-0 shadow-sm p-4 mx-auto" style="max-width:720px"
  action="{{ $jadwal->exists ? route('jadwal.update', $jadwal) : route('jadwal.store') }}">
  @csrf
  @if($jadwal->exists) @method('PUT') @endif
  <h1 class="h4 fw-bold">{{ $jadwal->exists ? 'Edit jadwal #'.$jadwal->id_jadwal : 'Tambah jadwal' }}</h1>
  <div class="row g-3">
  @foreach(['nama_kereta'=>['Nama kereta','text'], 'gambar'=>['Gambar (JPG/PNG, maks. 2 MB)','file'],
    'stasiun_awal'=>['Stasiun awal','text'], 'stasiun_tujuan'=>['Stasiun tujuan','text'],
    'waktu_keberangkatan'=>['Waktu keberangkatan','datetime-local'], 'waktu_kedatangan'=>['Waktu kedatangan','datetime-local']] as $nama => [$label, $tipe])
    <div class="col-md-6">
      <label class="form-label" for="{{ $nama }}">{{ $label }}</label>
      <input id="{{ $nama }}" name="{{ $nama }}" type="{{ $tipe }}" class="form-control @error($nama) is-invalid @enderror"
        @if($tipe === 'file') accept="image/png,image/jpeg"
        @else value="{{ old($nama, $tipe === 'datetime-local' ? $jadwal->$nama?->format('Y-m-d\TH:i') : $jadwal->$nama) }}" @endif>
      @error($nama)<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  @endforeach
  </div>
  @if($jadwal->exists)<img src="{{ asset('storage/'.$jadwal->gambar) }}" width="200" class="rounded mt-3" alt="Gambar saat ini">@endif
  <div class="mt-4"><button class="btn btn-rel">Simpan</button> <a href="{{ route('jadwal.index') }}" class="btn btn-link">Batal</a></div>
</form>
@endsection
