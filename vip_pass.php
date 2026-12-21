<?php
require_once 'auth.php';
check_admin_auth();
include_once 'config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die("Invalid Member ID.");
}

$sql = "SELECT * FROM members WHERE id = $id LIMIT 1";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    die("Member not found.");
}

$member = $result->fetch_assoc();

// Format dates
$dobFormatted = !empty($member['dob']) ? date('Y. m. d', strtotime($member['dob'])) : '-';
$issueFormatted = !empty($member['date_of_issue']) ? date('d M Y', strtotime($member['date_of_issue'])) : date('d M Y');
$expiryFormatted = !empty($member['date_of_expiry']) ? date('d M Y', strtotime($member['date_of_expiry'])) : date('d M Y', strtotime('+1 year'));

// QR Code verification URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseDir = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
$verifyUrl = $protocol . "://" . $host . $baseDir . "/verify.php?id=" . $member['id'];

$photoSrc = !empty($member['photo']) && file_exists($member['photo']) ? $member['photo'] : '';
if (empty($photoSrc)) {
    $photoSrc = 'https://ui-avatars.com/api/?name=' . urlencode($member['full_name']) . '&size=250&background=0284c7&color=fff&bold=true';
}
$refSlug = preg_replace('/[^A-Za-z0-9_-]/', '_', $member['ref_no'] ?? 'HROL');
$vipFrontTemplate = 'assets/images/vip_front_template.jpg';
$hasVipFrontTemplate = file_exists($vipFrontTemplate);
$vipFrontVer = $hasVipFrontTemplate ? filemtime($vipFrontTemplate) : 0;

