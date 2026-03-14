<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FolderController extends Controller
{
    public function index(): View
    {
        $folders = Folder::withCount('videos')->orderBy('name')->get();
        return view('folders.index', compact('folders'));
    }

    public function create(): View
    {
        return view('folders.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(['name' => 'required|string|max:255']);
        Folder::create($validated);
        return redirect()->route('folders.index')->with('success', 'Folder created.');
    }

    public function show(Folder $folder): View
    {
        $folder->load('videos');
        return view('folders.show', compact('folder'));
    }

    public function edit(Folder $folder): View
    {
        return view('folders.edit', compact('folder'));
    }

    public function update(Request $request, Folder $folder): RedirectResponse
    {
        $validated = $request->validate(['name' => 'required|string|max:255']);
        $folder->update($validated);
        return redirect()->route('folders.show', $folder)->with('success', 'Folder updated.');
    }

    public function destroy(Folder $folder): RedirectResponse
    {
        $folder->delete();
        return redirect()->route('folders.index')->with('success', 'Folder deleted.');
    }
}
