@extends('layouts.app')

@section('title', 'Plată anulată')

@section('content')
    <div class="container text-center">
        <h1>Plata a fost anulată!</h1>
        <p>Dacă ai nevoie de ajutor, contactează-ne.</p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Înapoi la Dashboard</a>
    </div>
@endsection
