<?php

namespace App\Http\Controllers;

use App\Gallery;
use App\Offer;
use Illuminate\Support\Facades\URL;

class WelcomePageController extends Controller
{
    public function index()
    {
        $offers = Offer::where('active', 1)->orderBy('id', 'desc')->get();
        $images = Gallery::all();

        $itaView = 'welcome';
        $engView = 'welcome-en';

        // The language comes from the path (/en), not from comparing the full URL with APP_URL,
        // which breaks as soon as the host differs (www / no www, http / https).
        $isEnglish = request()->is('en');
        $view = $isEnglish ? $engView : $itaView;
        $route = $isEnglish ? 'italian' : 'english';

        return view($view, [
            'offers' => $offers,
            'images' => $images,
            'langRoute' => $route,
            'lang' => $view === 'welcome' ? 'ENG' : 'ITA'
        ]);
    }

    public function test()
    {
        $offers = Offer::where('active', 1)->orderBy('id', 'desc')->get();
        $images = Gallery::all();

        return view('test', [
            'offers' => $offers,
            'images' => $images
        ]);
    }
}
