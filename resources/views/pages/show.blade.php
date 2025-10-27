{{-- resources/views/pages/show.blade.php --}}
@extends('layouts.app')

@section('title', $page->name)

@section('content')
    <div class="container">
        <h1>{{ $page->name }}</h1>

        @if($ads->count())
            <div class="row">
                @foreach($ads as $ad)
                    <div class="col-md-4">
                        <div class="card mb-4">
                            @if($ad->main_image)
                                <img src="{{ asset('storage/' . $ad->main_image) }}" class="card-img-top" alt="{{ $ad->title }}">
                            @else
                                <img src="{{ asset('images/default.jpg') }}" class="card-img-top" alt="Imagine implicită">
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $ad->title }}</h5>
                                <p class="card-text">{{ Str::limit($ad->description, 100) }}</p>
                               <p><strong>Preț:</strong> <span class="price-display">{{ $ad->price }}</span></p>
                                <a href="{{ route('ads.show', $ad->id) }}" class="btn btn-primary">Vezi detalii</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Paginare stilizată -->
        <div class="pagination-container">
            <div class="d-flex justify-content-center">
                {{ $ads->onEachSide(1)->appends(request()->except('page'))->links('pagination::bootstrap-4') }}
            </div>
        </div>
        @else
            <p>Nu există anunțuri disponibile pe această pagină.</p>
        @endif
    </div>
@endsection
