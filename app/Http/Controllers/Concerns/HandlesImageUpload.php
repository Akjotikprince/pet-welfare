<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * HandlesImageUpload Trait
 *
 * Shared helper used by pet controllers (LostPetController, FoundPetController,
 * AdoptionController) so image upload logic is never duplicated.
 */
trait HandlesImageUpload
{
    /**
     * Save an uploaded pet photo into `public/uploads/pets` with a unique filename.
     *
     * @param  UploadedFile|null  $file  The uploaded image from the HTML form (optional)
     * @return string|null  The generated filename to store in the database, or null if no file was uploaded
     */
    protected function storePetImage(?UploadedFile $file): ?string
    {
        // Skip upload processing if the user did not attach a photo.
        if (! $file) {
            return null;
        }

        // Create the destination folder if it does not exist yet.
        $directory = public_path('uploads/pets');
        if (! is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        // Generate a random filename so different users' uploads never overwrite each other.
        $name = 'pet_' . Str::random(20) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($directory, $name);

        return $name;
    }
}
