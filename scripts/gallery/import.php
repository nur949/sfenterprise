<?php
/*
 * Prepare gallery photos: resize to WebP (1600px long side) plus a 640px-wide thumbnail, and write a
 * manifest the GalleryPhotoSeeder reads. Dev tool only.
 *
 *   php scripts/gallery/import.php <keepers.txt> <skip list, comma separated basenames>
 */
require __DIR__.'/../../app/Support/ImageHash.php';

[$_, $list] = $argv;
$skip = array_filter(array_map('trim', explode(',', $argv[2] ?? '')));
$root = dirname(__DIR__, 2);
@mkdir("$root/public/images/sf/gallery/thumbs", 0777, true);
$manifest = [];
$n = 0;
foreach (array_filter(explode("\n", file_get_contents($list))) as $file) {
    if (in_array(basename($file), $skip, true)) {
        continue;
    }
    $n++;
    $src = imagecreatefromstring(file_get_contents($file));
    [$w, $h] = [imagesx($src), imagesy($src)];
    $name = sprintf('sf-%03d.webp', $n);
    $sc = min(1, 1600 / max($w, $h));
    [$fw, $fh] = [(int) round($w * $sc), (int) round($h * $sc)];
    $full = imagecreatetruecolor($fw, $fh);
    imagecopyresampled($full, $src, 0, 0, 0, 0, $fw, $fh, $w, $h);
    imagewebp($full, "$root/public/images/sf/gallery/$name", 78);
    $tw = 640; $th = (int) round($h * $tw / $w);
    $thumb = imagecreatetruecolor($tw, $th);
    imagecopyresampled($thumb, $src, 0, 0, 0, 0, $tw, $th, $w, $h);
    imagewebp($thumb, "$root/public/images/sf/gallery/thumbs/$name", 72);
    $manifest[] = ['image' => "images/sf/gallery/$name", 'thumb' => "images/sf/gallery/thumbs/$name", 'width' => $fw, 'height' => $fh, 'hash' => \App\Support\ImageHash::dhash($src)];
}
@mkdir("$root/database/seeders/data", 0777, true);
file_put_contents("$root/database/seeders/data/gallery.json", json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
echo "$n photos\n";
