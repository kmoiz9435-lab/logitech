<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use App\Models\Industry;
use App\Models\WhyChooseItem;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about', [
            'metaTitle' => \setting('about_meta_title', 'About Us | '.\setting('company_name', 'InduHeat Systems')),
            'metaDescription' => \setting('seo_description'),
        ]);
    }

    public function whyChoose()
    {
        return view('pages.why-choose', [
            'whyChoose' => WhyChooseItem::active()->ordered()->get(),
            'metaTitle' => \setting('why_choose_meta_title', 'Why Choose Us | '.\setting('company_name', 'InduHeat Systems')),
            'metaDescription' => \setting('seo_description'),
        ]);
    }

    public function industries()
    {
        return view('pages.industries', [
            'industries' => Industry::active()->ordered()->get(),
            'metaTitle' => \setting('industries_meta_title', 'Industries | '.\setting('company_name', 'InduHeat Systems')),
            'metaDescription' => \setting('seo_description'),
        ]);
    }

    public function gallery()
    {
        return view('pages.gallery', [
            'gallery' => GalleryImage::active()->ordered()->get(),
            'metaTitle' => \setting('gallery_meta_title', 'Gallery | '.\setting('company_name', 'InduHeat Systems')),
            'metaDescription' => \setting('seo_description'),
        ]);
    }
}
