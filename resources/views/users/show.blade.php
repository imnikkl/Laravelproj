@extends('layouts.app')

@section('title', 'Profil Utilizator - ' . $user->name)

@section('content')
    <div class="container mt-4">
        <!-- Secțiune de date despre utilizator -->
        <div class="card mb-4">
            <div class="card-body d-flex align-items-center">
                <!-- Imagine de profil -->
                <div class="mr-4">
                    @if($user->profile_image)
                        <img src="{{ asset('storage/' . $user->profile_image) }}" alt="{{ $user->name }}" class="rounded-circle" width="100" height="100">
                    @else
                        <img src="https://via.placeholder.com/100" alt="{{ $user->name }}" class="rounded-circle" width="100" height="100">
                    @endif
                </div>

                <!-- Informații despre utilizator -->
                <div>
                    <h1 class="h4 mb-1">{{ $user->name }}</h1>
                    <p class="text-muted mb-2">Cont creat la: {{ $user->created_at->format('d.m.Y') }}</p>

                    <!-- Poți adăuga alte informații precum email, număr de anunțuri etc. -->
                    <!-- Ex: <p>Email: {{ $user->email }}</p> -->
                </div>
            </div>
        </div>

        <!-- Secțiune anunțuri utilizator -->
        <h2 class="h5 mb-3">Anunțurile utilizatorului</h2>
        @if($ads->isEmpty())
            <p class="text-muted">Acest utilizator nu a adăugat încă anunțuri.</p>
        @else
            <div class="row">
                @foreach($ads as $ad)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <a href="{{ route('ads.show', $ad->id) }}">
                                <img src="{{ $ad->main_image ? asset('storage/' . $ad->main_image) : asset('images/default.jpg') }}"
                                     class="card-img-top" alt="{{ $ad->title }}">
                            </a>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    <a href="{{ route('ads.show', $ad->id) }}" class="text-dark text-decoration-none">
                                        {{ $ad->title }}
                                    </a>
                                </h5>
                                <p class="card-text flex-fill">{{ Str::limit($ad->description, 100) }}</p>
                                <p class="mb-0"><strong>Preț:</strong> {{ $ad->price }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
