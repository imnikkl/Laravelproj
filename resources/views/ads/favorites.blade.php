@extends('layouts.app')

@section('title', 'Anunțuri Favorite')

@section('content')
    <div class="container mt-4">
        <h1 class="text-center mb-5">Anunțuri Favorite</h1>

        @if($ads->isEmpty())
            <p class="text-center">Nu există anunțuri favorite momentan.</p>
        @else
            <div class="row">
                @foreach ($ads as $ad)
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100">
                            <!-- Link către pagina de detalii a anunțului -->
                            <a href="{{ route('ads.show', $ad->id) }}">
                                <img src="{{ $ad->main_image ? asset('storage/' . $ad->main_image) : asset('images/default.jpg') }}" class="card-img-top" alt="{{ $ad->title }}">
                            </a>

                            <div class="card-body">
                                <h5 class="card-title">
                                    <!-- Link către pagina de detalii și pe titlu -->
                                    <a href="{{ route('ads.show', $ad->id) }}" class="text-dark">
                                        {{ $ad->title }}
                                    </a>
                                </h5>
                                <p class="card-text">{{ Str::limit($ad->description, 100) }}</p>
                                <p><strong>Preț:</strong> <span class="price-display">{{ $ad->price }}</span></p>
                                @if($ad->company_name)
                                    <p><strong>Companie:</strong> {{ $ad->company_name }}</p>
                                @endif
                                <!-- Verificăm dacă există o metodă de contact -->
                                @if($ad->phone_number || $ad->telegram_username || $ad->viber_number || $ad->whatsapp_number)
                                    <p><small>Contact:
                                            @if($ad->phone_number)
                                                Telefon: {{ $ad->phone_number }}
                                            @elseif($ad->telegram_username)
                                                Telegram: {{ $ad->telegram_username }}
                                            @elseif($ad->viber_number)
                                                Viber: {{ $ad->viber_number }}
                                            @elseif($ad->whatsapp_number)
                                                WhatsApp: {{ $ad->whatsapp_number }}
                                            @endif
                                        </small></p>
                                @endif

                                <!-- Buton pentru eliminarea din favorite -->
                                <form action="{{ route('ads.toggleFavorite', $ad->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fa fa-heart-broken"></i> Elimină din Favorite
                                    </button>
                                </form>
                            </div>

                            <div class="card-footer">
                                <small class="text-muted">Publicat la {{ $ad->created_at->format('d M, Y') }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
