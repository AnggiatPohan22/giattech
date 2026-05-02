<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class PageController extends Controller
{
    /**
     * Display a specific page by slug
     */
    public function show(string $slug): View|Response
    {
        $page = Page::published()
            ->where('slug', $slug)
            ->first();

        if (!$page) {
            abort(404, 'Page not found');
        }

        return view('pages.show', [
            'page' => $page,
        ]);
    }

    /**
     * Display About page
     */
    public function about(): View|Response
    {
        return $this->show('about');
    }

    /**
     * Display Contact page
     */
    public function contact(): View|Response
    {
        return $this->show('contact');
    }

    /**
     * Display Services page
     */
    public function services(): View|Response
    {
        return $this->show('services');
    }
}
