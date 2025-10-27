@extends('layouts.app')

@section('title', 'Editează Profilul')

@section('content')
    <div class="container">
        <h1>Editează Profilul</h1>

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="name">Nume:</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>

            <button type="submit" class="btn btn-success">Salvează modificările</button>
        </form>
    </div>
@endsection
