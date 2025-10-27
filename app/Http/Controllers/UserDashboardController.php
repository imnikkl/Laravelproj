<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserDashboardController extends Controller
{
    /**
     * Afișează dashboard-ul utilizatorului.
     */
    public function index()
    {
        $user = Auth::user();
        // Afișăm anunțurile cu paginare pentru a nu încărca prea mult pagina
        $ads = $user->ads()->orderBy('created_at', 'desc')->paginate(9);

        // Obținem plățile utilizatorului
        $payments = $user->payments()->orderBy('created_at', 'desc')->get();

        return view('dashboard', compact('user', 'ads', 'payments'));
    }

    /**
     * Actualizează poza de profil a utilizatorului.
     */
    public function updateProfileImage(Request $request)
    {
        $request->validate([
            'profile_image' => 'nullable|image|max:2048',
        ]);

        $user = Auth::user();

        if ($request->hasFile('profile_image')) {
            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }

            $path = $request->file('profile_image')->store('profile_images', 'public');
            $user->profile_image = $path;
            $user->save();
        }

        return redirect()->route('dashboard')->with('success', 'Poza de profil a fost actualizată cu succes!');
    }
}
