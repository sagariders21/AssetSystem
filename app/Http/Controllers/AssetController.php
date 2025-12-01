<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isDeveloper() || $user->isAdmin()) {
            $assets = Asset::with('user')->get();
        } else {
            // Standard users can only see their assigned assets
            $assets = Asset::where('user_id', $user->id)->with('user')->get();
        }

        return view('assets.index', compact('assets'));
    }

    public function create()
    {
        $this->authorize('create', Asset::class);

        $users = User::all();
        return view('assets.create', compact('users'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Asset::class);

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'department' => 'required|in:ACCOUNTING,BILLING,OPERATIONS,LEGAL,HR,LASER/PRINTING,IT',
            'cpu' => 'required|string|max:255',
            'ram' => 'required|string|max:255',
            'storage' => 'required|string|max:255',
            'gpu' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:active,inactive,maintenance',
        ]);

        Asset::create($request->all());

        return redirect()->route('assets.index')->with('success', 'Asset created successfully.');
    }

    public function edit(Asset $asset)
    {
        $this->authorize('update', $asset);

        $users = User::all();
        return view('assets.edit', compact('asset', 'users'));
    }

    public function update(Request $request, Asset $asset)
    {
        $this->authorize('update', $asset);

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'department' => 'required|in:ACCOUNTING,BILLING,OPERATIONS,LEGAL,HR,LASER/PRINTING,IT',
            'cpu' => 'required|string|max:255',
            'ram' => 'required|string|max:255',
            'storage' => 'required|string|max:255',
            'gpu' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:active,inactive,maintenance',
        ]);

        $asset->update($request->all());

        return redirect()->route('assets.index')->with('success', 'Asset updated successfully.');
    }

    public function destroy(Asset $asset)
    {
        $this->authorize('delete', $asset);

        $asset->delete();

        return redirect()->route('assets.index')->with('success', 'Asset deleted successfully.');
    }
}
