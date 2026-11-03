<?php
/*
 * Demo leadership portraits (800 x 1000): a neutral silhouette on a soft backdrop.
 * Placeholders only, replaced from Admin > Site Settings > Leadership Messages. Dev tool, not used by the app.
 *
 *   php scripts/demo/leaders.php
 */
$root = dirname(__DIR__, 2);
const K = 2;
[$W, $H] = [800 * K, 1000 * K];

// role => [backdrop top, backdrop bottom, figure colour]
$roles = [
    'chairman' => [[236, 236, 232], [214, 215, 210], [58, 63, 72]],
    'md' => [[234, 236, 238], [210, 214, 219], [52, 58, 68]],
    'gm' => [[238, 235, 231], [217, 212, 206], [62, 64, 70]],
];

@mkdir("$root/public/images/sf/leaders", 0777, true);
foreach ($roles as $role => [$top, $bottom, $fig]) {
    $im = imagecreatetruecolor($W, $H);
    for ($y = 0; $y < $H; $y++) {
        $t = $y / ($H - 1);
        $c = array_map(fn ($a, $b) => (int) round($a + ($b - $a) * $t), $top, $bottom);
        imageline($im, 0, $y, $W, $y, imagecolorallocate($im, ...$c));
    }

    $col = imagecolorallocate($im, ...$fig);
    $cx = (int) ($W / 2);
    // Shoulders and chest: a wide ellipse cut by the bottom edge.
    imagefilledellipse($im, $cx, (int) ($H * 1.06), (int) ($W * 1.22), (int) ($H * 0.66), $col);
    // Neck and head.
    imagefilledrectangle($im, $cx - (int) ($W * 0.068), (int) ($H * 0.56), $cx + (int) ($W * 0.068), (int) ($H * 0.76), $col);
    imagefilledellipse($im, $cx, (int) ($H * 0.43), (int) ($W * 0.32), (int) ($H * 0.31), $col);
    // Shirt collar in the backdrop colour, so the figure reads as a person in a shirt.
    $collar = imagecolorallocate($im, ...$top);
    imagefilledpolygon($im, [$cx - (int) ($W * 0.09), (int) ($H * 0.715), $cx, (int) ($H * 0.81), $cx + (int) ($W * 0.09), (int) ($H * 0.715), $cx, (int) ($H * 0.755)], $collar);
    // Brand red tie.
    $red = imagecolorallocate($im, 215, 25, 32);
    imagefilledpolygon($im, [$cx - (int) ($W * 0.022), (int) ($H * 0.765), $cx + (int) ($W * 0.022), (int) ($H * 0.765), $cx + (int) ($W * 0.036), (int) ($H * 1.0), $cx - (int) ($W * 0.036), (int) ($H * 1.0)], $red);

    $out = imagecreatetruecolor(800, 1000);
    imagecopyresampled($out, $im, 0, 0, 0, 0, 800, 1000, $W, $H);
    imageinterlace($out, true);
    imagejpeg($out, "$root/public/images/sf/leaders/$role.jpg", 86);
    echo "$role ok\n";
}
