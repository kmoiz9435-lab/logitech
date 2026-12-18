<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApplicationRequest;
use App\Models\Application;
use App\Models\Product;
use App\Services\ImageService;

class ApplicationController extends Controller
{
    public function __construct(private readonly ImageService $images) {}

    public function index()
    {
        $applications = Application::withCount('products')
            ->ordered()
            ->paginate(12);

        return view('admin.applications.index', compact('applications'));
    }

    public function create()
    {
        return view('admin.applications.create', [
            'application' => new Application,
            'products' => Product::active()->ordered()->get(['id', 'name', 'product_category_id']),
            'selectedProducts' => [],
        ]);
    }

    public function store(ApplicationRequest $request)
    {
        $data = $request->safe()->except(['products', 'image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->images->storePhoto($request->file('image'), 'applications');
        }

        $application = Application::create($data);
        $application->products()->sync($request->input('products', []));

        return redirect()->route('admin.applications.index')->with('success', 'Application created successfully.');
    }

    public function show(Application $application)
    {
        return redirect()->route('applications.show', $application);
    }

    public function edit(Application $application)
    {
        $application->load('products');

        return view('admin.applications.edit', [
            'application' => $application,
            'products' => Product::active()->ordered()->get(['id', 'name', 'product_category_id']),
            'selectedProducts' => $application->products->pluck('id')->all(),
        ]);
    }

    public function update(ApplicationRequest $request, Application $application)
    {
        $data = $request->safe()->except(['products', 'image']);
        $oldImage = $application->image;

        if ($request->hasFile('image')) {
            $data['image'] = $this->images->storePhoto($request->file('image'), 'applications');
        }

        $application->update($data);
        $application->products()->sync($request->input('products', []));

        if (isset($data['image']) && $oldImage) {
            $this->images->deleteIfUnused($oldImage);
        }

        return redirect()->route('admin.applications.index')->with('success', 'Application updated successfully.');
    }

    public function destroy(Application $application)
    {
        $image = $application->image;
        $application->products()->detach();
        $application->delete();

        if ($image) {
            $this->images->deleteIfUnused($image);
        }

        return redirect()->route('admin.applications.index')->with('success', 'Application deleted successfully.');
    }
}
