<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Merchant;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'merchantCount' => Merchant::count(),
            'articleCount' => Article::count(),
            'profileCount' => CompanyProfile::count(),
            'recentArticles' => Article::latest()->take(5)->get(),
        ]);
    }
}
