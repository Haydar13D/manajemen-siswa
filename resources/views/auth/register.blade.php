@extends('layouts.dashboard')

@section('content')
<div class="col-md-5 mx-auto mt-5">
    <h3>Register User</h3>

    <form method="POST" action="{{ url('/register') }}">
        @csrf
        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-2">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-2">
            <label>Password</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-2">
            <label>Role</label>
            <select name="role" class="form-control">
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <button class="btn btn-success w-100 mt-3">Register</button>
    </form>
</div>
@endsection
