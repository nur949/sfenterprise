<?php
/*
 * Find duplicate photos in a folder: exact copies (same bytes) and the same picture saved again or
 * resized (difference hash, small Hamming distance). Prints the groups and writes the keepers list.
 * Dev tool only.
 *
 *   php scripts/gallery/dedupe.php <folder> <keepers.txt> [max distance, default 10]
 */
[$_, $dir, $out] = $argv;
$maxDist = (int) ($argv[3] ?? 10);
$files = glob(rtrim($dir, '/').'/*.{jpg,jpeg,png,webp,JPG,JPEG}', GLOB_BRACE);
sort($files);

// 16x16 difference hash on a grayscale thumbnail; robust to resizing and recompression.
function dhash(string $file): string {
    $src = @imagecreatefromstring(file_get_contents($file));
    $t = imagecreatetruecolor(17, 16);
    imagecopyresampled($t, $src, 0, 0, 0, 0, 17, 16, imagesx($src), imagesy($src));
    $bits = '';
    for ($y = 0; $y < 16; $y++) {
        for ($x = 0; $x < 16; $x++) {
            $a = imagecolorat($t, $x, $y); $b = imagecolorat($t, $x + 1, $y);
            $ga = (($a >> 16) & 255) * .3 + (($a >> 8) & 255) * .59 + ($a & 255) * .11;
            $gb = (($b >> 16) & 255) * .3 + (($b >> 8) & 255) * .59 + ($b & 255) * .11;
            $bits .= $ga > $gb ? '1' : '0';
        }
    }
    return $bits;
}
$info = [];
foreach ($files as $f) {
    [$w, $h] = getimagesize($f);
    $info[$f] = ['md5' => md5_file($f), 'hash' => dhash($f), 'px' => $w * $h, 'ratio' => $w / $h];
}
$dist = fn ($a, $b) => strlen($a) - similar_text($a, $b) * 0 - count(array_filter(str_split($a ^ $b), fn ($c) => $c === "\0"));

$groups = []; $seen = [];
foreach ($files as $i => $f) {
    if (isset($seen[$f])) continue;
    $group = [$f]; $seen[$f] = true;
    foreach (array_slice($files, $i + 1) as $g) {
        if (isset($seen[$g])) continue;
        $same = $info[$f]['md5'] === $info[$g]['md5']
            || ($dist($info[$f]['hash'], $info[$g]['hash']) <= $maxDist && abs($info[$f]['ratio'] - $info[$g]['ratio']) < .15);
        if ($same) { $group[] = $g; $seen[$g] = true; }
    }
    $groups[] = $group;
}
$keep = [];
foreach ($groups as $group) {
    // Keep the largest version of each picture.
    usort($group, fn ($a, $b) => $info[$b]['px'] <=> $info[$a]['px'] ?: filesize($b) <=> filesize($a));
    $keep[] = $group[0];
    if (count($group) > 1) {
        echo "DUPLICATES (kept first):\n";
        foreach ($group as $g) echo '  ', basename($g), "\n";
    }
}
file_put_contents($out, implode("\n", $keep));
echo count($files), ' photos, ', count($keep), " unique\n";
