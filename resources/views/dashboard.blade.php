@extends('layouts.app')

@section('title', 'Dashboard Utilizator')

@section('content')
<div class="container py-4 bg-dark text-white">
    <h1 class="mb-4 text-center display-4">Dashboard utilizator</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row gx-4 gy-4">
        <!-- Informații utilizator -->
        <div class="col-md-4">
            <div class="card shadow-sm bg-secondary text-white">
                <div class="card-body text-center">
                    @php
                        $profileImage = $user->profile_image
                            ? asset('storage/' . $user->profile_image)
                            : 'https://via.placeholder.com/150';
                    @endphp
                    <img src="{{ $profileImage }}" alt="Profil" class="rounded-circle img-thumbnail mb-3" width="150" height="150">

                    <h3 class="mb-2 h5">{{ $user->name }}</h3>
                    <p class="mb-1"><i class="fas fa-envelope"></i> {{ $user->email }}</p>
                    <p class="mb-1"><strong>Membru din:</strong> {{ $user->created_at->format('d.m.Y') }}</p>
                    <p class="mb-3"><strong>Anunțuri gratuite rămase:</strong> {{ $user->free_ads_remaining }}</p>

                    <!-- Formular încărcare poză de profil -->
                    <form action="{{ route('dashboard.profile_image') }}" method="POST" enctype="multipart/form-data" class="mt-3 text-start">
                        @csrf
                        <label for="profile_image" class="form-label font-weight-bold">Încărcați o nouă poză de profil</label>
                        <input type="file" class="form-control form-control-sm mb-3" name="profile_image" id="profile_image">
                        
                        <button type="submit" class="btn btn-primary btn-block w-100">
                            <i class="fas fa-upload me-1"></i> Actualizează poza
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Secțiunea anunțuri și plăți -->
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                <h2 class="h4 mb-2 mb-sm-0"><i class="fas fa-newspaper me-2"></i>Anunțurile mele</h2>
                <div class="d-flex flex-wrap">
                    @if($user->free_ads_remaining == 0)
                        <!-- Dacă nu mai are anunțuri gratuite, afișăm buton de plată -->
                        <a href="{{ route('payment.checkout') }}" class="btn btn-success btn-sm me-2 mb-2">
                            <i class="fas fa-credit-card me-1"></i> Achită acum
                        </a>
                    @endif
                    <a href="{{ route('ads.create') }}" class="btn btn-success btn-sm mb-2">
                        <i class="fas fa-plus-circle me-1"></i> Adaugă anunț
                    </a>
                </div>
            </div>

            <!-- Tabel anunțuri -->
            @if($ads->count())
                <div class="table-responsive mb-5">
                    <table class="table table-striped table-bordered align-middle text-white" style="background-color: #343a40;">
                        <thead class="thead-dark">
                            <tr>
                                <th>Titlu</th>
                                <th>Preț</th>
                                <th>Companie</th>
                                <th>Data Creării</th>
                                <th style="width:150px;">Acțiuni</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($ads as $ad)
                            <tr>
                                <td class="fw-bold text-white">{{ $ad->title }}</td>
                                <td class="text-white">{{ $ad->price }}</td>
                                <td class="text-white">{{ $ad->company_name }}</td>
                                <td class="text-white">{{ $ad->created_at->format('d.m.Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('ads.show', $ad->id) }}" class="btn btn-sm btn-info mb-1">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('ads.edit', $ad->id) }}" class="btn btn-sm btn-warning mb-1 text-dark">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <!-- Decomentează pentru ștergere:
                                    <form action="{{ route('ads.destroy', $ad->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Ești sigur că vrei să ștergi acest anunț?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    -->
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                    <!-- Paginare -->
                    <div class="d-flex justify-content-center">
                        {{ $ads->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @else
                <p class="text-white-50">Nu ai încă anunțuri postate. Folosește butonul <strong>"Adaugă anunț"</strong> pentru a crea primul tău anunț.</p>
            @endif

            <!-- Secțiunea plăți -->
            <h4 class="h5 mb-3"><i class="fas fa-receipt me-2"></i>Plățile mele</h4>
            @if($payments->isEmpty())
                <p class="text-white-50">Nu ai efectuat încă nicio plată.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle text-white" style="background-color: #343a40;">
                        <thead class="thead-dark">
                        <tr>
                            <th>Suma</th>
                            <th>Monedă</th>
                            <th>Status</th>
                            <th>Dată</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td class="text-white">{{ number_format($payment->amount / 100, 2) }}</td>
                                <td class="text-white">{{ strtoupper($payment->currency) }}</td>
                                <td>
                                    @if($payment->status === 'succeeded')
                                        <span class="badge bg-success">Succes</span>
                                    @elseif($payment->status === 'pending')
                                        <span class="badge bg-warning text-dark">În așteptare</span>
                                    @else
                                        <span class="badge bg-danger">Eșuat</span>
                                    @endif
                                </td>
                                <td class="text-white">{{ $payment->created_at->format('d.m.Y H:i') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
