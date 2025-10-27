@extends('layouts.app')

@section('title', 'Editează anunțul')

@section('content')
    <div class="container">
        <h1>Editează anunțul</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Ups!</strong> Au apărut probleme cu datele introduse.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ads.update', $ad->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Titlu -->
            <div class="form-group">
                <label for="title">Titlu</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $ad->title) }}" required>
                @error('title')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Descriere -->
            <div class="form-group">
                <label for="description">Descriere</label>
                <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description', $ad->description) }}</textarea>
                @error('description')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Preț -->
              <div class="form-group">
                <label for="price">Preț </label>
                <input type="text" name="price" id="price" class="form-control" value="{{ old('price') }}" required>
                @error('price')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Companie/Persoană -->
            <div class="form-group">
                <label for="company_name">Companie/Persoană</label>
                <input type="text" name="company_name" id="company_name" class="form-control" value="{{ old('company_name', $ad->company_name) }}">
                @error('company_name')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Imagine principală -->
            <div class="form-group">
                <label for="main_image">Imagine principală</label>
                <input type="file" name="main_image" id="main_image" class="form-control">
                @if($ad->main_image)
                    <img src="{{ asset('storage/' . $ad->main_image) }}" alt="Imagine principală" class="img-thumbnail mt-2" style="width: 150px;">
                @endif
                @error('main_image')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Imagini suplimentare -->
            <div class="form-group">
                <label>Imagini suplimentare (maxim 3)</label>
                <div>
                    @if($ad->additional_images)
                        @foreach (json_decode($ad->additional_images) as $image)
                            <img src="{{ asset('storage/' . $image) }}" alt="Imagine suplimentară" class="img-thumbnail mb-2" style="width: 100px;">
                        @endforeach
                    @endif
                    <input type="file" name="additional_images[]" class="form-control mb-2">
                    <input type="file" name="additional_images[]" class="form-control mb-2">
                    <input type="file" name="additional_images[]" class="form-control">
                </div>
                @error('additional_images')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                @error('additional_images.*')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            
            
            
            
            
            
            <!-- video -->
            
            
            <form action="{{ route('ads.update', $ad->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- Alte câmpuri din formular -->
    <div class="form-group">
        <label for="video">Fișier Video</label>
        <input 
            type="file" 
            name="video" 
            id="video" 
            class="form-control @error('video') is-invalid @enderror" 
            accept="video/mp4,video/avi,video/mpeg,video/quicktime"
        >
        @error('video')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
        @enderror

        @if($ad->video)
        <div class="mt-2">
            <label>Video curent:</label>
            <video width="320" height="240" controls>
                <source src="{{ asset('storage/' . $ad->video) }}" type="video/mp4">
                Browserul dvs. nu suportă redarea video.
            </video>
        </div>
        @endif
    </div>

            
            
            
            
            
            

            <!-- Categorie -->
            <div class="form-group">
                <label for="category_id">Categorie</label>
                <select name="category_id" id="category_id" class="form-control">
                    <option value="">Selectează o categorie</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $ad->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Pagini -->
            <div class="form-group">
                <label for="pages">Pagini</label>
                <select name="pages[]" id="pages" class="form-control" multiple required>
                    @foreach($pages as $page)
                        <option value="{{ $page->id }}" {{ in_array($page->id, old('pages', $ad->pages->pluck('id')->toArray())) ? 'selected' : '' }}>
                            {{ $page->name }}
                        </option>
                    @endforeach
                </select>
                @error('pages')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                @error('pages.*')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Metode de contact -->
            <h4 class="mt-4">Metode de contact</h4>

            <!-- Număr de telefon -->
            <div class="form-group">
                <label for="phone_number">Număr de telefon</label>
                <input type="tel" name="phone_number" id="phone_number" class="form-control" placeholder="+40722123456" value="{{ old('phone_number', $ad->phone_number) }}">
                @error('phone_number')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Username Telegram -->
            <div class="form-group">
                <label for="telegram_username">Username Telegram</label>
                <input type="text" name="telegram_username" id="telegram_username" class="form-control" placeholder="Ex: nume_utilizator" value="{{ old('telegram_username', $ad->telegram_username) }}">
                @error('telegram_username')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Număr Viber -->
            <div class="form-group">
                <label for="viber_number">Număr Viber</label>
                <input type="tel" name="viber_number" id="viber_number" class="form-control" placeholder="+40722123456" value="{{ old('viber_number', $ad->viber_number) }}">
                @error('viber_number')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Număr WhatsApp -->
            <div class="form-group">
                <label for="whatsapp_number">Număr WhatsApp</label>
                <input type="tel" name="whatsapp_number" id="whatsapp_number" class="form-control" placeholder="+40722123456" value="{{ old('whatsapp_number', $ad->whatsapp_number) }}">
                @error('whatsapp_number')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Buton de submit -->
            <button type="submit" class="btn btn-primary">Actualizează anunțul</button>
        </form>
    </div>
@endsection
