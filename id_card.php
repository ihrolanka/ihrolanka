<?php
include_once 'config/db.php';

$member = null;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) $member = $res->fetch_assoc();
} elseif (isset($_GET['ref'])) {
    $ref = trim($_GET['ref']);
    $stmt = $conn->prepare("SELECT * FROM members WHERE ref_no = ?");
    $stmt->bind_param("s", $ref);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) $member = $res->fetch_assoc();
}

if (!$member) {
    // Default to latest member
    $res = $conn->query("SELECT * FROM members ORDER BY id DESC LIMIT 1");
    if ($res && $res->num_rows > 0) $member = $res->fetch_assoc();
}

$hasUploadedCustomCard = !empty($member['ic_image']) && file_exists($member['ic_image']);
$hasUploadedBack = !empty($member['id_card_back']) && file_exists($member['id_card_back']);

// Template file timestamp for cache busting
$frontTemplatePath = 'assets/images/canva_front_template.jpg';
$templateVersion = file_exists($frontTemplatePath) ? filemtime($frontTemplatePath) : time();

// Generate full verification URL for QR code
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$verifyUrl = $protocol . $host . "/hro/verify.php?id=" . ($member ? $member['id'] : 1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IHRO Lanka Official ID Card - <?php echo $member ? htmlspecialchars($member['full_name']) : 'Template'; ?></title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">
    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- QRCode JS & html2canvas -->
    <script src="assets/js/qrcode.min.js"></script>
    <script src="assets/js/html2canvas.min.js"></script>
    <style>
        :root {
            /* Exact Canva proportions (859 x 543) scaled cleanly to 720px width */
            --card-w: 720px;
            --card-h: 455px;
            --primary-orange: #f27221;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', Arial, sans-serif;
        }
        body {
            background-color: #0f172a;
            color: #f8fafc;
            padding: 25px 15px;
            min-height: 100vh;
        }
        .container {
            max-width: 960px;
            margin: 0 auto;
        }
        .top-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
            background: rgba(30, 41, 59, 0.75);
            padding: 16px 22px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .toolbar-title h1 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffffff;
        }
        .toolbar-title p {
            font-size: 0.85rem;
            color: #94a3b8;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 10px;
            font-size: 0.86rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }
        .btn-primary {
            background: var(--primary-orange);
            color: #ffffff;
        }
        .btn-primary:hover {
            background: #d95d13;
        }
        .btn-canva {
            background: linear-gradient(135deg, #00c4cc, #7d2ae8);
            color: #ffffff;
            font-weight: 700;
        }
        .btn-canva:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }
        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: #f8fafc;
        }
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.18);
        }
        .btn-template {
            background: rgba(242, 114, 33, 0.2);
            color: #ff914d;
            border: 1px solid rgba(242, 114, 33, 0.5);
        }
        .btn-template:hover {
            background: var(--primary-orange);
            color: #ffffff;
        }
        .btn-upload {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.4);
        }
        .btn-upload:hover {
            background: #10b981;
            color: #ffffff;
        }

        .cards-preview-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 35px;
            margin-bottom: 40px;
        }
        .card-block-title {
            font-size: 1rem;
            font-weight: 700;
            color: #38bdf8;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* 1. PIXEL-PERFECT CANVA TEMPLATE CARD */
        .canva-id-card {
            width: var(--card-w);
            height: var(--card-h);
            background-image: url('<?php echo $frontTemplatePath . "?v=" . $templateVersion; ?>');
            background-size: 100% 100%;
            background-repeat: no-repeat;
            background-position: center;
            border-radius: 14px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.6);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.15);
        }

        /* Content layer over Canva template */
        .canva-card-body {
            position: absolute;
            left: 70px; /* Right of the orange strip */
            top: 195px; /* Directly below the header */
            right: 18px;
            bottom: 14px;
            display: flex;
            align-items: flex-start;
            gap: 15px;
            color: #000000;
        }

        /* Member Photo Box */
        .canva-photo-box {
            width: 140px;
            height: 180px;
            border: 2px solid #000000;
            background: #e2e8f0;
            overflow: hidden;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        .canva-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Member Info Text Box */
        .canva-info-box {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            font-size: 13.5px;
            line-height: 1.38;
            color: #000000;
            padding-top: 2px;
        }
        .canva-info-row {
            display: flex;
            margin-bottom: 4px;
            align-items: baseline;
        }
        .canva-info-label {
            font-weight: 900;
            min-width: 92px;
            color: #000000;
            font-size: 13.5px;
        }
        .canva-info-val {
            font-weight: 800;
            color: #000000;
            flex: 1;
        }

        /* QR Code Container on right */
        .canva-qr-box {
            width: 125px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            padding-top: 10px;
        }
        .canva-qr-inner {
            background: #ffffff;
            padding: 5px;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(0, 0, 0, 0.2);
        }
        .canva-qr-caption {
            font-size: 9px;
            font-weight: 800;
            color: #000;
            margin-top: 4px;
            text-align: center;
            letter-spacing: 0.5px;
        }

        /* 2. CARD BACK SIDE */
        .canva-back-card {
            width: var(--card-w);
            height: var(--card-h);
            background-color: #96c4ea;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.6);
            display: flex;
            position: relative;
            color: #0b1f3a;
            border: 1px solid rgba(0, 0, 0, 0.15);
        }
        .back-strip {
            width: 48px;
            background-color: var(--primary-orange);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .back-strip-text {
            transform: rotate(-90deg);
            white-space: nowrap;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }
        .back-card-content {
            flex: 1;
            padding: 24px 26px 20px 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #000;
            line-height: 1.45;
        }
        .back-rule-top {
            font-weight: 800;
            font-size: 13px;
            margin-bottom: 6px;
        }
        .back-rule-withdraw {
            font-weight: 800;
            color: #dc2626;
            margin-bottom: 16px;
            font-size: 12.5px;
        }
        .back-mid-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 16px;
        }
        .back-dates {
            font-weight: 700;
            font-size: 13px;
        }
        .back-dates div {
            margin-bottom: 6px;
        }
        .back-sig-col {
            text-align: center;
            min-width: 190px;
        }
        .back-sig-img {
            max-height: 48px;
            display: block;
            margin: 0 auto 3px;
        }
        .back-sig-name {
            font-weight: 800;
            font-size: 12px;
            color: #000;
        }
        .back-sig-title {
            font-weight: 700;
            font-size: 11px;
            color: #334155;
        }
        .back-footer-return {
            font-size: 11px;
            border-top: 1px dashed rgba(0, 0, 0, 0.25);
            padding-top: 10px;
        }
        .back-footer-return .org-title {
            font-weight: 900;
            color: #dc2626;
            font-size: 12.5px;
            text-transform: uppercase;
        }
        .back-barcode-wrap {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 8px;
        }
        .back-barcode-lines {
            height: 32px;
            width: 160px;
            background: repeating-linear-gradient(
                90deg,
                #000,
                #000 2px,
                transparent 2px,
                transparent 4px,
                #000 4px,
                #000 7px,
                transparent 7px,
                transparent 8px
            );
        }
        .back-reg-text {
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        /* TEMPLATE MODAL STYLES */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 15px;
        }
        .modal-overlay.active {
            display: flex;
        }
        .modal-box {
            background: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 20px;
            width: 100%;
            max-width: 580px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.6);
            overflow: hidden;
        }
        .modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .modal-header h2 {
            font-size: 1.2rem;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .modal-close {
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 1.5rem;
            cursor: pointer;
            transition: color 0.2s;
        }
        .modal-close:hover {
            color: #fff;
        }
        .modal-body {
            padding: 22px 24px;
        }
        .template-preview-frame {
            width: 100%;
            height: 140px;
            border-radius: 10px;
            background-color: #0f172a;
            border: 2px dashed rgba(242, 114, 33, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-top: 8px;
            margin-bottom: 15px;
            position: relative;
        }
        .template-preview-frame img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .form-group-field {
            margin-bottom: 20px;
        }
        .form-group-field label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #e2e8f0;
        }
        .file-custom-input {
            width: 100%;
            padding: 10px;
            background: #0f172a;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            color: #fff;
            font-size: 0.88rem;
        }

        /* PRINT STYLES */
        @media print {
            body {
                background: none;
                padding: 0;
            }
            .top-toolbar, .btn-group, .card-block-title, .btn, .modal-overlay {
                display: none !important;
            }
            .cards-preview-wrap {
                gap: 20px;
                margin: 0;
            }
            .canva-id-card, .canva-back-card {
                box-shadow: none !important;
                border: 1px solid #999;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Top Action Toolbar -->
    <div class="top-toolbar">
        <div class="toolbar-title">
            <h1>Official ID Card (Canva Template Connected)</h1>
            <p>Member: <strong><?php echo htmlspecialchars($member['full_name']); ?></strong> (<?php echo htmlspecialchars($member['ref_no']); ?>)</p>
        </div>
        <div class="btn-group">
            <button onclick="openTemplateModal()" class="btn btn-template" title="Upload Original Blank Canva Template">
                <i class='bx bx-palette'></i> Upload Original Template
            </button>
            <a href="https://www.canva.com" target="_blank" class="btn btn-canva" title="Open Canva to edit or create templates">
                <i class='bx bxl-sketch'></i> Open Canva
            </a>
            <button onclick="triggerQuickUpload()" class="btn btn-upload">
                <i class='bx bx-cloud-upload'></i> Upload Member Card
            </button>
            <button onclick="window.print()" class="btn btn-primary">
                <i class='bx bx-printer'></i> Print ID Card
            </button>
            <a href="verify.php?id=<?php echo $member['id']; ?>" class="btn btn-secondary" target="_blank">
                <i class='bx bx-check-shield'></i> Profile
            </a>
            <a href="dashboard.php" class="btn btn-secondary">
                <i class='bx bx-arrow-back'></i> Dashboard
            </a>
        </div>
    </div>

    <input type="file" id="quickIdUploadInput" accept="image/*" style="display: none;">

    <!-- Cards Preview Area -->
    <div class="cards-preview-wrap">

        <!-- 1. CANVA TEMPLATE FRONT ID CARD -->
        <div>
            <div class="card-block-title">
                <i class='bx bx-id-card'></i> Official Front ID Card (Canva Template)
            </div>
            
            <div class="canva-id-card" id="frontCanvaCard">
                <div class="canva-card-body">
                    <!-- Photo -->
                    <div class="canva-photo-box">
                        <?php 
                            $photoSrc = !empty($member['photo']) && file_exists($member['photo']) ? $member['photo'] : '';
                            if (empty($photoSrc)) {
                                $photoSrc = 'https://ui-avatars.com/api/?name=' . urlencode($member['full_name']) . '&size=250&background=0284c7&color=fff&bold=true';
                            }
                        ?>
                        <img src="<?php echo htmlspecialchars($photoSrc); ?>" alt="Photo">
                    </div>

                    <!-- Details Text -->
                    <div class="canva-info-box">
                        <div class="canva-info-row">
                            <span class="canva-info-label">Name.:</span>
                            <span class="canva-info-val"><?php echo htmlspecialchars($member['full_name']); ?></span>
                        </div>
                        <div class="canva-info-row">
                            <span class="canva-info-label">Desig.:</span>
                            <span class="canva-info-val"><?php echo htmlspecialchars($member['status']); ?></span>
                        </div>
                        <div class="canva-info-row">
                            <span class="canva-info-label">NIC No.:</span>
                            <span class="canva-info-val"><?php echo htmlspecialchars($member['nic_no'] ?: '-'); ?></span>
                        </div>
                        <?php if (!empty($member['dob'])): ?>
                        <div class="canva-info-row">
                            <span class="canva-info-label">D.O.B.:</span>
                            <span class="canva-info-val"><?php echo htmlspecialchars($member['dob']); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="canva-info-row">
                            <span class="canva-info-label">Ref. No.:</span>
                            <span class="canva-info-val"><?php echo htmlspecialchars($member['ref_no']); ?></span>
                        </div>
                        <div class="canva-info-row" style="align-items: flex-start;">
                            <span class="canva-info-label">Address.:</span>
                            <span class="canva-info-val"><?php echo htmlspecialchars($member['address'] ?: '-'); ?></span>
                        </div>
                    </div>

                    <!-- Live QR Code -->
                    <div class="canva-qr-box">
                        <div class="canva-qr-inner">
                            <div id="qrcodeCanva" style="width: 105px; height: 105px;"></div>
                        </div>
                        <div class="canva-qr-caption">SCAN TO VERIFY</div>
                    </div>
                </div>
            </div>

            <div style="margin-top: 12px; display: flex; gap: 10px;">
                <button onclick="downloadCard('frontCanvaCard', 'ID_Front_<?php echo htmlspecialchars($member['ref_no']); ?>.png')" class="btn btn-secondary">
                    <i class='bx bx-download'></i> Download Front Card (PNG)
                </button>
            </div>
        </div>

        <!-- 2. CANVA BACK ID CARD -->
        <div>
            <div class="card-block-title">
                <i class='bx bx-id-card'></i> Official Back ID Card
            </div>
            
            <div class="canva-back-card" id="backCanvaCard">
                <div class="back-strip">
                    <div class="back-strip-text">
                        HUMAN RIGHTS ORGANIZATION LANKA INTERNATIONAL HUMAN RIGHTS ORGANIZATION
                    </div>
                </div>

                <div class="back-card-content">
                    <div>
                        <div class="back-rule-top">
                            This card should be worn at all times when on duty. It is the property of<br>
                            <strong>HUMAN RIGHTS ORGANIZATION LANKA</strong>
                        </div>
                        <div class="back-rule-withdraw">
                            This card could be withdrawn by the management.
                        </div>

                        <div class="back-mid-row">
                            <div class="back-dates">
                                <div><strong>Date of Issue :</strong> <?php echo !empty($member['ic_issue_date']) ? date('d M Y', strtotime($member['ic_issue_date'])) : '30 Nov 2025'; ?></div>
                                <div><strong>Date of Expiry :</strong> <?php echo !empty($member['ic_exp_date']) ? date('d M Y', strtotime($member['ic_exp_date'])) : '30 Nov 2026'; ?></div>
                            </div>
                            <div class="back-sig-col">
                                <?php if (file_exists('assets/images/signature.png')): ?>
                                    <img src="assets/images/signature.png" class="back-sig-img" alt="Signature">
                                <?php endif; ?>
                                <div class="back-sig-name">Ven. Mathurata Dhamalankara</div>
                                <div class="back-sig-title">Chief Administration Director HROL</div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="back-footer-return">
                            If found, Please return to,<br>
                            <span class="org-title">HUMAN RIGHTS ORGANIZATION LANKA</span><br>
                            <strong>Head Office:</strong> No. 741/B, Lankaramaya, Sirimawo Bandaranayaka Mw., Grandpass, Colombo-14, Sri Lanka.<br>
                            <strong>Phone :</strong> +94 712 001527 | 112 321 425 &nbsp;&nbsp; <strong>Hotline:</strong> +94 70 234 0424<br>
                            <strong>Mail :</strong> hrolankaorganization@gmail.com
                        </div>

                        <div class="back-barcode-wrap">
                            <div class="back-barcode-lines"></div>
                            <span class="back-reg-text">Regd. No. G A 00263759</span>
                        </div>
                    </div>
                </div>
            </div>

            <div style="margin-top: 12px; display: flex; gap: 10px;">
                <button onclick="downloadCard('backCanvaCard', 'ID_Back_<?php echo htmlspecialchars($member['ref_no']); ?>.png')" class="btn btn-secondary">
                    <i class='bx bx-download'></i> Download Back Card (PNG)
                </button>
            </div>
        </div>

        <?php if ($hasUploadedCustomCard): ?>
        <!-- 3. OPTIONAL: SHOW UPLOADED FILE IF CUSTOM FILE WAS UPLOADED -->
        <div style="border-top: 1px dashed rgba(255,255,255,0.15); padding-top: 30px; width: 100%; text-align: center;">
            <div class="card-block-title" style="justify-content: center;">
                <i class='bx bx-image'></i> Previously Uploaded Custom Image
            </div>
            <img src="<?php echo htmlspecialchars($member['ic_image']); ?>" style="max-width: 600px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); border: 2px solid rgba(242,114,33,0.4);" alt="Custom Card">
        </div>
        <?php endif; ?>

    </div>
</div>

<!-- ==============================================
     MODAL: UPLOAD ORIGINAL BLANK ID CARD TEMPLATE
     ============================================== -->
<div class="modal-overlay" id="templateModalOverlay">
    <div class="modal-box">
        <div class="modal-header">
            <h2><i class='bx bx-palette' style="color: var(--primary-orange);"></i> Upload Original Blank Template</h2>
            <button class="modal-close" onclick="closeTemplateModal()">&times;</button>
        </div>
        <div class="modal-body">
            <p style="font-size: 0.85rem; color: #94a3b8; margin-bottom: 15px; line-height: 1.45;">
                Upload your blank Canva ID card background template (without member photo/name). All member cards in the system will automatically use this new template background!
            </p>

            <form id="templateUploadForm">
                <!-- 1. Front Template -->
                <div class="form-group-field">
                    <label><i class='bx bx-image-add'></i> 1. Front Blank Template (Canva JPG/PNG)</label>
                    <input type="file" id="frontTemplateInput" accept="image/*" class="file-custom-input">
                    <div class="template-preview-frame">
                        <img id="frontTemplatePreview" src="<?php echo $frontTemplatePath . '?v=' . $templateVersion; ?>" alt="Front Template Preview">
                    </div>
                </div>

                <!-- 2. Back Template -->
                <div class="form-group-field">
                    <label><i class='bx bx-image-add'></i> 2. Back Blank Template (Optional)</label>
                    <input type="file" id="backTemplateInput" accept="image/*" class="file-custom-input">
                    <div class="template-preview-frame" style="height: 100px;">
                        <img id="backTemplatePreview" src="assets/images/canva_back_template.jpg" onerror="this.style.display='none'; document.getElementById('backPlaceholder').style.display='block';" alt="Back Template Preview">
                        <span id="backPlaceholder" style="display: none; color: #64748b; font-size: 0.8rem;">No custom back template uploaded</span>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 15px;">
                    <button type="button" class="btn btn-secondary" onclick="closeTemplateModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveTemplateBtn">
                        <i class='bx bx-check'></i> Save & Apply Template
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const memberId = <?php echo (int)($member ? $member['id'] : 0); ?>;

    // Initialize QR Code directly onto the Canva Card
    document.addEventListener("DOMContentLoaded", function() {
        const verifyUrl = "<?php echo $verifyUrl; ?>";
        const qrEl = document.getElementById("qrcodeCanva");
        if (qrEl) {
            new QRCode(qrEl, {
                text: verifyUrl,
                width: 105,
                height: 105,
                colorDark : "#000000",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.M
            });
        }
    });

    // Template Modal functions
    function openTemplateModal() {
        document.getElementById('templateModalOverlay').classList.add('active');
    }

    function closeTemplateModal() {
        document.getElementById('templateModalOverlay').classList.remove('active');
    }

    // Close modal when clicking on backdrop
    document.getElementById('templateModalOverlay').addEventListener('click', function(e) {
        if (e.target === this) closeTemplateModal();
    });

    // Live preview for front template input
    document.getElementById('frontTemplateInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                document.getElementById('frontTemplatePreview').src = evt.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Live preview for back template input
    document.getElementById('backTemplateInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(evt) {
                const backImg = document.getElementById('backTemplatePreview');
                backImg.src = evt.target.result;
                backImg.style.display = 'block';
                document.getElementById('backPlaceholder').style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });

    // Save and upload template
    document.getElementById('templateUploadForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const frontFile = document.getElementById('frontTemplateInput').files[0];
        const backFile = document.getElementById('backTemplateInput').files[0];

        if (!frontFile && !backFile) {
            alert('Please select at least one template image to upload.');
            return;
        }

        const btn = document.getElementById('saveTemplateBtn');
        btn.disabled = true;
        btn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Uploading...";

        const formData = new FormData();
        if (frontFile) formData.append('front_template', frontFile);
        if (backFile) formData.append('back_template', backFile);

        try {
            const res = await fetch('api/upload_template.php', {
                method: 'POST',
                body: formData
            });
            const result = await res.json();

            if (result.success) {
                alert(result.message + " All cards now use this updated template.");
                window.location.reload();
            } else {
                alert('Upload error: ' + (result.message || 'Unknown error'));
            }
        } catch (err) {
            console.error(err);
            alert('Network error while uploading template.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = "<i class='bx bx-check'></i> Save & Apply Template";
        }
    });

    // Quick Member ID Card Upload
    function triggerQuickUpload() {
        document.getElementById('quickIdUploadInput').click();
    }

    document.getElementById('quickIdUploadInput').addEventListener('change', async function(e) {
        const file = e.target.files[0];
        if (!file || !memberId) return;

        const formData = new FormData();
        formData.append('member_id', memberId);
        formData.append('type', 'ic_image');
        formData.append('image', file);

        try {
            const btn = document.querySelector('.btn-upload');
            if (btn) btn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Uploading...";

            const res = await fetch('api/upload_member_image.php', {
                method: 'POST',
                body: formData
            });
            const result = await res.json();

            if (result.success) {
                alert("ID Card image uploaded successfully! Reloading...");
                window.location.reload();
            } else {
                alert("Upload failed: " + (result.message || 'Error'));
                if (btn) btn.innerHTML = "<i class='bx bx-cloud-upload'></i> Upload Member Card";
            }
        } catch (err) {
            console.error(err);
            alert("Network error during upload");
        }
    });

    // Download card as PNG
    function downloadCard(elementId, filename) {
        const card = document.getElementById(elementId);
        html2canvas(card, {
            scale: 2,
            useCORS: true
        }).then(canvas => {
            const link = document.createElement('a');
            link.download = filename;
            link.href = canvas.toDataURL('image/png');
            link.click();
        });
    }
</script>

</body>
</html>
