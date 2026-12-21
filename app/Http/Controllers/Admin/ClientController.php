<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClientRequest;
use App\Models\Client;
use App\Services\ImageService;

class ClientController extends Controller
{
    public function __construct(private readonly ImageService $images) {}

    public function index()
    {
        $clients = Client::ordered()->paginate(12);

        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create', ['client' => new Client]);
    }

    public function store(ClientRequest $request)
    {
        $data = $request->safe()->except(['logo']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->images->storeBrandImage($request->file('logo'), 'clients', 800);
        }

        Client::create($data);

        return redirect()->route('admin.clients.index')->with('success', 'Client added successfully.');
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(ClientRequest $request, Client $client)
    {
        $oldLogo = $client->logo;
        $data = $request->safe()->except(['logo']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->images->storeBrandImage($request->file('logo'), 'clients', 800);
        }

        $client->update($data);

        if (isset($data['logo'])) {
            $this->images->deleteIfUnused($oldLogo);
        }

        return redirect()->route('admin.clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        $logo = $client->logo;
        $client->delete();
        $this->images->deleteIfUnused($logo);

        return redirect()->route('admin.clients.index')->with('success', 'Client deleted successfully.');
    }
}
