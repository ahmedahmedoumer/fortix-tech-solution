<?php

namespace App\Http\Controllers;

use App\Models\NavigationItem;
use App\Models\NewsItem;
use App\Services\SiteSettings;

class NewsController extends Controller
{
    public function index()
    {
        return view('news.index', [
            'settings' => SiteSettings::all(),
            'navigation' => NavigationItem::active()->location('header')->ordered()->get(),
            'footerNav' => NavigationItem::active()->location('footer')->ordered()->get(),
            'newsItems' => NewsItem::active()->latest()->paginate(9),
        ]);
    }

    public function show(string $slug)
    {
        $newsItem = NewsItem::active()->where('slug', $slug)->firstOrFail();

        return view('news.show', [
            'settings' => SiteSettings::all(),
            'navigation' => NavigationItem::active()->location('header')->ordered()->get(),
            'footerNav' => NavigationItem::active()->location('footer')->ordered()->get(),
            'newsItem' => $newsItem,
            'related' => NewsItem::active()
                ->where('id', '!=', $newsItem->id)
                ->latest()
                ->limit(3)
                ->get(),
        ]);
    }
}
