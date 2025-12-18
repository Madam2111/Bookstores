<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\FileService;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function __construct(
        private FileService $fileService
    ) {}

    public function downloadDigital(Request $request, string $token)
    {
        try {
            $fileData = $this->fileService->downloadWithToken($token);

            return response()->download(
                $fileData['path'],
                $fileData['filename']
            );
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function getDownloadUrl(Request $request, int $borrowId)
    {
        try {
            $borrowRequest = \App\Models\BorrowRequest::findOrFail($borrowId);

            if ($borrowRequest->user_id !== $request->user()->id) {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 403);
            }

            $url = $this->fileService->getSecureDownloadUrl($borrowRequest, $request->user());

            return response()->json([
                'download_url' => $url,
                'expires_in' => '24 hours',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}


