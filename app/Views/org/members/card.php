<?= $this->extend('layouts/org') ?>

<?= $this->section('content') ?>
<!-- Page Header -->
<div class="sw-page-header" style="align-items: center;">
    <div class="sw-page-title-box">
        <h1><i class="icon-vcard"></i> Membership Card</h1>
        <p>Preview, print, or download the official membership card for <strong><?= esc($card['full_name']) ?></strong>.</p>
    </div>
    <div class="sw-page-actions">
        <a href="<?= site_url('org/members/view/' . $card['member_id']) ?>" class="sw-btn-secondary">
            <i class="icon-arrow-left52"></i> Back to Profile
        </a>
        <a href="<?= site_url('org/members') ?>" class="sw-btn-secondary">
            <i class="icon-users2"></i> Directory
        </a>
    </div>
</div>

<div class="row">
    <!-- Left / Center: Card Preview -->
    <div class="col-md-8 col-sm-12" style="margin-bottom: 20px;">
        <div class="sw-table-card" style="padding: 32px 24px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: #f8fafc;">
            <div style="margin-bottom: 16px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.8px; color: #64748b;">
                <i class="icon-eye position-left"></i> Live Card Preview
            </div>

            <!-- Membership Card Container (Captured by html2canvas & printThis) -->
            <div id="membership-card-preview" style="width: 100%; max-width: 540px; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.18), 0 0 0 1px rgba(15, 23, 42, 0.08); font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; color: #0f172a; -webkit-print-color-adjust: exact; print-color-adjust: exact;">
                
                <!-- Card Top Brand Header -->
                <div style="background: linear-gradient(135deg, <?= esc($card['sidebar_bg']) ?> 0%, <?= esc($card['primary_color']) ?> 100%); background-color: <?= esc($card['sidebar_bg']) ?>; padding: 18px 22px; color: #ffffff; display: flex; align-items: center; justify-content: space-between; gap: 14px; -webkit-print-color-adjust: exact; print-color-adjust: exact;">
                    <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                        <?php if (!empty($card['org_logo_url'])): ?>
                            <div style="width: 48px; height: 48px; border-radius: 10px; background: #ffffff; padding: 4px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 2px 6px rgba(0,0,0,0.15);">
                                <img src="<?= esc($card['org_logo_url']) ?>" alt="Logo" crossorigin="anonymous" style="max-width: 40px; max-height: 40px; object-fit: contain;">
                            </div>
                        <?php else: ?>
                            <div style="width: 48px; height: 48px; border-radius: 10px; background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.3); display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; color: #ffffff; flex-shrink: 0;">
                                <?= esc($card['org_initial']) ?>
                            </div>
                        <?php endif; ?>
                        <div style="min-width: 0;">
                            <div style="font-size: 16px; font-weight: 700; line-height: 1.25; letter-spacing: -0.2px; color: #ffffff;">
                                <?= esc($card['org_name']) ?>
                            </div>
                            <div style="font-size: 11px; color: rgba(255,255,255,0.85); margin-top: 2px; font-weight: 500;">
                                <?= esc($card['org_type']) ?> &bull; Official Membership Card
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Accent Bar -->
                <div style="height: 4px; background: <?= esc($card['brand_accent']) ?>; background-color: <?= esc($card['brand_accent']) ?>; -webkit-print-color-adjust: exact; print-color-adjust: exact;"></div>

                <!-- Card Body -->
                <div style="padding: 20px 22px 16px;">
                    <div style="display: flex; gap: 18px; align-items: flex-start; flex-wrap: wrap;">
                        <!-- Member Photo -->
                        <div style="flex-shrink: 0; text-align: center;">
                            <?php if (!empty($card['member_photo_url'])): ?>
                                <img src="<?= esc($card['member_photo_url']) ?>" alt="<?= esc($card['full_name']) ?>" crossorigin="anonymous" style="width: 96px; height: 112px; object-fit: cover; border-radius: 10px; border: 2px solid <?= esc($card['primary_color']) ?>; box-shadow: 0 4px 10px rgba(0,0,0,0.08);">
                            <?php else: ?>
                                <div style="width: 96px; height: 112px; border-radius: 10px; background: <?= esc($card['primary_subtle']) ?>; border: 2px solid <?= esc($card['primary_color']) ?>; color: <?= esc($card['primary_color']) ?>; display: flex; align-items: center; justify-content: center; font-size: 34px; font-weight: 700;">
                                    <?= esc($card['member_initial']) ?>
                                </div>
                            <?php endif; ?>
                            <div style="margin-top: 6px; font-size: 10px; font-weight: 700; color: <?= esc($card['primary_color']) ?>; text-transform: uppercase; letter-spacing: 0.5px;">
                                <?= esc($card['membership_type']) ?>
                            </div>
                        </div>

                        <!-- Member Details -->
                        <div style="flex: 1; min-width: 210px;">
                            <div style="font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.6px; color: #64748b;">
                                Membership No.
                            </div>
                            <div style="font-family: monospace; font-size: 14px; font-weight: 700; color: <?= esc($card['primary_color']) ?>; margin-bottom: 8px;">
                                <?= esc($card['member_code']) ?>
                            </div>

                            <div style="font-size: 18px; font-weight: 700; color: #0f172a; line-height: 1.25; margin-bottom: 10px;">
                                <?= esc($card['full_name']) ?>
                            </div>

                            <div style="display: flex; flex-wrap: wrap; gap: 10px 18px; font-size: 12px; margin-bottom: 10px;">
                                <div>
                                    <span style="color: #64748b; display: block; font-size: 10px; font-weight: 600; text-transform: uppercase;">Joining Date</span>
                                    <strong style="color: #1e293b;"><?= esc($card['joining_date']) ?></strong>
                                </div>
                                <div>
                                    <span style="color: #64748b; display: block; font-size: 10px; font-weight: 600; text-transform: uppercase;">Valid Upto</span>
                                    <strong style="color: #1e293b;"><?= esc($card['expiry_date']) ?></strong>
                                </div>
                                <?php if (!empty($card['blood_group'])): ?>
                                    <div>
                                        <span style="color: #64748b; display: block; font-size: 10px; font-weight: 600; text-transform: uppercase;">Blood Group</span>
                                        <strong style="color: #dc2626;"><?= esc($card['blood_group']) ?></strong>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($card['mobile'])): ?>
                                    <div>
                                        <span style="color: #64748b; display: block; font-size: 10px; font-weight: 600; text-transform: uppercase;">Mobile</span>
                                        <strong style="color: #1e293b;"><?= esc($card['mobile']) ?></strong>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div style="font-size: 11px; color: #475569; line-height: 1.45; border-top: 1px dashed #e2e8f0; padding-top: 8px;">
                                <span style="color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 9.5px;">Address:</span>
                                <?= esc($card['member_address']) ?>
                            </div>
                        </div>

                        <!-- QR Code -->
                        <?php if (!empty($card['qr_data_uri'])): ?>
                            <div style="flex-shrink: 0; text-align: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 6px;">
                                <img src="<?= esc($card['qr_data_uri']) ?>" alt="QR Code" style="width: 78px; height: 78px; display: block;">
                                <div style="font-size: 9px; color: #64748b; font-weight: 600; margin-top: 3px; letter-spacing: 0.4px;">SCAN TO VERIFY</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Card Community Footer -->
                <div style="background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 10px 22px; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; font-size: 10.5px; color: #475569;">
                    <div style="flex: 1; min-width: 180px;">
                        <?php if (!empty($card['org_address'])): ?>
                            <i class="icon-location4" style="font-size: 10px; color: <?= esc($card['primary_color']) ?>;"></i>
                            <?= esc($card['org_address']) ?>
                        <?php endif; ?>
                    </div>
                    <div style="text-align: right; white-space: nowrap;">
                        <?php if (!empty($card['org_mobile'])): ?>
                            <span><i class="icon-phone2" style="font-size: 10px; color: <?= esc($card['primary_color']) ?>;"></i> <?= esc($card['org_mobile']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($card['org_email'])): ?>
                            <span style="margin-left: 10px;"><i class="icon-envelop5" style="font-size: 10px; color: <?= esc($card['primary_color']) ?>;"></i> <?= esc($card['org_email']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Download & Print Controls -->
    <div class="col-md-4 col-sm-12">
        <div class="sw-table-card" style="padding: 22px;">
            <h5 style="margin: 0 0 6px; font-weight: 700; color: #0f172a;">
                <i class="icon-download4 position-left"></i> Download &amp; Print
            </h5>
            <p class="text-muted text-size-small" style="margin-bottom: 18px;">
                Choose your preferred format for digital sharing or physical ID card printing.
            </p>

            <div style="display: flex; flex-direction: column; gap: 10px;">
                <button type="button" id="btnDownloadPng" class="sw-btn-primary" style="justify-content: center; width: 100%;">
                    <i class="icon-image2"></i> Download as PNG Image
                </button>

                <button type="button" id="btnDownloadJpg" class="sw-btn-secondary" style="justify-content: center; width: 100%;">
                    <i class="icon-file-picture"></i> Download as JPG Image
                </button>

                <a href="<?= site_url('org/members/card-pdf/' . $card['member_id']) ?>" id="btnDownloadPdf" class="sw-btn-secondary" style="justify-content: center; width: 100%;">
                    <i class="icon-file-pdf"></i> Download as PDF
                </a>

                <button type="button" id="btnPrintCard" class="sw-btn-secondary" style="justify-content: center; width: 100%;">
                    <i class="icon-printer2"></i> Print Membership Card
                </button>
            </div>

            <div id="cardActionStatus" class="text-size-small text-muted" style="margin-top: 14px; display: none; padding: 8px 12px; background: #f1f5f9; border-radius: 6px;">
                <i class="icon-spinner2 spinner position-left"></i> <span id="cardActionStatusText">Generating file...</span>
            </div>

            <hr style="margin: 20px 0; border-color: #e2e8f0;">

            <div style="font-size: 12px; color: #475569; line-height: 1.6;">
                <div style="font-weight: 600; color: #0f172a; margin-bottom: 6px;">Card Details Summary</div>
                <div><strong>Member ID:</strong> #<?= (int)$card['member_id'] ?></div>
                <div><strong>Code:</strong> <?= esc($card['member_code']) ?></div>
                <div><strong>Plan:</strong> <?= esc($card['membership_type']) ?></div>
                <div><strong>Joined:</strong> <?= esc($card['joining_date']) ?></div>
            </div>
        </div>
    </div>
</div>

<!-- html2canvas & printThis for PNG/JPG/Print -->
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script src="<?= base_url('assets/js/printThis.js') ?>"></script>
<script>
(function() {
    var cardEl = document.getElementById('membership-card-preview');
    var statusBox = document.getElementById('cardActionStatus');
    var statusText = document.getElementById('cardActionStatusText');
    var fileBase = 'membership_card_<?= preg_replace('/[^A-Za-z0-9_-]/', '_', $card['member_code'] ?: (string)$card['member_id']) ?>';

    function setLoading(isLoading, message) {
        if (!statusBox) return;
        statusBox.style.display = isLoading ? 'block' : 'none';
        if (message && statusText) statusText.textContent = message;
        document.getElementById('btnDownloadPng').disabled = isLoading;
        document.getElementById('btnDownloadJpg').disabled = isLoading;
    }

    function downloadImage(format) {
        if (typeof html2canvas === 'undefined') {
            alert('Image export library failed to load. Please check your internet connection or use Download PDF.');
            return;
        }
        setLoading(true, 'Rendering high-resolution ' + format.toUpperCase() + '...');
        html2canvas(cardEl, {
            scale: 3,
            useCORS: true,
            backgroundColor: '#ffffff',
            logging: false
        }).then(function(canvas) {
            var mime = (format === 'jpg') ? 'image/jpeg' : 'image/png';
            var dataUrl = canvas.toDataURL(mime, 0.95);
            var link = document.createElement('a');
            link.download = fileBase + '.' + format;
            link.href = dataUrl;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            setLoading(false);
        }).catch(function(err) {
            console.error(err);
            setLoading(false);
            alert('Unable to generate image. Please try Download as PDF.');
        });
    }

    document.getElementById('btnDownloadPng').addEventListener('click', function() {
        downloadImage('png');
    });

    document.getElementById('btnDownloadJpg').addEventListener('click', function() {
        downloadImage('jpg');
    });

    document.getElementById('btnPrintCard').addEventListener('click', function() {
        if (window.jQuery && typeof jQuery.fn.printThis === 'function') {
            jQuery('#membership-card-preview').printThis({
                importCSS: false,
                importStyle: true,
                printContainer: true,
                pageTitle: 'Membership Card - <?= esc($card['full_name']) ?>'
            });
        } else {
            window.print();
        }
    });
})();
</script>
<?= $this->endSection() ?>

