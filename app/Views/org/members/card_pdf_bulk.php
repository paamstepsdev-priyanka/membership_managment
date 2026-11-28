<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Bulk Membership Cards</title>
<style>
    @page { margin: 20px; }
    body {
        font-family: 'DejaVu Sans', sans-serif;
        margin: 0;
        padding: 10px;
        background: #ffffff;
        color: #0f172a;
    }
    .card-wrapper {
        width: 520px;
        margin: 0 auto 24px auto;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
        page-break-inside: avoid;
    }
    .page-break {
        page-break-after: always;
    }
    table { border-collapse: collapse; width: 100%; }
    td { vertical-align: top; }
</style>
</head>
<body>
    <?php foreach ($cards as $index => $card): ?>
        <div class="card-wrapper">
            <!-- Header -->
            <div style="background-color: <?= esc($card['sidebar_bg']) ?>; color: #ffffff; padding: 14px 18px;">
                <table>
                    <tr>
                        <td style="width: 48px; vertical-align: middle;">
                            <?php if (!empty($card['org_logo_data_uri'])): ?>
                                <div style="width: 42px; height: 42px; background: #ffffff; border-radius: 8px; text-align: center; padding: 3px; overflow: hidden;">
                                    <img src="<?= $card['org_logo_data_uri'] ?>" width="36" height="36" style="width: 36px; height: 36px; display: block;">
                                </div>
                            <?php else: ?>
                                <div style="width: 42px; height: 42px; background: <?= esc($card['primary_color']) ?>; border-radius: 8px; text-align: center; line-height: 42px; font-size: 18px; font-weight: bold; color: #ffffff;">
                                    <?= esc($card['org_initial']) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td style="padding-left: 10px; vertical-align: middle;">
                            <div style="font-size: 14px; font-weight: bold; color: #ffffff;"><?= esc($card['org_name']) ?></div>
                            <div style="font-size: 9.5px; color: #cbd5e1; margin-top: 2px;"><?= esc($card['org_type']) ?> &bull; Official Membership Card</div>
                        </td>
                    </tr>
                </table>
            </div>

            <div style="height: 4px; background-color: <?= esc($card['primary_color']) ?>;"></div>

            <!-- Body -->
            <div style="padding: 16px 18px;">
                <table>
                    <tr>
                        <td style="width: 96px; text-align: center;">
                            <?php if (!empty($card['member_photo_data_uri'])): ?>
                                <img src="<?= $card['member_photo_data_uri'] ?>" width="86" height="100" style="width: 86px; height: 100px; display: block; border-radius: 8px; border: 2px solid <?= esc($card['primary_color']) ?>;">
                            <?php else: ?>
                                <div style="width: 86px; height: 100px; border-radius: 8px; background: <?= esc($card['primary_subtle']) ?>; border: 2px solid <?= esc($card['primary_color']) ?>; color: <?= esc($card['primary_color']) ?>; text-align: center; line-height: 100px; font-size: 28px; font-weight: bold;">
                                    <?= esc($card['member_initial']) ?>
                                </div>
                            <?php endif; ?>
                            <div style="margin-top: 5px; font-size: 8.5px; font-weight: bold; color: <?= esc($card['primary_color']) ?>; text-transform: uppercase;">
                                <?= esc($card['membership_type']) ?>
                            </div>
                        </td>

                        <td style="padding: 0 12px;">
                            <div style="font-size: 8.5px; color: #64748b; text-transform: uppercase; font-weight: bold;">Membership No.</div>
                            <div style="font-size: 12px; font-weight: bold; color: <?= esc($card['primary_color']) ?>; margin-bottom: 5px;"><?= esc($card['member_code']) ?></div>

                            <div style="font-size: 15px; font-weight: bold; color: #0f172a; margin-bottom: 8px;"><?= esc($card['full_name']) ?></div>

                            <table style="margin-bottom: 7px;">
                                <tr>
                                    <td style="width: 50%; padding-bottom: 5px;">
                                        <div style="font-size: 8px; color: #64748b; text-transform: uppercase;">Joining Date</div>
                                        <div style="font-size: 10px; font-weight: bold; color: #1e293b;"><?= esc($card['joining_date']) ?></div>
                                    </td>
                                    <td style="width: 50%; padding-bottom: 5px;">
                                        <div style="font-size: 8px; color: #64748b; text-transform: uppercase;">Valid Upto</div>
                                        <div style="font-size: 10px; font-weight: bold; color: #1e293b;"><?= esc($card['expiry_date']) ?></div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div style="font-size: 8px; color: #64748b; text-transform: uppercase;">Mobile</div>
                                        <div style="font-size: 10px; font-weight: bold; color: #1e293b;"><?= esc($card['mobile'] ?: 'N/A') ?></div>
                                    </td>
                                    <td>
                                        <?php if (!empty($card['blood_group'])): ?>
                                            <div style="font-size: 8px; color: #64748b; text-transform: uppercase;">Blood Group</div>
                                            <div style="font-size: 10px; font-weight: bold; color: #dc2626;"><?= esc($card['blood_group']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>

                            <div style="border-top: 1px dashed #cbd5e1; padding-top: 5px; font-size: 9.5px; color: #475569; line-height: 1.35;">
                                <strong style="color: #64748b; font-size: 8px; text-transform: uppercase;">Address:</strong>
                                <?= esc($card['member_address']) ?>
                            </div>
                        </td>

                        <?php if (!empty($card['qr_data_uri'])): ?>
                            <td style="width: 82px; text-align: center;">
                                <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 4px; background: #f8fafc;">
                                    <img src="<?= $card['qr_data_uri'] ?>" style="width: 70px; height: 70px;">
                                    <div style="font-size: 7.5px; font-weight: bold; color: #64748b; margin-top: 2px;">SCAN TO VERIFY</div>
                                </div>
                            </td>
                        <?php endif; ?>
                    </tr>
                </table>
            </div>

            <!-- Footer -->
            <div style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 9px 18px; font-size: 9.5px; color: #475569;">
                <table>
                    <tr>
                        <td>
                            <?= !empty($card['org_address']) ? esc($card['org_address']) : '' ?>
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <?php if (!empty($card['org_mobile'])): ?>
                                Tel: <?= esc($card['org_mobile']) ?>
                            <?php endif; ?>
                            <?php if (!empty($card['org_email'])): ?>
                                &nbsp;|&nbsp; <?= esc($card['org_email']) ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <?php if (($index + 1) % 2 === 0 && ($index + 1) < count($cards)): ?>
            <div class="page-break"></div>
        <?php endif; ?>
    <?php endforeach; ?>
</body>
</html>

