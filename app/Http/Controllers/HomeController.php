<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the homepage
     * 
     * Requirements: 2.1, 2.2, 2.3
     */
    public function index(): View
    {
        $metaTags = [
            'title' => 'Gemeente Klachtensysteem - Meld een probleem in uw omgeving',
            'description' => 'Dien eenvoudig klachten in over problemen in uw omgeving. Straatverlichting, zwerfvuil, groenvoorziening, wegdek en meer.',
            'keywords' => 'gemeente, klachten, melden, straatverlichting, zwerfvuil, groenvoorziening, wegdek, omgeving'
        ];

        return view('home.index', compact('metaTags'));
    }

    /**
     * Display the privacy policy page
     * 
     * Requirements: 2.3
     */
    public function privacy(): View
    {
        $metaTags = [
            'title' => 'Privacyverklaring - Gemeente Klachtensysteem',
            'description' => 'Lees onze privacyverklaring over hoe wij omgaan met uw persoonlijke gegevens conform de AVG.',
            'keywords' => 'privacy, privacyverklaring, AVG, GDPR, persoonlijke gegevens'
        ];

        return view('home.privacy', compact('metaTags'));
    }
}