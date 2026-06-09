<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait StoresPublicUploads
{
    protected function storePublicUpload(UploadedFile $file, string $folder): string
    {
        $directory = public_path('assets/uploads/' . trim($folder, '/'));

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return 'assets/uploads/' . trim($folder, '/') . '/' . $filename;
    }
}
