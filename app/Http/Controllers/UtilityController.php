<?php

namespace App\Http\Controllers;

use App\Helpers\FileUploaderHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UtilityController extends Controller
{
    public function uploadImage(Request $request)
    {
        $request->validate([
            'upload' => 'required|file|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // max 5MB
        ]);

        $file = $request->file('upload');

        $result = FileUploaderHelper::store($file, 'uploads/ckeditor');

        // Build absolute URL using APP_URL (config('app.url'))
        $appUrl = rtrim(config('app.url') ?? env('APP_URL', ''), '/');
        $publicPath = $result->public_path; // e.g. /storage/uploads/ckeditor/xxx.jpg
        $absoluteUrl = $appUrl . $publicPath;

        $data = [
            'uploaded' => 1,
            'fileName' => $result->name,
            'url' => $absoluteUrl,
        ];

        // CKEditor 5 expects { "url": "..." }
        // We'll include CKEditor 4-compatible fields for backward compatibility.
        return response()->json($data);
    }
    public function deleteImage(Request $request)
    {
        $request->validate([
            'path' => 'nullable|string',
            'file' => 'nullable|string',
        ]);

        $deleted = false;

        if ($request->filled('path')) {
            // Normalize and validate path belongs to our app storage
            $public = $request->input('path');
            $appUrl = rtrim(config('app.url') ?? env('APP_URL', ''), '/');

            // If client provided absolute URL starting with APP_URL, strip it
            if (!empty($appUrl) && Str::startsWith($public, $appUrl)) {
                $public = substr($public, strlen($appUrl));
            }

            // Ensure the path now references our /storage/ directory
            if (!Str::startsWith($public, '/storage/')) {
                // Not a managed storage path - refuse to delete for safety
                return response()->json([
                    'deleted' => false,
                    'message' => 'Path not allowed for deletion',
                ], 400);
            }

            // Convert public path /storage/uploads/... to storage path uploads/...
            $storagePath = ltrim(substr($public, strlen('/storage/')), '/');

            if (Storage::disk('public')->exists($storagePath)) {
                $deleted = Storage::disk('public')->delete($storagePath);
            }
        } elseif ($request->filled('file')) {
            $file = $request->input('file');
            // try to find under uploads/ckeditor
            $candidates = [
                'uploads/ckeditor/' . $file,
                'uploads/' . $file,
            ];
            foreach ($candidates as $cand) {
                if (Storage::disk('public')->exists($cand)) {
                    $deleted = Storage::disk('public')->delete($cand);
                    if ($deleted) break;
                }
            }
        }

        return response()->json([
            'deleted' => (bool)$deleted,
        ]);
    }
}
