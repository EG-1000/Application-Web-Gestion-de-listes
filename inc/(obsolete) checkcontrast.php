<?php

/**
 * Linearize RGB color values according to sRGB color space.
 * @param int $value RGB color value (0-255)
 * @return float Linearized value
 */
function linearizer(int $value): float
{
    $normalized = $value / 255;
    return $normalized < 0.04045 ? $normalized / 12.92 : pow(($normalized + 0.055) / 1.055, 2.4);
}

$hex = "";

/**
 * Determine best text color (black or white) for contrast on a background color.
 * @param string $hex Hex color code (e.g., "#FF0000" or "FF0000")
 * @return string Best text color: "#000000" (black) or "#FFFFFF" (white)
 */
function meilleurContraste(string $hex): string
{
    $hex = ltrim($hex, '#');

    $rouge =  hexdec(substr($hex, 0, 2));
    $vert = hexdec(substr($hex, 2, 2));
    $bleu = hexdec(substr($hex, 4, 2));
    $rouge =  linearizer($rouge);
    $vert = linearizer($vert);
    $bleu = linearizer($bleu);
    $luminosite = 0.2126 * $rouge + 0.7152 * $vert + 0.0722 * $bleu;
    $noir = ($luminosite + 0.05) / 0.05;
    $blanc = (1.05) / ($luminosite + 0.05);
    $couleurTexte = "";
    if ($noir > $blanc) {
        $couleurTexte = "#000000";
    } else {
        $couleurTexte = "#FFFFFF";
    }
    return $couleurTexte;
}
