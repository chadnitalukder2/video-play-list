<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class VideoController extends Controller
{
    public function index(Request $request): View
    {
        $query = Video::with('folder');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qry) use ($q) {
                $qry->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }

        if ($request->filled('folder_id')) {
            if ($request->folder_id === 'none') {
                $query->whereNull('folder_id');
            } else {
                $query->where('folder_id', $request->folder_id);
            }
        }

        if ($request->filled('source_type')) {
            $query->where('source_type', $request->source_type);
        }

        $videos = $query->latest()->paginate(12)->withQueryString();
        $folders = Folder::orderBy('name')->get();

        return view('videos.index', compact('videos', 'folders'));
    }

    public function create(Request $request): View
    {
        $folders = Folder::orderBy('name')->get();
        $selectedFolderId = $request->get('folder_id');
        return view('videos.create', compact('folders', 'selectedFolderId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'source_type' => 'required|in:upload,youtube,url',
            'folder_id' => 'nullable|exists:folders,id',
            'description' => 'nullable|string',
        ]);

        if ($request->source_type === 'upload') {
            $request->validate(['video_file' => 'required|file|mimes:mp4,webm,ogg,mov|max:512000']); // max 500MB
            $path = $request->file('video_file')->store('videos', 'public');
            $validated['file_path'] = $path;
            $validated['embed_url'] = null;
        } else {
            $request->validate(['embed_url' => 'required|string']);
            $url = $request->embed_url;
            if ($request->source_type === 'youtube') {
                $url = $this->normalizeYoutubeUrl($url);
            }
            $validated['embed_url'] = $url;
            $validated['file_path'] = null;
        }

        Video::create($validated);

        if ($request->filled('folder_id')) {
            return redirect()->route('folders.show', $request->folder_id)->with('success', 'Video added.');
        }
        return redirect()->route('videos.index')->with('success', 'Video added.');
    }

    public function show(Video $video): View
    {
        $video->load('folder');
        return view('videos.show', compact('video'));
    }

    public function edit(Video $video): View
    {
        $folders = Folder::orderBy('name')->get();
        return view('videos.edit', compact('video', 'folders'));
    }

    public function update(Request $request, Video $video): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'folder_id' => 'nullable|exists:folders,id',
            'description' => 'nullable|string',
            'embed_url' => 'nullable|string',
        ]);

        if ($video->isEmbed() && $request->filled('embed_url')) {
            $validated['embed_url'] = $video->source_type === 'youtube'
                ? $this->normalizeYoutubeUrl($request->embed_url)
                : $request->embed_url;
        }

        $video->update($validated);

        $redirect = $video->folder_id
            ? route('folders.show', $video->folder_id)
            : route('videos.index');
        return redirect($redirect)->with('success', 'Video updated.');
    }

    public function destroy(Video $video): RedirectResponse
    {
        if ($video->file_path && Storage::disk('public')->exists($video->file_path)) {
            Storage::disk('public')->delete($video->file_path);
        }
        $folderId = $video->folder_id;
        $video->delete();
        if ($folderId) {
            return redirect()->route('folders.show', $folderId)->with('success', 'Video deleted.');
        }
        return redirect()->route('videos.index')->with('success', 'Video deleted.');
    }

    private function normalizeYoutubeUrl(string $url): string
    {
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }
        if (preg_match('/youtube\.com\/embed\/([a-zA-Z0-9_-]+)/', $url)) {
            return $url;
        }
        return $url;
    }
}
