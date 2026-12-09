<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PostController extends Controller
{
    public function index(): View
    {
        return view('pages.blog', [
            'posts' => Post::query()->published()->orderByDesc('date')->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()->published()->where('slug', $slug)->firstOrFail();

        return view('pages.post', [
            'post' => $post,
        ]);
    }

    /**
     * URL lama bergaya /YYYY/MM/DD/<slug>/ dari situs statis → /blog/<slug>.
     */
    public function legacy(int $year, int $month, int $day, string $slug): RedirectResponse
    {
        $post = Post::query()->published()->where('slug', $slug)->first();

        $date = sprintf('%04d-%02d-%02d', $year, $month, $day);

        if (! $post || $post->date->format('Y-m-d') !== $date) {
            throw new NotFoundHttpException();
        }

        return redirect()->to($post->url(), 301);
    }
}
