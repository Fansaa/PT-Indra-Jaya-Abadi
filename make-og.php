<?php
$bg = imagecreatetruecolor(1200, 630);
$navy = imagecolorallocate($bg, 26, 46, 74);
imagefill($bg, 0, 0, $navy);
$logo = imagecreatefrompng('public/images/logo.png');
$lw = imagesx($logo);
$lh = imagesy($logo);
$scale = min(600/$lw, 300/$lh);
$nw = (int)($lw * $scale);
$nh = (int)($lh * $scale);
$x = (int)((1200 - $nw) / 2);
$y = (int)((630 - $nh) / 2);
imagecopyresampled($bg, $logo, $x, $y, 0, 0, $nw, $nh, $lw, $lh);
imagejpeg($bg, 'public/images/og-image.jpg', 95);
echo "Done: public/images/og-image.jpg\n";
