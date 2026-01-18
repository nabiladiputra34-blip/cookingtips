@extends('layouts.app')

@section('content')
<div class="container my-5">
<form method="POST" action="/tips" enctype="multipart/form-data">
@csrf

<input class="form-control mb-3" name="judul" placeholder="Judul">
<textarea class="form-control mb-3" name="tips" placeholder="Isi tips"></textarea>
<input type="file" class="form-control mb-3" name="gambar">

<button class="btn btn-success">Simpan</button>
</form>
</div>
@endsection
