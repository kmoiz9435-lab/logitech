<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Client;
use App\Models\Product;
use App\Models\ProductCategory;

class HomeController extends Controller
{
    public function __invoke()
    {
        $categories = ProductCategory::active()
            ->ordered()
            ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
            ->get();

        $selectedCategory = request('category')
            ? $categories->firstWhere('slug', request('category'))
            : null;

        $products = Product::active()
            ->with('category')
            ->when($selectedCategory, fn ($query) => $query->where('product_category_id', $selectedCategory->id))
            ->ordered()
            ->take(9)
            ->get();

        $applications = Application::active()->ordered()->take(6)->get();
        $clients = Client::active()->ordered()->get();
        $inquiryProducts = Product::active()->ordered()->get(['id', 'name']);

        return view('home', [
            'categories' => $categories,
            'products' => $products,
            'selectedCategory' => $selectedCategory,
            'applications' => $applications,
            'clients' => $clients,
            'inquiryProducts' => $inquiryProducts,
            'metaTitle' => \setting('seo_title'),
            'metaDescription' => \setting('seo_description'),
            'metaKeywords' => \setting('seo_keywords'),
        ]);
    }
}
