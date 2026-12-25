<?php
require_once 'auth.php';
check_admin_auth();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IHRO Lanka - WhatsApp SaaS & Broadcast Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .wa-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 24px; }
        .wa-card { background: rgba(30, 41, 59, 0.75); border: 1px solid rgba(255,255,255,0.08); border-radius: 14px; padding: 20px; backdrop-filter: blur(12px); }
        .wa-card h3 { margin: 0 0 14px 0; font-size: 16px; font-weight: 600; display: flex; align-items: center; gap: 8px; color: #f8fafc; }
        .wa-badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .wa-badge.connected { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }
        .wa-badge.disconnected { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }
        .wa-tabs { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .wa-tab { padding: 10px 18px; border-radius: 10px; background: rgba(30,41,59,0.7); border: 1px solid rgba(255,255,255,0.08); color: #94a3b8; cursor: pointer; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s; }
        .wa-tab.active, .wa-tab:hover { background: #3b82f6; color: #fff; border-color: #3b82f6; }
        .wa-panel { display: none; }
        .wa-panel.active { display: block; }
        .wa-input, .wa-textarea, .wa-select { width: 100%; padding: 10px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.12); background: rgba(15, 23, 42, 0.8); color: #f8fafc; font-family: inherit; font-size: 14px; margin-bottom: 12px; box-sizing: border-box; }
        .wa-textarea { min-height: 110px; resize: vertical; }
        .wa-btn { padding: 10px 16px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; font-size: 13px; transition: all 0.2s; }
        .wa-btn-primary { background: #3b82f6; color: #fff; }
        .wa-btn-primary:hover { background: #2563eb; }
        .wa-btn-success { background: #10b981; color: #fff; }
        .wa-btn-warning { background: #f59e0b; color: #fff; }
        .wa-btn-danger { background: #ef4444; color: #fff; }
        .wa-btn-ghost { background: rgba(255,255,255,0.08); color: #e2e8f0; }
        .qr-box { width: 220px; height: 220px; background: #fff; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 12px 0; overflow: hidden; color: #0f172a; font-size: 13px; text-align: center; padding: 10px; }
        .qr-box img { width: 100%; height: 100%; object-fit: contain; }
        .wa-list-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 12px; border-radius: 8px; background: rgba(15, 23, 42, 0.55); border: 1px solid rgba(255,255,255,0.06); margin-bottom: 8px; }
        .wa-label { display: block; font-size: 12px; color: #94a3b8; margin-bottom: 5px; font-weight: 500; }
        .wa-stat-num { font-size: 26px; font-weight: 700; color: #f8fafc; }
    </style>
</head>
<body>
    <div class="app-container">
        <aside class="sidebar">
            <div class="logo-details">
                <i class='bx bx-globe icon' style="color: var(--accent);"></i>
                <div class="logo_name" style="font-size: 18px;">IHRO Lanka</div>
            </div>
            <ul class="nav-list">
                <li><a href="index.php"><i class='bx bx-home'></i><span class="links_name">Home</span></a></li>
                <li><a href="dashboard.php"><i class='bx bx-grid-alt'></i><span class="links_name">Dashboard</span></a></li>
                <li><a href="whatsapp_dashboard.php" class="active"><i class='bx bxl-whatsapp' style="color:#25D366;"></i><span class="links_name">WhatsApp SaaS</span></a></li>
                <li><a href="id_card.php" target="_blank"><i class='bx bx-id-card'></i><span class="links_name">ID Generator</span></a></li>
                <li><a href="verify.php" target="_blank"><i class='bx bx-check-shield'></i><span class="links_name">Online Profile</span></a></li>
                <li><a href="logout.php" title="Sign Out"><i class='bx bx-log-out' style="color: #ef4444;"></i><span class="links_name">Logout</span></a></li>
            </ul>
        </aside>

        <main class="main-content">
            <header style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                <div class="header-title">
                    <h1>WhatsApp SaaS & Broadcast Center</h1>
                    <p style="color: var(--primary);">IHRO Auto-Reply Bot • Safe Daily Batch Scheduler (250–500/day)</p>
                </div>
                <div style="display:flex; align-items:center; gap:10px;">
                    <span id="connBadge" class="wa-badge disconnected"><i class='bx bx-wifi-off'></i> Checking...</span>
                    <input type="text" id="apiBaseUrl" class="wa-input" value="https://whatsapp-production-9ab0259c.up.railway.app" style="width:210px; margin:0;" title="WhatsApp API Server URL">
                    <button class="wa-btn wa-btn-ghost" onclick="refreshAll()"><i class='bx bx-refresh'></i></button>
                </div>
            </header>

            <div class="wa-tabs">
                <button class="wa-tab active" onclick="switchTab('tab-connect', this)"><i class='bx bx-qr-scan'></i> Connection & QR</button>
                <button class="wa-tab" onclick="switchTab('tab-broadcast', this)"><i class='bx bx-broadcast'></i> Broadcast & Scheduler</button>
                <button class="wa-tab" onclick="switchTab('tab-ai', this)"><i class='bx bx-bot'></i> IHRO AI Auto-Reply</button>
                <button class="wa-tab" onclick="switchTab('tab-quick', this)"><i class='bx bx-send'></i> Quick Send</button>
            </div>

            <!-- TAB 1: CONNECTION -->
            <div id="tab-connect" class="wa-panel active">
                <div class="wa-grid">
                    <div class="wa-card">
                        <h3><i class='bx bx-qr'></i> Scan QR Code</h3>
                        <p style="font-size:13px; color:#94a3b8;">Open WhatsApp on your new IHRO phone → Linked Devices → Link a Device.</p>
                        <div class="qr-box" id="qrContainer">Loading QR...</div>
                        <div style="display:flex; gap:8px; flex-wrap:wrap;">
                            <button class="wa-btn wa-btn-primary" onclick="loadQR()"><i class='bx bx-refresh'></i> Refresh QR</button>
                            <button class="wa-btn wa-btn-danger" onclick="resetSession()"><i class='bx bx-reset'></i> Reset Session</button>
                        </div>
                    </div>
                    <div class="wa-card">
                        <h3><i class='bx bx-mobile-alt'></i> Pair with Phone Number</h3>
                        <p style="font-size:13px; color:#94a3b8;">Enter the new WhatsApp number with country code (e.g., <code>947XXXXXXXX</code>) to get an 8-digit pairing code.</p>
                        <label class="wa-label">WhatsApp Phone Number</label>
                        <input type="text" id="pairPhone" class="wa-input" placeholder="947XXXXXXXX">
                        <button class="wa-btn wa-btn-success" onclick="requestPairCode()"><i class='bx bx-key'></i> Get Pairing Code</button>
                        <div id="pairResult" style="margin-top:14px; font-size:18px; font-weight:700; color:#34d399;"></div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: BROADCAST & SCHEDULER -->
            <div id="tab-broadcast" class="wa-panel">
                <div class="wa-grid">
                    <div class="wa-card">
                        <h3><i class='bx bx-list-ul'></i> 1. Create Broadcast List</h3>
                        <div style="display:flex; gap:8px; margin-bottom:12px; flex-wrap:wrap;">
                            <button class="wa-btn wa-btn-ghost" onclick="extractWhatsAppContacts()"><i class='bx bx-download'></i> Pull Contacts from WhatsApp</button>
                        </div>
                        <label class="wa-label">List Name (e.g. VIP Group, Religious Patrons, Directors, Meeting Members)</label>
                        <input type="text" id="listName" class="wa-input" placeholder="IHRO Members Batch 1">
                        <label class="wa-label">Phone Numbers (one per line or comma-separated)</label>
                        <textarea id="listContacts" class="wa-textarea" placeholder="94771234567&#10;94712345678"></textarea>
                        <button class="wa-btn wa-btn-primary" onclick="createBroadcastList()"><i class='bx bx-save'></i> Save Broadcast List</button>
                        <div id="broadcastListsContainer" style="margin-top:16px;"></div>
                    </div>

                    <div class="wa-card">
                        <h3><i class='bx bx-calendar-event'></i> 2. Schedule Monthly Campaign</h3>
                        <label class="wa-label">Campaign Title</label>
                        <input type="text" id="campTitle" class="wa-input" placeholder="Monthly IHRO Update">
                        <label class="wa-label">Select Broadcast List</label>
                        <select id="campListId" class="wa-select"></select>
                        <label class="wa-label">Schedule Date & Time</label>
                        <input type="datetime-local" id="campTime" class="wa-input">
                        <label class="wa-label">Message Content</label>
                        <textarea id="campMessage" class="wa-textarea" placeholder="Greetings from IHRO Lanka..."></textarea>
                        <button class="wa-btn wa-btn-success" onclick="scheduleCampaign()"><i class='bx bx-time-five'></i> Schedule Campaign</button>
                        <div id="scheduledListContainer" style="margin-top:16px;"></div>
                    </div>
                </div>

                <div class="wa-card">
                    <h3><i class='bx bx-shield-quarter'></i> 3. Safe Daily Batch Sender (Anti-Ban)</h3>
                    <div style="display:flex; gap:16px; flex-wrap:wrap; align-items:flex-end; margin-bottom:14px;">
                        <div style="flex:1; min-width:180px;">
                            <label class="wa-label">Daily Batch Limit (250–500 recommended)</label>
                            <input type="number" id="batchLimit" class="wa-input" value="250" min="10" max="1000" style="margin:0;">
                        </div>
                        <div style="flex:1; min-width:180px;">
                            <label class="wa-label">Delay Between Messages (seconds)</label>
                            <input type="number" id="batchDelay" class="wa-input" value="8" min="3" max="60" style="margin:0;">
                        </div>
                        <div style="display:flex; gap:8px;">
                            <button class="wa-btn wa-btn-success" onclick="bulkAction('start')"><i class='bx bx-play'></i> Start</button>
                            <button class="wa-btn wa-btn-warning" onclick="bulkAction('pause')"><i class='bx bx-pause'></i> Pause</button>
                            <button class="wa-btn wa-btn-primary" onclick="bulkAction('resume')"><i class='bx bx-play-circle'></i> Resume</button>
                            <button class="wa-btn wa-btn-danger" onclick="bulkAction('stop')"><i class='bx bx-stop'></i> Stop</button>
                        </div>
                    </div>
                    <div id="bulkStatusBox" style="font-size:13px; color:#cbd5e1;">Status: Idle</div>
                </div>
            </div>

            <!-- TAB 3: IHRO AI AUTO-REPLY -->
            <div id="tab-ai" class="wa-panel">
                <div class="wa-card">
                    <h3><i class='bx bx-bot'></i> IHRO AI Auto-Reply Configuration</h3>
                    <div style="display:flex; gap:16px; flex-wrap:wrap;">
                        <div style="flex:1; min-width:220px;">
                            <label class="wa-label">AI Auto-Reply Status</label>
                            <select id="aiEnabled" class="wa-select">
                                <option value="true">Enabled (24/7 Active)</option>
                                <option value="false">Disabled</option>
                            </select>
                        </div>
                        <div style="flex:1; min-width:220px;">
                            <label class="wa-label">Connected IHRO Phone Number</label>
                            <input type="text" id="aiTargetPhone" class="wa-input" placeholder="947XXXXXXXX">
                        </div>
                        <div style="flex:1; min-width:160px;">
                            <label class="wa-label">Cooldown (Minutes)</label>
                            <input type="number" id="aiCooldown" class="wa-input" value="1" min="0">
                        </div>
                    </div>
                    <label class="wa-label">IHRO System Prompt & Knowledge Base</label>
                    <textarea id="aiSystemPrompt" class="wa-textarea" style="min-height:180px;"></textarea>
                    <button class="wa-btn wa-btn-primary" onclick="saveAiSettings()"><i class='bx bx-save'></i> Save AI Settings</button>
                </div>
            </div>

            <!-- TAB 4: QUICK SEND -->
            <div id="tab-quick" class="wa-panel">
                <div class="wa-card" style="max-width:560px;">
                    <h3><i class='bx bx-send'></i> Send Test / Single Message</h3>
                    <label class="wa-label">Recipient Phone (with country code)</label>
                    <input type="text" id="quickPhone" class="wa-input" placeholder="94771234567">
                    <label class="wa-label">Message</label>
                    <textarea id="quickMsg" class="wa-textarea" placeholder="Hello from IHRO Lanka!"></textarea>
                    <button class="wa-btn wa-btn-success" onclick="sendQuickMessage()"><i class='bx bx-paper-plane'></i> Send Message</button>
                    <div id="quickResult" style="margin-top:10px; font-size:13px;"></div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const api = () => document.getElementById('apiBaseUrl').value.replace(/\/$/, '');

        function switchTab(id, btn) {
            document.querySelectorAll('.wa-panel').forEach(p => p.classList.remove('active'));
            document.querySelectorAll('.wa-tab').forEach(t => t.classList.remove('active'));
            document.getElementById(id).classList.add('active');
            btn.classList.add('active');
        }

        const SESSION_ID = 'ihro_main';

        async function checkStatus() {
            const badge = document.getElementById('connBadge');
            try {
                const res = await fetch(`${api()}/status?session=${SESSION_ID}`);
                const data = await res.json();
                if (data.connected || (data.status && data.status.toUpperCase() === 'CONNECTED')) {
                    badge.className = 'wa-badge connected';
                    badge.innerHTML = `<i class='bx bx-check-circle'></i> Connected ${data.user?.id ? '('+data.user.id.split(':')[0]+')' : ''}`;
                } else {
                    badge.className = 'wa-badge disconnected';
                    badge.innerHTML = `<i class='bx bx-wifi-off'></i> Disconnected (${data.status || 'waiting'})`;
                }
            } catch (e) {
                badge.className = 'wa-badge disconnected';
                badge.innerHTML = `<i class='bx bx-error'></i> Server Offline`;
            }
        }

        async function loadQR() {
            const box = document.getElementById('qrContainer');
            try {
                const res = await fetch(`${api()}/qr?session=${SESSION_ID}`);
                const data = await res.json();
                if (data.qr) {
                    box.innerHTML = `<img src="${data.qr}" alt="WhatsApp QR">`;
                } else {
                    box.innerHTML = data.message || 'Already connected or QR not ready.';
                }
            } catch (e) {
                box.innerHTML = 'Cannot reach WhatsApp API server.';
            }
        }

        async function requestPairCode() {
            const phone = document.getElementById('pairPhone').value.trim();
            if (!phone) return alert('Enter phone number');
            const res = await fetch(`${api()}/api/pair-code`, {
                method: 'POST', headers: {'Content-Type':'application/json'},
                body: JSON.stringify({ phone, session: SESSION_ID })
            });
            const data = await res.json();
            document.getElementById('pairResult').innerText = data.code ? `Pairing Code: ${data.code}` : (data.error || JSON.stringify(data));
        }

        async function resetSession() {
            if (!confirm('Reset WhatsApp session? You will need to scan QR again.')) return;
            await fetch(`${api()}/api/reset-session`, {
                method: 'POST', headers: {'Content-Type':'application/json'},
                body: JSON.stringify({ session: SESSION_ID })
            });
            loadQR(); checkStatus();
        }

        async function extractWhatsAppContacts() {
            try {
                const res = await fetch(`${api()}/api/live/chats?session=${SESSION_ID}`);
                const data = await res.json();
                const chats = Array.isArray(data) ? data : (data.chats || []);
                const nums = chats
                    .map(c => (c.id || c.jid || '').split('@')[0].replace(/\D/g, ''))
                    .filter(n => n.length >= 9 && n.length <= 15);
                const unique = [...new Set(nums)];
                if (!unique.length) return alert('No contacts found yet.');
                document.getElementById('listContacts').value = unique.join('\n');
                alert(`Extracted ${unique.length} WhatsApp contacts!`);
            } catch (e) {
                alert('Failed to pull contacts from WhatsApp server.');
            }
        }

        async function loadBroadcastLists() {
            try {
                const res = await fetch(`${api()}/api/broadcast-lists`);
                const lists = await res.json();
                const container = document.getElementById('broadcastListsContainer');
                const select = document.getElementById('campListId');
                container.innerHTML = '';
                select.innerHTML = '<option value="">-- Select List --</option>';
                (Array.isArray(lists) ? lists : (lists.lists || [])).forEach(l => {
                    const count = (l.contacts || []).length;
                    container.innerHTML += `<div class="wa-list-item"><span><strong>${l.name}</strong> (${count} contacts)</span><button class="wa-btn wa-btn-danger" onclick="deleteList('${l.id}')"><i class='bx bx-trash'></i></button></div>`;
                    select.innerHTML += `<option value="${l.id}">${l.name} (${count})</option>`;
                });
            } catch (e) {}
        }

        async function createBroadcastList() {
            const name = document.getElementById('listName').value.trim();
            const raw = document.getElementById('listContacts').value;
            const contacts = raw.split(/[\n,;]+/).map(s => s.trim()).filter(Boolean);
            if (!name || !contacts.length) return alert('Enter list name and contacts');
            await fetch(`${api()}/api/broadcast-lists`, {
                method: 'POST', headers: {'Content-Type':'application/json'},
                body: JSON.stringify({ name, contacts })
            });
            document.getElementById('listName').value = '';
            document.getElementById('listContacts').value = '';
            loadBroadcastLists();
        }

        async function deleteList(id) {
            await fetch(`${api()}/api/broadcast-lists/${id}`, { method: 'DELETE' });
            loadBroadcastLists();
        }

        async function loadScheduled() {
            try {
                const res = await fetch(`${api()}/api/scheduled-campaigns`);
                const data = await res.json();
                const box = document.getElementById('scheduledListContainer');
                box.innerHTML = '';
                (Array.isArray(data) ? data : (data.campaigns || [])).forEach(c => {
                    box.innerHTML += `<div class="wa-list-item"><span><strong>${c.title || c.name}</strong><br><small style="color:#94a3b8">${c.scheduledAt || c.scheduleTime || ''}</small></span><button class="wa-btn wa-btn-danger" onclick="deleteCampaign('${c.id}')"><i class='bx bx-trash'></i></button></div>`;
                });
            } catch (e) {}
        }

        async function scheduleCampaign() {
            const title = document.getElementById('campTitle').value.trim();
            const listId = document.getElementById('campListId').value;
            const scheduledAt = document.getElementById('campTime').value;
            const message = document.getElementById('campMessage').value.trim();
            if (!title || !scheduledAt || !message) return alert('Fill all campaign fields');
            await fetch(`${api()}/api/scheduled-campaigns`, {
                method: 'POST', headers: {'Content-Type':'application/json'},
                body: JSON.stringify({ title, listId, scheduledAt, message })
            });
            loadScheduled();
        }

        async function deleteCampaign(id) {
            await fetch(`${api()}/api/scheduled-campaigns/${id}`, { method: 'DELETE' });
            loadScheduled();
        }

        async function bulkAction(action) {
            const body = action === 'start' ? {
                session: SESSION_ID,
                dailyLimit: Number(document.getElementById('batchLimit').value),
                delaySeconds: Number(document.getElementById('batchDelay').value),
                listId: document.getElementById('campListId').value,
                message: document.getElementById('campMessage').value
            } : {};
            await fetch(`${api()}/api/bulk/${action}`, {
                method: 'POST', headers: {'Content-Type':'application/json'},
                body: JSON.stringify(body)
            });
            checkBulkStatus();
        }

        async function checkBulkStatus() {
            try {
                const res = await fetch(`${api()}/api/bulk/status`);
                const d = await res.json();
                document.getElementById('bulkStatusBox').innerText = `Status: ${d.status || 'idle'} | Sent: ${d.sent || 0} / ${d.total || 0}`;
            } catch (e) {}
        }

        async function loadAiSettings() {
            try {
                const res = await fetch(`${api()}/api/ai/settings`);
                const d = await res.json();
                document.getElementById('aiEnabled').value = String(d.enabled !== false);
                document.getElementById('aiTargetPhone').value = d.targetPhone || '';
                document.getElementById('aiCooldown').value = d.cooldownMinutes ?? 1;
                document.getElementById('aiSystemPrompt').value = d.systemPrompt || '';
            } catch (e) {}
        }

        async function saveAiSettings() {
            await fetch(`${api()}/api/ai/settings`, {
                method: 'POST', headers: {'Content-Type':'application/json'},
                body: JSON.stringify({
                    enabled: document.getElementById('aiEnabled').value === 'true',
                    targetPhone: document.getElementById('aiTargetPhone').value.trim(),
                    cooldownMinutes: Number(document.getElementById('aiCooldown').value),
                    systemPrompt: document.getElementById('aiSystemPrompt').value
                })
            });
            alert('IHRO AI Auto-Reply settings saved!');
        }

        async function sendQuickMessage() {
            const phone = document.getElementById('quickPhone').value.trim();
            const message = document.getElementById('quickMsg').value.trim();
            const res = await fetch(`${api()}/send-message`, {
                method: 'POST', headers: {'Content-Type':'application/json'},
                body: JSON.stringify({ phone, message, session: SESSION_ID })
            });
            const d = await res.json();
            document.getElementById('quickResult').innerText = d.success ? '✅ Message sent!' : ('❌ ' + (d.error || 'Failed'));
        }

        function refreshAll() {
            checkStatus(); loadQR(); loadBroadcastLists(); loadScheduled(); loadAiSettings(); checkBulkStatus();
        }
        refreshAll();
        setInterval(checkStatus, 10000);
    </script>
</body>
</html>
