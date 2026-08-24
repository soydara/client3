<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\CoreContentClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(CoreContentClient $content): View
    {
        return view('home', ['content' => $content->site()]);
    }

    public function posts(CoreContentClient $content): View
    {
        return view('posts.index', ['content' => $content->posts()]);
    }

    public function page(string $slug, CoreContentClient $content): View
    {
        return view('pages.show', ['content' => $content->page($slug)]);
    }

    public function post(string $slug, CoreContentClient $content): View
    {
        return view('posts.show', ['content' => $content->post($slug)]);
    }

    public function file(int $file, CoreContentClient $content): RedirectResponse
    {
        return redirect()->away($content->fileUrl($file));
    }
}
