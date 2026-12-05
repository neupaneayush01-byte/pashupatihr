<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChunkUploadController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'upload_id' => ['required', 'regex:/^[a-f0-9-]{36}$/'],
            'chunk_index' => ['required', 'integer', 'min:0', 'max:200'],
            'total_chunks' => ['required', 'integer', 'min:1', 'max:200'],
            'original_name' => ['required', 'string', 'max:255'],
            'chunk' => ['required', 'file', 'max:2048'],
        ]);

        $userId = (int) $request->user()->id;
        $uploadId = $validated['upload_id'];
        $chunkIndex = (int) $validated['chunk_index'];
        $totalChunks = (int) $validated['total_chunks'];
        $baseKey = "{$userId}_{$uploadId}";

        Storage::disk('local')->makeDirectory('chunks');
        $partPath = Storage::disk('local')->path("chunks/{$baseKey}.part");

        $chunkStream = fopen($request->file('chunk')->getRealPath(), 'rb');
        $destFlags = $chunkIndex === 0 ? 'wb' : 'ab';
        $destStream = fopen($partPath, $destFlags);

        if (! $chunkStream || ! $destStream) {
            return response()->json(['error' => 'Could not write upload chunk.'], 500);
        }

        stream_copy_to_stream($chunkStream, $destStream);
        fclose($chunkStream);
        fclose($destStream);

        if ($chunkIndex < $totalChunks - 1) {
            return response()->json(['status' => 'partial']);
        }

        $readyPath = Storage::disk('local')->path("chunks/{$baseKey}.ready");
        rename($partPath, $readyPath);

        $meta = [
            'original_name' => basename($validated['original_name']),
            'mime' => @mime_content_type($readyPath) ?: 'application/octet-stream',
        ];
        file_put_contents(Storage::disk('local')->path("chunks/{$baseKey}.json"), json_encode($meta));

        return response()->json([
            'status' => 'complete',
            'token' => $baseKey,
        ]);
    }
}
