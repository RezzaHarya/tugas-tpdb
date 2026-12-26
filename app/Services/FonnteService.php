<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FonnteService
{
    public function supportsAttachment(): bool
    {
        $token = config('services.fonnte.token');

        if (blank($token)) {
            return false;
        }

        $sendUrl = (string) config('services.fonnte.url', 'https://api.fonnte.com/send');
        $deviceUrl = preg_replace('#/send/?$#', '/device', $sendUrl);

        $response = Http::acceptJson()
            ->withHeaders(['Authorization' => $token])
            ->connectTimeout(5)
            ->timeout(5)
            ->post($deviceUrl);

        return $response->successful() && (bool) $response->json('attachment', false);
    }

    public function send(
        string $target,
        string $message,
        ?string $fileContents = null,
        ?string $filename = null,
        string $mimeType = 'application/pdf',
    ): Response {
        $token = config('services.fonnte.token');

        if (blank($token)) {
            throw new RuntimeException('Token Fonnte belum dikonfigurasi.');
        }

        $request = Http::acceptJson()
            ->withHeaders(['Authorization' => $token])
            ->connectTimeout(5)
            ->timeout(15);

        $payload = [
            'target' => $target,
            'message' => $message,
        ];

        if ($fileContents !== null && $filename !== null) {
            $payload['filename'] = $filename;
            $response = $request
                ->attach('file', $fileContents, $filename, ['Content-Type' => $mimeType])
                ->post(config('services.fonnte.url'), $payload);
        } else {
            $response = $request
                ->asForm()
                ->post(config('services.fonnte.url'), $payload);
        }

        if (! $response->successful() || ! $response->json('status')) {
            $detail = $response->json('reason')
                ?? $response->json('detail')
                ?? $response->json('message')
                ?? 'Fonnte menolak permintaan pengiriman.';

            throw new RuntimeException("Pengiriman Fonnte gagal: {$detail}");
        }

        return $response;
    }
}
