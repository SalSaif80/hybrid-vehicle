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
        try {
            // Validate the incoming request
            $request->validate([
                'files.*' => 'required|mimes:jpg,jpeg,png,mp4,mov,avi|max:20480', // 20MB limit
            ]);

            $paths = [];
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('images'), $fileName); // Move to public/images/

                    $path = 'images/' . $fileName; // Store relative path
                    $paths[] = $path;

                    // Store the file path in the database
                    Media::create(['file_path' => $path]);
                }
            }

            return back()->with('success', 'تم رفع الملفات بنجاح');
        } catch (\Exception $e) {
            // Log the error message


            // Return with an error message to the user
            return back()->withErrors(['error' => 'حدث خطأ أثناء رفع الملفات.']);
        }
    }

    public function destroy(Media $media)
    {
        try {
            // Delete the file from public/images
            $filePath = public_path($media->file_path);
            if (file_exists($filePath)) {
                unlink($filePath); // Delete the file from public/images
            }


            $media->delete(); // Delete the media record from the database

            return back()->with('success', 'تم حذف الملف بنجاح!');
        } catch (\Exception $e) {



            // Return with an error message to the user
            return back()->withErrors(['error' => 'حدث خطأ أثناء حذف الملف.']);
        }
    }
}
