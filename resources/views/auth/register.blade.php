@extends('layouts.app')

@section('content')
    <form method="POST" action="{{ route('register') }}" class="card card-body mx-auto" style="max-width: 400px">
        @csrf
        <h3 class="text-center">Register</h3>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <input name="name" value="{{ old('name') }}" class="form-control mb-2" placeholder="Full name" required>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-2" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password (8+ characters)" required>
        <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Confirm password" required>
        <button class="btn btn-primary">Register</button>
    </form>
@endsection