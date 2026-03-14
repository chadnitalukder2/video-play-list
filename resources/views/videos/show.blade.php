@extends('layouts.app')

@section('title', $video->title)

@section('content')
<div class="mb-4">
    @if($video->folder)
        <a href="{{ route('folders.show', $video->folder) }}" class="text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 text-sm">← {{ $video->folder->name }}</a>
    @else
        <a href="{{ route('videos.index') }}" class="text-slate-500 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 text-sm">← All videos</a>
    @endif
</div>

<div class="max-w-4xl mx-auto">
    <div class="rounded-xl overflow-hidden bg-black shadow-lg aspect-video">
        @if($video->isEmbed())
            <iframe
                src="{{ $video->play_url }}"
                title="{{ $video->title }}"
                class="w-full h-full"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen
            ></iframe>
        @else
            <video
                controls
                class="w-full h-full"
                src="{{ $video->play_url }}"
            >
                Your browser does not support the video tag.
            </video>
        @endif
    </div>

    <div class="mt-4 flex items-start justify-between gap-4 flex-wrap">
        <div>
            <h1 class="text-2xl font-bold">{{ $video->title }}</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ ucfirst($video->source_type) }}@if($video->folder) · {{ $video->folder->name }}@endif</p>
            @if($video->description)
                <p class="mt-2 text-slate-600 dark:text-slate-300">{{ $video->description }}</p>
            @endif
        </div>
        <div class="flex gap-2">
            <a href="{{ route('videos.edit', $video) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-600 text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Edit</a>
            <form action="{{ route('videos.destroy', $video) }}" method="POST" onsubmit="return confirm('Delete this video?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1.5 rounded-lg border border-red-300 dark:border-red-800 text-red-600 dark:text-red-400 text-sm font-medium hover:bg-red-50 dark:hover:bg-red-900/20">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
