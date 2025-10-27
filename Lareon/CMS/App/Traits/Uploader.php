<?php

namespace Lareon\CMS\App\Traits;

use Carbon\Carbon;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

trait Uploader
{
    /**
     * Upload a file to the public/uploads directory.
     *
     * @param UploadedFile $file
     * @param string|null $directory
     * @param bool $overwrite
     * @param bool $randomFileName
     * @return string  The public file URL (starting with "/")
     * @throws \Exception
     */
    public function fileUploader(UploadedFile $file, ?string $directory = null, bool $overwrite = false, bool $randomFileName = false): string
    {
        $folderName = Carbon::now()->format('Y-m');
        $relativePath = 'uploads/' . ($directory ?? $folderName);
        $absolutePath = public_path($relativePath);

        // Ensure directory exists
        if (!File::exists($absolutePath)) {
            File::makeDirectory($absolutePath, 0755, true);
        }

        // Determine final file name
        $fileName = $this->generateFileName($file, $absolutePath, $overwrite, $randomFileName);

        // Attempt to move file
        try {
            $file->move($absolutePath, $fileName);
        } catch (Exception $e) {
            throw new Exception('File upload failed: ' . $e->getMessage());
        }

        // Return public URL
        return '/' . ltrim($relativePath . '/' . $fileName, '/');
    }

    /**
     * Generate a safe, unique file name.
     */
    protected function generateFileName($file, string $path, bool $overwrite = false, bool $randomFileName = false): string
    {
        $originalName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), '_');
        $extension = strtolower($file->getClientOriginalExtension());

        // Generate filename
        $fileName = $randomFileName
            ? Str::random(12) . '_' . time() . '.' . $extension
            : "{$originalName}.{$extension}";

        // If not overwriting, ensure uniqueness
        if (!$overwrite) {
            $counter = 1;
            $newName = $fileName;

            while (File::exists($path . DIRECTORY_SEPARATOR . $newName)) {
                $newName = "{$originalName}_{$counter}.{$extension}";
                $counter++;
            }

            $fileName = $newName;
        }

        return $fileName;
    }
}