$vipBackTemplate = 'assets/images/vip_back_template.jpg';
$hasVipBackTemplate = file_exists($vipBackTemplate);
$vipBackVer = $hasVipBackTemplate ? filemtime($vipBackTemplate) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIP Pass - <?php echo htmlspecialchars($member['full_name']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&family=Noto+Sans+Sinhala:wght@700;900&family=Noto+Sans+Tamil:wght@700;900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <script src="assets/js/qrcode.min.js"></script>
    <script src="assets/js/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0f172a;
            color: #f8fafc;
            min-height: 100vh;
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .toolbar {
            width: 100%;
            max-width: 1060px;
            background: rgba(30, 41, 59, 0.85);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 14px;
            padding: 16px 20px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
        }
        .toolbar-title h1 { font-size: 1.15rem; font-weight: 800; }
        .toolbar-title p { font-size: 0.85rem; color: #94a3b8; }
        .toolbar-actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 16px; border-radius: 8px; font-weight: 600;
            font-size: 0.88rem; cursor: pointer; border: none; text-decoration: none;
            transition: all 0.2s;
        }
        .btn-primary { background: linear-gradient(135deg, #10b981, #059669); color: #fff; }
        .btn-secondary { background: rgba(255,255,255,0.1); color: #fff; border: 1px solid rgba(255,255,255,0.15); }
        .btn-orange { background: #f27221; color: #fff; }
        .btn:hover { opacity: 0.92; transform: translateY(-1px); }

        .extra-inputs {
            width: 100%;
            max-width: 1060px;
            background: rgba(30, 41, 59, 0.75);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 14px 20px;
            margin-bottom: 24px;
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: flex-end;
        }
        .input-group { display: flex; flex-direction: column; gap: 5px; flex: 1; min-width: 200px; }
        .input-group label { font-size: 0.8rem; color: #cbd5e1; font-weight: 600; }
        .input-group input {
            padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2);
            background: rgba(15, 23, 42, 0.8); color: #fff; font-size: 0.9rem;
        }

        .cards-wrap {
            display: flex;
            flex-direction: column;
            gap: 32px;
            align-items: center;
            width: 100%;
        }
        .card-section-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #94a3b8;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 900px;
            max-width: 100%;
        }

        /* VIP PASS FRONT (900 x 380 px landscape banner ratio matching PDF) */
        .vip-front-card {
            width: 900px;
            height: 380px;
            background: #ffffff;
            color: #000000;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0,0,0,0.45);
            display: flex;
        }
        .vip-strip-orange {
            width: 30px;
            height: 100%;
            background: #f27221;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .vip-strip-blue {
            width: 26px;
            height: 100%;
            background: #4fa3d9;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .strip-text-vertical {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.8px;
            white-space: nowrap;
        }
        .vip-strip-orange .strip-text-vertical { color: #000000; }
        .vip-strip-blue .strip-text-vertical { color: #ffffff; }

        .vip-front-body {
            flex: 1;
            padding: 10px 18px 12px 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .vip-front-header {
            text-align: center;
            position: relative;
        }
        .vip-org-en {
            color: #0047ab;
            font-size: 24px;
            font-weight: 900;
            line-height: 1.05;
            letter-spacing: 0.5px;
        }
        .vip-org-si {
            color: #b91c1c;
            font-family: 'Noto Sans Sinhala', sans-serif;
            font-size: 17px;
            font-weight: 900;
            margin-top: 2px;
        }
        .vip-org-ta {
            color: #b91c1c;
            font-family: 'Noto Sans Tamil', sans-serif;
            font-size: 13px;
            font-weight: 800;
        }
        .vip-org-sub {
            color: #b91c1c;
            font-size: 15px;
            font-weight: 900;
            letter-spacing: 0.5px;
        }
        .vip-motto {
            color: #000;
            font-size: 12px;
            font-weight: 800;
            margin-top: 1px;
        }
        .vip-disclaimer {
            color: #000;
            font-size: 9.5px;
            font-weight: 700;
            margin-top: 1px;
        }

        .vip-front-details-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 14px;
            margin-top: 6px;
        }
        .vip-photo-box {
            width: 112px;
            height: 138px;
            border: 1.5px solid #1e293b;
            overflow: hidden;
            flex-shrink: 0;
            background: #e2e8f0;
        }
        .vip-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .vip-left-info {
            flex: 1.25;
            font-size: 12.5px;
            font-weight: 800;
            line-height: 1.38;
            color: #000;
        }
        .vip-right-info {
            flex: 1;
            font-size: 12.5px;
            font-weight: 800;
            line-height: 1.55;
            color: #000;
            text-align: right;
            padding-right: 6px;
        }
        .vip-qr-box {
            width: 124px;
            height: 124px;
            border: 1.5px solid #000;
            padding: 4px;
            background: #fff;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* VIP PASS BACK (900 x 380 px) */
        .vip-back-card {
            width: 900px;
            height: 380px;
            background: #ffffff;
            color: #000000;
            border: 5px solid #ef4444;
            border-radius: 34px;
            padding: 16px 36px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 20px 50px rgba(0,0,0,0.45);
            text-align: center;
        }
        .vip-back-top-title {
            color: #0047ab;
            font-size: 24px;
            font-weight: 900;
            line-height: 1.1;
        }
        .vip-badge {
            background: #0056b3;
            color: #ffffff;
            font-size: 38px;
            font-weight: 900;
            padding: 8px 46px;
            border-radius: 16px;
            letter-spacing: 2px;
            -webkit-text-stroke: 1.5px #ef4444;
            margin: 4px 0;
        }
        .vip-regd {
            font-size: 13px;
            font-weight: 900;
            color: #000;
        }
        .vip-hotline {
            background: #a52a2a;
            color: #ffffff;
            font-size: 18px;
            font-weight: 900;
            padding: 6px 48px;
            border-radius: 10px;
            letter-spacing: 1px;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .toolbar, .extra-inputs, .card-section-title { display: none !important; }
            .vip-front-card, .vip-back-card { box-shadow: none; page-break-inside: avoid; margin-bottom: 20px; }
        }
    </style>
</head>
<body>

    <div class="toolbar">
        <div class="toolbar-title">
            <h1>VIP Pass / Car Pass</h1>
            <p><?php echo htmlspecialchars($member['full_name']); ?> • Ref: <?php echo htmlspecialchars($member['ref_no'] ?: '-'); ?></p>
        </div>
        <div class="toolbar-actions">
            <button onclick="document.getElementById('vipFrontTplInput').click()" class="btn btn-secondary" style="background: rgba(242, 114, 33, 0.2); border: 1px solid rgba(242, 114, 33, 0.45); color: #fdba74;">
                <i class='bx bx-upload'></i> Upload Front Template
            </button>
            <button onclick="document.getElementById('vipBackTplInput').click()" class="btn btn-secondary" style="background: rgba(168, 85, 247, 0.2); border: 1px solid rgba(168, 85, 247, 0.45); color: #d8b4fe;">
                <i class='bx bx-upload'></i> Upload Back Template
            </button>
            <input type="file" id="vipFrontTplInput" accept="image/*" style="display:none" onchange="uploadVipTemplate('vip_front_template', this)">
            <input type="file" id="vipBackTplInput" accept="image/*" style="display:none" onchange="uploadVipTemplate('vip_back_template', this)">
            <button onclick="downloadBothVipPdf()" class="btn btn-primary">
                <i class='bx bx-download'></i> Download Front &amp; Back (PDF)
            </button>
            <button onclick="window.print()" class="btn btn-orange">
                <i class='bx bx-printer'></i> Print VIP Pass
            </button>
            <a href="id_card.php?id=<?php echo $member['id']; ?>" class="btn btn-secondary">
                <i class='bx bx-id-card'></i> ID Card
            </a>
            <a href="dashboard.php" class="btn btn-secondary">
                <i class='bx bx-arrow-back'></i> Dashboard
            </a>
        </div>
    </div>

    <div class="extra-inputs">
        <div class="input-group">
            <label for="ndlInput">N.D.L No. (Driving License)</label>
            <input type="text" id="ndlInput" placeholder="e.g. A020746216" oninput="document.getElementById('ndlDisplay').textContent = this.value || '-'">
        </div>
        <div class="input-group">
            <label for="vnoInput">V. No. (Vehicle No.)</label>
            <input type="text" id="vnoInput" placeholder="e.g. EP CAD 3581" oninput="document.getElementById('vnoDisplay').textContent = this.value || '-'">
        </div>
    </div>

    <div class="cards-wrap">
        <div>
            <div class="card-section-title">
                <span><i class='bx bx-car'></i> VIP Pass — Front</span>
                <button onclick="downloadSingleVipPdf('vipFrontCard', 'VIP_Pass_Front_<?php echo $refSlug; ?>.pdf')" class="btn btn-secondary" style="padding: 5px 12px; font-size: 0.8rem;">
                    <i class='bx bx-download'></i> Download Front (PDF)
                </button>
            </div>
            <div class="vip-front-card" id="vipFrontCard">
                <?php if ($hasVipFrontTemplate): ?>
                    <img src="<?php echo $vipFrontTemplate . '?v=' . $vipFrontVer; ?>" alt="VIP Front Template" style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; z-index:0;">
                    <div class="vip-front-body" style="position:relative; z-index:1; justify-content:flex-end; padding-left:74px;">
                <?php else: ?>
                <div class="vip-strip-orange">
                    <span class="strip-text-vertical">HUMAN RIGHTS ORGANIZATION LANKA</span>
                </div>
                <div class="vip-strip-blue">
                    <span class="strip-text-vertical">INTERNATIONAL HUMAN RIGHTS ORGANIZATION</span>
                </div>
                <div class="vip-front-body">
                    <div class="vip-front-header">
                        <div class="vip-org-en">INTERNATIONAL HUMAN RIGHTS<br>ORGANIZATION</div>
                        <div class="vip-org-si">මානව හිමිකම් සංවිධානය ලංකා</div>
                        <div class="vip-org-ta">மனித உரிமைகள் அமைப்பு இலங்கை</div>
                        <div class="vip-org-sub">HUMAN RIGHTS ORGANIZATION LANKA</div>
                        <div class="vip-motto">“Respect Rights Womb To Tomb”</div>
                        <div class="vip-disclaimer">This Car Pass Could Be Withdrawen By The Management</div>
                    </div>
                <?php endif; ?>

                    <div class="vip-front-details-row">
                        <div class="vip-photo-box">
                            <img src="<?php echo htmlspecialchars($photoSrc); ?>" alt="Member Photo">
                        </div>
                        <div class="vip-left-info">
                            <div>Name : <?php echo htmlspecialchars($member['full_name']); ?></div>
                            <div>Desig. : <?php echo htmlspecialchars($member['status']); ?></div>
                            <div>NIC No.: <?php echo htmlspecialchars($member['nic_no'] ?: '-'); ?></div>
                            <div>Ref. No.: <?php echo htmlspecialchars($member['ref_no'] ?: '-'); ?></div>
                            <div>DOB.: <?php echo htmlspecialchars($dobFormatted); ?></div>
                            <div>Address: <?php echo nl2br(htmlspecialchars($member['address'] ?: '-')); ?></div>
                        </div>
                        <div class="vip-right-info">
                            <div>N.D.L No.: <span id="ndlDisplay">-</span></div>
                            <div>V. No.: <span id="vnoDisplay">-</span></div>
                            <div style="margin-top: 10px;">Date of Issue : <?php echo htmlspecialchars($issueFormatted); ?></div>
                            <div>Date of Expiry : <?php echo htmlspecialchars($expiryFormatted); ?></div>
                        </div>
                        <div class="vip-qr-box" id="vipQrCode"></div>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="card-section-title">
                <span><i class='bx bx-badge-check'></i> VIP Pass — Back</span>
                <button onclick="downloadSingleVipPdf('vipBackCard', 'VIP_Pass_Back_<?php echo $refSlug; ?>.pdf')" class="btn btn-secondary" style="padding: 5px 12px; font-size: 0.8rem;">
                    <i class='bx bx-download'></i> Download Back (PDF)
                </button>
            </div>
            <div class="vip-back-card" id="vipBackCard" <?php if ($hasVipBackTemplate) echo 'style="border:none; padding:0; overflow:hidden;"'; ?>>
                <?php if ($hasVipBackTemplate): ?>
                    <img src="<?php echo $vipBackTemplate . '?v=' . $vipBackVer; ?>" alt="VIP Back Template" style="width:100%; height:100%; object-fit:cover;">
                <?php else: ?>
                <div class="vip-back-top-title">INTERNATIONAL HUMAN RIGHTS<br>ORGANIZATION</div>
                <div class="vip-badge">VIP PASS</div>
                <div class="vip-regd">Regd. No. G A 00263759</div>
                <div>
                    <div class="vip-org-si" style="font-size: 20px;">මානව හිමිකම් සංවිධානය ලංකා</div>
                    <div class="vip-org-ta" style="font-size: 16px;">மனித உரிமைகள் அமைப்பு இலங்கை</div>
                    <div class="vip-org-sub" style="font-size: 18px;">HUMAN RIGHTS ORGANIZATION LANKA</div>
                    <div class="vip-motto" style="font-size: 14px;">“Respect Rights Womb To Tomb”</div>
                </div>
                <div class="vip-hotline">HOTLINE : 0702340424</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            new QRCode(document.getElementById('vipQrCode'), {
                text: "<?php echo $verifyUrl; ?>",
                width: 112,
                height: 112,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });
        });

        async function renderVipCard(elementId) {
            const el = document.getElementById(elementId);
            const canvas = await html2canvas(el, {
                scale: 3,
                useCORS: true,
                backgroundColor: '#ffffff'
            });
            return canvas.toDataURL('image/jpeg', 1.0);
        }

        async function downloadSingleVipPdf(elementId, filename) {
            const imgData = await renderVipCard(elementId);
            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF({
                orientation: 'landscape',
                unit: 'in',
                format: [9.0, 3.8]
            });
            pdf.addImage(imgData, 'JPEG', 0, 0, 9.0, 3.8);
            pdf.save(filename);
        }

        async function downloadBothVipPdf() {
            const [frontImg, backImg] = await Promise.all([
                renderVipCard('vipFrontCard'),
                renderVipCard('vipBackCard')
            ]);
            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF({
                orientation: 'landscape',
                unit: 'in',
                format: [9.0, 3.8]
            });
            pdf.addImage(frontImg, 'JPEG', 0, 0, 9.0, 3.8);
            pdf.addPage([9.0, 3.8], 'landscape');
            pdf.addImage(backImg, 'JPEG', 0, 0, 9.0, 3.8);
            pdf.save('VIP_Pass_<?php echo $refSlug; ?>.pdf');
        }

        async function uploadVipTemplate(fieldName, inputEl) {
            if (!inputEl.files || !inputEl.files[0]) return;
            const fd = new FormData();
            fd.append(fieldName, inputEl.files[0]);
            try {
                const res = await fetch('api/upload_template.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Failed to upload template');
                }
            } catch (err) {
                alert('Error uploading template');
            }
        }
    </script>
</body>
</html>
