<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class UploadController extends Controller
{
    public function show(string $file): BinaryFileResponse
    {
        $safe = basename($file);

        abort_unless(preg_match('/^[A-Za-z0-9._-]+$/', $safe) && ! str_starts_with($safe, '.'), 400);

        $path = storage_path('app/proofs/'.$safe);

        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Disposition' => 'inline; filename="'.$safe.'"',
            'Cache-Control' => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
