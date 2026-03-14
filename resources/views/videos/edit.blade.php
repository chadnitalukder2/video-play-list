@extends('layouts.app')

@section('title', 'Edit Video')

@section('content')
<h1 class="text-2xl font-bold mb-6">Edit Video</h1>

<form action="{{ route('videos.update', $video) }}" method="POST" class="max-w-xl space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label for="title" class="block text-sm font-medium mb-1">Title</label>
        <input type="text" name="title" id="title" value="{{ old('title', $video->title) }}" required
            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
        @error('title')
            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="folder_id" class="block text-sm font-medium mb-1">Folder</label>
        <select name="folder_id" id="folder_id" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            <option value="">No folder</option>
            @foreach($folders as $f)
                <option value="{{ $f->id }}" {{ old('folder_id', $video->folder_id) == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
            @endforeach
        </select>
    </div>

    @if($video->isEmbed())
        <div>
            <label for="embed_url" class="block text-sm font-medium mb-1">Embed URL</label>
            <input type="url" name="embed_url" id="embed_url" value="{{ old('embed_url', $video->embed_url) }}"
                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            @error('embed_url')
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>
    @endif

    <div>
        <label for="description" class="block text-sm font-medium mb-1">Description (optional)</label>
        <textarea name="description" id="description" rows="3" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-2 text-sm">{{ old('description', $video->description) }}</textarea>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Update</button>
        <a href="{{ route('videos.show', $video) }}" class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-600 text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Cancel</a>
    </div>
</form>
@endsection
