@extends('layouts.app')

@section('title', 'All Videos')

@section('content')
<h1 class="text-2xl font-bold mb-6">All Videos</h1>

<form method="GET" action="{{ route('videos.index') }}" class="mb-6 flex flex-wrap gap-3 items-end">
    <div class="flex-1 min-w-[200px]">
        <label for="search" class="block text-sm font-medium mb-1">Search</label>
        <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Title or description..."
            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
    </div>
    <div>
        <label for="folder_id" class="block text-sm font-medium mb-1">Folder</label>
        <select name="folder_id" id="folder_id" class="rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-2 text-sm min-w-[160px]">
            <option value="">All</option>
            <option value="none" {{ request('folder_id') === 'none' ? 'selected' : '' }}>No folder</option>
            @foreach($folders as $f)
                <option value="{{ $f->id }}" {{ request('folder_id') == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="source_type" class="block text-sm font-medium mb-1">Type</label>
        <select name="source_type" id="source_type" class="rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-2 text-sm min-w-[120px]">
            <option value="">All</option>
            <option value="upload" {{ request('source_type') === 'upload' ? 'selected' : '' }}>Upload</option>
            <option value="youtube" {{ request('source_type') === 'youtube' ? 'selected' : '' }}>YouTube</option>
            <option value="url" {{ request('source_type') === 'url' ? 'selected' : '' }}>URL</option>
        </select>
    </div>
    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Filter</button>
</form>

@if($videos->isEmpty())
    <p class="text-slate-500 dark:text-slate-400 py-8">No videos found.</p>
@else
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($videos as $video)
            <a href="{{ route('videos.show', $video) }}" class="block rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden hover:border-indigo-400 dark:hover:border-indigo-500 hover:shadow-md transition">
                @if($video->thumbnail_url)
                    <div class="aspect-video bg-slate-200 dark:bg-slate-700 relative overflow-hidden">
                        <img src="{{ $video->thumbnail_url }}" alt="" class="w-full h-full object-cover" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');">
                        <div class="absolute inset-0 flex hidden items-center justify-center bg-slate-200 dark:bg-slate-700"><span class="text-4xl text-slate-400">▶</span></div>
                    </div>
                @elseif($video->source_type === 'upload' && $video->play_url)
                    <video class="w-full aspect-video object-cover bg-slate-200 dark:bg-slate-700" muted preload="metadata" playsinline src="{{ $video->play_url }}"></video>
                @else
                    <div class="aspect-video bg-slate-200 dark:bg-slate-700 flex items-center justify-center">
                        <span class="text-4xl text-slate-400">▶</span>
                    </div>
                @endif
                <div class="p-3">
                    <p class="font-medium truncate">{{ $video->title }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        {{ $video->folder?->name ?? 'No folder' }} · {{ ucfirst($video->source_type) }}
                    </p>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $videos->links() }}
    </div>
@endif
@endsection
