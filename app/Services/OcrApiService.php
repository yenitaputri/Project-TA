<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OcrApiService
{
    public function scan(string $filePath): array
    {
        $response = Http::timeout(300)
            ->attach(
                'dokumen',
                file_get_contents($filePath),
                basename($filePath)
            )
            ->post(env('OCR_API_URL'));

        return $response->json() ?? [
            'ok' => false,
            'error' => 'OCR API tidak mengembalikan response valid',
        ];
    }
}