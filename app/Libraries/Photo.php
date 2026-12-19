<?php

namespace App\Libraries;

/** Profile photos. Every upload is decoded and written again, so nothing from the original file survives. */
class Photo
{
    public static function path(string $file): string
    {
        return FCPATH . 'uploads/' . $file;
    }

    /** Returns the new file name, or null if this is not a usable picture. */
    public static function save(string $source): ?string
    {
        $info = @getimagesize($source);
        if (! $info || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)
            || $info[0] * $info[1] > 16_000_000 || ! $image = @imagecreatefromstring((string) file_get_contents($source))) {
            return null;
        }
        // Phone cameras often store a sideways picture plus a note saying how to turn it.
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $turn  = [3 => 180, 6 => -90, 8 => 90][@exif_read_data($source)['Orientation'] ?? 1] ?? 0;
            $image = $turn ? imagerotate($image, $turn, 0) : $image;
        }
        $w     = imagesx($image);
        $h     = imagesy($image);
        $scale = min(1, 1600 / max($w, $h));
        $out   = imagecreatetruecolor(max(1, (int) ($w * $scale)), max(1, (int) ($h * $scale)));
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
        imagecopyresampled($out, $image, 0, 0, 0, 0, imagesx($out), imagesy($out), $w, $h);
        if (! is_dir(FCPATH . 'uploads')) {
            mkdir(FCPATH . 'uploads', 0755);
        }
        $file = bin2hex(random_bytes(16)) . '.jpg';

        return imagejpeg($out, self::path($file), 84) ? $file : null;
    }

    public static function delete(string $file): void
    {
        if ($file !== '' && is_file(self::path($file))) {
            unlink(self::path($file));
        }
    }
}
