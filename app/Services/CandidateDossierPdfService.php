<?php

namespace App\Services;

use App\Models\Candidate;
use Illuminate\Support\Facades\Storage;

class CandidateDossierPdfService
{
    /**
     * Build a multi-page PDF-1.4 clearance dossier containing candidate metadata,
     * the 8-document status checklist, and embedded pages for all uploaded images.
     */
    public function generate(Candidate $candidate): string
    {
        $candidate->loadMissing('agent');

        $lines = [
            'PASHUPATI HR SOLUTION PVT. LTD.',
            'Gov. Lic. No: 1400/074/075 | Reg. No: 175331/074/075 | PAN: 606882402',
            'Battisputali-9 (Bijay Chowk), Gaushala, Kathmandu, Nepal',
            str_repeat('-', 74),
            'CANDIDATE SHRAM & FLIGHT CLEARANCE DOSSIER',
            str_repeat('-', 74),
            'Candidate Name   : '.($candidate->full_name ?: '-'),
            'Passport Number  : '.($candidate->passport_no ?: '-'),
            'Job Title        : '.($candidate->job_title ?: '-'),
            'Country          : '.($candidate->country ?: '-'),
            'Employer Company : '.($candidate->company_name ?: '-'),
            'Prepared By      : '.($candidate->prepared_by_name ?: 'Head Office'),
            'Current Stage    : '.($candidate->stage ?: '-'),
            'Shram Status     : '.($candidate->shram_ready === 'Yes' ? 'Shram Ready / Cleared' : 'Pending'),
            'Visa Date        : '.($candidate->visa_date?->format('Y-m-d') ?? '-'),
            'Deployment Date  : '.($candidate->deployment_date?->format('Y-m-d') ?? '-'),
            str_repeat('-', 74),
            'PORTFOLIO DOSSIER CHECKLIST (8 FLIGHT & CLEARANCE DOCUMENTS)',
            str_repeat('-', 74),
        ];

        $attachments = [];

        if ($candidate->photo) {
            $photoPath = $this->resolveCandidatePhotoPath($candidate->photo);
            if ($photoPath) {
                $attachments[] = ['title' => 'CANDIDATE PROFILE PHOTO', 'bytes' => @file_get_contents($photoPath)];
            }
        }

        foreach (Candidate::DOSSIER_TYPES as $key => $label) {
            $meta = $candidate->dossier_files[$key] ?? null;
            $status = $meta ? '[CLEARED] '.($meta['original_name'] ?? $meta['path']) : '[PENDING]';
            $lines[] = sprintf('%-24s : %s', $label, $status);

            if ($meta && ! empty($meta['path']) && in_array(strtolower((string) ($meta['extension'] ?? '')), ['jpg', 'jpeg', 'png', 'webp'], true)) {
                if (Storage::disk('local')->exists($meta['path'])) {
                    $attachments[] = [
                        'title' => strtoupper($label.' — '.($meta['original_name'] ?? 'Document')),
                        'bytes' => Storage::disk('local')->get($meta['path']),
                    ];
                }
            }
        }

        $lines[] = str_repeat('-', 74);
        $lines[] = 'Generated on '.now()->format('Y-m-d H:i').' (Asia/Kathmandu)';

        return $this->buildMultiPagePdf($lines, $attachments);
    }

