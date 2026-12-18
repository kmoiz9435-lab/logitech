<?php

namespace App\Http\Controllers;

use App\Models\Application;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::active()->ordered()->get();

        return view('applications.index', [
            'applications' => $applications,
            'metaTitle' => \setting('applications_meta_title', 'Applications | '.\setting('company_name', 'InduHeat Systems')),
            'metaDescription' => \setting('applications_meta_description', 'Explore the industrial applications of our induction heating and melting systems.'),
        ]);
    }

    public function show(Application $application)
    {
        abort_unless($application->is_active, 404);

        $relatedProducts = $application->activeProducts()->get();
        $otherApplications = Application::active()
            ->ordered()
            ->whereKeyNot($application->id)
            ->take(6)
            ->get();

        return view('applications.show', [
            'application' => $application,
            'relatedProducts' => $relatedProducts,
            'otherApplications' => $otherApplications,
            'metaTitle' => $application->title.' | '.\setting('company_name', 'InduHeat Systems'),
            'metaDescription' => $application->short_description ?: \setting('seo_description'),
        ]);
    }
}
