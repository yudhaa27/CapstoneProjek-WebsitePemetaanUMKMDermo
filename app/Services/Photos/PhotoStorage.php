<?php

namespace App\Services\Photos;

use Illuminate\Http\UploadedFile;

interface PhotoStorage
{
    /** @return array{storage_provider:string,path:?string,public_id:?string,secure_url:?string} */
    public function upload(UploadedFile $file): array;

    public function delete(string $identifier): bool;
}
