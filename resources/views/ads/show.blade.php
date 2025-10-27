@extends('layouts.app')

@section('title', $ad->title)

@section('content')
    <div class="container mt-4">
        <div class="row">
            <!-- Col stângă: Imagini & Video -->
            <div class="col-md-6">
                <div class="relative image-container">
                    <!-- Imagine principală -->
                    @if($ad->main_image)
                        <img
                            id="mainImage"
                            src="{{ asset('storage/' . $ad->main_image) }}"
                            class="img-fluid mb-3 w-100"
                            alt="{{ $ad->title }}"
                        />
                    @endif

                    <!-- Imagini suplimentare -->
                    @if($ad->additional_images)
                        <div class="d-flex flex-wrap mt-4">
                            <!-- Thumbnail cu imaginea principală -->
                            <button
                                onclick="changeImage('{{ asset('storage/' . $ad->main_image) }}')"
                                class="border border-muted rounded-lg p-1 mr-2 mb-2"
                            >
                                <img
                                    src="{{ asset('storage/' . $ad->main_image) }}"
                                    alt="Thumbnail principal"
                                    class="img-thumbnail"
                                    style="width: 100px; height: 100px; object-fit: cover;"
                                >
                            </button>

                            <!-- Thumbnail-uri imagini suplimentare -->
                            @foreach(json_decode($ad->additional_images) as $index => $image)
                                <button
                                    onclick="changeImage('{{ asset('storage/' . $image) }}')"
                                    class="border border-muted rounded-lg p-1 mr-2 mb-2"
                                >
                                    <img
                                        src="{{ asset('storage/' . $image) }}"
                                        alt="Thumbnail suplimentar"
                                        class="img-thumbnail"
                                        style="width: 100px; height: 100px; object-fit: cover;"
                                    >
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <!-- Video (thumbnail + modal) -->
                    @if($ad->video)
                        <div class="video-thumbnail-container mt-4">
                            <!-- Thumbnail (placeholder) + buton de Play -->
                            <a href="#" data-toggle="modal" data-target="#videoModal">
                                <img
                                    src="{{ asset('images/video-placeholder.png') }}"
                                    alt="Video Thumbnail"
                                    class="img-fluid"
                                >
                                <span class="video-play-icon">&#9658;</span>
                            </a>
                        </div>

                        <!-- Modal pentru video (Bootstrap 4) -->
                        <div
                            class="modal fade"
                            id="videoModal"
                            tabindex="-1"
                            role="dialog"
                            aria-labelledby="videoModalLabel"
                            aria-hidden="true"
                        >
                            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                <div class="modal-content position-relative">
                                    <!-- Buton de închidere (Bootstrap 4) -->
                                    <button
                                        type="button"
                                        class="close position-absolute"
                                        style="top: 15px; right: 20px;"
                                        data-dismiss="modal"
                                        aria-label="Close"
                                    >
                                        <span aria-hidden="true">&times;</span>
                                    </button>

                                    <!-- Player-ul video -->
                                    <div class="modal-body p-0">
                                        <video controls class="w-100">
                                            <source src="{{ asset('storage/' . $ad->video) }}" type="video/mp4">
                                            Browserul tău nu suportă video-uri HTML5.
                                        </video>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

            <!-- Col dreapta: Detalii anunț -->
            <div class="col-md-6">
                <h1>{{ $ad->title }}</h1>

                <!-- Info utilizator (vânzător) -->
                @if($ad->user)
                    <p class="text-muted">
                        Publicat de:
                        <a href="{{ route('users.show', $ad->user->id) }}" class="font-weight-bold">
                            {{ $ad->user->name }}
                        </a>
                        <br>
                        @if($ad->user->profile_image)
                            <img
                                src="{{ asset('storage/' . $ad->user->profile_image) }}"
                                alt="{{ $ad->user->name }}"
                                class="rounded-circle"
                                width="40" height="40"
                            >
                        @else
                            <img
                                src="https://via.placeholder.com/40"
                                alt="{{ $ad->user->name }}"
                                class="rounded-circle"
                                width="40" height="40"
                            >
                        @endif
                        <br>
                        Cont creat la: {{ $ad->user->created_at->format('d.m.Y') }}
                    </p>
                @endif

                <p>{{ $ad->description }}</p>
                <p>
                    <strong>
                        <i class="fas fa-tag mr-1"></i>
                        Preț:
                    </strong>
                    <span class="price-display">{{ $ad->price }}</span>
                </p>
                <p>
                    <strong>
                        <i class="fas fa-building mr-1"></i>
                        Companie:
                    </strong>
                    {{ $ad->company_name }}
                </p>

                <!-- Pagini (dacă există) -->
                @if($ad->pages->count() > 0)
                    <p>
                        <strong>
                            <i class="fas fa-file-alt mr-1"></i>
                            Afișat pe paginile:
                        </strong>
                        @foreach($ad->pages as $page)
                            {{ $page->name }}{{ !$loop->last ? ', ' : '' }}
                        @endforeach
                    </p>
                @endif

                <!-- Contact -->
                @if($ad->phone_number || $ad->telegram_username || $ad->viber_number || $ad->whatsapp_number)
                    <p>
                        <small><strong>Contact:</strong>
                            @if($ad->phone_number)
                                Telefon: {{ $ad->phone_number }}
                            @elseif($ad->telegram_username)
                                Telegram: {{ $ad->telegram_username }}
                            @elseif($ad->viber_number)
                                Viber: {{ $ad->viber_number }}
                            @elseif($ad->whatsapp_number)
                                WhatsApp: {{ $ad->whatsapp_number }}
                            @endif
                        </small>
                    </p>
                @endif

                <!-- Butoane de contact -->
                <div class="mt-4">
                    <h5>Contactează vânzătorul:</h5>
                    <div class="d-flex flex-wrap">
                        @if($ad->phone_number)
                            <a href="tel:{{ $ad->phone_number }}" class="btn btn-success mr-2 mb-2">
                                <i class="fa fa-phone"></i> Sună
                            </a>
                        @endif
                        @if($ad->telegram_username)
                            <a href="https://t.me/{{ $ad->telegram_username }}" target="_blank" class="btn btn-primary mr-2 mb-2">
                                <i class="fab fa-telegram-plane"></i> Telegram
                            </a>
                        @endif
                        @if($ad->viber_number)
                            <a href="viber://chat?number={{ $ad->viber_number }}" class="btn btn-secondary mr-2 mb-2" style="background-color: #59267C; border: none;">
                                <i class="fab fa-viber"></i> Viber
                            </a>
                        @endif
                        @if($ad->whatsapp_number)
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', $ad->whatsapp_number) }}" target="_blank" class="btn btn-success mr-2 mb-2">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Buton Favorite -->
                <div class="mt-3">
                    <form action="{{ route('ads.toggleFavorite', $ad->id) }}" method="POST">
                        @csrf
                        @if(in_array($ad->id, $favoriteIds ?? []))
                            <button type="submit" class="btn btn-danger">
                                <i class="fa fa-heart"></i> Elimină din Favorite
                            </button>
                        @else
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fa fa-heart"></i> Adaugă la Favorite
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        </div>

        <!-- Anunțuri similare -->
        <div class="row mt-5">
            <div class="col-12">
                <h3>Anunțuri similare</h3>
            </div>
            @foreach ($similarAds as $similarAd)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <a href="{{ route('ads.show', $similarAd->id) }}">
                            <img
                                src="{{ $similarAd->main_image ? asset('storage/' . $similarAd->main_image) : asset('images/default.jpg') }}"
                                class="card-img-top"
                                alt="{{ $similarAd->title }}"
                            >
                        </a>
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('ads.show', $similarAd->id) }}" class="text-dark">
                                    {{ $similarAd->title }}
                                </a>
                            </h5>
                            <p class="card-text">{{ Str::limit($similarAd->description, 100) }}</p>
                            <p>
                                <strong>Preț:</strong>
                                <span class="price-display">{{ $similarAd->price }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Overlay pentru imaginea mărită -->
    <div id="imageOverlay" class="overlay hidden" onclick="closeOverlay()">
        <span id="closeOverlay" class="close">&times;</span>
        <img id="overlayImage" class="overlay-content" src="" alt="Imagine Mare" onclick="event.stopPropagation();">
        <div id="prevImage" class="prev" onclick="changeOverlayImage('prev'); event.stopPropagation();">&#10094;</div>
        <div id="nextImage" class="next" onclick="changeOverlayImage('next'); event.stopPropagation();">&#10095;</div>
    </div>
@endsection

@push('styles')
    <style>
        /* Overlay pentru imagine */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        .overlay.hidden {
            display: none;
        }
        .overlay-content {
            max-width: 90%;
            max-height: 90%;
        }
        .close {
            position: absolute;
            top: 20px;
            right: 35px;
            font-size: 2rem;
            color: #fff;
            cursor: pointer;
        }
        .prev, .next {
            position: absolute;
            top: 50%;
            color: #fff;
            font-size: 3rem;
            cursor: pointer;
            user-select: none;
            transform: translateY(-50%);
        }
        .prev {
            left: 20px;
        }
        .next {
            right: 20px;
        }

        /* Video thumbnail */
        .video-thumbnail-container {
            position: relative;
            display: inline-block;
            max-width: 300px;
            cursor: pointer;
        }
        .video-play-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 3rem;
            color: white;
            opacity: 0.8;
            transition: opacity 0.3s ease;
        }
        .video-thumbnail-container:hover .video-play-icon {
            opacity: 1;
        }


    </style>
