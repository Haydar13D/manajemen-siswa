@extends('layouts.dashboard')

@section('content')
<div class="col-md-4 mx-auto mt-5">
    <h3>Login</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <div class="mb-2">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-2">
            <label>Password</label>
            <input type="password" name="password" class="form-control">
        </div>
        <button class="btn btn-primary w-100 mt-2">Login</button>
    </form>
</div>
@endsection
