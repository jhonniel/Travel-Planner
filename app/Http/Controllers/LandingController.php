<?php

namespace App\Http\Controllers;

use App\Models\LandingImage;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $heroImages = LandingImage::active()
            ->byCategory('hero')
            ->ordered()
            ->take(5)
            ->get();

        $galleryImages = LandingImage::active()
            ->byCategory('gallery')
            ->ordered()
            ->take(12)
            ->get();

        $suggestionImages = LandingImage::active()
            ->byCategory('suggestion')
            ->featured()
            ->ordered()
            ->take(6)
            ->get();

        return view('landing', compact('heroImages', 'galleryImages', 'suggestionImages'));
    }
}
