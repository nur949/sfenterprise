<?php
/*
 * Builds the home hero banners (1920 x 720) into public/images/sf/banners.
 * The product render's studio backdrop is extended to the left, so copy sits on a seamless light background.
 * Everything is drawn at 2x and downsampled for smooth text and shapes. Dev tool only, not used by the app.
 *
 *   php -d memory_limit=2G scripts/banner/make.php "C:/Users/Nur/Desktop/sfenterprise"
 */
$assets = rtrim($argv[1] ?? '', '/');
if ($assets === '' || ! is_dir($assets)) {
    exit("Usage: php make.php <client assets folder>\n");
}
$root = dirname(__DIR__, 2);
$fonts = __DIR__.'/fonts';

const K = 2;
[$W, $H] = [1920 * K, 720 * K];
$fBold = "$fonts/BarlowCondensed-Bold.ttf";
$fSemi = "$fonts/BarlowCondensed-SemiBold.ttf";
$fMed = "$fonts/Barlow-Medium.ttf";
$fBodySemi = "$fonts/Barlow-SemiBold.ttf";

$logos = [
    'pollo' => ["$assets/File 2/File 2/pollo logo.png", 104],
    'nexcell' => ["$assets/File 2/File 2/Nexcell logo.png", 78],
];
$slides = [
    [
        'img' => 'File 4/File 4/5.jpg', 'logo' => 'pollo',
        'l1' => 'Steady power', 'l2' => 'through every outage',
        'sub' => 'Tubular IPS batteries with up to 30 months warranty, built for long backup.',
        'points' => ['12V 200Ah', 'Tubular', '24 months warranty'], 'cta' => 'Shop IPS batteries',
    ],
    [
        'img' => 'File 4/File 4/1.jpg', 'logo' => 'pollo',
        'l1' => 'Starts strong', 'l2' => 'every morning',
        'sub' => 'Heavy duty car and jeep batteries. Dry charged, low maintenance.',
        'points' => ['NS60L', 'NS70', 'NX 120-7'], 'cta' => 'Shop car batteries',
    ],
    [
        'img' => 'File 3/File 3/9.jpg', 'logo' => 'nexcell',
        'l1' => 'More trips', 'l2' => 'on a single charge',
        'sub' => 'Nexcell deep cycle batteries for easy bikes, made for daily runs.',
        'points' => ['Deep cycle', 'Vibration resistant', '6 months warranty'], 'cta' => 'Shop easy bike batteries',
    ],
];
// One colour per bullet point, dark enough to read on the light backdrop.
$pointColours = [[200, 22, 29], [19, 119, 58], [29, 95, 168]];

function rgb(GdImage $im, int $r, int $g, int $b, int $a = 0): int { return imagecolorallocatealpha($im, $r, $g, $b, $a); }
function textW(string $font, float $size, string $t): int { $b = imagettfbbox($size, 0, $font, $t); return $b[2] - $b[0]; }
function fit(string $font, string $t, float $size, int $max): float { while ($size > 10 && textW($font, $size, $t) > $max) { $size -= 1; } return $size; }
function wrap(string $font, float $size, string $t, int $max): array {
    $lines = []; $cur = '';
    foreach (explode(' ', $t) as $w) {
        $try = trim("$cur $w");
        if ($cur !== '' && textW($font, $size, $try) > $max) { $lines[] = $cur; $cur = $w; } else { $cur = $try; }
    }
    $lines[] = $cur;
    return $lines;
}
function roundRect(GdImage $im, int $x1, int $y1, int $x2, int $y2, int $r, int $col): void {
    imagefilledrectangle($im, $x1 + $r, $y1, $x2 - $r, $y2, $col);
    imagefilledrectangle($im, $x1, $y1 + $r, $x2, $y2 - $r, $col);
    foreach ([[$x1 + $r, $y1 + $r], [$x2 - $r, $y1 + $r], [$x1 + $r, $y2 - $r], [$x2 - $r, $y2 - $r]] as [$cx, $cy]) {
        imagefilledellipse($im, $cx, $cy, $r * 2, $r * 2, $col);
    }
}
function paste(GdImage $im, string $png, int $x, int $y, int $h): int {
    $src = imagecreatefrompng($png);
    $w = (int) round(imagesx($src) * $h / imagesy($src));
    imagecopyresampled($im, $src, $x, $y, 0, 0, $w, $h, imagesx($src), imagesy($src));
    return $w;
}

