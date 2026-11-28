<?php

namespace App\Services;

use App\Models\OrganizationModel;

class BrandThemeService
{
    /**
     * Default Fallback Theme (Emerald)
     */
    public const DEFAULT_THEME = [
        'theme_name'           => 'emerald',
        'dominant_color'       => '#059669',
        'primary'              => '#059669',
        'primary_hover'        => '#047857',
        'primary_subtle'       => '#ecfdf5',
        'primary_border'       => '#a7f3d0',
        'sidebar_bg'           => '#06201a',
        'sidebar_border'       => '#0d382e',
        'sidebar_hover_bg'     => '#0d382e',
        'sidebar_brand_accent' => '#34d399',
    ];

    /**
     * Extract dominant colors from logo file and generate the complete 8-token theme palette
     */
    public static function extractAndGeneratePalette(?string $logoFilename): array
    {
        if (empty($logoFilename)) {
            return self::DEFAULT_THEME;
        }

        $logoPath = FCPATH . 'uploads/logos/' . $logoFilename;
        if (!file_exists($logoPath) || filesize($logoPath) === 0) {
            return self::DEFAULT_THEME;
        }

        $hs = self::extractHueAndSaturation($logoPath);
        if (!$hs) {
            return self::DEFAULT_THEME;
        }

        return self::generatePaletteFromHS($hs['hue'], $hs['saturation'], $hs['sample_hex'] ?? null);
    }

    /**
     * Get theme palette for an organization (with automatic self-healing extraction if missing)
     */
    public static function getThemePaletteForOrganization(array|int|null $org): array
    {
        if (empty($org)) {
            return self::DEFAULT_THEME;
        }

        $orgModel = model(OrganizationModel::class);
        if (is_numeric($org)) {
            $org = $orgModel->find($org);
            if (!$org) {
                return self::DEFAULT_THEME;
            }
        }

        // 1. If valid JSON palette is already saved, use it
        if (!empty($org['theme_palette'])) {
            $decoded = json_decode((string)$org['theme_palette'], true);
            if (is_array($decoded) && !empty($decoded['primary']) && !empty($decoded['sidebar_bg'])) {
                return $decoded;
            }
        }

        // 2. If logo exists but palette not yet generated, generate and persist automatically
        if (!empty($org['logo'])) {
            $palette = self::extractAndGeneratePalette($org['logo']);
            try {
                $orgModel->update($org['id'], [
                    'theme_palette' => json_encode($palette),
                ]);
            } catch (\Throwable $e) {
                log_message('error', 'BrandThemeService: Failed to cache theme palette: ' . $e->getMessage());
            }
            return $palette;
        }

        return self::DEFAULT_THEME;
    }

    /**
     * Render the palette array into standard CSS Custom Properties
     */
    public static function renderCssVariables(array $palette): string
    {
        $sanitize = function(?string $hex, string $fallback): string {
            if ($hex && preg_match('/^#[0-9a-fA-F]{3,8}$/', trim($hex))) {
                return trim($hex);
            }
            return $fallback;
        };

        $primary            = $sanitize($palette['primary'] ?? null, '#059669');
        $primaryHover       = $sanitize($palette['primary_hover'] ?? null, '#047857');
        $primarySubtle      = $sanitize($palette['primary_subtle'] ?? null, '#ecfdf5');
        $primaryBorder      = $sanitize($palette['primary_border'] ?? null, '#a7f3d0');
        $sidebarBg          = $sanitize($palette['sidebar_bg'] ?? null, '#06201a');
        $sidebarBorder      = $sanitize($palette['sidebar_border'] ?? null, '#0d382e');
        $sidebarHoverBg     = $sanitize($palette['sidebar_hover_bg'] ?? null, '#0d382e');
        $sidebarBrandAccent = $sanitize($palette['sidebar_brand_accent'] ?? null, '#34d399');

        return "
            --sw-primary: {$primary};
            --sw-primary-hover: {$primaryHover};
            --sw-primary-subtle: {$primarySubtle};
            --sw-primary-border: {$primaryBorder};
            --sw-sidebar-bg: {$sidebarBg};
            --sw-sidebar-border: {$sidebarBorder};
            --sw-sidebar-hover-bg: {$sidebarHoverBg};
            --sw-sidebar-brand-accent: {$sidebarBrandAccent};
        ";
    }

    /**
     * Extract hue (0-360) and saturation (0-1) from SVG or Raster image
     */
    private static function extractHueAndSaturation(string $filePath): ?array
    {
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = $finfo ? finfo_file($finfo, $filePath) : '';
        if ($finfo) finfo_close($finfo);

        if ($ext === 'svg' || $mime === 'image/svg+xml') {
            return self::extractFromSvg($filePath);
        }

        return self::extractFromRaster($filePath);
    }

