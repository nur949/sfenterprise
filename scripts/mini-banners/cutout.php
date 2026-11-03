<?php
/*
 * Cut a battery box out of its light studio background: flood fill from the image edges through
 * pixels that are light and close to their neighbour, then save a transparent PNG. Dev tool only.
 *
 *   php scripts/mini-banners/cutout.php <in.jpg|webp> <out.png>
 */
[$_, $in, $out] = $argv;
$src = str_ends_with($in, '.webp') ? imagecreatefromwebp($in) : imagecreatefromjpeg($in);
[$w, $h] = [imagesx($src), imagesy($src)];
$rgb = fn ($x, $y) => [($c = imagecolorat($src, $x, $y)) >> 16 & 255, $c >> 8 & 255, $c & 255];
$bg = array_fill(0, $w * $h, false);
$queue = new SplQueue;
for ($x = 0; $x < $w; $x++) { $queue->enqueue([$x, 0]); $queue->enqueue([$x, $h - 1]); }
for ($y = 0; $y < $h; $y++) { $queue->enqueue([0, $y]); $queue->enqueue([$w - 1, $y]); }
foreach ($queue as [$x, $y]) { $bg[$y * $w + $x] = true; }
while (! $queue->isEmpty()) {
    [$x, $y] = $queue->dequeue();
    $here = $rgb($x, $y);
    foreach ([[1, 0], [-1, 0], [0, 1], [0, -1]] as [$dx, $dy]) {
        $nx = $x + $dx; $ny = $y + $dy;
        if ($nx < 0 || $ny < 0 || $nx >= $w || $ny >= $h || $bg[$ny * $w + $nx]) continue;
        $p = $rgb($nx, $ny);
        $light = min($p) > 170 && max($p) - min($p) < 40;
        $close = abs($p[0] - $here[0]) + abs($p[1] - $here[1]) + abs($p[2] - $here[2]) < 24;
        if ($light && $close) { $bg[$ny * $w + $nx] = true; $queue->enqueue([$nx, $ny]); }
    }
}
// Crop to the box and write with alpha; pixels next to the background get a soft edge.
[$minX, $minY, $maxX, $maxY] = [$w, $h, 0, 0];
for ($y = 0; $y < $h; $y++) for ($x = 0; $x < $w; $x++) if (! $bg[$y * $w + $x]) { $minX = min($minX, $x); $maxX = max($maxX, $x); $minY = min($minY, $y); $maxY = max($maxY, $y); }
$cw = $maxX - $minX + 1; $ch = $maxY - $minY + 1;
$o = imagecreatetruecolor($cw, $ch);
imagealphablending($o, false); imagesavealpha($o, true);
for ($y = 0; $y < $ch; $y++) for ($x = 0; $x < $cw; $x++) {
    $sx = $x + $minX; $sy = $y + $minY;
    if ($bg[$sy * $w + $sx]) { imagesetpixel($o, $x, $y, imagecolorallocatealpha($o, 0, 0, 0, 127)); continue; }
    $edge = 0;
    foreach ([[1, 0], [-1, 0], [0, 1], [0, -1]] as [$dx, $dy]) { $nx = $sx + $dx; $ny = $sy + $dy; if ($nx >= 0 && $ny >= 0 && $nx < $w && $ny < $h && $bg[$ny * $w + $nx]) $edge++; }
    [$r, $g, $b] = $rgb($sx, $sy);
    imagesetpixel($o, $x, $y, imagecolorallocatealpha($o, $r, $g, $b, $edge ? 50 : 0));
}
imagepng($o, $out, 6);
echo basename($out), " {$cw}x{$ch}\n";
