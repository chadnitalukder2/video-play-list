@extends('layouts.app')

@section('title', $folder->name)

@section('content')
<div class="flex items-center justify-between mb-6 flex-wrap gap-3">
    <div class="flex items-center gap-3">
        <a href="{{ route('folders.index') }}" class="text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200">← Folders</a>
        <h1 class="text-2xl font-bold">{{ $folder->name }}</h1>
        <a href="{{ route('folders.edit', $folder) }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline">Edit folder</a>
    </div>
    <a href="{{ route('videos.create', ['folder_id' => $folder->id]) }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Add Video</a>
</div>

@if($folder->videos->isEmpty())
    <p class="text-slate-500 dark:text-slate-400 py-8">No videos in this folder yet.</p>
@else
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($folder->videos as $video)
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
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ ucfirst($video->source_type) }}</p>
                </div>
            </a>
        @endforeach
    </div>
@endif
@endsection