@mkdir("$root/public/images/sf/banners", 0777, true);
foreach ($slides as $n => $s) {
    $im = imagecreatetruecolor($W, $H);
    imagealphablending($im, true);

    // Product render scaled to full height, right aligned.
    $p = imagecreatefromjpeg("$assets/{$s['img']}");
    [$pw, $ph] = [imagesx($p), imagesy($p)];
    $dh = $H; $dw = (int) round($pw * $H / $ph);
    $px = $W - $dw + (int) (60 * K);
    $scaled = imagecreatetruecolor($dw, $dh);
    imagecopyresampled($scaled, $p, 0, 0, 0, 0, $dw, $dh, $pw, $ph);

    // Backdrop rows take the render's left-edge colour, smoothed vertically so shadows do not leave stripes.
    $raw = [];
    for ($y = 0; $y < $H; $y++) {
        [$r, $g, $b] = [0, 0, 0];
        for ($x = 2; $x < 14; $x++) { $c = imagecolorat($scaled, $x, $y); $r += ($c >> 16) & 255; $g += ($c >> 8) & 255; $b += $c & 255; }
        $raw[$y] = [$r / 12, $g / 12, $b / 12];
    }
    $rad = 90 * K;
    $feather = (int) (220 * K);
    for ($y = 0; $y < $H; $y++) {
        $sum = [0, 0, 0]; $cnt = 0;
        for ($k = max(0, $y - $rad); $k <= min($H - 1, $y + $rad); $k++) { $sum[0] += $raw[$k][0]; $sum[1] += $raw[$k][1]; $sum[2] += $raw[$k][2]; $cnt++; }
        $row = [(int) ($sum[0] / $cnt), (int) ($sum[1] / $cnt), (int) ($sum[2] / $cnt)];
        imageline($im, 0, $y, $px + $feather, $y, rgb($im, ...$row));
        for ($x = 0; $x < $dw; $x++) {
            $c = imagecolorat($scaled, $x, $y);
            $t = $x >= $feather ? 1 : (($x / $feather) ** 2) * (3 - 2 * ($x / $feather));
            $cr = (int) ($row[0] + ((($c >> 16) & 255) - $row[0]) * $t);
            $cg = (int) ($row[1] + ((($c >> 8) & 255) - $row[1]) * $t);
            $cb = (int) ($row[2] + (($c & 255) - $row[2]) * $t);
            $tx = $px + $x;
            if ($tx >= 0 && $tx < $W) imagesetpixel($im, $tx, $y, ($cr << 16) | ($cg << 8) | $cb);
        }
    }

    $ink = rgb($im, 22, 24, 29);
    $red = rgb($im, 215, 25, 32);
    $grey = rgb($im, 74, 80, 89);
    $x = (int) (120 * K);
    $maxW = (int) (720 * K);

    // Measure the copy block to centre it vertically.
    [$logoFile, $logoH] = $logos[$s['logo']];
    $logoH *= K;
    $hs = min(fit($fBold, mb_strtoupper($s['l1']), 92 * K, $maxW), fit($fBold, mb_strtoupper($s['l2']), 92 * K, $maxW));
    $subSize = 25 * K;
    $subLines = wrap($fMed, $subSize, $s['sub'], (int) (600 * K));
    $pointSize = 22 * K;
    $blockH = $logoH + 30 * K + $hs * 2.1 + 24 * K + count($subLines) * $subSize * 1.5 + 30 * K + $pointSize * 1.4 + 38 * K + 66 * K;
    $y = (int) (($H - $blockH) / 2);

    // Brand logo, large and drawn from the original high resolution file.
    paste($im, $logoFile, $x, $y, $logoH);
    $y += $logoH + 30 * K;

    // Headline, second line in brand red.
    $y += (int) $hs;
    imagettftext($im, $hs, 0, $x, $y, $ink, $fBold, mb_strtoupper($s['l1']));
    $y += (int) ($hs * 1.08);
    imagettftext($im, $hs, 0, $x, $y, $red, $fBold, mb_strtoupper($s['l2']));
    $y += (int) (24 * K);

    foreach ($subLines as $line) {
        $y += (int) ($subSize * 1.5);
        imagettftext($im, $subSize, 0, $x, $y, $grey, $fMed, $line);
    }
    $y += (int) (30 * K);

    // Bullet points straight on the backdrop, each in its own colour.
    $cx = $x;
    $baseline = $y + (int) ($pointSize * 1.05);
    foreach ($s['points'] as $i => $point) {
        $col = rgb($im, ...$pointColours[$i % count($pointColours)]);
        imagefilledellipse($im, $cx + 6 * K, $baseline - (int) ($pointSize * 0.36), 12 * K, 12 * K, $col);
        imagettftext($im, $pointSize, 0, $cx + 22 * K, $baseline, $col, $fBodySemi, $point);
        $cx += 22 * K + textW($fBodySemi, $pointSize, $point) + 34 * K;
    }
    $y += (int) ($pointSize * 1.4) + 38 * K;

    // Call to action (the whole banner is the link).
    $ctaSize = 24 * K;
    $tw = textW($fSemi, $ctaSize, $s['cta']);
    $bw = $tw + 92 * K;
    roundRect($im, $x, $y, $x + $bw, $y + 66 * K, 7 * K, $red);
    imagettftext($im, $ctaSize, 0, $x + 30 * K, $y + 42 * K, rgb($im, 255, 255, 255), $fSemi, $s['cta']);
    $ax = $x + 30 * K + $tw + 18 * K; $ay = $y + 33 * K;
    imagesetthickness($im, 3 * K);
    imageline($im, $ax, $ay, $ax + 22 * K, $ay, rgb($im, 255, 255, 255));
    imagefilledpolygon($im, [$ax + 14 * K, $ay - 9 * K, $ax + 26 * K, $ay, $ax + 14 * K, $ay + 9 * K], rgb($im, 255, 255, 255));
    imagesetthickness($im, 1);

    // Company identity next to the button: who markets the brand.
    $mx = $x + $bw + 34 * K;
    imageline($im, $mx, $y + 6 * K, $mx, $y + 60 * K, rgb($im, 22, 24, 29, 100));
    $mx += 28 * K;
    imagettftext($im, 14 * K, 0, $mx, $y + 14 * K, $grey, $fBodySemi, 'MARKETED BY');
    paste($im, "$root/public/images/brand/logo.png", $mx, $y + 22 * K, 50 * K);

    $out = imagecreatetruecolor(1920, 720);
    imagecopyresampled($out, $im, 0, 0, 0, 0, 1920, 720, $W, $H);
    imageinterlace($out, true);
    imagejpeg($out, "$root/public/images/sf/banners/banner-".($n + 1).'.jpg', 88);
    echo 'banner-'.($n + 1)." ok\n";
}