@endpush

@push('scripts')
    <script>
        // Adunăm imaginile (main + additional)
        var images = [];
        @if($ad->main_image)
        images.push("{{ asset('storage/' . $ad->main_image) }}");
        @endif
        @if($ad->additional_images)
        @foreach(json_decode($ad->additional_images) as $image)
        images.push("{{ asset('storage/' . $image) }}");
        @endforeach
        @endif

        var currentImageIndex = 0;

        function changeImage(imageSrc) {
            var mainImage = document.getElementById('mainImage');
            mainImage.src = imageSrc;
            currentImageIndex = images.indexOf(imageSrc);
        }

        function openOverlay(index) {
            currentImageIndex = index;
            var overlay = document.getElementById('imageOverlay');
            var overlayImage = document.getElementById('overlayImage');
            overlayImage.src = images[currentImageIndex];
            overlay.classList.remove('hidden');
        }

        function closeOverlay() {
            var overlay = document.getElementById('imageOverlay');
            overlay.classList.add('hidden');
        }

        function changeOverlayImage(direction) {
            if (direction === 'next') {
                currentImageIndex = (currentImageIndex + 1) % images.length;
            } else if (direction === 'prev') {
                currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
            }
            var overlayImage = document.getElementById('overlayImage');
            overlayImage.src = images[currentImageIndex];
        }

        // Când dau click pe imaginea principală, deschide overlay
        var mainImageEl = document.getElementById('mainImage');
        if (mainImageEl) {
            mainImageEl.addEventListener('click', function() {
                openOverlay(currentImageIndex);
            });
        }

        // Închide overlay la Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeOverlay();
            }
        });

        // Navigare stânga/dreapta în overlay cu săgețile
        document.addEventListener('keydown', function(event) {
            var overlay = document.getElementById('imageOverlay');
            if (overlay.classList.contains('hidden')) return;

            if (event.key === 'ArrowRight') {
                changeOverlayImage('next');
            } else if (event.key === 'ArrowLeft') {
                changeOverlayImage('prev');
            }
        });
    </script>
@endpush
