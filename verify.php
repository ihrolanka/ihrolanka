<?php
include_once 'config/db.php';

$member = null;
$identifier = '';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $member = $result->fetch_assoc();
    }
} elseif (isset($_GET['ref'])) {
    $ref = trim($_GET['ref']);
    $stmt = $conn->prepare("SELECT * FROM members WHERE ref_no = ?");
    $stmt->bind_param("s", $ref);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $member = $result->fetch_assoc();
    }
}

// Fallback to latest or Rathnayake if neither supplied
if (!$member) {
    $res = $conn->query("SELECT * FROM members WHERE full_name LIKE '%Rathnayake%' LIMIT 1");
    if ($res && $res->num_rows > 0) {
        $member = $res->fetch_assoc();
    }
}

$titleProfile = "OFFICIAL MEMBER PROFILE";
if ($member && stripos($member['status'], 'Director') !== false) {
    $titleProfile = "OFFICIAL DIRECTOR PROFILE";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $member ? htmlspecialchars($member['full_name']) : 'Verification'; ?> - IHRO Lanka</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;900&family=Inter:wght@400;500;600;700;800&family=Outfit:wght@500;700;800&display=swap" rel="stylesheet">
    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --primary: #f97316;
            --primary-dark: #ea580c;
            --navy-dark: #0f172a;
            --navy-card: #1e293b;
            --accent-blue: #0284c7;
            --verified-green: #10b981;
            --text-light: #f8fafc;
            --text-muted: #94a3b8;
            --border-glass: rgba(255, 255, 255, 0.12);
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', -apple-system, sans-serif;
        }
        body {
            background-color: var(--navy-dark);
            color: var(--text-light);
            min-height: 100vh;
            padding: 20px 12px;
            background-image: 
                radial-gradient(circle at top right, rgba(249, 115, 22, 0.15), transparent 45%),
                radial-gradient(circle at bottom left, rgba(2, 132, 199, 0.15), transparent 45%);
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }
        .container {
            width: 100%;
            max-width: 680px;
            margin: 0 auto;
        }
        .cert-card {
            background: rgba(30, 41, 59, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-glass);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(249, 115, 22, 0.2);
            overflow: hidden;
            position: relative;
        }
        /* Top security badge ribbon */
        .security-ribbon {
            background: linear-gradient(90deg, #f97316, #0284c7);
            color: white;
            padding: 8px 16px;
            text-align: center;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .header-section {
            padding: 30px 24px 20px;
            text-align: center;
            border-bottom: 1px solid var(--border-glass);
            position: relative;
        }
        .logo-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 15px;
        }
        .logo-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
            box-shadow: 0 0 20px rgba(249, 115, 22, 0.35);
        }
        .org-heading {
            font-family: 'Cinzel', serif;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: #ffffff;
            line-height: 1.3;
            margin-bottom: 6px;
        }
        .multilingual-sub {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin-bottom: 10px;
            line-height: 1.4;
        }
        .profile-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #34d399;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-top: 5px;
        }
        .profile-badge-pill i {
            font-size: 1.1rem;
        }
        .badge-director {
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.2), rgba(234, 88, 12, 0.1));
            border-color: rgba(249, 115, 22, 0.5);
            color: #fb923c;
        }
        .card-body {
            padding: 28px 24px;
        }
        /* Member Identity Hero */
        .member-hero {
            display: flex;
            align-items: center;
            gap: 20px;
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid var(--border-glass);
            border-radius: 18px;
            padding: 20px;
            margin-bottom: 25px;
        }
        .member-photo-frame {
            position: relative;
            flex-shrink: 0;
        }
        .member-photo {
            width: 105px;
            height: 125px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid var(--primary);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
            background: #334155;
            display: block;
        }
        .verified-seal {
            position: absolute;
            bottom: -6px;
            right: -6px;
            background: var(--verified-green);
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            border: 2px solid #0f172a;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        }
        .member-hero-info h2 {
            font-size: 1.35rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 6px;
            line-height: 1.25;
        }
        .member-hero-info .desig-tag {
            color: var(--primary);
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 10px;
            display: inline-block;
        }
        .member-hero-info .ref-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(2, 132, 199, 0.2);
            color: #38bdf8;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            font-family: monospace;
        }

        /* Detail List */
        .section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 14px;
            padding-bottom: 6px;
            border-bottom: 1px dashed rgba(249, 115, 22, 0.3);
        }
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            margin-bottom: 25px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 10px 14px;
            background: rgba(15, 23, 42, 0.45);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 0.92rem;
        }
        .detail-label {
            color: var(--text-muted);
            font-weight: 500;
            min-width: 120px;
        }
        .detail-value {
            color: var(--text-light);
            font-weight: 600;
            text-align: right;
            word-break: break-word;
        }

        /* Official Statement Box */
        .statement-box {
            background: rgba(2, 132, 199, 0.1);
            border-left: 4px solid var(--accent-blue);
            border-radius: 0 12px 12px 0;
            padding: 16px 18px;
            margin-bottom: 25px;
        }
        .statement-box p {
            font-size: 0.88rem;
            line-height: 1.55;
            color: #e2e8f0;
            margin-bottom: 8px;
        }
        .statement-box p:last-child {
            margin-bottom: 0;
        }
        .motto-quote {
            text-align: center;
            font-style: italic;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--primary);
            margin: 20px 0;
            letter-spacing: 0.5px;
        }

        /* Action Buttons */
        .action-bar {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid var(--border-glass);
        }
        .btn-act {
            flex: 1;
            min-width: 150px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 12px;
            font-size: 0.92rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #ffffff;
            box-shadow: 0 8px 16px rgba(249, 115, 22, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px rgba(249, 115, 22, 0.4);
        }
        .btn-outline {
            background: rgba(15, 23, 42, 0.6);
            color: var(--text-light);
            border: 1px solid var(--border-glass);
        }
        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .footer-note {
            text-align: center;
            font-size: 0.78rem;
            color: var(--text-muted);
            margin-top: 18px;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px 6px;
            }
            .cert-card {
                padding: 22px 14px;
                border-radius: 20px;
            }
            .member-hero {
                flex-direction: column;
                text-align: center;
                gap: 14px;
            }
            .avatar-frame {
                margin: 0 auto;
                width: 110px;
                height: 135px;
            }
            .detail-row {
                flex-direction: column;
                gap: 4px;
                padding: 8px 0;
            }
            .detail-value {
                text-align: left;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="cert-card">
        <!-- Security Ribbon -->
        <div class="security-ribbon">
            <i class='bx bxs-shield-check'></i> Official Digital Verification Profile • Secured
        </div>

        <!-- Header -->
        <div class="header-section">
            <div class="logo-wrap">
                <img src="assets/images/logo.jpg" alt="IHRO Logo" class="logo-img" onerror="this.src='https://ui-avatars.com/api/?name=IHRO&background=f97316&color=fff'">
            </div>
            <h1 class="org-heading">INTERNATIONAL HUMAN RIGHTS ORGANIZATION LANKA (HROL)</h1>
            <p class="multilingual-sub">
                මානව හිමිකම් සංවිධානය ලංකා • மனித உரிமைகள் அமைப்பு இலங்கை
            </p>
            <div class="profile-badge-pill <?php echo (stripos($titleProfile, 'DIRECTOR') !== false) ? 'badge-director' : ''; ?>">
                <i class='bx bxs-check-shield'></i> <?php echo $titleProfile; ?>
            </div>
        </div>

        <!-- Body -->
        <div class="card-body">
            <?php if ($member): ?>
                <!-- Member Hero -->
                <div class="member-hero">
                    <div class="member-photo-frame">
                        <?php 
                            $photoSrc = !empty($member['photo']) && file_exists($member['photo']) ? $member['photo'] : '';
                            if (empty($photoSrc)) {
                                $photoSrc = 'https://ui-avatars.com/api/?name=' . urlencode($member['full_name']) . '&size=200&background=0284c7&color=fff&bold=true';
                            }
                        ?>
                        <img src="<?php echo htmlspecialchars($photoSrc); ?>" alt="<?php echo htmlspecialchars($member['full_name']); ?>" class="member-photo">
                        <div class="verified-seal" title="Verified Member">
                            <i class='bx bx-check'></i>
                        </div>
                    </div>
                    <div class="member-hero-info">
                        <h2><?php echo htmlspecialchars($member['full_name']); ?></h2>
                        <span class="desig-tag"><?php echo htmlspecialchars($member['status']); ?></span>
                        <div>
                            <span class="ref-tag"><i class='bx bx-barcode'></i> <?php echo htmlspecialchars($member['ref_no']); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Profile Particulars -->
                <div class="section-title">
                    <i class='bx bx-id-card'></i> Member Information
                </div>
                <div class="detail-grid">
                    <div class="detail-row">
                        <span class="detail-label">Name</span>
                        <span class="detail-value"><?php echo htmlspecialchars($member['full_name']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Designation</span>
                        <span class="detail-value"><?php echo htmlspecialchars($member['status']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Organization</span>
                        <span class="detail-value">Human Rights Organization Lanka</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Reference Number</span>
                        <span class="detail-value" style="color: #38bdf8; font-family: monospace;"><?php echo htmlspecialchars($member['ref_no']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">NIC Number</span>
                        <span class="detail-value"><?php echo htmlspecialchars($member['nic_no'] ?: '-'); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Address</span>
                        <span class="detail-value"><?php echo htmlspecialchars($member['address'] ?: '-'); ?></span>
                    </div>
                    <?php if (!empty($member['contact_no'])): ?>
                    <div class="detail-row">
                        <span class="detail-label">Contact No</span>
                        <span class="detail-value"><?php echo htmlspecialchars($member['contact_no']); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($member['dob'])): ?>
                    <div class="detail-row">
                        <span class="detail-label">Date of Birth</span>
                        <span class="detail-value"><?php echo htmlspecialchars($member['dob']); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($member['ic_issue_date'])): ?>
                    <div class="detail-row">
                        <span class="detail-label">Date of Issue</span>
                        <span class="detail-value"><?php echo date('d M Y', strtotime($member['ic_issue_date'])); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($member['ic_exp_date'])): ?>
                    <div class="detail-row">
                        <span class="detail-label">Date of Expiry</span>
                        <span class="detail-value"><?php echo date('d M Y', strtotime($member['ic_exp_date'])); ?></span>
                    </div>
                    <?php endif; ?>
                </div>

                <?php
                    $vipPassVal = trim($member['vip_pass'] ?? '');
                    $hasVipPass = !empty($vipPassVal) && stripos($vipPassVal, 'no') !== 0 && stripos($vipPassVal, 'not') !== 0;
                    if ($hasVipPass):
                ?>
                <!-- VIP Pass & Vehicle Authorization -->
                <div class="section-title">
                    <i class='bx bxs-car'></i> VIP Pass &amp; Vehicle Authorization
                </div>
                <div class="detail-grid" style="border-color: rgba(249, 115, 22, 0.35); background: rgba(249, 115, 22, 0.06);">
                    <div class="detail-row">
                        <span class="detail-label">VIP Pass Status</span>
                        <span class="detail-value" style="color: #10b981; font-weight: 800;">
                            <i class='bx bxs-badge-check'></i> <?php echo htmlspecialchars(strtoupper($vipPassVal)); ?>
                        </span>
                    </div>
                    <?php if (!empty($member['driving_licence_no'])): ?>
                    <div class="detail-row">
                        <span class="detail-label">Driving Licence No</span>
                        <span class="detail-value" style="color: #38bdf8; font-family: monospace; font-weight: 700;">
                            <?php echo htmlspecialchars($member['driving_licence_no']); ?>
                        </span>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($member['vehicle_no'])): ?>
                    <div class="detail-row">
                        <span class="detail-label">Vehicle Number</span>
                        <span class="detail-value" style="color: #f97316; font-family: monospace; font-weight: 800;">
                            <?php echo htmlspecialchars($member['vehicle_no']); ?>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Organization Particulars -->
                <div class="section-title">
                    <i class='bx bx-buildings'></i> Organization Details
                </div>
                <div class="detail-grid">
                    <div class="detail-row">
                        <span class="detail-label">Organization Name</span>
                        <span class="detail-value">Human Rights Organization Lanka (HROL)</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Motto</span>
                        <span class="detail-value" style="color: var(--primary);">"Respect Rights Womb To Tomb"</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Registration Number</span>
                        <span class="detail-value" style="font-weight: 700; color: #38bdf8;">G A 00263759</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Head Office</span>
                        <span class="detail-value">No. 741/B, Lankaramaya, Sirimawo Bandaranayaka Mawatha, Grandpass, Colombo 14, Sri Lanka.</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Telephone</span>
                        <span class="detail-value">+94 712 001527 / +94 11 2321425</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Hotline</span>
                        <span class="detail-value">+94 70 234 0424</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email</span>
                        <span class="detail-value">hrolankaorganization@gmail.com</span>
                    </div>
                </div>

                <!-- Official Identification Notice -->
                <div class="section-title">
                    <i class='bx bx-award'></i> Official Identification
                </div>
                <div class="statement-box">
                    <p>
                        <strong>This profile identifies <?php echo htmlspecialchars($member['full_name']); ?> as the <?php echo htmlspecialchars($member['status']); ?> under the Human Rights Organization Lanka.</strong>
                    </p>
                    <p style="color: var(--text-muted); font-size: 0.82rem;">
                        This identification is subject to verification and confirmation by the organization's authorized management.
                    </p>
                </div>

                <div class="motto-quote">
                    "Respect Rights Womb To Tomb"
                </div>

                <?php if (!empty($member['ic_image']) && file_exists($member['ic_image'])): ?>
                <!-- Uploaded ID Card Section -->
                <div class="section-title">
                    <i class='bx bx-id-card'></i> Official Identification Card
                </div>
                <div style="background: rgba(15, 23, 42, 0.6); padding: 14px; border-radius: 14px; border: 1px solid var(--border-glass); margin-bottom: 25px; text-align: center;">
                    <img src="<?php echo htmlspecialchars($member['ic_image']); ?>" alt="Official ID Card" style="max-width: 100%; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); display: block; margin: 0 auto; border: 1px solid rgba(249,115,22,0.3);">
                </div>
                <?php endif; ?>

            <?php else: ?>
                <div style="text-align: center; padding: 40px 10px;">
                    <i class='bx bx-error-circle' style="font-size: 4rem; color: #ef4444; margin-bottom: 15px;"></i>
                    <h2 style="margin-bottom: 10px;">Member Not Found</h2>
                    <p style="color: var(--text-muted); margin-bottom: 20px;">
                        The requested verification record could not be found. Please verify the Reference Number or QR Code.
                    </p>
                    <a href="index.php" class="btn-act btn-primary" style="display: inline-flex;">Go to Official Homepage</a>
                </div>
            <?php endif; ?>

            <div class="footer-note">
                © <?php echo date('Y'); ?> Human Rights Organization Lanka (HROL) • Regd. No. G A 00263759
            </div>
        </div>
    </div>
</div>

</body>
</html>
