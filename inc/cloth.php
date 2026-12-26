<?php
/**
 * The striped cloth in the header of the home page, drawn as SVG.
 * It hangs from both sides, so the stripes sag into a smile. Broad bands are
 * the treatments you book. The threads between them are the walk-in visits.
 */
function cloth(string $id, int $width, int $sag, int $band, int $textSize): string
{
    $threads = [
        [['pink', 5], ['yellow', 4], ['indigo', 12], ['white', 4]],
        [['indigo', 9], ['yellow', 5], ['pink', 5]],
        [['yellow', 6], ['indigo', 9], ['teal', 5]],
        [['orange', 5], ['yellow', 5], ['white', 4]],
        [['white', 5], ['pink', 9], ['yellow', 5]],
        [['indigo', 14], ['yellow', 5], ['pink', 8]],
    ];
    $curve = fn (float $y): string => "M0 $y Q" . ($width / 2) . ' ' . ($y + 2 * $sag) . " $width $y";
    $shape = fn (float $y, float $h): string => $curve($y) . " V" . ($y + $h) . ' Q' . ($width / 2) . ' ' . ($y + $h + 2 * $sag) . ' 0 ' . ($y + $h) . 'Z';

    $svg = '';
    $y = 0;
    $weave = function (array $set) use (&$svg, &$y, $shape): void {
        foreach ($set as [$colour, $height]) {
            $svg .= '<path d="' . $shape($y, $height + .5) . "\" fill=\"var(--$colour)\"/>";
            $y += $height;
        }
    };

    $weave($threads[0]);
    $row = 1;
    foreach (treatments('booked') as $treatment) {
        $svg .= '<path d="' . $shape($y, $band + .5) . "\" fill=\"var(--{$treatment['cloth']})\"/>";
        $baseline = $y + $band / 2 + $textSize * .35;
        $svg .= "<path id=\"$id-$row\" d=\"" . $curve($baseline) . '" fill="none"/>'
            . "<text font-size=\"$textSize\" fill=\"var(--on-{$treatment['cloth']})\" text-anchor=\"middle\">"
            . "<textPath href=\"#$id-$row\" startOffset=\"50%\">" . e($treatment['short']) . '</textPath></text>';
        $y += $band;
        $weave($threads[$row++]);
    }

    // Fringe: loose threads along the bottom hem.
    $fringe = '';
    for ($x = 4; $x < $width; $x += 9) {
        $t = $x / $width;
        $hem = $y + 4 * $sag * $t * (1 - $t);
        $fringe .= "M$x " . round($hem - 1, 1) . 'v' . (13 + ($x * 7) % 6);
    }
    $svg .= "<path d=\"$fringe\" stroke=\"var(--indigo)\" stroke-width=\"2.5\"/>";

    // Soft vertical folds.
    $folds = '';
    foreach ([.05, .2, .33, .68, .83, .97] as $i => $at) {
        $w = $width * (.13 + .03 * ($i % 3));
        $folds .= '<rect x="' . round($width * $at - $w / 2) . '" width="' . round($w) . "\" height=\"100%\" fill=\"url(#$id-fold)\"/>";
    }
    $height = $y + $sag + 20;

    return "<svg class=\"cloth\" viewBox=\"0 0 $width $height\" aria-hidden=\"true\">"
        . "<defs><linearGradient id=\"$id-fold\"><stop stop-color=\"#0b0b40\" stop-opacity=\"0\"/><stop offset=\".45\" stop-color=\"#0b0b40\" stop-opacity=\".13\"/><stop offset=\".7\" stop-color=\"#fff\" stop-opacity=\".1\"/><stop offset=\"1\" stop-color=\"#fff\" stop-opacity=\"0\"/></linearGradient>"
        . "<clipPath id=\"$id-clip\"><path d=\"" . $shape(0, $y) . '"/></clipPath></defs>'
        . "$svg<g clip-path=\"url(#$id-clip)\">$folds</g></svg>";
}
