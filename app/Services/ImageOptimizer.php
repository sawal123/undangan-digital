<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageOptimizer
{
    /**
     * Mengoptimalkan gambar: resize ke max width/height standar web dan kompres ke format WebP.
     * Mengurangi ukuran file dari 5-10MB menjadi ~150-300KB tanpa penurunan visual kualitas yang kentara.
     */
    public function optimizeAndStore(UploadedFile $file, string $directory = 'galery', int $maxWidth = 1600, int $quality = 82): string
    {
        $realPath = $file->getRealPath();
        $mime = $file->getMimeType();

        // Cek apakah GD support gambar ini
        $srcImage = null;
        if (str_contains($mime, 'jpeg') || str_contains($mime, 'jpg')) {
            $srcImage = @imagecreatefromjpeg($realPath);
        } elseif (str_contains($mime, 'png')) {
            $srcImage = @imagecreatefrompng($realPath);
        } elseif (str_contains($mime, 'webp')) {
            $srcImage = @imagecreatefromwebp($realPath);
        }

        // Jika GD gagal baca (misal format eksotik), fallback ke store biasa
        if (!$srcImage) {
            return $file->store($directory, 'public');
        }

        // Tangani rotasi EXIF jika JPEG diambil dari kamera HP secara vertikal
        if (function_exists('exif_read_data') && (str_contains($mime, 'jpeg') || str_contains($mime, 'jpg'))) {
            $exif = @exif_read_data($realPath);
            if (!empty($exif['Orientation'])) {
                $srcImage = match ($exif['Orientation']) {
                    3 => imagerotate($srcImage, 180, 0),
                    6 => imagerotate($srcImage, -90, 0),
                    8 => imagerotate($srcImage, 90, 0),
                    default => $srcImage,
                };
            }
        }

        $origWidth = imagesx($srcImage);
        $origHeight = imagesy($srcImage);

        // Resize jika melebihi maxWidth
        if ($origWidth > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round(($origHeight / $origWidth) * $newWidth);

            $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($resizedImage, false);
            imagesavealpha($resizedImage, true);

            imagecopyresampled($resizedImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
            imagedestroy($srcImage);
            $srcImage = $resizedImage;
        }

        // Simpan sebagai WebP
        $filename = Str::random(40) . '.webp';
        $relativeDir = trim($directory, '/');
        $storagePath = Storage::disk('public')->path("{$relativeDir}/{$filename}");

        // Pastikan folder tujuan ada
        $dirPath = dirname($storagePath);
        if (!is_dir($dirPath)) {
            @mkdir($dirPath, 0755, true);
        }

        $success = @imagewebp($srcImage, $storagePath, $quality);
        imagedestroy($srcImage);

        if ($success) {
            return "{$relativeDir}/{$filename}";
        }

        // Fallback jika imagewebp gagal
        return $file->store($directory, 'public');
    }
}
