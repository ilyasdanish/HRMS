<?php

namespace App\Http\Controllers;

use App\Models\Attachments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function download(Request $request, $uuid)
    {
        $attachment = Attachments::where('uuid', $uuid)->firstOrFail();

        if (!Storage::exists($attachment->path)) {
            abort(404, 'File not found.');
        }

        // Optional: Add auth check here if needed
        return Storage::download($attachment->path, $attachment->filename);
    }

    public function downloadDirect(Request $request)
    {
        try {
            $decryptedPath = Crypt::decrypt($request->get('path'));
        } catch (\Exception $e) {
            abort(403, 'Invalid or tampered path');
        }

        if (!Storage::exists($decryptedPath)) {
            abort(404);
        }

        $filename = basename($decryptedPath);
        return Storage::download($decryptedPath, $filename);
    }

    public function preview(Request $request, $uuid)
    {
        $attachment = Attachments::where('uuid', $uuid)->firstOrFail();

        // Optional: Check authorization here

        $path = $attachment->path;

        if (!Storage::exists($path)) {
            abort(404);
        }

        $mime = Storage::mimeType($path);
        $file = Storage::get($path);

        return response($file, 200)
            ->header('Content-Type', $mime)
            ->header('Content-Disposition', 'inline; filename="' . $attachment->filename . '"');
    }

    public function previewDirect(Request $request)
    {
        try {
            $decryptedPath = Crypt::decrypt($request->get('path'));
        } catch (\Exception $e) {
            abort(403, 'Invalid or tampered path');
        }

        if (!Storage::exists($decryptedPath)) {
            abort(404);
        }

        $mime = Storage::mimeType($decryptedPath);
        $file = Storage::get($decryptedPath);

        return response($file, 200)
            ->header('Content-Type', $mime)
            ->header('Content-Disposition', 'inline; filename="' . basename($decryptedPath) . '"');
    }

    public function destroy($attachment_id, Request $request)
    {
        $row = Attachments::find($attachment_id);

        if ($row) {
            // Delete file from storage
            $relativePath = str_replace('public/', '', $row->path); // Remove the 'public/' prefix from path
            if (Storage::disk('public')->exists($relativePath)) {
                Storage::disk('public')->delete($relativePath);
            }

            // Delete the record from the database
            $row->delete();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'File deleted successfully']);
            }

            return redirect()->back()
                ->with('success', 'File deleted successfully');
        }

        return response()->json(['error' => true, 'message' => 'File not found'], 404);
    }



}
