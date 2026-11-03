<?php
/*
 * Portrait panel images (600 x 1100) for the home "Shop by use" section: one real-world picture per
 * battery use (the vehicle or place the battery goes into). Dev tool only.
 * Output: public/images/sf/use/<category-slug>-v2.jpg (set as the category image).
 *
 *   php -d memory_limit=1G scripts/demo/use-panels.php "C:/Users/Nur/Desktop/sfenterprise" "<commons download dir>"
 *
 * Wikimedia Commons photos are used under their licences; the credit line is drawn into the image.
 */
$assets = rtrim($argv[1] ?? '', '/');
$commons = rtrim($argv[2] ?? '', '/');
$root = dirname(__DIR__, 2);
$font = "$root/scripts/banner/fonts/Barlow-Medium.ttf";
[$W, $H] = [600, 1100];
@mkdir("$root/public/images/sf/use", 0777, true);

// slug => [source file, crop position 0 (left) .. 1 (right), credit or null]
$panels = [
    'easy-bike-battery' => ["$assets/new/WhatsApp Image 2026-10-19 at 4.10.55 PM.jpeg", 0.12, null],
    'auto-rickshaw-battery' => ["$commons/rickshaw.jpg", 0.40, 'Photo: Adnan Islam, CC BY 2.0, Wikimedia Commons'],
    'ips-inverter-battery' => ["$commons/ips.jpg", 0.42, 'Photo: PattayaPatrol, CC BY-SA 4.0, Wikimedia Commons'],
    'car-jeep-battery' => ["$commons/car.jpg", 0.50, 'Photo: Dinkun Chen, CC BY-SA 4.0, Wikimedia Commons'],
    'solar-battery' => ["$commons/solar.jpg", 0.50, 'Photo: HokuroN, CC BY-SA 4.0, Wikimedia Commons'],
];

foreach ($panels as $slug => [$file, $pos, $credit]) {
    $src = imagecreatefromjpeg($file);
    [$sw, $sh] = [imagesx($src), imagesy($src)];
    // Cover crop to portrait, sliding the window from left to right by $pos.
    $cw = (int) round($sh * $W / $H);
    $out = imagecreatetruecolor($W, $H);
    imagecopyresampled($out, $src, 0, 0, (int) (($sw - $cw) * $pos), 0, $W, $H, $cw, $sh);

    if ($credit) {
        // Small credit on a soft dark strip above the label area.
        $y = $H - 150;
        imagefilledrectangle($out, 0, $y - 24, $W, $y + 10, imagecolorallocatealpha($out, 0, 0, 0, 80));
        imagettftext($out, 15, 0, 14, $y, imagecolorallocate($out, 235, 235, 235), $font, $credit);
    }

    imageinterlace($out, true);
    imagejpeg($out, "$root/public/images/sf/use/$slug-v2.jpg", 84);
    echo "$slug ok\n";
}
