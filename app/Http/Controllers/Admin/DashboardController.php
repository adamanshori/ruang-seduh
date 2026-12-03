<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Menu;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'menuCount' => Menu::count(),
            'bestSellerCount' => Menu::where('is_best_seller', true)->count(),
            'articleCount' => Article::count(),
            'publishedArticleCount' => Article::published()->count(),
            'galleryCount' => Gallery::count(),
            'companyProfileCount' => CompanyProfile::count(),
            'activeProfile' => CompanyProfile::current(),
            'recentMenus' => Menu::latest('id')->take(5)->get(),
            'recentArticles' => Article::latest('id')->take(5)->get(),
        ]);
    }
}
