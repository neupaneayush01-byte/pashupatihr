<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ResolveChunkedUploadsMiddleware
{
    /**
     * Reattach staged chunked uploads into $request->files before validation/controllers run.
     *
     * @var list<string>
     */
    private array $cleanupPaths = [];

    public function handle(Request $request, Closure $next): Response
    {
        $staged = $request->input('staged_files');

        if (is_array($staged) && $request->user()) {
            $userPrefix = $request->user()->id.'_';
            $nestedFiles = $this->hydrateNestedTokens($staged, $userPrefix);
            $merged = array_replace_recursive($request->files->all(), $nestedFiles);
            $request->files->replace($merged);
        }

        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        foreach ($this->cleanupPaths as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
        $this->cleanupPaths = [];
    }

    /**
     * @param  array<string, mixed>  $node
     * @return array<string, mixed>
     */
    private function hydrateNestedTokens(array $node, string $userPrefix): array
    {
        $result = [];

        foreach ($node as $key => $value) {
            if (is_array($value)) {
                $hydrated = $this->hydrateNestedTokens($value, $userPrefix);
                if ($hydrated !== []) {
                    $result[$key] = $hydrated;
                }
            } elseif (is_string($value) && str_starts_with($value, $userPrefix) && preg_match('/^\d+_[a-f0-9-]{36}$/', $value)) {
                $file = $this->buildUploadedFile($value);
                if ($file) {
                    $result[$key] = $file;
                }
            }
        }

        return $result;
    }

    private function buildUploadedFile(string $token): ?UploadedFile
    {
        $readyPath = Storage::disk('local')->path("chunks/{$token}.ready");
        $metaPath = Storage::disk('local')->path("chunks/{$token}.json");

        if (! is_file($readyPath)) {
            return null;
        }

        $meta = is_file($metaPath) ? json_decode((string) file_get_contents($metaPath), true) : [];
        $originalName = is_array($meta) && ! empty($meta['original_name']) ? basename((string) $meta['original_name']) : 'upload.bin';
        $mime = is_array($meta) && ! empty($meta['mime']) ? (string) $meta['mime'] : (@mime_content_type($readyPath) ?: 'application/octet-stream');

        $this->cleanupPaths[] = $readyPath;
        $this->cleanupPaths[] = $metaPath;

        return new UploadedFile($readyPath, $originalName, $mime, null, true);
    }
}
