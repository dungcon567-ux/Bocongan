<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            ['loc' => route('home'),             'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('about'),            'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('posts.index'),      'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('services'),         'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('departments'),      'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('documents.index'),  'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('crime-reports.create'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('contact'),          'priority' => '0.7', 'changefreq' => 'monthly'],
        ];

        foreach (Category::where('is_active', true)->get() as $c) {
            $urls[] = ['loc' => route('categories.show', $c->slug), 'priority' => '0.7', 'changefreq' => 'weekly'];
        }
        foreach (Post::orderByDesc('updated_at')->take(2000)->get() as $p) {
            $urls[] = ['loc' => route('posts.show', $p->slug), 'priority' => '0.6', 'changefreq' => 'weekly', 'lastmod' => $p->updated_at?->toIso8601String()];
        }

        return response()->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /login\n\nSitemap: " . url('/sitemap.xml') . "\n";
        return response($content, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function feed(): Response
    {
        $posts = Post::with('category')->orderByDesc('published_at')->take(30)->get();
        return response()->view('feed', compact('posts'))
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
