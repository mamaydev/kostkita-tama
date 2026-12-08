<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WebpImageService
{
    public const MAX_OUTPUT_DIMENSION = 1600;

    public const MAX_INPUT_DIMENSION = 6000;

    public const WEBP_QUALITY = 80;

    /**
     * Convert an uploaded image to a compressed WebP file and store it.
     *
     * @return array{path:string,width:int,height:int,size_bytes:int,mime_type:string}
     */
    public function store(UploadedFile $file, string $directory, string $disk = 'public', string $attribute = 'photos'): array
    {
        $sourcePath = $file->getRealPath();
        if ($sourcePath === false) {
            throw $this->invalid($attribute);
        }

        $dimensions = @getimagesize($sourcePath);
        if (
            $dimensions === false
            || $dimensions[0] < 1
            || $dimensions[1] < 1
            || $dimensions[0] > self::MAX_INPUT_DIMENSION
            || $dimensions[1] > self::MAX_INPUT_DIMENSION
        ) {
            throw $this->invalid(
                $attribute,
                'Dimensi foto maksimal '.self::MAX_INPUT_DIMENSION.' x '.self::MAX_INPUT_DIMENSION.' piksel.',
            );
        }

        $contents = @file_get_contents($sourcePath);
        if ($contents === false) {
            throw $this->invalid($attribute);
        }

        $image = @imagecreatefromstring($contents);
        if (! $image instanceof GdImage) {
            throw $this->invalid($attribute);
        }

        $temporaryPath = null;

        try {
            $image = $this->applyOrientation($image, $file);
            $image = $this->scaleDown($image);
            $width = imagesx($image);
            $height = imagesy($image);

            $temporaryPath = tempnam(sys_get_temp_dir(), 'kostkita-webp-');
            if ($temporaryPath === false || ! imagewebp($image, $temporaryPath, self::WEBP_QUALITY)) {
                throw $this->invalid($attribute, 'Foto tidak dapat diproses menjadi WebP.');
            }

            $size = filesize($temporaryPath);
            if ($size === false || $size < 1) {
                throw $this->invalid($attribute, 'Foto tidak dapat diproses menjadi WebP.');
            }

            $path = trim($directory, '/').'/'.Str::uuid().'.webp';
            $stream = fopen($temporaryPath, 'rb');
            if ($stream === false) {
                throw $this->invalid($attribute, 'Foto tidak dapat disimpan.');
            }

            try {
                if (! Storage::disk($disk)->writeStream($path, $stream)) {
                    throw $this->invalid($attribute, 'Foto tidak dapat disimpan.');
                }
            } finally {
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }

            return [
                'path' => $path,
                'width' => $width,
                'height' => $height,
                'size_bytes' => $size,
                'mime_type' => 'image/webp',
            ];
        } finally {
            imagedestroy($image);

            if (is_string($temporaryPath)) {
                @unlink($temporaryPath);
            }
        }
    }

    private function applyOrientation(GdImage $image, UploadedFile $file): GdImage
    {
        if ($file->getMimeType() !== 'image/jpeg' || ! function_exists('exif_read_data')) {
            return $image;
        }

        $sourcePath = $file->getRealPath();
        if ($sourcePath === false) {
            return $image;
        }

        $exif = @exif_read_data($sourcePath);
        $orientation = is_array($exif) && isset($exif['Orientation']) ? (int) $exif['Orientation'] : 1;

        if ($orientation === 2) {
            imageflip($image, IMG_FLIP_HORIZONTAL);

            return $image;
        }

        if ($orientation === 4) {
            imageflip($image, IMG_FLIP_VERTICAL);

            return $image;
        }

        if (! in_array($orientation, [3, 6, 8], true)) {
            return $image;
        }

        $angle = $orientation === 3 ? 180 : ($orientation === 6 ? -90 : 90);
        $rotated = imagerotate($image, $angle, 0);
        if (! $rotated instanceof GdImage) {
            return $image;
        }
        imagedestroy($image);

        return $rotated;
    }

    private function scaleDown(GdImage $image): GdImage
    {
        if (! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }
        imagealphablending($image, false);
        imagesavealpha($image, true);

        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(1, self::MAX_OUTPUT_DIMENSION / max($width, $height));
        if ($scale >= 1) {
            return $image;
        }

        $targetWidth = max(1, (int) round($width * $scale));
        $targetHeight = max(1, (int) round($height * $scale));

        $resized = imagescale($image, $targetWidth, $targetHeight, IMG_BILINEAR_FIXED);
        if (! $resized instanceof GdImage) {
            $resized = imagecreatetruecolor($targetWidth, $targetHeight);
            if (! $resized instanceof GdImage) {
                return $image;
            }
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
        }
        imagedestroy($image);

        return $resized;
    }

    private function invalid(string $attribute, string $message = 'Foto harus berupa JPG, PNG, atau WEBP yang valid.'): ValidationException
    {
        return ValidationException::withMessages([$attribute => $message]);
    }
}
