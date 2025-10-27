<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Afișează o pagină specifică cu anunțurile asociate.
     *
     * @param string $slug
     * @return \Illuminate\View\View
     */
    public function show($slug)
    {
        // Găsește pagina după slug
        $page = Page::where('slug', $slug)->firstOrFail();

        // Preia anunțurile asociate paginii, ordonate descrescător după dată
        $ads = $page->ads()->orderBy('created_at', 'desc')->paginate(10);

        // Returnează vederea cu datele necesare
        return view('pages.show', compact('page', 'ads'));
    }
}