    /**
     * Extract dominant hue and saturation from SVG
     */
    private static function extractFromSvg(string $filePath): ?array
    {
        $content = file_get_contents($filePath);
        if (!$content) return null;

        $colors = [];

        // 1. Match hex colors: #ffffff, #fff, #123456
        if (preg_match_all('/#([0-9a-fA-F]{6}|[0-9a-fA-F]{3})\b/', $content, $matches)) {
            foreach ($matches[0] as $hex) {
                $hex = self::normalizeHex($hex);
                if (self::isBrandWorthy($hex)) {
                    $colors[$hex] = ($colors[$hex] ?? 0) + 1;
                }
            }
        }

        // 2. Match rgb/rgba colors: rgb(123, 45, 67)
        if (preg_match_all('/rgba?\s*\(\s*([0-9]{1,3})\s*,\s*([0-9]{1,3})\s*,\s*([0-9]{1,3})/', $content, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $m) {
                $hex = sprintf('#%02x%02x%02x', (int)$m[1], (int)$m[2], (int)$m[3]);
                if (self::isBrandWorthy($hex)) {
                    $colors[$hex] = ($colors[$hex] ?? 0) + 1;
                }
            }
        }

        if (empty($colors)) {
            return null;
        }

        return self::calculateCircularMeanColor($colors);
    }

    /**
     * Extract dominant hue and saturation from Raster Image using GD
     */
    private static function extractFromRaster(string $filePath): ?array
    {
        if (!extension_loaded('gd')) {
            return null;
        }

        $data = file_get_contents($filePath);
        if (!$data) return null;

        $im = @imagecreatefromstring($data);
        if (!$im) return null;

        $width = imagesx($im);
        $height = imagesy($im);
        if ($width <= 0 || $height <= 0) {
            imagedestroy($im);
            return null;
        }

        // Downsample to 64x64 for fast and uniform sampling
        $sampleSize = 64;
        $thumb = imagecreatetruecolor($sampleSize, $sampleSize);
        imagealphablending($thumb, false);
        imagesavealpha($thumb, true);
        imagecopyresampled($thumb, $im, 0, 0, 0, 0, $sampleSize, $sampleSize, $width, $height);
        imagedestroy($im);

        $colorBuckets = [];

        for ($x = 0; $x < $sampleSize; $x++) {
            for ($y = 0; $y < $sampleSize; $y++) {
                $rgba = imagecolorat($thumb, $x, $y);
                $alpha = ($rgba >> 24) & 0x7F;
                if ($alpha > 64) {
                    continue; // Skip transparent background
                }

                $r = ($rgba >> 16) & 0xFF;
                $g = ($rgba >> 8) & 0xFF;
                $b = $rgba & 0xFF;

                // Quantize to 16-level buckets
                $qr = min(255, (int)(round($r / 16) * 16));
                $qg = min(255, (int)(round($g / 16) * 16));
                $qb = min(255, (int)(round($b / 16) * 16));

                $hex = sprintf('#%02x%02x%02x', $qr, $qg, $qb);
                if (self::isBrandWorthy($hex)) {
                    $colorBuckets[$hex] = ($colorBuckets[$hex] ?? 0) + 1;
                }
            }
        }

        imagedestroy($thumb);

        if (empty($colorBuckets)) {
            return null;
        }

        return self::calculateCircularMeanColor($colorBuckets);
    }

    /**
     * Compute weighted circular mean hue and average saturation
     */
    private static function calculateCircularMeanColor(array $colorCounts): array
    {
        $sinSum = 0;
        $cosSum = 0;
        $totalWeight = 0;
        $satSum = 0;
        $bestHex = null;
        $maxWeight = -1;

        foreach ($colorCounts as $hex => $count) {
            list($r, $g, $b) = self::hexToRgb($hex);
            list($h, $s, $l) = self::rgbToHsl($r, $g, $b);

            // Favor high saturation and middle lightness
            $weight = ($count ** 0.6) * ($s ** 1.3) * (1.0 - abs($l - 0.50));
            if ($weight <= 0) continue;

            $rad = deg2rad($h);
            $sinSum += sin($rad) * $weight;
            $cosSum += cos($rad) * $weight;
            $satSum += $s * $weight;
            $totalWeight += $weight;

            if ($weight > $maxWeight) {
                $maxWeight = $weight;
                $bestHex = $hex;
            }
        }

        if ($totalWeight <= 0) {
            return [
                'hue'        => 160.0,
                'saturation' => 0.85,
                'sample_hex' => '#059669',
            ];
        }

        $avgRad = atan2($sinSum, $cosSum);
        $avgHue = fmod(rad2deg($avgRad) + 360, 360);
        $avgSat = min(1.0, max(0.50, $satSum / $totalWeight));

        return [
            'hue'        => $avgHue,
            'saturation' => $avgSat,
            'sample_hex' => $bestHex ?? self::hslToHex($avgHue, $avgSat, 0.45),
        ];
    }

