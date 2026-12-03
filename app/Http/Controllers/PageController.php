<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Menu;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $bestSellers = Menu::where('is_best_seller', true)->get();
        $latestArticles = Article::published()
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();
        $featuredGalleries = Gallery::where('is_featured', true)
            ->latest('id')
            ->take(4)
            ->get();
        $profile = CompanyProfile::current();

        return view('home', compact('bestSellers', 'latestArticles', 'featuredGalleries', 'profile'));
    }

    public function about(): View
    {
        $profile = CompanyProfile::current();

        return view('about', compact('profile'));
    }

    public function contact(): View
    {
        $profile = CompanyProfile::current();

        return view('contact', compact('profile'));
    }
}
