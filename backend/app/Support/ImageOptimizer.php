<?php

namespace App\Support;

class ImageOptimizer
{
    private const MAX_DIMENSION = 1920;

    /**
     * Recompresse un binaire image (JPEG/PNG). Retourne null si non optimisable,
     * ou la version plus légère (null si le résultat n'est pas plus petit).
     */
    public static function compress(string $data, string $extension): ?string
    {
        $image = @imagecreatefromstring($data);
        if (! $image) {
            return null;
        }

        $w = imagesx($image);
        $h = imagesy($image);

        if (max($w, $h) > self::MAX_DIMENSION) {
            $ratio = self::MAX_DIMENSION / max($w, $h);
            $nw = (int) round($w * $ratio);
            $nh = (int) round($h * $ratio);
            $resized = imagecreatetruecolor($nw, $nh);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($image);
            $image = $resized;
        }

        ob_start();
        if ($extension === 'png') {
            imagepng($image, null, 6);
        } else {
            imagejpeg($image, null, 80);
        }
        $optimized = ob_get_clean();
        imagedestroy($image);

        return strlen($optimized) < strlen($data) ? $optimized : $data;
    }
}
