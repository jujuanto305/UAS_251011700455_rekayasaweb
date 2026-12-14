@extends('layouts.app')
@section('isi')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
  <h1 class="h4 mb-0">Data Jadwal Kereta</h1>
  <div><a href="{{ route('jadwal.pdf') }}" class="btn btn-outline-secondary">Cetak PDF</a>
  <a href="{{ route('jadwal.create') }}" class="btn btn-rel">Tambah Data</a></div>
</div>
<div class="card border-0 shadow-sm p-3"><div class="table-responsive">
<table id="tabel" class="table table-bordered table-striped align-middle">
<thead><tr><th>ID Jadwal</th><th>Gambar</th><th>Nama Kereta</th><th>Stasiun Awal</th><th>Stasiun Tujuan</th><th>Keberangkatan</th><th>Kedatangan</th><th>Aksi</th></tr></thead>
<tbody>
@foreach($jadwal as $j)
<tr>
  <td>{{ $j->id_jadwal }}</td>
  <td><img src="{{ asset('storage/'.$j->gambar) }}" width="80" alt="Kereta {{ $j->nama_kereta }}"></td>
  <td>{{ $j->nama_kereta }}</td><td>{{ $j->stasiun_awal }}</td><td>{{ $j->stasiun_tujuan }}</td>
  <td data-order="{{ $j->waktu_keberangkatan->timestamp }}">{{ $j->waktu_keberangkatan->format('d/m/Y H:i') }}</td>
  <td data-order="{{ $j->waktu_kedatangan->timestamp }}">{{ $j->waktu_kedatangan->format('d/m/Y H:i') }}</td>
  <td class="text-nowrap">
    <a class="btn btn-sm btn-info" href="{{ route('jadwal.show', $j) }}">Detail</a>
    <a class="btn btn-sm btn-warning" href="{{ route('jadwal.edit', $j) }}">Edit</a>
    <form class="d-inline" method="post" action="{{ route('jadwal.destroy', $j) }}" onsubmit="return confirm('Hapus jadwal ini?')">
      @csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button>
    </form>
  </td>
</tr>
@endforeach
</tbody></table></div></div>
@endsection
@push('js')<script>$('#tabel').DataTable({order:[[0,'asc']],language:{search:'Cari:',lengthMenu:'Tampilkan _MENU_ data',info:'_START_ - _END_ dari _TOTAL_ data',infoEmpty:'0 data',emptyTable:'Belum ada data',zeroRecords:'Data tidak ditemukan',paginate:{previous:'Sebelumnya',next:'Berikutnya'}},columnDefs:[{orderable:false,targets:[1,7]}]});</script>@endpush
