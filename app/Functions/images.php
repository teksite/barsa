<?php

/*
 * Convert WebP
*/

use Illuminate\Http\File;
use Intervention\Image\Facades\Image;

function toWebp($image, int $quality = 90, $overwrite = true)
{
    if (is_null($image)) return $image;

    if (!file_exists(public_path($image))) return $image;


    $path = public_path($image);

    $file = new File($path);

    if (in_array($file->getMimeType(), ['image/svg+xml', 'image/webp'])) return $image;

    $outputUrl = $image . '.webp';

    if (file_exists($path . '.webp')) {
        if (!$overwrite) {
            Image::make($path)->encode('webp', $quality)->save($path . '.webp');
        }
    } else {
        Image::make($path)->encode('webp', $quality)->save($path . '.webp');
    }


    return $outputUrl;

}


function compressSvg(string|null $fileResource): string|null
{
    if(is_null($fileResource)) return $fileResource;
    $path = public_path($fileResource);

    if (!file_exists($path)) return $fileResource;

    $file = new File($path);

    if ($file->extension() != 'svg' && $file->getMimeType() != 'image/svg+xml') return $fileResource;

    $directory = $file->getPath();

    $svgContent = file_get_contents($path);
    // Remove comments
    $svgContent = preg_replace('/<!--(.|\s)*?-->/', '', $svgContent);
    // Remove whitespace between tags
    $svgContent = preg_replace('/(>)\s+(<)/m', '$1$2', $svgContent);
    // Remove newlines
    $svgContent = preg_replace('/\n+/', '', $svgContent);
    // Remove unnecessary whitespace
    $svgContent = preg_replace('/\s+/', ' ', $svgContent);
    // save image

    file_put_contents($path, $svgContent);

    return $fileResource;
}

function compressImage(string|null $sourceFile): string|null
{

    if(is_null($sourceFile)) return $sourceFile;
    $path = public_path($sourceFile);
    if (!file_exists($path)) return $sourceFile;

    $file = new \Illuminate\Http\File($path);

    $mime = $file->getMimeType();
    if ($mime == 'image/svg+xml') {
        return compressSvg($sourceFile);
    } elseif (in_array($mime, ['image/png', 'image/jpg', 'image/jpeg'])) {
        return toWebp($sourceFile);
    } else {
        return $sourceFile;
    }
}


/*
 * Get height and width of image :support :jpg jpeg png svg gif
 */
function imageSizeInfo($relativeUrl)
{
    $width = null;
    $height = null;

    $path = public_path($relativeUrl);
    if (!file_exists($path)) return ['width' => $width,  'height' => $height];
    $extension = pathinfo($path, PATHINFO_EXTENSION);

    if (in_array($extension, ['png', 'jpg', 'jpeg', 'bmp', 'webp', 'tiff']) || getimagesize($path)) {
        $imageInfo = getimagesize($path);
        $width = $imageInfo[0];
        $height = $imageInfo[1];
    } elseif ($extension == 'svg') {
        $xml = simplexml_load_file($path);
        if (!!(string)$xml['width'] && !!(string)$xml['height']) {
            $width = (string)$xml['width'];
            $height = (string)$xml['height'];
        } else {
            $svgContent = file_get_contents($path);
            preg_match('/viewBox="[^"]*?(\d+)\s(\d+)\s(\d+)\s(\d+)"/', $svgContent, $matches);
            if (count($matches) === 5) {
                $width = $matches[3];
                $height = $matches[4];
            }
        }
    }
    return [
        'width' => $width,
        'height' => $height
    ];

}