    /**
     * Generate cohesive enterprise design tokens from Hue and Saturation
     */
    public static function generatePaletteFromHS(float $h, float $s, ?string $sampleHex = null): array
    {
        $primarySat = max(0.68, min(0.92, $s));

        // Primary action tokens (contrast-verified with white text)
        $primary       = self::hslToHex($h, $primarySat, 0.45);
        $primaryHover  = self::hslToHex($h, $primarySat, 0.37);
        $primarySubtle = self::hslToHex($h, 0.65, 0.97);
        $primaryBorder = self::hslToHex($h, 0.50, 0.88);

        // Sidebar tokens (dark, brand-tinted background with crisp contrast)
        $sidebarBg          = self::hslToHex($h, 0.45, 0.08);
        $sidebarBorder      = self::hslToHex($h, 0.35, 0.14);
        $sidebarHoverBg     = self::hslToHex($h, 0.35, 0.16);
        $sidebarBrandAccent = self::hslToHex($h, 0.82, 0.72);

        return [
            'dominant_color'       => $sampleHex ?? $primary,
            'primary'              => $primary,
            'primary_hover'        => $primaryHover,
            'primary_subtle'       => $primarySubtle,
            'primary_border'       => $primaryBorder,
            'sidebar_bg'           => $sidebarBg,
            'sidebar_border'       => $sidebarBorder,
            'sidebar_hover_bg'     => $sidebarHoverBg,
            'sidebar_brand_accent' => $sidebarBrandAccent,
        ];
    }

    private static function normalizeHex(string $hex): string
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0] . $hex[1].$hex[1] . $hex[2].$hex[2];
        }
        return '#' . strtolower($hex);
    }

    private static function isBrandWorthy(string $hex): bool
    {
        list($r, $g, $b) = self::hexToRgb($hex);
        list($h, $s, $l) = self::rgbToHsl($r, $g, $b);

        // Filter out extreme blacks, whites, and neutral grays
        if ($l < 0.12 || $l > 0.92) return false;
        if ($s < 0.18) return false;

        return true;
    }

    public static function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0] . $hex[1].$hex[1] . $hex[2].$hex[2];
        }
        return [
            hexdec(substr($hex, 0, 2)),
            hexdec(substr($hex, 2, 2)),
            hexdec(substr($hex, 4, 2))
        ];
    }

    public static function rgbToHsl(int $r, int $g, int $b): array
    {
        $r /= 255; $g /= 255; $b /= 255;
        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $l = ($max + $min) / 2;

        if ($max === $min) {
            $h = $s = 0;
        } else {
            $d = $max - $min;
            $s = $l > 0.5 ? $d / (2 - $max - $min) : $d / ($max + $min);
            switch ($max) {
                case $r: $h = ($g - $b) / $d + ($g < $b ? 6 : 0); break;
                case $g: $h = ($b - $r) / $d + 2; break;
                case $b: $h = ($r - $g) / $d + 4; break;
            }
            $h *= 60;
        }

        return [$h, $s, $l];
    }

    public static function hslToHex(float $h, float $s, float $l): string
    {
        $h = fmod($h, 360);
        if ($h < 0) $h += 360;

        $c = (1 - abs(2 * $l - 1)) * $s;
        $x = $c * (1 - abs(fmod($h / 60, 2) - 1));
        $m = $l - $c / 2;

        if ($h < 60) { $r = $c; $g = $x; $b = 0; }
        elseif ($h < 120) { $r = $x; $g = $c; $b = 0; }
        elseif ($h < 180) { $r = 0; $g = $c; $b = $x; }
        elseif ($h < 240) { $r = 0; $g = $x; $b = $c; }
        elseif ($h < 300) { $r = $x; $g = 0; $b = $c; }
        else { $r = $c; $g = 0; $b = $x; }

        $r = round(($r + $m) * 255);
        $g = round(($g + $m) * 255);
        $b = round(($b + $m) * 255);

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }
}
