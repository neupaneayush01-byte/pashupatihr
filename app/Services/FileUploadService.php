<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class FileUploadService
{
    private const IMAGE_MIMES = [
        'image/jpeg' => 'jpg',
        'image/pjpeg' => 'jpg',
        'image/png' => 'png',
        'image/x-png' => 'png',
        'image/webp' => 'webp',
    ];

    private const VIDEO_MIMES = [
        'video/mp4' => 'mp4',
        'video/webm' => 'webm',
        'video/quicktime' => 'mov',
        'video/x-m4v' => 'mp4',
    ];

    private const DOCUMENT_MIMES = [
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public function storeImage(UploadedFile $file, string $folder, ?string $oldFilename = null, int $maxWidth = 1400): string
    {
        $mime = $file->getMimeType();
        if (! isset(self::IMAGE_MIMES[$mime])) {
            throw new InvalidArgumentException('Unsupported image type.');
        }

        $ext = self::IMAGE_MIMES[$mime];
        $filename = Str::uuid()->toString().'.'.$ext;
        $directory = trim($folder, '/');

        Storage::disk('public')->makeDirectory($directory);
        $targetPath = Storage::disk('public')->path($directory.'/'.$filename);

        if (! $this->optimizeUploadedImage($file->getRealPath(), $targetPath, $ext, $maxWidth)) {
            $file->storeAs($directory, $filename, 'public');
        }

        if ($oldFilename) {
            $this->delete($directory, $oldFilename);
        }

        return $filename;
    }

    public function storeVideo(UploadedFile $file, string $folder, ?string $oldFilename = null): string
    {
        $mime = (string) $file->getMimeType();
        $clientExt = strtolower($file->getClientOriginalExtension());
        if (! isset(self::VIDEO_MIMES[$mime])) {
            if ($mime === 'application/octet-stream' && in_array($clientExt, ['mp4', 'webm', 'mov', 'm4v'], true)) {
                $ext = $clientExt === 'm4v' ? 'mp4' : $clientExt;
            } else {
                throw new InvalidArgumentException('Unsupported video format. Please upload MP4, WebM, or MOV.');
            }
        } else {
            $ext = self::VIDEO_MIMES[$mime];
        }

        $filename = Str::uuid()->toString().'.'.$ext;
        $directory = trim($folder, '/');
        Storage::disk('public')->makeDirectory($directory);
        $file->storeAs($directory, $filename, 'public');

        if ($oldFilename) {
            $this->delete($directory, $oldFilename);
        }

        return $filename;
    }

    /**
     * @return array{filename: string, extension: string}
     */
    public function storeDocument(UploadedFile $file, string $folder, ?string $oldFilename = null): array
    {
        $mime = $file->getMimeType();
        $clientExt = strtolower($file->getClientOriginalExtension());

        if (! isset(self::DOCUMENT_MIMES[$mime]) && ! in_array($clientExt, ['pdf', 'doc', 'docx'], true)) {
            throw new InvalidArgumentException('Unsupported document type.');
        }

        $ext = self::DOCUMENT_MIMES[$mime] ?? $clientExt;
        if (! in_array($ext, ['pdf', 'doc', 'docx', 'jpg', 'png', 'webp'], true)) {
            throw new InvalidArgumentException('Disallowed file extension.');
        }

        $filename = Str::uuid()->toString().'.'.$ext;
        $directory = trim($folder, '/');
        $file->storeAs($directory, $filename, 'public');

        if ($oldFilename) {
            $this->delete($directory, $oldFilename);
        }

        return ['filename' => $filename, 'extension' => $ext];
    }

    /**
     * Store sensitive candidate clearance dossier files on the PRIVATE local disk (never publicly reachable).
     *
     * @return array{path: string, original_name: string, mime: string, extension: string, uploaded_at: string}
     */
    public function storePrivateDossier(UploadedFile $file, int $candidateId, string $slotKey, ?string $oldPath = null): array
    {
        $mime = (string) $file->getMimeType();
        $clientExt = strtolower($file->getClientOriginalExtension());
        $allowed = [
            'application/pdf' => 'pdf',
            'application/x-pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/pjpeg' => 'jpg',
            'image/png' => 'png',
            'image/x-png' => 'png',
            'image/webp' => 'webp',
        ];

        $ext = $allowed[$mime] ?? null;
        if (! $ext && $clientExt === 'pdf') {
            $header = @file_get_contents($file->getRealPath(), false, null, 0, 5);
            if ($header === '%PDF-') {
                $ext = 'pdf';
                $mime = 'application/pdf';
            }
        }

        if (! $ext) {
            throw new InvalidArgumentException('Only PDF, JPEG, PNG, or WebP files are permitted for clearance dossiers.');
        }

        $directory = "dossiers/{$candidateId}";
        Storage::disk('local')->makeDirectory($directory);
        $filename = "{$slotKey}_".Str::uuid()->toString().'.'.$ext;
        $storedPath = $file->storeAs($directory, $filename, 'local');

        if ($oldPath && ! str_contains($oldPath, '..') && Storage::disk('local')->exists($oldPath)) {
            Storage::disk('local')->delete($oldPath);
        }

        return [
            'path' => $storedPath,
            'original_name' => basename($file->getClientOriginalName()),
            'mime' => $mime,
            'extension' => $ext,
            'uploaded_at' => now()->toIso8601String(),
        ];
    }

    public function delete(string $folder, ?string $filename): void
    {
        if (! $filename || str_contains($filename, '..')) {
            return;
        }

        $cleanName = basename($filename);
        $path = trim($folder, '/').'/'.$cleanName;
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function optimizeUploadedImage(string $sourcePath, string $targetPath, string $ext, int $maxWidth): bool
    {
        if (! extension_loaded('gd')) {
            return false;
        }

        if (function_exists('ini_set')) {
            @ini_set('memory_limit', '512M');
        }

        $info = @getimagesize($sourcePath);
        if (! $info) {
            return false;
        }

        $img = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
            IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
            IMAGETYPE_WEBP => @imagecreatefromwebp($sourcePath),
            default => null,
        };

        if (! $img) {
            return false;
        }

        $width = imagesx($img);
        $height = imagesy($img);

        if ($width > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round($height * ($maxWidth / $width));
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            if ($ext === 'png' || $ext === 'webp') {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
            }
            imagecopyresampled($resized, $img, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            unset($img);
            $img = $resized;
        }

        $saved = match ($ext) {
            'jpg' => imagejpeg($img, $targetPath, 84),
            'png' => imagepng($img, $targetPath, 6),
            'webp' => function_exists('imagewebp') ? imagewebp($img, $targetPath, 84) : false,
            default => false,
        };
        unset($img);

        return $saved;
    }
}
