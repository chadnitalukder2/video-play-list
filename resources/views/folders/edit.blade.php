@extends('layouts.app')

@section('title', 'Edit Folder')

@section('content')
<h1 class="text-2xl font-bold mb-6">Edit Folder</h1>

<form action="{{ route('folders.update', $folder) }}" method="POST" class="max-w-md space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label for="name" class="block text-sm font-medium mb-1">Folder name</label>
        <input type="text" name="name" id="name" value="{{ old('name', $folder->name) }}" required
            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
        @error('name')
            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>
    <div class="flex gap-3">
        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Update</button>
        <a href="{{ route('folders.show', $folder) }}" class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-600 text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Cancel</a>
    </div>
</form>
@endsection
