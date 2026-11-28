<?php

namespace App\Services;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Dompdf\Dompdf;
use Dompdf\Options;

class MembershipCardService
{
    /**
     * Prepare all normalized data, images, and QR code for a member's card.
     */
    public static function prepareCardData(array $member, array $org, array $palette): array
    {
        $orgName = trim((string)($org['organization_name'] ?? 'Community Organization'));
        $orgType = trim((string)($org['organization_type'] ?? 'Organization'));
        $orgAddress = trim((string)($org['address'] ?? ''));
        $orgMobile = trim((string)($org['mobile'] ?? ''));
        $orgEmail = trim((string)($org['email'] ?? ''));

        // Organization Logo (URL + Data URI for PDF)
        $orgLogoFile = $org['logo'] ?? null;
        $orgLogoPath = !empty($orgLogoFile) ? FCPATH . 'uploads/logos/' . $orgLogoFile : null;
        $hasOrgLogo = $orgLogoPath && is_file($orgLogoPath);
        $orgLogoUrl = $hasOrgLogo ? base_url('uploads/logos/' . $orgLogoFile) : null;
        $orgLogoDataUri = $hasOrgLogo ? self::fileToDataUri($orgLogoPath) : null;

        // Member Photo (URL + Data URI for PDF)
        $memberPhotoFile = $member['profile_photo'] ?? null;
        $memberPhotoPath = !empty($memberPhotoFile) ? FCPATH . 'uploads/members/photos/' . $memberPhotoFile : null;
        $hasMemberPhoto = $memberPhotoPath && is_file($memberPhotoPath);
        $memberPhotoUrl = $hasMemberPhoto ? base_url('uploads/members/photos/' . $memberPhotoFile) : null;
        $memberPhotoDataUri = $hasMemberPhoto ? (self::cropMemberPhotoForPdf($memberPhotoPath) ?? self::fileToDataUri($memberPhotoPath)) : null;

        // Format Member Address
        $addressLines = array_filter([
            trim((string)($member['permanent_address'] ?? '')),
            implode(', ', array_filter([
                trim((string)($member['permanent_city'] ?? '')),
                trim((string)($member['permanent_district'] ?? '')),
                trim((string)($member['permanent_state'] ?? '')),
            ])),
            trim((string)($member['permanent_pincode'] ?? '')) ? 'PIN: ' . trim((string)$member['permanent_pincode']) : '',
        ]);
        $memberAddress = implode(', ', $addressLines);

        // Dates & Status
        $joiningDate = !empty($member['joining_date'])
            ? date('d M Y', strtotime($member['joining_date']))
            : 'N/A';

        $expiryDate = !empty($member['expiry_date'])
            ? date('d M Y', strtotime($member['expiry_date']))
            : 'Lifetime';

        $statusRaw = strtolower((string)($member['membership_status'] ?? 'active'));
        $statusMap = [
            'active'    => ['label' => 'ACTIVE',    'bg' => '#dcfce7', 'text' => '#166534'],
            'inactive'  => ['label' => 'INACTIVE',  'bg' => '#f1f5f9', 'text' => '#475569'],
            'expired'   => ['label' => 'EXPIRED',   'bg' => '#fee2e2', 'text' => '#991b1b'],
            'suspended' => ['label' => 'SUSPENDED', 'bg' => '#fef3c7', 'text' => '#92400e'],
            'pending'   => ['label' => 'PENDING',   'bg' => '#fef3c7', 'text' => '#92400e'],
        ];
        $statusInfo = $statusMap[$statusRaw] ?? $statusMap['active'];

        // QR Code Payload
        $qrPayload = implode("\n", [
            'ID: ' . ($member['member_code'] ?? ''),
            'Name: ' . ($member['full_name'] ?? ''),
            'Org: ' . $orgName,
            'Joined: ' . $joiningDate,
            'Status: ' . $statusInfo['label'],
            'URL: ' . site_url('org/members/view/' . ($member['id'] ?? 0)),
        ]);

        $qrDataUri = self::generateQrDataUri($qrPayload);

        // Initials fallbacks
        $memberInitial = strtoupper(substr(trim((string)($member['first_name'] ?? $member['full_name'] ?? 'M')), 0, 1)) ?: 'M';
        $orgInitial = strtoupper(substr($orgName, 0, 1)) ?: 'C';

        return [
            'org_name'              => $orgName,
            'org_type'              => $orgType,
            'org_address'           => $orgAddress,
            'org_mobile'            => $orgMobile,
            'org_email'             => $orgEmail,
            'org_logo_url'          => $orgLogoUrl,
            'org_logo_data_uri'     => $orgLogoDataUri,
            'org_initial'           => $orgInitial,
            'member_id'             => (int)($member['id'] ?? 0),
            'member_code'           => (string)($member['member_code'] ?? ''),
            'full_name'             => (string)($member['full_name'] ?? ''),
            'membership_type'       => (string)($member['membership_type_name'] ?? 'Member'),
            'designation'           => (string)($member['designation'] ?? ''),
            'blood_group'           => (string)($member['blood_group_name'] ?? ''),
            'mobile'                => (string)($member['mobile'] ?? ''),
            'email'                 => (string)($member['email'] ?? ''),
            'member_address'        => $memberAddress ?: 'N/A',
            'joining_date'          => $joiningDate,
            'expiry_date'           => $expiryDate,
            'status_label'          => $statusInfo['label'],
            'status_bg'             => $statusInfo['bg'],
            'status_text'           => $statusInfo['text'],
            'member_photo_url'      => $memberPhotoUrl,
            'member_photo_data_uri' => $memberPhotoDataUri,
            'member_initial'        => $memberInitial,
            'qr_data_uri'           => $qrDataUri,
            'primary_color'         => $palette['primary'] ?? '#059669',
            'primary_hover'         => $palette['primary_hover'] ?? '#047857',
            'primary_subtle'        => $palette['primary_subtle'] ?? '#ecfdf5',
            'sidebar_bg'            => $palette['sidebar_bg'] ?? '#06201a',
            'brand_accent'          => $palette['sidebar_brand_accent'] ?? '#34d399',
        ];
    }

