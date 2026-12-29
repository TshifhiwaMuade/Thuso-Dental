<?php
/**
 * The striped cloth on the home page, drawn as SVG. It hangs from both sides,
 * so the stripes sag into a smile.
 */
function cloth(string $id, int $width, int $sag, float $scale): string
{
    $stripes = [
        ['red', 5], ['white', 4], ['navy', 12], ['white', 4],
        ['sky', 40], ['navy', 7], ['white', 4], ['red', 5],
        ['white', 34], ['red', 5], ['navy', 7], ['white', 4],
        ['red', 40], ['white', 4], ['blue', 6], ['white', 4],
        ['navy', 46], ['white', 4], ['red', 8],
    ];
    $shape = fn (float $y, float $h): string => "M0 $y Q" . ($width / 2) . ' ' . ($y + 2 * $sag) . " $width $y V" . ($y + $h)
        . ' Q' . ($width / 2) . ' ' . ($y + $h + 2 * $sag) . ' 0 ' . ($y + $h) . 'Z';

    $svg = '';
    $y = 0;
    foreach ($stripes as [$colour, $height]) {
        $height *= $scale;
        $svg .= '<path d="' . $shape($y, $height + .5) . "\" fill=\"var(--$colour)\"/>";
        $y += $height;
    }

    // Fringe: loose threads along the bottom hem.
    $fringe = '';
    for ($x = 4; $x < $width; $x += 9) {
        $t = $x / $width;
        $hem = $y + 4 * $sag * $t * (1 - $t);
        $fringe .= "M$x " . round($hem - 1, 1) . 'v' . (11 + ($x * 7) % 6);
    }
    $svg .= "<path d=\"$fringe\" stroke=\"var(--navy)\" stroke-width=\"2.5\"/>";

    // Soft vertical folds.
    $folds = '';
    foreach ([.05, .2, .33, .5, .68, .83, .97] as $i => $at) {
        $w = $width * (.13 + .03 * ($i % 3));
        $folds .= '<rect x="' . round($width * $at - $w / 2) . '" width="' . round($w) . "\" height=\"100%\" fill=\"url(#$id-fold)\"/>";
    }
    $height = $y + $sag + 18;

    return "<svg class=\"cloth $id\" viewBox=\"0 0 $width $height\" aria-hidden=\"true\">"
        . "<defs><linearGradient id=\"$id-fold\"><stop stop-color=\"#0b0b40\" stop-opacity=\"0\"/><stop offset=\".45\" stop-color=\"#0b0b40\" stop-opacity=\".13\"/><stop offset=\".7\" stop-color=\"#fff\" stop-opacity=\".1\"/><stop offset=\"1\" stop-color=\"#fff\" stop-opacity=\"0\"/></linearGradient>"
        . "<clipPath id=\"$id-clip\"><path d=\"" . $shape(0, $y) . '"/></clipPath></defs>'
        . "$svg<g clip-path=\"url(#$id-clip)\">$folds</g></svg>";
}
