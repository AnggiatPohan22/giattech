<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page
     */
    public function index(): View
    {
        $homePage = Page::published()
            ->byType('home')
            ->first();

        $services = Service::active()->get();

        $latestPosts = Post::published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('home', [
            'homePage' => $homePage,
            'services' => $services,
            'latestPosts' => $latestPosts,
        ]);
    }
}
