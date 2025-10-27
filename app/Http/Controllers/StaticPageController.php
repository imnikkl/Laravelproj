<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StaticPageController extends Controller
{
    public function termsAndConditions()
    {
        return view('pages.terms'); // Returnează view-ul pentru Termeni și Condiții
    }
}
