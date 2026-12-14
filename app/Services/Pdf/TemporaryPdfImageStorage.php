<?php

namespace App\Services\Pdf;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Temporarily stores an image for use when generating a PDF.
 */
class TemporaryPdfImageStorage
{
    private ?string $path = null;

    /**
     * Stores an image in a temporary directory and returns its public URL.
     *
     * @param  UploadedFile|null  $photo  The image to store, or null if no image was provided.
     * @return string The stored image URL, or an empty string if no image was provided.
     */
    public function store(?UploadedFile $photo): string
    {
        if ($photo === null) {
            return '';
        }

        Storage::makeDirectory('public/temp');

        $this->path = $photo->store('public/temp');

        return Storage::url($this->path);
    }

    /**
     * Deletes the temporary image stored by this instance.
     *
     * @return void
     */
    public function cleanup(): void
    {
        if ($this->path !== null) {
            Storage::delete($this->path);
            $this->path = null;
        }
    }
}