    /**
     * Generate a PNG base64 Data URI QR Code locally.
     */
    public static function generateQrDataUri(string $payload): string
    {
        try {
            $options = new QROptions([
                'outputType'     => QRGdImagePNG::class,
                'eccLevel'       => EccLevel::M,
                'scale'          => 5,
                'outputBase64'   => true,
            ]);

            return (new QRCode($options))->render($payload);
        } catch (\Throwable $e) {
            log_message('error', 'MembershipCardService QR error: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * Convert a local image file to a base64 Data URI for reliable PDF embedding.
     */
    public static function fileToDataUri(string $filePath): ?string
    {
        if (!is_file($filePath) || !is_readable($filePath)) {
            return null;
        }

        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $mimeMap = [
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'gif'  => 'image/gif',
            'webp' => 'image/webp',
            'svg'  => 'image/svg+xml',
        ];
        $mime = $mimeMap[$ext] ?? (mime_content_type($filePath) ?: 'image/png');
        $data = file_get_contents($filePath);
        if ($data === false) {
            return null;
        }

        // Dompdf's php-svg-lib renders <mask> definitions as visible black shapes; strip them for PDF safety
        if ($ext === 'svg' || $mime === 'image/svg+xml') {
            $data = preg_replace('/<mask\b[^>]*>.*?<\/mask>/is', '', $data) ?? $data;
        }

        return 'data:' . $mime . ';base64,' . base64_encode($data);
    }

    /**
     * Center-crop a member photo to exact card aspect ratio (86:100) for Dompdf
     * since Dompdf does not support CSS object-fit: cover.
     */
    public static function cropMemberPhotoForPdf(string $filePath, int $targetW = 172, int $targetH = 200): ?string
    {
        if (!function_exists('imagecreatetruecolor') || !is_file($filePath) || !is_readable($filePath)) {
            return null;
        }

        $info = @getimagesize($filePath);
        if (!$info || empty($info[0]) || empty($info[1])) {
            return null;
        }

        [$srcW, $srcH, $type] = $info;
        $srcImg = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($filePath),
            IMAGETYPE_PNG  => @imagecreatefrompng($filePath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($filePath) : null,
            IMAGETYPE_GIF  => @imagecreatefromgif($filePath),
            default        => null,
        };

        if (!$srcImg) {
            return null;
        }

        $targetRatio = $targetW / $targetH;
        $srcRatio = $srcW / $srcH;

        if ($srcRatio > $targetRatio) {
            $cropH = $srcH;
            $cropW = (int)round($srcH * $targetRatio);
            $srcX = (int)round(($srcW - $cropW) / 2);
            $srcY = 0;
        } else {
            $cropW = $srcW;
            $cropH = (int)round($srcW / $targetRatio);
            $srcX = 0;
            // Bias slightly toward top so faces aren't cropped
            $srcY = (int)round(($srcH - $cropH) * 0.25);
        }

        $dstImg = imagecreatetruecolor($targetW, $targetH);
        $white = imagecolorallocate($dstImg, 255, 255, 255);
        imagefill($dstImg, 0, 0, $white);
        imagecopyresampled($dstImg, $srcImg, 0, 0, $srcX, $srcY, $targetW, $targetH, $cropW, $cropH);

        ob_start();
        imagejpeg($dstImg, null, 92);
        $jpegBytes = ob_get_clean();

        imagedestroy($srcImg);
        imagedestroy($dstImg);

        if (!$jpegBytes) {
            return null;
        }

        return 'data:image/jpeg;base64,' . base64_encode($jpegBytes);
    }

    /**
     * Render HTML into a PDF binary string using Dompdf.
     */
    public static function renderPdf(string $html, string|array $paper = 'A4', string $orientation = 'portrait'): string
    {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();

        return $dompdf->output();
    }
}
