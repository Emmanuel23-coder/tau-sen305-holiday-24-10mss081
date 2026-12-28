@extends('layouts.app')

@section('content')
    <form method="POST" action="{{ route('login') }}" class="card card-body mx-auto" style="max-width: 400px">
        @csrf
        <h3 class="text-center">Login</h3>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <input type="email" name="email" value="{{ old('email') }}" class="form-control mb-2" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <button class="btn btn-primary">Login</button>
    </form>
@endsection