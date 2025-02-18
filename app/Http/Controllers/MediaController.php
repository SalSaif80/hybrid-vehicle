<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function dashboardIndex()
    {
        $media = Media::latest()->get();
        return view('dashboard.media.index', compact('media'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'files.*' => 'required|mimes:jpg,jpeg,png,mp4,mov,avi|max:20480', // 20MB حد أقصى
        ]);

        $paths = [];
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('public/media'); // حفظ في storage/app/public/media
                $paths[] = $path;

                Media::create(['file_path' => $path]);
            }
        }

        return back()->with('success', 'تم رفع الملفات بنجاح');
    }

    public function destroy(Media $media)
    {
        Storage::delete($media->file_path); // حذف الملف من التخزين
        $media->delete();

        return back()->with('success', 'تم حذف الملف بنجاح!');
    }
}
