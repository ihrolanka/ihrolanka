<?php
require_once 'auth.php';
check_admin_auth();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IHRO Lanka - Member Management & ID Generator</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- BoxIcons for Icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- QRCode JS -->
    <script src="assets/js/qrcode.min.js"></script>
    <style>
        .thumb-avatar {
            width: 36px;
            height: 42px;
            border-radius: 6px;
            object-fit: cover;
            border: 1px solid var(--border);
            vertical-align: middle;
            background: #1e293b;
        }
        .btn-card-action {
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-id-card {
            background: rgba(249, 115, 22, 0.15);
            color: #f97316;
            border: 1px solid rgba(249, 115, 22, 0.3);
        }
        .btn-id-card:hover {
            background: #f97316;
            color: #fff;
        }
        .btn-verify-view {
            background: rgba(2, 132, 199, 0.15);
            color: #38bdf8;
            border: 1px solid rgba(2, 132, 199, 0.3);
        }
        .btn-verify-view:hover {
            background: #0284c7;
            color: #fff;
        }
        .btn-upload-pic {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        .btn-upload-pic:hover {
            background: #10b981;
            color: #fff;
        }
        .img-preview-box {
            width: 100px;
            height: 120px;
            border: 2px dashed rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: rgba(15, 23, 42, 0.6);
            margin-top: 8px;
        }
        .img-preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo-details">
                <i class='bx bx-globe icon' style="color: var(--accent);"></i>
                <div class="logo_name" style="font-size: 18px;">IHRO Lanka</div>
            </div>
            <ul class="nav-list">
                <li>
                    <a href="index.php">
                        <i class='bx bx-home'></i>
                        <span class="links_name">Home</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="active" onclick="location.reload()">
                        <i class='bx bx-grid-alt'></i>
                        <span class="links_name">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="#" id="openAddModalBtn">
                        <i class='bx bx-user-plus'></i>
                        <span class="links_name">Add Member</span>
                    </a>
                </li>
                <li>
                    <a href="whatsapp_dashboard.php">
                        <i class='bx bxl-whatsapp' style="color: #25D366;"></i>
                        <span class="links_name">WhatsApp SaaS</span>
                    </a>
                </li>
                <li>
                    <a href="id_card.php" target="_blank">
                        <i class='bx bx-id-card'></i>
                        <span class="links_name">ID Generator</span>
                    </a>
                </li>
                <li>
                    <a href="verify.php" target="_blank">
                        <i class='bx bx-check-shield'></i>
                        <span class="links_name">Online Profile</span>
                    </a>
                </li>
                <li>
                    <a href="logout.php" title="Sign Out">
                        <i class='bx bx-log-out' style="color: #ef4444;"></i>
                        <span class="links_name">Logout</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header>
                <div class="header-title">
                    <h1>IHRO Lanka</h1>
                    <p style="color: var(--primary);">"Respect Rights Womb To Tomb"</p>
                </div>
                <div class="search-box glass-panel">
                    <i class='bx bx-search'></i>
                    <input type="text" id="searchInput" placeholder="Search by Name, NIC, Phone, Ref No, District...">
                </div>
            </header>

            <div class="content-wrapper">
                <div class="table-container glass-panel">
                    <div class="table-header">
                        <h2>Members & Officials Registry</h2>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <input type="file" id="csvFileInput" accept=".csv" style="display: none;">
                            <button class="btn btn-secondary" onclick="openOriginalTemplateModal()" style="border: 1px solid var(--primary);"><i class='bx bx-palette'></i> ID Template</button>
                            <button class="btn btn-secondary" id="importCsvBtn"><i class='bx bx-upload'></i> Import CSV</button>
                            <button class="btn btn-secondary" id="exportCsvBtn"><i class='bx bx-download'></i> Export CSV</button>
                            <button class="btn btn-primary" id="openAddModalBtn2"><i class='bx bx-plus'></i> New Member</button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="membersTable">
                            <thead>
                                <tr>
                                    <th>Photo</th>
                                    <th>Ref No</th>
                                    <th>Full Name</th>
                                    <th>NIC No</th>
                                    <th>Status / Position</th>
                                    <th>Address / District</th>
                                    <th>Actions & ID Card</th>
                                </tr>
                            </thead>
                            <tbody id="membersBody">
                                <tr><td colspan="7" class="loading-text">Loading data...</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination" id="pagination">
                        <!-- Pagination buttons -->
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal for Add/Edit Member -->
    <div id="memberModal" class="modal">
        <div class="modal-content glass-panel">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Member</h2>
                <i class='bx bx-x close-btn'></i>
            </div>
            <form id="memberForm">
                <input type="hidden" id="memberId" name="id">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="ref_no">Reference No</label>
                        <input type="text" id="ref_no" name="ref_no" placeholder="e.g. HROL/01/12/0043">
                    </div>
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required placeholder="e.g. W.A.P. Rathnayake">
                    </div>
                    <div class="form-group full-width" style="background: rgba(2, 132, 199, 0.08); border: 1px solid rgba(2, 132, 199, 0.3); border-radius: 12px; padding: 12px 14px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                        <img id="modalPhotoPreview" src="https://ui-avatars.com/api/?name=Photo&size=100&background=1e293b&color=94a3b8" alt="Photo Preview" style="width: 56px; height: 68px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border); background: #0f172a;">
                        <div style="flex: 1; min-width: 200px;">
                            <label for="memberPhotoInput" style="margin-bottom: 4px; color: #38bdf8;"><i class='bx bx-camera'></i> Member Portrait Photo (For Auto ID Card)</label>
                            <input type="file" id="memberPhotoInput" accept="image/*" style="width: 100%; padding: 6px; background: rgba(15,23,42,0.7); border: 1px solid var(--border); border-radius: 8px; color: #fff; font-size: 0.85rem;">
                        </div>
                    </div>
                    <div class="form-group full-width">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" rows="2" placeholder="e.g. No. 121/1, Kospallavinna, Rathnapura, Sri Lanka."></textarea>
                    </div>
                    <div class="form-group">
                        <label for="contact_no">Contact No</label>
                        <input type="text" id="contact_no" name="contact_no" placeholder="e.g. 077XXXXXXX">
                    </div>
                    <div class="form-group">
                        <label for="nic_no">NIC No</label>
                        <input type="text" id="nic_no" name="nic_no" placeholder="e.g. 196521302278">
                    </div>
                    <div class="form-group">
                        <label for="status">Status / Designation</label>
                        <input type="text" id="status" name="status" placeholder="e.g. Director – Rathnapura District">
                    </div>
                    <div class="form-group">
                        <label for="dob">Date of Birth</label>
                        <input type="date" id="dob" name="dob">
                    </div>
                    <div class="form-group">
                        <label for="introducer">Introducer</label>
                        <input type="text" id="introducer" name="introducer" placeholder="Introducer Name">
                    </div>
                    <div class="form-group">
                        <label for="ic_issue_date">IC Issue Date</label>
                        <input type="date" id="ic_issue_date" name="ic_issue_date">
                    </div>
                    <div class="form-group">
                        <label for="ic_exp_date">IC Expiry Date</label>
                        <input type="date" id="ic_exp_date" name="ic_exp_date">
                    </div>
                    <div class="form-group full-width" style="background: rgba(249, 115, 22, 0.07); border: 1px solid rgba(249, 115, 22, 0.3); border-radius: 12px; padding: 14px; margin-top: 4px;">
                        <div style="font-size: 0.85rem; font-weight: 700; color: var(--primary); margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                            <i class='bx bxs-car'></i> VIP Pass &amp; Vehicle Authorization Box
                        </div>
                        <div class="form-grid" style="gap: 12px;">
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="vip_pass">VIP Pass Status</label>
                                <input type="text" id="vip_pass" name="vip_pass" list="vipPassOptions" placeholder="e.g. Issued">
                                <datalist id="vipPassOptions">
                                    <option value="Issued">
                                    <option value="Not Issued">
                                </datalist>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="driving_licence_no">Driving Licence No</label>
                                <input type="text" id="driving_licence_no" name="driving_licence_no" placeholder="e.g. A008085700">
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label for="vehicle_no">Vehicle Number</label>
                                <input type="text" id="vehicle_no" name="vehicle_no" placeholder="e.g. CBR 5096">
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" id="cancelBtn">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">Save Member</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal for Photo & IC Upload -->
    <div id="uploadModal" class="modal">
        <div class="modal-content glass-panel" style="max-width: 500px;">
            <div class="modal-header">
                <h2>Upload Member Photo / IC</h2>
                <i class='bx bx-x close-btn' onclick="closeUploadModal()"></i>
            </div>
            <div style="padding: 10px 0;">
                <p id="uploadMemberName" style="color: var(--primary); font-weight: 700; margin-bottom: 15px; font-size: 1.1rem;"></p>
                
                <!-- Upload Photo Section -->
                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600;">
                        <i class='bx bx-user'></i> 1. Member Portrait Photo (Passport Size)
                    </label>
                    <input type="file" id="photoFileInput" accept="image/*" class="form-control" style="width: 100%; padding: 8px; background: rgba(15,23,42,0.6); border: 1px solid var(--border); border-radius: 8px; color: #fff;">
                    <div id="photoPreviewWrap" class="img-preview-box" style="display: none; margin-top: 8px;">
                        <img id="photoPreviewImg" src="" alt="Photo Preview">
                    </div>
                </div>

                <!-- Upload Front ID Card Section -->
                <div class="form-group" style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; color: #f97316;">
                        <i class='bx bx-id-card'></i> 2. Upload Front ID Card Image (Canva / Designed ID Card)
                    </label>
                    <input type="file" id="icFileInput" accept="image/*" class="form-control" style="width: 100%; padding: 8px; background: rgba(15,23,42,0.6); border: 1px solid var(--border); border-radius: 8px; color: #fff;">
                    <div id="icPreviewWrap" class="img-preview-box" style="display: none; margin-top: 8px; width: 160px; height: 100px;">
                        <img id="icPreviewImg" src="" alt="Front ID Preview">
                    </div>
                </div>

                <!-- Upload Back ID Card Section -->
                <div class="form-group" style="margin-bottom: 22px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600;">
                        <i class='bx bx-id-card'></i> 3. Upload Back ID Card Image (Optional)
                    </label>
                    <input type="file" id="icBackFileInput" accept="image/*" class="form-control" style="width: 100%; padding: 8px; background: rgba(15,23,42,0.6); border: 1px solid var(--border); border-radius: 8px; color: #fff;">
                    <div id="icBackPreviewWrap" class="img-preview-box" style="display: none; margin-top: 8px; width: 160px; height: 100px;">
                        <img id="icBackPreviewImg" src="" alt="Back ID Preview">
                    </div>
                </div>

                <div class="form-actions" style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-secondary" onclick="closeUploadModal()">Cancel</button>
                    <button type="button" class="btn btn-primary" id="startUploadBtn">
                        <i class='bx bx-upload'></i> Upload Files
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Quick QR Code View -->
    <div id="qrModal" class="modal">
        <div class="modal-content glass-panel" style="max-width: 420px; text-align: center;">
            <div class="modal-header">
                <h2>Member QR Code</h2>
                <i class='bx bx-x close-btn' onclick="closeQrModal()"></i>
            </div>
            <div style="padding: 20px 0;">
                <h3 id="qrModalName" style="color: #fff; margin-bottom: 4px;"></h3>
                <p id="qrModalDesig" style="color: var(--primary); font-size: 0.9rem; margin-bottom: 15px;"></p>
                
                <div style="background: #ffffff; padding: 15px; border-radius: 14px; display: inline-block; box-shadow: 0 10px 25px rgba(0,0,0,0.4); margin-bottom: 15px;">
                    <div id="modalQrCodeContainer"></div>
                </div>
                
                <p style="font-size: 0.82rem; color: var(--text-muted); margin-bottom: 20px;">
                    Scan with any smartphone camera to open the official verification profile.
                </p>

                <div style="display: flex; gap: 10px; justify-content: center;">
                    <a id="qrProfileLink" href="#" target="_blank" class="btn btn-primary">
                        <i class='bx bx-external-link'></i> Open Profile
                    </a>
                    <a id="qrIdCardLink" href="#" target="_blank" class="btn btn-secondary">
                        <i class='bx bx-id-card'></i> View ID Card
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Original ID Card Template Upload -->
    <div id="originalTemplateModal" class="modal">
        <div class="modal-content glass-panel" style="max-width: 520px;">
            <div class="modal-header">
                <h2><i class='bx bx-palette' style="color: var(--primary);"></i> Upload Original Blank Template</h2>
                <i class='bx bx-x close-btn' onclick="closeOriginalTemplateModal()"></i>
            </div>
            <div style="padding: 10px 0;">
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 15px; line-height: 1.45;">
                    Upload your blank Canva ID card background template (without member photo/name). All member cards generated by the system will automatically use this template!
                </p>

                <form id="dashboardTemplateForm">
                    <div class="form-group" style="margin-bottom: 16px;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 600;">
                            <i class='bx bx-image-add'></i> 1. Front Blank Template (Canva JPG/PNG)
                        </label>
                        <input type="file" id="dashFrontTemplateInput" accept="image/*" class="form-control" style="width: 100%; padding: 8px; background: rgba(15,23,42,0.6); border: 1px solid var(--border); border-radius: 8px; color: #fff;">
                        <div id="dashFrontPreviewWrap" class="img-preview-box" style="width: 100%; height: 120px; margin-top: 8px;">
                            <img id="dashFrontPreviewImg" src="assets/images/canva_front_template.jpg?v=<?php echo time(); ?>" style="object-fit: contain;" alt="Front Template">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 600;">
                            <i class='bx bx-image-add'></i> 2. Back Blank Template (Optional)
                        </label>
                        <input type="file" id="dashBackTemplateInput" accept="image/*" class="form-control" style="width: 100%; padding: 8px; background: rgba(15,23,42,0.6); border: 1px solid var(--border); border-radius: 8px; color: #fff;">
                        <div id="dashBackPreviewWrap" class="img-preview-box" style="width: 100%; height: 90px; margin-top: 8px; display: none;">
                            <img id="dashBackPreviewImg" src="" style="object-fit: contain;" alt="Back Template">
                        </div>
                    </div>

                    <div class="form-actions" style="display: flex; gap: 10px; justify-content: flex-end;">
                        <button type="button" class="btn btn-secondary" onclick="closeOriginalTemplateModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="dashSaveTemplateBtn">
                            <i class='bx bx-check'></i> Save & Apply Template
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Notification Toast -->
    <div id="toast" class="toast"></div>

    <script src="assets/js/app.js"></script>
</body>
</html>
