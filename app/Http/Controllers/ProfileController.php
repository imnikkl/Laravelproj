<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        // Obținem utilizatorul autentificat
        $user = $request->user();

        // Calculăm numărul de anunțuri favorite din sesiune
        $favoritesCount = session()->get('favorites') ? count(session()->get('favorites')) : 0;

        // Obținem anunțurile publicate de utilizator
        $ads = $user->ads()->latest()->get();

        return view('profile.edit', [
            'user' => $user,
            'ads' => $ads,
            'favoritesCount' => $favoritesCount,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Actualizăm informațiile utilizatorului
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null; // Resetăm verificarea email-ului dacă este schimbat
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'], // Verificăm parola curentă
        ]);

        $user = $request->user();

        Auth::logout();

        // Ștergem utilizatorul din baza de date
        $user->delete();

        // Invalidăm sesiunea
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
