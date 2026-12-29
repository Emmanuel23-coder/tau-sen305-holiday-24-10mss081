@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto my-4" style="max-width: 420px">
    <form method="POST" action="{{ route('register') }}" class="card-body p-4 p-md-5">
        @csrf
        <h3 class="fw-bold text-center mb-1">Register</h3>
        <p class="text-muted text-center mb-4">Create your account</p>

        @if ($errors->any())
            <div class="alert alert-danger small">{{ $errors->first() }}</div>
        @endif

        <div class="input-group mb-3">
            <span class="input-group-text bg-white"><i class="bi bi-person"></i></span>
            <input name="name" value="{{ old('name') }}" class="form-control py-2" placeholder="Full Name" required autofocus>
        </div>
        <div class="input-group mb-3">
            <span class="input-group-text bg-white"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control py-2" placeholder="Email Address" required>
        </div>
        <div class="input-group mb-3">
            <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" class="form-control py-2" placeholder="Password (8+ characters)" required>
        </div>
        <div class="input-group mb-4">
            <span class="input-group-text bg-white"><i class="bi bi-lock"></i></span>
            <input type="password" name="password_confirmation" class="form-control py-2" placeholder="Confirm Password" required>
        </div>

        <button class="btn btn-primary w-100 py-2">Register</button>
        <p class="text-center small text-muted mt-3 mb-0">Already have an account? <a href="{{ route('login') }}">Login</a></p>
    </form>
</div>
@endsection