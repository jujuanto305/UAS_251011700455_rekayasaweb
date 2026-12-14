@extends('layouts.app')
@section('isi')
<form method="post" action="{{ route('login') }}" class="card border-0 shadow-sm p-4 mx-auto" style="max-width:400px" novalidate>
  @csrf
  <h1 class="h4 fw-bold">Masuk petugas</h1>
  @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
  <label class="form-label" for="username">Username</label>
  <input id="username" name="username" value="{{ old('username') }}" class="form-control mb-3" autofocus>
  <label class="form-label" for="password">Password</label>
  <input id="password" type="password" name="password" class="form-control mb-3">
  <button class="btn btn-rel">Masuk</button>
</form>
@endsection
