<?php

namespace App\Services;

class CrisisDetector
{
    private array $keywords = [
        'bunuh diri', 'mengakhiri hidup', 'ingin mati', 'tidak ingin hidup',
        'menyakiti diri', 'self harm', 'lebih baik aku tidak ada',
    ];

    public function check(string $text): bool
    {
        $text = mb_strtolower($text);
        foreach ($this->keywords as $word) {
            if (str_contains($text, $word)) return true;
        }
        return false;
    }
}