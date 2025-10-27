@extends('layouts.app')

@section('title', 'Plată reușită')

@section('content')
    <div class="container text-center">
        <h1>Plata a fost procesată cu succes!</h1>
        <p>Mulțumim pentru achiziție.</p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Înapoi la Dashboard</a>
    </div>
@endsection
