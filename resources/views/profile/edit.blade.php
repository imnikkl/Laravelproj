@extends('layouts.app')

@section('title', 'Profilul meu')

@section('content')
    <div class="container">
        <h1 class="text-center mb-4">Profilul meu</h1>

        <div class="row">
            <!-- Coloană stânga: informații despre utilizator -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <!-- Imagine de profil -->
                        <div class="mb-3">
                            <img src="{{ $user->profile_image ? asset('storage/' . $user->profile_image) : 'https://via.placeholder.com/150' }}"
                                 alt="Profil"
                                 class="rounded-circle img-thumbnail"
                                 width="150" height="150">
                        </div>

                        <!-- Nume și email -->
                        <h3 class="mb-1">{{ $user->name }}</h3>
                        <p class="text-muted mb-2">{{ $user->email }}</p>

                        <!-- Data înregistrării -->
                        <p class="mb-1"><strong>Membru din:</strong> {{ $user->created_at->format('d M Y') }}</p>

                        <!-- Număr de anunțuri favorite -->
                        <p class="mb-3"><strong>Anunțuri favorite:</strong> {{ $favoritesCount }}</p>

                        <!-- Buton pentru editarea profilului -->
                        <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit mr-1"></i> Editează profilul
                        </a>
                    </div>
                </div>
            </div>

            <!-- Coloană dreapta: anunțurile publicate de utilizator -->
            <div class="col-md-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0"><i class="fas fa-newspaper mr-2"></i>Anunțurile mele</h4>
                    <!-- Poți adăuga un buton "Adaugă anunț" aici, dacă dorești -->
                    <!-- <a href="{{ route('ads.create') }}" class="btn btn-success btn-sm"><i class="fas fa-plus-circle"></i> Adaugă anunț</a> -->
                </div>

                @if($ads->isEmpty())
                    <p class="text-muted">Nu ai publicat încă niciun anunț.</p>
                @else
                    <div class="row">
                        @foreach($ads as $ad)
                            <div class="col-md-6 mb-4">
                                <div class="card shadow-sm h-100">
                                    <a href="{{ route('ads.show', $ad->id) }}">
                                        <img src="{{ $ad->main_image ? asset('storage/' . $ad->main_image) : 'https://via.placeholder.com/300' }}"
                                             class="card-img-top"
                                             alt="{{ $ad->title }}">
                                    </a>
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title mb-2">{{ $ad->title }}</h5>
                                        <p class="card-text flex-fill">{{ Str::limit($ad->description, 50) }}</p>
                                        <p class="mb-2"><strong>Preț:</strong> {{ $ad->price }}</p>
                                        <a href="{{ route('ads.show', $ad->id) }}" class="btn btn-primary btn-sm mt-auto align-self-start">
                                            <i class="fas fa-eye mr-1"></i> Vezi detalii
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
