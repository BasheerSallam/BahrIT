<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends BaseController
{
    public function index(Request $request)
    {
        $directory = $request->query('dir', '');
        $directory = ltrim($directory, '/');

        $disk = Storage::disk('public');
        $directories = collect($disk->directories($directory))->map(fn($d) => [
            'name' => basename($d),
            'path' => $d,
            'url' => asset('storage/' . $d),
            'count' => count($disk->files($d)),
        ])->values();

        $files = collect($disk->files($directory))->filter(fn($f) => !str_ends_with($f, '.gitignore'))->values()->map(fn($f) => [
            'name' => basename($f),
            'path' => $f,
            'url' => asset('storage/' . $f),
            'size' => $disk->size($f),
            'last_modified' => $disk->lastModified($f),
            'extension' => strtolower(pathinfo($f, PATHINFO_EXTENSION)),
            'is_image' => in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']),
        ])->sortBy('name')->values();

        $parentDir = $directory ? dirname($directory) : null;
        if ($parentDir === '.') $parentDir = '';

        return view('admin.cruds.media.index', compact('directory', 'directories', 'files', 'parentDir'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'file|mimes:jpg,jpeg,png,gif,webp,svg,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,zip,rar,csv,json,xml,mp4,mp3,avi,webm|max:10240',
            'directory' => 'nullable|string',
        ]);

        $directory = ltrim($request->input('directory', ''), '/');
        $uploaded = [];

        foreach ($request->file('files') as $file) {
            $mime = $file->getMimeType();
            if (in_array($mime, ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'])) {
                $path = upload_optimized_image($file, $directory);
            } elseif (str_starts_with($mime, 'image/') || str_starts_with($mime, 'application/') || str_starts_with($mime, 'text/') || str_starts_with($mime, 'video/') || str_starts_with($mime, 'audio/')) {
                $path = $file->store($directory, 'public');
            } else {
                continue;
            }
            $uploaded[] = $path;
        }

        $this->logCustom('upload_media', 'Uploaded ' . count($uploaded) . ' file(s) to /' . $directory);

        return redirect()->route('admin.media.index', ['dir' => $directory])
            ->with('success', __('messages.media_uploaded', ['count' => count($uploaded)]));
    }

    public function createDirectory(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|regex:/^[a-zA-Z0-9_-]+$/',
            'directory' => 'nullable|string',
        ]);

        $parent = ltrim($request->input('directory', ''), '/');
        $path = $parent ? $parent . '/' . $data['name'] : $data['name'];

        Storage::disk('public')->makeDirectory($path);

        $this->logCustom('create_directory', 'Created directory /' . $path);

        return redirect()->route('admin.media.index', ['dir' => $parent])
            ->with('success', __('messages.media_directory_created'));
    }

    public function delete(Request $request)
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        $path = ltrim($request->input('path'), '/');
        $disk = Storage::disk('public');

        if ($disk->exists($path)) {
            if ($disk->directoryExists($path)) {
                $disk->deleteDirectory($path);
            } else {
                $disk->delete($path);
            }
        }

        $parentDir = dirname($path);
        if ($parentDir === '.') $parentDir = '';

        return redirect()->route('admin.media.index', ['dir' => $parentDir])
            ->with('success', __('messages.item_deleted'));
    }
}
