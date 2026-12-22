<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\JobOpening;
use App\Models\NavigationItem;
use App\Models\NewsItem;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Service;
use App\Services\SiteSettings;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::active()->ordered()->get();

        if (Schema::hasColumn('products', 'product_type')) {
            $fortixProducts = $products->where('product_type', 'fortix')->values();
            $clientSolutions = $products->where('product_type', 'client')->values();
        } else {
            $fortixProducts = $products->whereIn('slug', ['zemenstock', 'skillxplus'])->values();
            $clientSolutions = $products->whereIn('slug', ['adewire', 'addis-general-service', 'langan-berlin', 'langan-oberlin'])->values();
        }

        return view('home', [
            'settings' => SiteSettings::all(),
            'navigation' => NavigationItem::active()->location('header')->ordered()->get(),
            'footerNav' => NavigationItem::active()->location('footer')->ordered()->get(),
            'announcements' => Announcement::active()->homepage()->ordered()->get(),
            'promotions' => Promotion::active()->ordered()->get(),
            'services' => Service::active()->ordered()->get(),
            'products' => $products,
            'fortixProducts' => $fortixProducts,
            'clientSolutions' => $clientSolutions,
            'sections' => PageSection::active()->ordered()->get()->keyBy('slug'),
            'news' => NewsItem::active()->latest()->limit(3)->get(),
            'jobs' => JobOpening::active()->ordered()->limit(3)->get(),
        ]);
    }
}