    /**
     * Construct a multi-page PDF-1.4 document with Helvetica/Courier cover page and /DCTDecode JPEG appendix pages.
     *
     * @param  list<string>  $lines
     * @param  list<array{title: string, bytes: string|false}>  $attachments
     */
    private function buildMultiPagePdf(array $lines, array $attachments): string
    {
        $objects = [];
        $nextId = 1;

        $catalogId = $nextId++;
        $pagesId = $nextId++;
        $fontId = $nextId++;
        $objects[$fontId] = '<< /Type /Font /Subtype /Type1 /BaseFont /Courier >>';

        $pageIds = [];

        // Page 1: Candidate Summary & 8-Document Checklist
        $coverContentId = $nextId++;
        $coverPageId = $nextId++;
        $coverStream = "BT\n/F1 10.5 Tf\n44 780 Td\n15 TL\n";
        foreach ($lines as $index => $line) {
            $safe = $this->escapePdfText(mb_convert_encoding($line, 'ASCII', 'UTF-8'));
            $coverStream .= $index === 0 ? "({$safe}) Tj\n" : "T* ({$safe}) Tj\n";
        }
        $coverStream .= "ET\n";

        $objects[$coverContentId] = '<< /Length '.strlen($coverStream)." >>\nstream\n{$coverStream}endstream";
        $objects[$coverPageId] = "<< /Type /Page /Parent {$pagesId} 0 R /MediaBox [0 0 612 842] /Contents {$coverContentId} 0 R /Resources << /Font << /F1 {$fontId} 0 R >> >> >>";
        $pageIds[] = $coverPageId;

        // Appendix Pages: Embed uploaded candidate photo & dossier images directly in PDF
        foreach ($attachments as $index => $att) {
            if (empty($att['bytes'])) {
                continue;
            }

            $jpegData = $this->normalizeImageToRgbJpeg($att['bytes']);
            if (! $jpegData) {
                continue;
            }

            $imgObjId = $nextId++;
            $contentObjId = $nextId++;
            $pageObjId = $nextId++;
            $imgAlias = 'Im'.($index + 1);

            $objects[$imgObjId] = "<< /Type /XObject /Subtype /Image /Width {$jpegData['width']} /Height {$jpegData['height']} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ".strlen($jpegData['jpeg'])." >>\nstream\n{$jpegData['jpeg']}\nendstream";

            // Fit image inside [44..568] x [60..740] preserving aspect ratio
            $maxW = 524.0;
            $maxH = 680.0;
            $scale = min($maxW / max(1, $jpegData['width']), $maxH / max(1, $jpegData['height']));
            $drawW = round($jpegData['width'] * $scale, 2);
            $drawH = round($jpegData['height'] * $scale, 2);
            $drawX = round(44 + ($maxW - $drawW) / 2, 2);
            $drawY = round(740 - $drawH, 2);

            $titleSafe = $this->escapePdfText(mb_convert_encoding($att['title'], 'ASCII', 'UTF-8'));
            $appStream = "BT\n/F1 11 Tf\n44 785 Td\n({$titleSafe}) Tj\nET\n"
                ."q\n{$drawW} 0 0 {$drawH} {$drawX} {$drawY} cm\n/{$imgAlias} Do\nQ\n";

            $objects[$contentObjId] = '<< /Length '.strlen($appStream)." >>\nstream\n{$appStream}endstream";
            $objects[$pageObjId] = "<< /Type /Page /Parent {$pagesId} 0 R /MediaBox [0 0 612 842] /Contents {$contentObjId} 0 R /Resources << /Font << /F1 {$fontId} 0 R >> /XObject << /{$imgAlias} {$imgObjId} 0 R >> >> >>";
            $pageIds[] = $pageObjId;
        }

        $kidsRef = implode(' ', array_map(fn (int $id): string => "{$id} 0 R", $pageIds));
        $objects[$pagesId] = "<< /Type /Pages /Kids [{$kidsRef}] /Count ".count($pageIds).' >>';
        $objects[$catalogId] = "<< /Type /Catalog /Pages {$pagesId} 0 R >>";

        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $totalObjects = count($objects) + 1;
        $pdf .= "xref\n0 {$totalObjects}\n";
        $pdf .= "0000000000 65535 f \n";
        foreach ($objects as $num => $body) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$num]);
        }

        $pdf .= "trailer\n<< /Size {$totalObjects} /Root {$catalogId} 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    /**
     * Convert PNG, WebP, or JPEG bytes into an 8-bit baseline RGB JPEG binary for PDF embedding.
     *
     * @return array{jpeg: string, width: int, height: int}|null
     */
    private function normalizeImageToRgbJpeg(string $rawBytes): ?array
    {
        if (! extension_loaded('gd')) {
            return null;
        }

        $src = @imagecreatefromstring($rawBytes);
        if (! $src) {
            return null;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $maxDim = 1400;
        $outW = $w;
        $outH = $h;

        if ($w > $maxDim || $h > $maxDim) {
            $ratio = min($maxDim / $w, $maxDim / $h);
            $outW = max(1, (int) round($w * $ratio));
            $outH = max(1, (int) round($h * $ratio));
        }

        $canvas = imagecreatetruecolor($outW, $outH);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);
        imagecopyresampled($canvas, $src, 0, 0, 0, 0, $outW, $outH, $w, $h);
        unset($src);

        ob_start();
        imagejpeg($canvas, null, 85);
        $jpeg = ob_get_clean();
        unset($canvas);

        if (! $jpeg) {
            return null;
        }

        return ['jpeg' => $jpeg, 'width' => $outW, 'height' => $outH];
    }

    private function resolveCandidatePhotoPath(string $filename): ?string
    {
        foreach ([
            public_path('storage/candidates/'.$filename),
            public_path('uploads/candidates/'.$filename),
            public_path('uploads/'.$filename),
        ] as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    private function escapePdfText(string $text): string
    {
        return str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', ' ', ' '], $text);
    }
}
