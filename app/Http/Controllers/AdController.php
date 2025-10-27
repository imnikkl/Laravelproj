<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\Category;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdController extends Controller
{
    /**
     * Afișează lista anunțurilor.
     */
    public function index(Request $request)
    {
        $query = Ad::query();

        // Funcționalitatea de căutare pentru titlu, descriere și companie
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('description', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('company_name', 'LIKE', '%' . $request->search . '%');
            });
        }

        // Filtrare după categorie
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // Filtrare după pagină
        if ($request->has('page_id') && $request->page_id != '') {
            $query->whereHas('pages', function ($q) use ($request) {
                $q->where('pages.id', $request->page_id);
            });
        }

        // Filtrare după companie
        if ($request->has('company_name') && $request->company_name != '') {
            $query->where('company_name', $request->company_name);
        }

        // Paginare și ordonare
        $ads = $query->orderBy('created_at', 'desc')->paginate(15);
        $categories = Category::all();
        $pages = Page::all();

        // Obținem lista unică de denumiri ale companiilor pentru filtrare
        $companies = Ad::select('company_name')->distinct()->pluck('company_name');

        // Obține lista de favorite din sesiune
        $favoriteIds = session()->get('favorites', []);

        return view('ads.index', compact('ads', 'categories', 'pages', 'companies', 'favoriteIds'));
    }

    /**
     * Afișează formularul pentru crearea unui anunț nou.
     * Dacă utilizatorul are anunțuri gratuite rămase, afișează direct formularul.
     * Dacă nu, redirecționează către plată.
     */
    public function create()
    {
        $user = Auth::user();

        // Verificăm dacă utilizatorul poate posta un anunț gratuit
        if (!$user->canPostFreeAd()) {
            // Redirecționăm către plată
            return redirect()->route('payment.checkout')->with('info', 'Ai epuizat anunțurile gratuite. Te rugăm să achiți pentru a adăuga un nou anunț.');
        }

        $categories = Category::all();
        $pages = Page::all();
        return view('ads.create', compact('categories', 'pages'));
    }

    /**
     * Salvează un anunț nou în baza de date.
     * Dacă utilizatorul are anunțuri gratuite, postează direct și decrementează.
     * Dacă nu are, redirecționează către plată.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Verificăm din nou, în caz că cineva încearcă direct pe store
        if (!$user->canPostFreeAd()) {
            return redirect()->route('payment.checkout')->with('info', 'Nu mai ai anunțuri gratuite. Te rugăm să achiți.');
        }

        // Validează cererea
        $validatedData = $request->validate([
            'title'               => 'required|string|max:255',
            'description'         => 'required|string|max:1000',
            'accept_terms'        => 'accepted', // Validare pentru caseta
            'price'               => 'required|string|max:255',
            'main_image'          => 'required|image|max:10240',
            'additional_images'   => 'nullable|array|max:3',
            'additional_images.*' => 'nullable|image|max:10240',
            'category_id'         => 'nullable|exists:categories,id',
            'phone_number'        => 'nullable|string|regex:/^\+?[0-9]{7,15}$/',
            'telegram_username'   => 'nullable|string|max:50',
            'viber_number'        => 'nullable|string|regex:/^\+?[0-9]{7,15}$/',
            'whatsapp_number'     => 'nullable|string|regex:/^\+?[0-9]{7,15}$/',
            'pages'               => 'required|array',
            'pages.*'             => 'exists:pages,id',
            'company_name'        => 'required|string|max:255',
            'video'               => 'nullable|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime|max:30720',
        ]);

        // Adaugă user_id în datele validate
        $validatedData['user_id'] = $user->id;

        // Salvează imaginea principală
        if ($request->hasFile('main_image')) {
            $mainImagePath = $request->file('main_image')->store('ads', 'public');
            $validatedData['main_image'] = $mainImagePath;
        }

        // Salvează imaginile suplimentare
        $additionalImages = [];
        if ($request->hasFile('additional_images')) {
            foreach ($request->file('additional_images') as $image) {
                $path = $image->store('ads', 'public');
                $additionalImages[] = $path;
            }
        }
        $validatedData['additional_images'] = json_encode($additionalImages);

        // Salvează videoclipul
        if ($request->hasFile('video')) {
            $videoPath = $request->file('video')->store('ads/videos', 'public');
            $validatedData['video'] = $videoPath;
        }

        // Creează anunțul
        $ad = Ad::create($validatedData);

        // Asociază paginile selectate
        $ad->pages()->attach($request->pages);

        // Decrementăm anunțurile gratuite ale utilizatorului
        $user->decrementFreeAds();

        return redirect()->route('ads.show', $ad->id)->with('success', 'Anunțul a fost creat cu succes!');
    }

    /**
     * Afișează detaliile unui anunț și anunțurile similare.
     */
    public function show($id)
    {
        $ad = Ad::findOrFail($id);

        // Găsim anunțuri similare pe baza titlului, descrierii și companiei
        $similarAds = Ad::where('id', '!=', $ad->id)
            ->where(function ($query) use ($ad) {
                $query->where('title', 'LIKE', '%' . $ad->title . '%')
                    ->orWhere('description', 'LIKE', '%' . $ad->description . '%')
                    ->orWhere('company_name', 'LIKE', '%' . $ad->company_name . '%');
            })
            ->limit(5)
            ->get();

        // Obține lista de favorite din sesiune
        $favoriteIds = session()->get('favorites', []);

        return view('ads.show', compact('ad', 'similarAds', 'favoriteIds'));
    }

    /**
     * Afișează formularul de editare a unui anunț.
     * Verifică dacă anunțul aparține utilizatorului curent.
     */
    public function edit($id)
    {
        $ad = Ad::findOrFail($id);

        // Verifică dacă utilizatorul curent este proprietarul anunțului
        if ($ad->user_id !== Auth::id()) {
            abort(403, 'Nu ai dreptul să editezi acest anunț.');
        }

        $categories = Category::all();
        $pages = Page::all();
        return view('ads.edit', compact('ad', 'categories', 'pages'));
    }

    /**
     * Actualizează un anunț existent.
     * Verifică dacă anunțul aparține utilizatorului curent.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'title'               => 'required|string|max:255',
            'description'         => 'required|string|max:1000',
            'price'               => 'required|string|max:255',
            'main_image'          => 'nullable|image|max:102400',
            'additional_images'   => 'nullable|array|max:3',
            'additional_images.*' => 'nullable|image|max:102400',
            'category_id'         => 'nullable|exists:categories,id',
            'phone_number'        => 'nullable|string|regex:/^\+?[0-9]{7,15}$/',
            'telegram_username'   => 'nullable|string|max:50',
            'viber_number'        => 'nullable|string|regex:/^\+?[0-9]{7,15}$/',
            'whatsapp_number'     => 'nullable|string|regex:/^\+?[0-9]{7,15}$/',
            'pages'               => 'required|array',
            'pages.*'             => 'exists:pages,id',
            'company_name'        => 'nullable|string|max:255',
            'video'               => 'nullable|mimetypes:video/mp4,video/avi,video/mpeg,video/quicktime|max:30720',
        ]);

        $ad = Ad::findOrFail($id);

        // Verifică dacă utilizatorul curent este proprietarul anunțului
        if ($ad->user_id !== Auth::id()) {
            abort(403, 'Nu ai dreptul să actualizezi acest anunț.');
        }

        // Actualizează imaginea principală
        if ($request->hasFile('main_image')) {
            if ($ad->main_image) {
                Storage::disk('public')->delete($ad->main_image);
            }
            $mainImagePath = $request->file('main_image')->store('ads', 'public');
            $validatedData['main_image'] = $mainImagePath;
        }

        // Actualizează imaginile suplimentare
        if ($request->hasFile('additional_images')) {
            if ($ad->additional_images) {
                foreach (json_decode($ad->additional_images) as $image) {
                    Storage::disk('public')->delete($image);
                }
            }
            $additionalImages = [];
            foreach ($request->file('additional_images') as $image) {
                $path = $image->store('ads', 'public');
                $additionalImages[] = $path;
            }
            $validatedData['additional_images'] = json_encode($additionalImages);
        }

        // Actualizează videoclipul
        if ($request->hasFile('video')) {
            if ($ad->video) {
                Storage::disk('public')->delete($ad->video); // Șterge videoclipul existent
            }
            $videoPath = $request->file('video')->store('ads/videos', 'public'); // Salvează noul videoclip
            $validatedData['video'] = $videoPath;
        }

        $ad->update($validatedData);

        // Sincronizează paginile selectate
        $ad->pages()->sync($request->pages);

        return redirect()->route('ads.show', $ad->id)->with('success', 'Anunțul a fost actualizat cu succes!');
    }

    /**
     * Șterge un anunț din baza de date.
     * Verifică dacă anunțul aparține utilizatorului curent.
     */
    public function destroy($id)
    {
        $ad = Ad::findOrFail($id);

        // Verifică dacă utilizatorul curent este proprietarul anunțului
        if ($ad->user_id !== Auth::id()) {
            abort(403, 'Nu ai dreptul să ștergi acest anunț.');
        }

        if ($ad->main_image) {
            Storage::disk('public')->delete($ad->main_image);
        }

        if ($ad->additional_images) {
            foreach (json_decode($ad->additional_images) as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $ad->pages()->detach();
        $ad->delete();

        return redirect()->route('ads.index')->with('success', 'Anunțul a fost șters cu succes!');
    }

    /**
     * Marchează sau demarchează un anunț ca favorit.
     */
    public function toggleFavorite($id)
    {
        $ad = Ad::findOrFail($id);

        // Obține lista de favorite din sesiune
        $favorites = session()->get('favorites', []);

        if (in_array($id, $favorites)) {
            // Elimină din favorite
            $favorites = array_diff($favorites, [$id]);
            session()->put('favorites', $favorites);
            $message = 'Anunțul a fost eliminat din favorite!';
        } else {
            // Adaugă la favorite
            $favorites[] = $id;
            session()->put('favorites', $favorites);
            $message = 'Anunțul a fost adăugat la favorite!';
        }

        return back()->with('success', $message);
    }

    /**
     * Afișează lista anunțurilor favorite.
     */
    public function favorites()
    {
        $favoriteIds = session()->get('favorites', []);
        $ads = Ad::whereIn('id', $favoriteIds)->orderBy('created_at', 'desc')->get();
        return view('ads.favorites', compact('ads'));
    }
}
