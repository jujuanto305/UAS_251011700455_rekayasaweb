<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('judul', 'Jadwal Kereta Api')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
body{background:#f5f5f5;font-size:.95rem}
.rel{background:#1f4e79;color:#fff}
.btn-rel{background:#1f4e79;color:#fff}
.btn-rel:hover{background:#173b5c;color:#fff}
header.rel{background:#fff;color:#212529;border-bottom:1px solid #ddd}
.shadow-sm{box-shadow:none!important;border:1px solid #ddd!important}
.card,.btn,.form-control,.alert{border-radius:3px}
.foto{height:180px;width:100%;object-fit:cover}
.jam{font-size:1.25rem;font-weight:600}
.jalur{flex:1;border-top:1px solid #ccc;margin:0 .75rem}
</style>
</head>
<body>
<nav class="navbar rel"><div class="container">
  <a class="navbar-brand text-white fw-bold" href="{{ route('beranda') }}">Jadwal Kereta Api</a>
  <div class="d-flex gap-2">
  @auth
    <a class="btn btn-sm btn-outline-light" href="{{ route('jadwal.index') }}">Kelola data</a>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-light">Keluar</button></form>
  @else
    <a class="btn btn-sm btn-light" href="{{ route('login') }}">Masuk</a>
  @endauth
  </div>
</div></nav>
@yield('hero')
<main class="container py-4">
  @if(session('sukses'))<div class="alert alert-success">{{ session('sukses') }}</div>@endif
  @yield('isi')
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('js')
</body>
</html>
