@extends('layouts.app')

@section('title', 'Folders')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Folders</h1>
    <a href="{{ route('folders.create') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">New Folder</a>
</div>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse($folders as $folder)
        <a href="{{ route('folders.show', $folder) }}" class="block p-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:border-indigo-400 dark:hover:border-indigo-500 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="font-semibold text-lg">{{ $folder->name }}</span>
                <span class="text-sm text-slate-500 dark:text-slate-400">{{ $folder->videos_count }} videos</span>
            </div>
            <div class="mt-2 flex gap-2">
                <a href="{{ route('folders.edit', $folder) }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline" onclick="event.preventDefault(); event.stopPropagation(); window.location='{{ route('folders.edit', $folder) }}'">Edit</a>
                <form action="{{ route('folders.destroy', $folder) }}" method="POST" class="inline" onsubmit="return confirm('Delete this folder?');" onclick="event.stopPropagation();">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-600 dark:text-red-400 hover:underline">Delete</button>
                </form>
            </div>
        </a>
    @empty
        <p class="col-span-full text-slate-500 dark:text-slate-400">No folders yet. Create one to organize your videos.</p>
    @endforelse
</div>

<p class="mt-6 text-sm text-slate-500 dark:text-slate-400">
    <a href="{{ route('videos.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">View all videos</a> without a folder.
</p>
@endsection
