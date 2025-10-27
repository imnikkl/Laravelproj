@extends('layouts.app')

@section('title', 'MVP-Tablou Anunturi')

@section('content')
    <div class="container">
        <h1>Lista Anunțurilor</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

       <!-- Formular de căutare și filtrare -->
<form action="{{ route('ads.index') }}" method="GET" class="form-inline mb-4">
    <div class="form-group mr-2">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    <i class="fas fa-search"></i>
                </span>
            </div>
            <input type="text" name="search" class="form-control" placeholder="Caută..." value="{{ request('search') }}">
        </div>
    </div>
    <div class="form-group mr-2">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    <i class="fas fa-list"></i>
                </span>
            </div>
            <select name="category" class="form-control">
                <option value="">Toate categoriile</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="form-group mr-2">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    <i class="fas fa-file-alt"></i>
                </span>
            </div>
            <select name="page_id" class="form-control">
                <option value="">Toate paginile</option>
                @foreach($pages as $page)
                    <option value="{{ $page->id }}" {{ request('page_id') == $page->id ? 'selected' : '' }}>
                        {{ $page->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="form-group mr-2">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">
                    <i class="fas fa-building"></i>
                </span>
            </div>
            <select name="company_name" class="form-control">
                <option value="">Toate companiile</option>
                @foreach($companies as $company)
                    <option value="{{ $company }}" {{ request('company_name') == $company ? 'selected' : '' }}>
                        {{ $company }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-search"></i> Caută
    </button>
</form>





<!-- Lista anunțurilor -->
<div class="row">
    @forelse($ads as $ad)
        <div class="col-md-4">
            <div class="card mb-4 position-relative">
                <!-- Buton de favorite în colțul din dreapta sus -->
                <form action="{{ route('ads.toggleFavorite', $ad->id) }}" method="POST" class="favorite-button">
                    @csrf
                    @if(in_array($ad->id, $favoriteIds ?? []))
                        <button type="submit" class="btn btn-sm btn-warning">
                            <i class="fas fa-heart"></i>
                        </button>
                    @else
                        <button type="submit" class="btn btn-sm btn-outline-primary">
                            <i class="far fa-heart"></i>
                        </button>
                    @endif
                </form>

                <img src="{{ asset('storage/' . $ad->main_image) }}" class="card-img-top" alt="{{ $ad->title }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $ad->title }}</h5>
                    <p class="card-text">{{ Str::limit($ad->description, 100) }}</p>
                    <p>
                        <i class="fas fa-building mr-1"></i>
                        <strong>Companie:</strong> {{ $ad->company_name }}
                    </p>
                    <p>
                        <i class="fas fa-tag mr-1"></i>
                        <strong>Preț:</strong> <span class="price-display">{{ $ad->price }}</span>
                    </p>
                    <a href="{{ route('ads.show', $ad->id) }}" class="btn btn-primary">
                        <i class="fas fa-info-circle"></i> Vezi detalii
                    </a>
                </div>
                <div class="card-footer">
                    <small class="text-muted">
                        <i class="fas fa-calendar-alt mr-1"></i>
                        Publicat la {{ $ad->created_at->format('d M, Y') }}
                    </small>
                </div>
            </div>
        </div>
    @empty
        <p>Nu există anunțuri disponibile.</p>
    @endforelse
</div>



        <!-- Paginare stilizată -->
        <div class="pagination-container">
            <div class="d-flex justify-content-center">
                {{ $ads->onEachSide(1)->appends(request()->except('page'))->links('pagination::bootstrap-4') }}
            </div>
        </div>
@endsection


