document.addEventListener('DOMContentLoaded', () => {
    // DOM Elements
    const membersTable = document.getElementById('membersTable');
    const membersBody = document.getElementById('membersBody');
    const searchInput = document.getElementById('searchInput');
    const modal = document.getElementById('memberModal');
    const openAddModalBtn = document.getElementById('openAddModalBtn');
    const openAddModalBtn2 = document.getElementById('openAddModalBtn2');
    const closeBtn = document.querySelector('.close-btn');
    const cancelBtn = document.getElementById('cancelBtn');
    const memberForm = document.getElementById('memberForm');
    const modalTitle = document.getElementById('modalTitle');
    const toast = document.getElementById('toast');

    // Upload Modal Elements
    const uploadModal = document.getElementById('uploadModal');
    const uploadMemberName = document.getElementById('uploadMemberName');
    const photoFileInput = document.getElementById('photoFileInput');
    const photoPreviewWrap = document.getElementById('photoPreviewWrap');
    const photoPreviewImg = document.getElementById('photoPreviewImg');
    const icFileInput = document.getElementById('icFileInput');
    const icPreviewWrap = document.getElementById('icPreviewWrap');
    const icPreviewImg = document.getElementById('icPreviewImg');
    const icBackFileInput = document.getElementById('icBackFileInput');
    const icBackPreviewWrap = document.getElementById('icBackPreviewWrap');
    const icBackPreviewImg = document.getElementById('icBackPreviewImg');
    const startUploadBtn = document.getElementById('startUploadBtn');

    // QR Modal Elements
    const qrModal = document.getElementById('qrModal');
    const qrModalName = document.getElementById('qrModalName');
    const qrModalDesig = document.getElementById('qrModalDesig');
    const modalQrCodeContainer = document.getElementById('modalQrCodeContainer');
    const qrProfileLink = document.getElementById('qrProfileLink');
    const qrIdCardLink = document.getElementById('qrIdCardLink');

    // State
    let currentPage = 1;
    let currentLimit = 20;
    let searchQuery = '';
    let currentUploadMemberId = 0;

    // Helper: Escape string for HTML
    const escapeHtml = (text) => {
        if (!text) return '';
        return String(text).replace(/'/g, "\\'").replace(/"/g, '&quot;');
    };

    // Load Data
    const loadMembers = async () => {
        try {
            const response = await fetch(`api/get_members.php?page=${currentPage}&limit=${currentLimit}&search=${encodeURIComponent(searchQuery)}`);
            const result = await response.json();
            
            if (result.success) {
                renderTable(result.data);
                renderPagination(result.page, result.totalPages, result.total);
            } else {
                showToast(result.message || 'Error loading data', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Network error while loading data', 'error');
        }
    };

    // Render Table
    const renderTable = (data) => {
        membersBody.innerHTML = '';
        
        if (data.length === 0) {
            membersBody.innerHTML = `<tr><td colspan="7" style="text-align: center; color: var(--text-muted); padding: 30px;">No members found</td></tr>`;
            return;
        }

        let currentCategory = '';

        data.forEach(member => {
            // Group by category if we are searching
            if (searchQuery.trim() !== '' && member.match_category && member.match_category !== currentCategory) {
                currentCategory = member.match_category;
                const categoryRow = document.createElement('tr');
                categoryRow.innerHTML = `
                    <td colspan="7" style="background: rgba(2, 132, 199, 0.15); color: #fff; font-weight: 600; padding: 10px 15px; border-left: 4px solid var(--accent); font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">
                        <i class='bx bx-search-alt-2'></i> Matched by ${currentCategory}
                    </td>`;
                membersBody.appendChild(categoryRow);
            }

            const tr = document.createElement('tr');
            
            // Photo thumbnail
            let avatarHtml = '';
            if (member.photo) {
                avatarHtml = `<img src="${member.photo}" class="thumb-avatar" alt="${escapeHtml(member.full_name)}" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(member.full_name)}&size=80&background=0284c7&color=fff';">`;
            } else {
                avatarHtml = `<img src="https://ui-avatars.com/api/?name=${encodeURIComponent(member.full_name)}&size=80&background=1e293b&color=94a3b8" class="thumb-avatar" alt="Avatar">`;
            }

            const safeName = escapeHtml(member.full_name);
            const safeStatus = escapeHtml(member.status || '');
            const safeRef = escapeHtml(member.ref_no || '');

            tr.innerHTML = `
                <td style="text-align: center;">${avatarHtml}</td>
                <td style="font-family: monospace; color: #38bdf8; font-weight: 600;">${member.ref_no || '-'}</td>
                <td style="font-weight: 600; color: #fff;">
                    ${member.full_name}
                    ${member.vip_pass ? `<span class="badge" style="margin-left: 6px;">${escapeHtml(member.vip_pass)}</span>` : ''}
                    ${member.vehicle_no ? `<span class="badge" style="margin-left: 4px; background: rgba(249,115,22,0.2); color: #fb923c; border: 1px solid rgba(249,115,22,0.4);">${escapeHtml(member.vehicle_no)}</span>` : ''}
                </td>
                <td>${member.nic_no || '-'}</td>
                <td style="color: var(--primary); font-weight: 500;">${member.status || '-'}</td>
                <td style="font-size: 12px; color: var(--text-muted); max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    ${member.address || '-'}
                </td>
                <td>
                    <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                        <a href="id_card.php?id=${member.id}" target="_blank" class="btn-card-action btn-id-card" title="Generate & Print Official ID Card">
                            <i class='bx bx-id-card'></i> ID Card
                        </a>
                        <a href="verify.php?id=${member.id}" target="_blank" class="btn-card-action btn-verify-view" title="View Official Verification Profile">
                            <i class='bx bx-check-shield'></i> Profile
                        </a>
                        <button class="btn-card-action btn-upload-pic" onclick="openUploadModal(${member.id}, '${safeName}')" title="Upload Member Photo / IC">
                            <i class='bx bx-cloud-upload'></i> Photo/IC
                        </button>
                        <button class="btn-card-action btn-secondary" onclick="openQrModal(${member.id}, '${safeName}', '${safeStatus}', '${safeRef}')" title="View / Scan QR Code">
                            <i class='bx bx-qr'></i> QR
                        </button>
                        <button class="btn btn-edit" onclick="editMember(${member.id})" title="Edit Details" style="padding: 6px 8px;">
                            <i class='bx bx-edit-alt'></i>
                        </button>
                        <button class="btn btn-danger" onclick="deleteMember(${member.id})" title="Delete" style="padding: 6px 8px;">
                            <i class='bx bx-trash'></i>
                        </button>
                    </div>
                </td>
            `;
            membersBody.appendChild(tr);
        });
    };

    // Render Pagination
    const renderPagination = (page, totalPages, totalItems) => {
        const paginationContainer = document.getElementById('pagination');
        if (!paginationContainer) return;
        
        paginationContainer.innerHTML = '';
        paginationContainer.style.flexDirection = 'column';
        
        const infoDiv = document.createElement('div');
        infoDiv.className = 'pagination-info';
        infoDiv.style.marginBottom = '15px';
        
        if (totalPages <= 1) {
            if (totalItems > 0) {
                infoDiv.innerText = `Showing 1 to ${totalItems} of ${totalItems} entries`;
                paginationContainer.appendChild(infoDiv);
            }
            return;
        }

        const startItem = (page - 1) * currentLimit + 1;
        const endItem = Math.min(page * currentLimit, totalItems);
        infoDiv.innerText = `Showing ${startItem} to ${endItem} of ${totalItems} entries`;
        paginationContainer.appendChild(infoDiv);
        
        const btnContainer = document.createElement('div');
        btnContainer.style.display = 'flex';
        btnContainer.style.gap = '8px';
        btnContainer.style.justifyContent = 'center';

        // Previous Button
        const prevBtn = document.createElement('button');
        prevBtn.className = 'btn btn-secondary';
        prevBtn.innerHTML = "<i class='bx bx-chevron-left'></i> Prev";
        prevBtn.disabled = page === 1;
        prevBtn.onclick = () => {
            if (page > 1) {
                currentPage--;
                loadMembers();
            }
        };
        btnContainer.appendChild(prevBtn);
        
        // Page Buttons
        for (let i = 1; i <= totalPages; i++) {
            if (totalPages > 7) {
                if (i !== 1 && i !== totalPages && Math.abs(i - page) > 1) {
                    if (i === 2 || i === totalPages - 1) {
                        const dots = document.createElement('span');
                        dots.innerText = '...';
                        dots.style.color = 'var(--text-muted)';
                        dots.style.padding = '5px';
                        btnContainer.appendChild(dots);
                    }
                    continue;
                }
            }
            
            const pageBtn = document.createElement('button');
            pageBtn.className = page === i ? 'btn btn-primary' : 'btn btn-secondary';
            pageBtn.innerText = i;
            pageBtn.style.padding = '8px 14px';
            pageBtn.onclick = () => {
                currentPage = i;
                loadMembers();
            };
            btnContainer.appendChild(pageBtn);
        }
        
        // Next Button
        const nextBtn = document.createElement('button');
        nextBtn.className = 'btn btn-secondary';
        nextBtn.innerHTML = "Next <i class='bx bx-chevron-right'></i>";
        nextBtn.disabled = page === totalPages;
        nextBtn.onclick = () => {
            if (page < totalPages) {
                currentPage++;
                loadMembers();
            }
        };
        btnContainer.appendChild(nextBtn);

        paginationContainer.appendChild(btnContainer);
    };

    // Search
    let searchTimeout;
    searchInput.addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        searchQuery = e.target.value;
        searchTimeout = setTimeout(() => {
            currentPage = 1;
            loadMembers();
        }, 400);
    });

    // Member Modal Handling
    const memberPhotoInput = document.getElementById('memberPhotoInput');
    const modalPhotoPreview = document.getElementById('modalPhotoPreview');
    const defaultAvatarUrl = 'https://ui-avatars.com/api/?name=Photo&size=100&background=1e293b&color=94a3b8';

    if (memberPhotoInput && modalPhotoPreview) {
        memberPhotoInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (ev) => { modalPhotoPreview.src = ev.target.result; };
                reader.readAsDataURL(file);
            }
        });
    }

    const openModal = (title = 'Add New Member') => {
        modalTitle.textContent = title;
        modal.classList.add('show');
    };

    const closeModal = () => {
        modal.classList.remove('show');
        memberForm.reset();
        document.getElementById('memberId').value = '';
        if (memberPhotoInput) memberPhotoInput.value = '';
        if (modalPhotoPreview) modalPhotoPreview.src = defaultAvatarUrl;
    };

    openAddModalBtn.addEventListener('click', () => {
        if (modalPhotoPreview) modalPhotoPreview.src = defaultAvatarUrl;
        openModal('Add New Member');
    });
    openAddModalBtn2.addEventListener('click', () => {
        if (modalPhotoPreview) modalPhotoPreview.src = defaultAvatarUrl;
        openModal('Add New Member');
    });
    closeBtn.addEventListener('click', closeModal);
    cancelBtn.addEventListener('click', closeModal);
    
    // Close on clicking outside modal
    window.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
        if (e.target === uploadModal) closeUploadModal();
        if (e.target === qrModal) closeQrModal();
    });

    // Save Member Form
    memberForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(memberForm);
        const data = Object.fromEntries(formData.entries());
        const isEdit = data.id !== '';
        
        const endpoint = isEdit ? 'api/update_member.php' : 'api/add_member.php';
        
        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            
            if (result.success) {
                const savedId = isEdit ? data.id : result.id;
                const photoFile = memberPhotoInput ? memberPhotoInput.files[0] : null;
                if (photoFile && savedId) {
                    const imgForm = new FormData();
                    imgForm.append('member_id', savedId);
                    imgForm.append('type', 'photo');
                    imgForm.append('image', photoFile);
                    try {
                        await fetch('api/upload_member_image.php', { method: 'POST', body: imgForm });
                    } catch (imgErr) {
                        console.error('Photo upload error:', imgErr);
                    }
                }
                showToast(result.message, 'success');
                closeModal();
                loadMembers();
                if (!isEdit && savedId) {
                    // Automatically pop up the unique QR Code & ID Card link for the newly created member!
                    setTimeout(() => {
                        openQrModal(savedId, data.full_name, data.status, data.ref_no);
                    }, 400);
                }
            } else {
                showToast(result.message || 'Error saving data', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Network error while saving data', 'error');
        }
    });

    // Upload Photo / IC Modal Logic
    window.openUploadModal = (id, memberName) => {
        currentUploadMemberId = id;
        uploadMemberName.innerText = `Member: ${memberName} (ID: ${id})`;
        photoFileInput.value = '';
        icFileInput.value = '';
        if (icBackFileInput) icBackFileInput.value = '';
        photoPreviewWrap.style.display = 'none';
        icPreviewWrap.style.display = 'none';
        if (icBackPreviewWrap) icBackPreviewWrap.style.display = 'none';
        uploadModal.classList.add('show');
    };

    window.closeUploadModal = () => {
        uploadModal.classList.remove('show');
        currentUploadMemberId = 0;
    };

    // Live preview for Photo
    if (photoFileInput) {
        photoFileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (re) => {
                    photoPreviewImg.src = re.target.result;
                    photoPreviewWrap.style.display = 'flex';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Live preview for Front IC
    if (icFileInput) {
        icFileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (re) => {
                    icPreviewImg.src = re.target.result;
                    icPreviewWrap.style.display = 'flex';
                };
                reader.readAsDataURL(file);
            } else if (file) {
                icPreviewWrap.style.display = 'none';
            }
        });
    }

    // Live preview for Back IC
    if (icBackFileInput) {
        icBackFileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (re) => {
                    icBackPreviewImg.src = re.target.result;
                    icBackPreviewWrap.style.display = 'flex';
                };
                reader.readAsDataURL(file);
            } else if (file) {
                icBackPreviewWrap.style.display = 'none';
            }
        });
    }

    // Execute Image/IC Upload
    if (startUploadBtn) {
        startUploadBtn.addEventListener('click', async () => {
            if (!currentUploadMemberId) {
                showToast('No member selected', 'error');
                return;
            }

            const photoFile = photoFileInput.files[0];
            const icFile = icFileInput.files[0];
            const icBackFile = icBackFileInput ? icBackFileInput.files[0] : null;

            if (!photoFile && !icFile && !icBackFile) {
                showToast('Please select at least a Photo or ID Card image to upload', 'error');
                return;
            }

            startUploadBtn.disabled = true;
            startUploadBtn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Uploading...";

            try {
                // 1. Upload Photo if selected
                if (photoFile) {
                    const fdPhoto = new FormData();
                    fdPhoto.append('member_id', currentUploadMemberId);
                    fdPhoto.append('type', 'photo');
                    fdPhoto.append('image', photoFile);

                    const resPhoto = await fetch('api/upload_member_image.php', {
                        method: 'POST',
                        body: fdPhoto
                    });
                    const resPhotoJson = await resPhoto.json();
                    if (!resPhotoJson.success) {
                        showToast(resPhotoJson.message, 'error');
                    }
                }

                // 2. Upload Front ID Card if selected
                if (icFile) {
                    const fdIc = new FormData();
                    fdIc.append('member_id', currentUploadMemberId);
                    fdIc.append('type', 'ic_image');
                    fdIc.append('image', icFile);

                    const resIc = await fetch('api/upload_member_image.php', {
                        method: 'POST',
                        body: fdIc
                    });
                    const resIcJson = await resIc.json();
                    if (!resIcJson.success) {
                        showToast(resIcJson.message, 'error');
                    }
                }

                // 3. Upload Back ID Card if selected
                if (icBackFile) {
                    const fdBack = new FormData();
                    fdBack.append('member_id', currentUploadMemberId);
                    fdBack.append('type', 'id_card_back');
                    fdBack.append('image', icBackFile);

                    const resBack = await fetch('api/upload_member_image.php', {
                        method: 'POST',
                        body: fdBack
                    });
                    const resBackJson = await resBack.json();
                    if (!resBackJson.success) {
                        showToast(resBackJson.message, 'error');
                    }
                }

                showToast('ID Card and files uploaded successfully!', 'success');
                closeUploadModal();
                loadMembers();
            } catch (err) {
                console.error(err);
                showToast('Upload error occurred', 'error');
            } finally {
                startUploadBtn.disabled = false;
                startUploadBtn.innerHTML = "<i class='bx bx-upload'></i> Upload Files";
            }
        });
    }

    // QR Code Modal Logic
    window.openQrModal = (id, name, desig, ref) => {
        qrModalName.innerText = name;
        qrModalDesig.innerText = `${desig} • Ref: ${ref}`;
        
        modalQrCodeContainer.innerHTML = '';
        const basePath = window.location.pathname.includes('/hro/') ? '/hro/' : '/';
        const verifyUrl = `${window.location.origin}${basePath}verify.php?id=${id}`;
        
        new QRCode(modalQrCodeContainer, {
            text: verifyUrl,
            width: 160,
            height: 160,
            colorDark : "#000000",
            colorLight : "#ffffff",
            correctLevel : QRCode.CorrectLevel.M
        });

        qrProfileLink.href = `verify.php?id=${id}`;
        qrIdCardLink.href = `id_card.php?id=${id}`;
        qrModal.classList.add('show');
    };

    window.closeQrModal = () => {
        qrModal.classList.remove('show');
    };

    // Edit Member
    window.editMember = async (id) => {
        try {
            const response = await fetch(`api/get_members.php?limit=10000`);
            const result = await response.json();
            
            if (result.success) {
                const member = result.data.find(m => parseInt(m.id) === id);
                if (member) {
                    for (const key in member) {
                        const input = document.getElementById(key);
                        if (input && key !== 'created_at') {
                            input.value = member[key] || '';
                        }
                    }
                    document.getElementById('memberId').value = member.id;
                    if (modalPhotoPreview) {
                        modalPhotoPreview.src = member.photo ? member.photo : `https://ui-avatars.com/api/?name=${encodeURIComponent(member.full_name)}&size=100&background=0284c7&color=fff`;
                    }
                    if (memberPhotoInput) memberPhotoInput.value = '';
                    openModal('Edit Member');
                }
            }
        } catch (error) {
            console.error('Error:', error);
            showToast('Error loading member data', 'error');
        }
    };

    // Delete Member
    window.deleteMember = async (id) => {
        if (confirm('Are you sure you want to delete this member? This action cannot be undone.')) {
            try {
                const response = await fetch('api/delete_member.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showToast(result.message, 'success');
                    loadMembers();
                } else {
                    showToast(result.message || 'Error deleting member', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('Network error while deleting member', 'error');
            }
        }
    };

    // Toast Notification
    let toastTimeout;
    const showToast = (message, type = 'success') => {
        toast.innerHTML = `<i class='bx ${type === 'success' ? 'bx-check-circle' : 'bx-error-circle'}'></i> ${message}`;
        toast.className = `toast show ${type}`;
        
        clearTimeout(toastTimeout);
        toastTimeout = setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    };

    // CSV Import
    const importCsvBtn = document.getElementById('importCsvBtn');
    const csvFileInput = document.getElementById('csvFileInput');

    if (importCsvBtn && csvFileInput) {
        importCsvBtn.addEventListener('click', () => {
            csvFileInput.click();
        });

        csvFileInput.addEventListener('change', async (e) => {
            const file = e.target.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('csv_file', file);

            try {
                showToast('Uploading CSV... Please wait.', 'success');
                const response = await fetch('api/import_csv.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showToast(result.message, 'success');
                    loadMembers();
                } else {
                    showToast(result.message || 'Error importing CSV', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showToast('Network error during import', 'error');
            }
            
            csvFileInput.value = '';
        });
    }

    // Original Template Modal Logic
    const originalTemplateModal = document.getElementById('originalTemplateModal');
    const dashFrontTemplateInput = document.getElementById('dashFrontTemplateInput');
    const dashFrontPreviewImg = document.getElementById('dashFrontPreviewImg');
    const dashBackTemplateInput = document.getElementById('dashBackTemplateInput');
    const dashBackPreviewWrap = document.getElementById('dashBackPreviewWrap');
    const dashBackPreviewImg = document.getElementById('dashBackPreviewImg');
    const dashboardTemplateForm = document.getElementById('dashboardTemplateForm');
    const dashSaveTemplateBtn = document.getElementById('dashSaveTemplateBtn');

    window.openOriginalTemplateModal = () => {
        if (originalTemplateModal) {
            dashFrontTemplateInput.value = '';
            if (dashBackTemplateInput) dashBackTemplateInput.value = '';
            originalTemplateModal.classList.add('show');
        }
    };

    window.closeOriginalTemplateModal = () => {
        if (originalTemplateModal) originalTemplateModal.classList.remove('show');
    };

    if (dashFrontTemplateInput) {
        dashFrontTemplateInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (evt) => {
                    dashFrontPreviewImg.src = evt.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    if (dashBackTemplateInput) {
        dashBackTemplateInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (evt) => {
                    dashBackPreviewImg.src = evt.target.result;
                    dashBackPreviewWrap.style.display = 'flex';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    if (dashboardTemplateForm) {
        dashboardTemplateForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const frontFile = dashFrontTemplateInput.files[0];
            const backFile = dashBackTemplateInput ? dashBackTemplateInput.files[0] : null;

            if (!frontFile && !backFile) {
                showToast('Please select at least one template file to upload', 'error');
                return;
            }

            dashSaveTemplateBtn.disabled = true;
            dashSaveTemplateBtn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Uploading...";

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
                    showToast(result.message, 'success');
                    closeOriginalTemplateModal();
                } else {
                    showToast(result.message || 'Template upload error', 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Network error during template upload', 'error');
            } finally {
                dashSaveTemplateBtn.disabled = false;
                dashSaveTemplateBtn.innerHTML = "<i class='bx bx-check'></i> Save & Apply Template";
            }
        });
    }

    // Export CSV
    const exportCsvBtn = document.getElementById('exportCsvBtn');
    if (exportCsvBtn) {
        exportCsvBtn.addEventListener('click', () => {
            window.location.href = `api/export_csv.php?search=${encodeURIComponent(searchQuery)}`;
        });
    }

    // Initial Load
    loadMembers();
});
