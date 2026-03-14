@extends('layouts.app')

@section('title', 'Add Video')

@section('content')
<h1 class="text-2xl font-bold mb-6">Add Video</h1>

<form action="{{ route('videos.store') }}" method="POST" enctype="multipart/form-data" class="max-w-xl space-y-4" id="video-form">
    @csrf
    <div>
        <label for="title" class="block text-sm font-medium mb-1">Title</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}" required
            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
        @error('title')
            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="folder_id" class="block text-sm font-medium mb-1">Folder (optional)</label>
        <select name="folder_id" id="folder_id" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
            <option value="">No folder</option>
            @foreach($folders as $f)
                <option value="{{ $f->id }}" {{ old('folder_id', $selectedFolderId ?? '') == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
            @endforeach
        </select>
    </div>

    @php $src = old('source_type', 'upload'); @endphp
    <div>
        <label class="block text-sm font-medium mb-2">Source</label>
        <div class="flex gap-4">
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="radio" name="source_type" value="upload" {{ $src === 'upload' ? 'checked' : '' }} data-toggle="upload">
                <span>Upload file</span>
            </label>
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="radio" name="source_type" value="youtube" {{ $src === 'youtube' ? 'checked' : '' }} data-toggle="youtube">
                <span>YouTube link</span>
            </label>
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="radio" name="source_type" value="url" {{ $src === 'url' ? 'checked' : '' }} data-toggle="url">
                <span>Other embed URL</span>
            </label>
        </div>
    </div>

    <div id="source-upload" class="source-panel" style="display:{{ $src === 'upload' ? 'block' : 'none' }}">
        <label for="video_file" class="block text-sm font-medium mb-1">Video file (MP4, WebM, OGG, MOV — max 500MB)</label>
        <input type="file" name="video_file" id="video_file" accept="video/mp4,video/webm,video/ogg,video/quicktime"
            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
        @error('video_file')
            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div id="source-embed" class="source-panel" style="display:{{ $src === 'youtube' || $src === 'url' ? 'block' : 'none' }}">
        <label for="embed_url" class="block text-sm font-medium mb-1" id="embed_label">YouTube URL / Embed URL</label>
        <input type="url" name="embed_url" id="embed_url" value="{{ old('embed_url') }}" placeholder="https://www.youtube.com/watch?v=... or https://youtu.be/..."
            class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-2 text-sm">
        @error('embed_url')
            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium mb-1">Description (optional)</label>
        <textarea name="description" id="description" rows="2" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-3 py-2 text-sm">{{ old('description') }}</textarea>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Add Video</button>
        <a href="{{ url()->previous() }}" class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-600 text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Cancel</a>
    </div>
</form>

<script>
document.getElementById('video-form').querySelectorAll('input[name="source_type"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        var v = this.value;
        document.getElementById('source-upload').style.display = v === 'upload' ? 'block' : 'none';
        document.getElementById('source-embed').style.display = (v === 'youtube' || v === 'url') ? 'block' : 'none';
        document.getElementById('embed_label').textContent = v === 'youtube' ? 'YouTube URL' : 'Embed URL';
    });
});
</script>
@endsection
