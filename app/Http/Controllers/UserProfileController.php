<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function show(User $user)
    {
        // Preia anunțurile utilizatorului
        $ads = $user->ads()->latest()->get();

        return view('users.show', compact('user', 'ads'));
    }
}
