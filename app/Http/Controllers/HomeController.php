<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Faq;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        foreach (['utm_source', 'utm_medium', 'utm_campaign'] as $utmKey) {
            if ($request->filled($utmKey)) {
                $request->session()->put($utmKey, substr((string) $request->query($utmKey), 0, 120));
            }
        }

        $faqs = [];
        if (Schema::hasTable('faqs')) {
            $faqs = Faq::query()
                ->activeOrdered()
                ->get(['question', 'answer'])
                ->map(fn (Faq $faq): array => [
                    'question' => $faq->question,
                    'answer' => $faq->answer,
                ])
                ->all();
        }

        if ($faqs === []) {
            $faqs = (array) __('landing.faq.items');
        }

        $latestDocs = [];
        if (Schema::hasTable('activities')) {
            $latestDocs = Activity::query()
                ->where('is_active', true)
                ->orderByDesc('sort_order')
                ->orderByDesc('id')
                ->take(5)
                ->get()
                ->map(fn (Activity $act): array => [
                    'id' => $act->id,
                    'image' => $act->image_path,
                    'title' => $act->title,
                    'caption' => $act->caption,
                    'place' => $act->place,
                    'date' => $act->activity_date,
                ])
                ->all();
        }

        if ($latestDocs === []) {
            $latestDocs = array_slice((array) __('landing.gallery_page.items'), 0, 5);
        }

        return view('pages.home', [
            'faqs' => $faqs,
            'latestDocs' => $latestDocs,
            'utm' => [
                'utm_source' => $request->query('utm_source', $request->session()->get('utm_source')),
                'utm_medium' => $request->query('utm_medium', $request->session()->get('utm_medium')),
                'utm_campaign' => $request->query('utm_campaign', $request->session()->get('utm_campaign')),
            ],
        ]);
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public const GALLERY_PER_PAGE = 18;

    public function gallery(Request $request): View
    {
        $items = collect();
        if (Schema::hasTable('activities')) {
            $dbActivities = Activity::query()
                ->where('is_active', true)
                ->orderByDesc('sort_order')
                ->orderByDesc('id')
                ->get();

            if ($dbActivities->isNotEmpty()) {
                $items = $dbActivities->map(fn (Activity $act): array => [
                    'id' => $act->id,
                    'image' => $act->image_path,
                    'title' => $act->title,
                    'caption' => $act->caption,
                    'place' => $act->place,
                    'date' => $act->activity_date,
                ]);
            }
        }

        if ($items->isEmpty()) {
            $items = collect((array) __('landing.gallery_page.items'))->values();
        }

        $page = max(1, (int) $request->query('page', 1));

        $photos = new LengthAwarePaginator(
            $items->forPage($page, self::GALLERY_PER_PAGE)->values(),
            $items->count(),
            self::GALLERY_PER_PAGE,
            $page,
            ['path' => route('gallery'), 'fragment' => 'dokumentasi'],
        );

        return view('pages.gallery', ['photos' => $photos]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    public function thankYou(Request $request): View
    {
        $backupWaUrl = (string) $request->session()->get(
            'last_wa_url',
            route('wa.redirect', ['source' => 'terima-kasih'])
        );

        return view('pages.thank-you', [
            'backupWaUrl' => $backupWaUrl,
        ]);
    }

    public function sitemap(): Response
    {
        $urls = [
            [
                'loc' => route('home'),
                'lastmod' => '2026-11-08',
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => route('services'),
                'lastmod' => '2026-11-08',
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
            [
                'loc' => route('gallery'),
                'lastmod' => '2026-11-08',
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
            [
                'loc' => route('about'),
                'lastmod' => '2026-11-08',
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ],
            [
                'loc' => route('privacy'),
                'lastmod' => '2026-11-08',
                'changefreq' => 'monthly',
                'priority' => '0.5',
            ],
        ];

        $content = view('pages.sitemap', ['urls' => $urls])->render();

        return response($content, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /terima-kasih',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
