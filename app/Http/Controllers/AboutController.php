<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\Post;
use App\Models\Section;
use App\Models\Video;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        $sections = Section::query()->where('page', 'tentang')
            ->orderBy('position')->get()->keyBy('key');

        return view('pages.about', [
            'sections' => $sections,
            'photos' => Photo::query()->published()->orderBy('position')->get(),
            'videos' => Video::query()->published()->orderBy('position')->get(),
            'posts' => Post::query()->published()->orderByDesc('date')->take(4)->get(),
        ]);
    }
}
