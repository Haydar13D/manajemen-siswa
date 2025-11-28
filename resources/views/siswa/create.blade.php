@extends('layouts.app')

@section('content')
<div class="card p-4">
    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        <label>Nama</label>
        <input type="text" name="nama" class="form-control mb-2">

        <label>Kelas</label>
        <input type="text" name="kelas" class="form-control mb-2">

        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control mb-2">

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
