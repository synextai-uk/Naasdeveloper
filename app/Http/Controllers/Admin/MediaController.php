<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Support\CmsWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(): View
    {
        $media = Media::query()->latest()->paginate(24);

        return view('admin.media.index', compact('media'));
    }

    public function store(Request $request, CmsWriter $writer): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'image', 'max:5120'],
            'alt' => ['nullable', 'string', 'max:160'],
        ]);

        $writer->storeUpload($request->file('file'), 'library', $request->input('alt'));

        return back()->with('success', 'File uploaded.');
    }

    public function update(Request $request, Media $medium): RedirectResponse
    {
        $medium->update($request->validate(['alt' => ['nullable', 'string', 'max:160']]));

        return back()->with('success', 'Alt text saved.');
    }

    public function destroy(Media $medium): RedirectResponse
    {
        Storage::disk($medium->disk)->delete($medium->path);
        $medium->delete();

        return back()->with('success', 'File deleted.');
    }
}
