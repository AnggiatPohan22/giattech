<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PostController extends Controller
{
    /**
     * Display list of all posts (blog page)
     */
    public function index(Request $request): View
    {
        $query = Post::published();

        // Filter by category
        if ($request->has('category') && $request->get('category')) {
            $category = Category::where('slug', $request->get('category'))->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        // Search
        if ($request->has('search') && $request->get('search')) {
            $query->search($request->get('search'));
        }

        $posts = $query->paginate(9);
        $categories = Category::all();

        return view('posts.index', [
            'posts' => $posts,
            'categories' => $categories,
        ]);
    }

    /**
     * Display a specific post by slug
     */
    public function show(string $slug): View|Response
    {
        $post = Post::published()
            ->where('slug', $slug)
            ->first();

        if (!$post) {
            abort(404, 'Post not found');
        }

        // Get related posts (same category)
        $relatedPosts = Post::published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->limit(3)
            ->get();

        return view('posts.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    /**
     * Display posts filtered by category
     */
    public function byCategory(string $slug): View|Response
    {
        $category = Category::where('slug', $slug)->first();

        if (!$category) {
            abort(404, 'Category not found');
        }

        $posts = Post::published()
            ->byCategory($category->id)
            ->paginate(9);

        return view('posts.by-category', [
            'category' => $category,
            'posts' => $posts,
        ]);
    }

    /**
     * Search posts
     */
    public function search(Request $request): View
    {
        $search = $request->get('q', '');

        $posts = Post::published()
            ->search($search)
            ->paginate(9)
            ->appends(['q' => $search]);

        return view('posts.search', [
            'posts' => $posts,
            'search' => $search,
        ]);
    }
}
