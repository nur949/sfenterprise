<?php

namespace App\Support;

use GdImage;

/**
 * Difference hash of an image: 256 bits that stay the same when a photo is resized or saved again,
 * so the gallery can refuse a picture it already has.
 */
class ImageHash
{
    /** Hashes closer than this many bits are treated as the same picture. */
    public const SAME_PICTURE = 10;

    public static function dhash(GdImage $image): string
    {
        $t = imagecreatetruecolor(17, 16);
        imagecopyresampled($t, $image, 0, 0, 0, 0, 17, 16, imagesx($image), imagesy($image));
        $bits = '';
        for ($y = 0; $y < 16; $y++) {
            for ($x = 0; $x < 16; $x++) {
                $bits .= self::gray(imagecolorat($t, $x, $y)) > self::gray(imagecolorat($t, $x + 1, $y)) ? '1' : '0';
            }
        }

        return $bits;
    }

    public static function distance(string $a, string $b): int
    {
        // XOR of two "0"/"1" characters is "\x01" where the bits differ.
        return substr_count($a ^ $b, "\x01");
    }

    private static function gray(int $rgb): float
    {
        return (($rgb >> 16) & 255) * .3 + (($rgb >> 8) & 255) * .59 + ($rgb & 255) * .11;
    }
}
