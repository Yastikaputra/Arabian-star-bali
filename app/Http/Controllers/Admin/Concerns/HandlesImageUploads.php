<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;

trait HandlesImageUploads
{
    protected function storePublicUpload(UploadedFile $file, string $folder): string
    {
        $path = $file->store("uploads/{$folder}", 'public');

        return 'storage/' . $path;
    }

    protected function linesToArray(?string $text): array
    {
        if (! $text) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $text);
        $result = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $result[] = $trimmed;
            }
        }

        return $result;
    }
}
