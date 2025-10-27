@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Completează Formularul</h2>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('formular.submit') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Nume -->
            <div class="form-group">
                <label for="name">Nume</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Adresa de Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                @error('email')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Titlu -->
            <div class="form-group">
                <label for="title">Titlu Anunț</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
                @error('title')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Descriere -->
            <div class="form-group">
                <label for="description">Descriere</label>
                <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
                @error('description')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Imagini (opționale) -->
            <div class="form-group">
                <label>Imagini (opționale, maxim 3)</label>
                <div>
                    <input type="file" name="images[]" class="form-control mb-2">
                    <input type="file" name="images[]" class="form-control mb-2">
                    <input type="file" name="images[]" class="form-control">
                </div>
                @error('images')
                <div class="text-danger">{{ $message }}</div>
                @enderror
                @error('images.*')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Numere de contact -->
            <h4 class="mt-4">Metode de contact</h4>

            <!-- Număr de telefon -->
            <div class="form-group">
                <label for="phone_numbers">Număr de telefon</label>
                <input type="text" name="phone_numbers" id="phone_numbers" class="form-control" placeholder="+40722123456, +40733123456" value="{{ old('phone_numbers') }}">
                @error('phone_numbers')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Telegram -->
            <div class="form-group">
                <label for="telegram_contact">Telegram (număr sau username)</label>
                <input type="text" name="telegram_contact" id="telegram_contact" class="form-control" placeholder="Ex: @username sau +40722123456" value="{{ old('telegram_contact') }}">
                @error('telegram_contact')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- WhatsApp -->
            <div class="form-group">
                <label for="whatsapp_number">WhatsApp</label>
                <input type="text" name="whatsapp_number" id="whatsapp_number" class="form-control" placeholder="+40722123456" value="{{ old('whatsapp_number') }}">
                @error('whatsapp_number')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Viber -->
            <div class="form-group">
                <label for="viber_contact">Viber</label>
                <input type="text" name="viber_contact" id="viber_contact" class="form-control" placeholder="+40722123456" value="{{ old('viber_contact') }}">
                @error('viber_contact')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <!-- Buton de submit -->
            <button type="submit" class="btn btn-primary">Trimite</button>
        </form>
    </div>
@endsection
