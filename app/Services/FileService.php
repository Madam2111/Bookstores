<?php

namespace App\Services;

use App\Models\DigitalCopy;
use App\Models\BorrowRequest;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileService
{
    public function getSecureDownloadUrl(BorrowRequest $borrowRequest, User $user): string
    {
        if ($borrowRequest->user_id !== $user->id) {
            throw new \Exception('Unauthorized access');
        }

        if ($borrowRequest->status !== 'active' || $borrowRequest->type !== 'digital') {
            throw new \Exception('Borrow request is not active');
        }

        $digitalCopy = $borrowRequest->digitalCopy;
        if (!$digitalCopy) {
            throw new \Exception('Digital copy not found');
        }

        // Generate expiring token
        $token = Str::random(64);
        $expiresAt = now()->addHours(24);

        // Store token in cache
        cache()->put("download_token_{$token}", [
            'borrow_request_id' => $borrowRequest->id,
            'user_id' => $user->id,
            'file_path' => $digitalCopy->file_path,
        ], $expiresAt);

        return route('api.v1.download.digital', ['token' => $token]);
    }

    public function downloadWithToken(string $token): array
    {
        $data = cache()->get("download_token_{$token}");
        
        if (!$data) {
            throw new \Exception('Invalid or expired token');
        }

        $filePath = $data['file_path'];
        
        if (!Storage::disk('local')->exists($filePath)) {
            throw new \Exception('File not found');
        }

        return [
            'path' => Storage::disk('local')->path($filePath),
            'filename' => basename($filePath),
        ];
    }

    public function uploadDigitalFile($file, int $bookId, string $format): string
    {
        $path = $file->store("digital_books/{$bookId}", 'local');
        return $path;
    }

    public function addWatermark(string $filePath, User $user): string
    {
        // This is a placeholder - implement actual PDF watermarking
        // You can use libraries like setasign/fpdi or dompdf
        return $filePath;
    }
}


