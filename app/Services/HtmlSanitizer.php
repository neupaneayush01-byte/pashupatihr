<?php

namespace App\Services;

class HtmlSanitizer
{
    /**
     * Sanitize admin-authored HTML to neutralize XSS and CSS/script injection vectors.
     */
    public function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // Remove dangerous tags completely including their contents
        $cleaned = preg_replace('/<\s*(script|style|iframe|object|embed|form|meta|link|base)[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $html) ?? '';
        $cleaned = preg_replace('/<\s*(script|style|iframe|object|embed|form|meta|link|base)[^>]*\/?>/is', '', $cleaned) ?? '';

        // Allow safe semantic formatting tags only
        $allowedTags = '<p><br><strong><b><em><i><u><ul><ol><li><h1><h2><h3><h4><h5><h6><a><blockquote><code><pre><hr>';
        $cleaned = strip_tags($cleaned, $allowedTags);

        // Strip inline event handlers (onclick=, onerror=, etc.) and style attributes
        $cleaned = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $cleaned) ?? '';
        $cleaned = preg_replace('/\s+style\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $cleaned) ?? '';

        // Neutralize javascript:/data:/vbscript: URIs in href/src attributes
        $cleaned = preg_replace('/(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript|data):[^"\']*\2/i', '$1=$2#$2', $cleaned) ?? '';

        return trim($cleaned);
    }
}
