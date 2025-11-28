@extends('layouts.dashboard')

@section('content')
<h2>Selamat Datang, {{ auth()->user()->name }}</h2>
<p>Role Anda: {{ auth()->user()->role }}</p>

@if(auth()->user()->role == 'admin')
<a href="{{ route('siswa.index') }}" class="btn btn-primary">Kelola Data Siswa</a>
@endif
@endsection
