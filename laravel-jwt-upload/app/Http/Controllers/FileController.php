<?php

namespace App\Http\Controllers;

use App\Models\StoredFile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    /** Disk penyimpanan. 'local' = private (storage/app/private), hanya bisa diakses lewat endpoint download. */
    private const DISK = 'local';

    public function index(Request $request): JsonResponse
    {
        $files = $request->user('api')->files()->latest()->paginate(10);

        return response()->json($files);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'max:5120', // 5 MB (dalam KB)
                'mimes:jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,zip',
            ],
        ]);

        $user = $request->user('api');
        $upload = $request->file('file');

        // Disimpan dengan nama acak (hash) di folder per-user
        $path = $upload->store("uploads/{$user->id}", self::DISK);

        $record = $user->files()->create([
            'original_name' => $upload->getClientOriginalName(),
            'path'          => $path,
            'disk'          => self::DISK,
            'mime_type'     => $upload->getClientMimeType(),
            'size'          => $upload->getSize(),
        ]);

        return response()->json([
            'message' => 'File berhasil diupload.',
            'data'    => $record,
        ], 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        return response()->json($this->findOwned($request, $id));
    }

    public function download(Request $request, int $id): StreamedResponse|JsonResponse
    {
        $file = $this->findOwned($request, $id);

        if (! Storage::disk($file->disk)->exists($file->path)) {
            return response()->json(['message' => 'File fisik tidak ditemukan di storage.'], 404);
        }

        return Storage::disk($file->disk)->download($file->path, $file->original_name);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $file = $this->findOwned($request, $id);

        Storage::disk($file->disk)->delete($file->path);
        $file->delete();

        return response()->json(['message' => 'File berhasil dihapus.']);
    }

    /** Hanya pemilik yang bisa mengakses filenya (selain itu 404). */
    private function findOwned(Request $request, int $id): StoredFile
    {
        return $request->user('api')->files()->findOrFail($id);
    }
}
