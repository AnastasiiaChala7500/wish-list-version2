<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class FileManager
{
    public function upload(UploadedFile $file): string
    {
        $fileName = time() . '_' . $file->getClientOriginalName();
        \Storage::disk('s3')->put($fileName, $file->getContent());

        return $fileName;
    }



}
