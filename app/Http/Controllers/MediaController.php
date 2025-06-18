<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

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
            // التحقق من حجم POST قبل التحقق من الملفات
            $maxPostSize = $this->getMaxPostSize();
            $contentLength = $request->server('CONTENT_LENGTH');

            if ($contentLength > $maxPostSize) {
                return back()->withErrors([
                    'error' => "حجم الملفات المرفوعة كبير جداً. الحد الأقصى المسموح: " . $this->formatBytes($maxPostSize)
                ]);
            }

            // Validate the incoming request
            // الحصول على الحد الأقصى للملف من إعدادات PHP
            $maxFileSize = $this->convertToBytes(ini_get('upload_max_filesize') ?: '2M');
            $maxFileSizeKB = $maxFileSize / 1024; // Convert to KB for validation

            $request->validate([
                'files.*' => 'required|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi,mkv|max:' . $maxFileSizeKB,
            ], [
                'files.*.required' => 'يرجى اختيار ملف واحد على الأقل',
                'files.*.file' => 'يجب أن يكون الملف المرفوع صالحاً',
                'files.*.mimes' => 'نوع الملف غير مدعوم. الأنواع المدعومة: jpg, jpeg, png, gif, mp4, mov, avi, mkv',
                'files.*.max' => 'حجم الملف كبير جداً. الحد الأقصى للملف الواحد: ' . ini_get('upload_max_filesize'),
            ]);

            $uploadedCount = 0;
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('images'), $fileName);

                    $path = 'images/' . $fileName;

                    // تحديد نوع الملف
                    $extension = strtolower($file->getClientOriginalExtension());
                    $type = in_array($extension, ['jpg', 'jpeg', 'png', 'gif']) ? 'image' : 'video';

                    // Store the file path in the database
                    Media::create([
                        'file_path' => $path,
                        'type' => $type,
                        'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
                    ]);

                    $uploadedCount++;
                }
            }

            return back()->with('success', "تم رفع {$uploadedCount} ملف بنجاح");
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Media upload error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'حدث خطأ أثناء رفع الملفات: ' . $e->getMessage()]);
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

    /**
     * Get maximum POST size from PHP configuration
     */
    private function getMaxPostSize()
    {
        $postMaxSize = ini_get('post_max_size');
        return $this->convertToBytes($postMaxSize);
    }

    /**
     * Convert size string to bytes
     */
    private function convertToBytes($size)
    {
        $size = trim($size);
        $last = strtolower($size[strlen($size) - 1]);
        $size = (int) $size;

        switch ($last) {
            case 'g':
                $size *= 1024;
            case 'm':
                $size *= 1024;
            case 'k':
                $size *= 1024;
        }

        return $size;
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($size)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }
        return round($size, 2) . ' ' . $units[$i];
    }
}
