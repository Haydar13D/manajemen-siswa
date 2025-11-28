@extends('layouts.app')

@section('content')
<div class="card p-4">
    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama</label>
        <input type="text" name="nama" value="{{ $siswa->nama }}" class="form-control mb-2">

        <label>Kelas</label>
        <input type="text" name="kelas" value="{{ $siswa->kelas }}" class="form-control mb-2">

        <label>Alamat</label>
        <input type="text" name="alamat" value="{{ $siswa->alamat }}" class="form-control mb-2">

        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
