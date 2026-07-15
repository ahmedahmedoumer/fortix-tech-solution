<?php

namespace App\Http\Controllers;

use App\Models\JobOpening;
use App\Models\NavigationItem;
use App\Services\SiteSettings;

class CareerController extends Controller
{
    public function index()
    {
        return view('careers.index', [
            'settings' => SiteSettings::all(),
            'navigation' => NavigationItem::active()->location('header')->ordered()->get(),
            'footerNav' => NavigationItem::active()->location('footer')->ordered()->get(),
            'jobs' => JobOpening::active()->ordered()->get(),
        ]);
    }
}
