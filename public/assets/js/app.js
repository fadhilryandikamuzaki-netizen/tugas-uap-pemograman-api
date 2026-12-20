const apiBase = window.location.pathname.includes('/public/')
    ? window.location.pathname.split('/public/')[0] + '/api'
    : '/api';

let newPetModal;
let historyModal;

document.addEventListener('DOMContentLoaded', () => {
    newPetModal = new bootstrap.Modal(document.getElementById('newPetModal'));
    historyModal = new bootstrap.Modal(document.getElementById('historyModal'));

    loadQueue();
    loadVisitPetSearch('');
    loadPatientsTable('');

    document.getElementById('logoutBtn').addEventListener('click', handleLogout);
    document.getElementById('refreshQueueBtn').addEventListener('click', loadQueue);

    // Pencarian hewan di form pendaftaran
    document.getElementById('visitPetSearchBtn').addEventListener('click', () => {
        loadVisitPetSearch(document.getElementById('visitPetSearch').value.trim());
    });
    document.getElementById('visitPetSearch').addEventListener('input', (e) => {
        loadVisitPetSearch(e.target.value.trim());
    });
    document.getElementById('clearSelectedPet').addEventListener('click', clearSelectedPet);

    // AI Triage
    document.getElementById('aiTriageBtn').addEventListener('click', handleAiTriage);

    // Submit Kunjungan
    document.getElementById('visitForm').addEventListener('submit', handleCreateVisit);

    // Submit Hewan Baru
    document.getElementById('newPetForm').addEventListener('submit', handleCreatePet);

    // Pencarian Pasien di Tab 2
    document.getElementById('patientSearchBtn').addEventListener('click', () => {
        loadPatientsTable(document.getElementById('patientSearchInput').value.trim());
    });
    document.getElementById('patientSearchInput').addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            loadPatientsTable(e.target.value.trim());
        }
    });
});

function showGlobalAlert(message, type = 'success') {
    const box = document.getElementById('globalAlert');
    const msg = document.getElementById('globalAlertMsg');
    box.className = `alert alert-${type} alert-dismissible fade show`;
    msg.textContent = message;
}

function hideGlobalAlert() {
    document.getElementById('globalAlert').classList.add('d-none');
}

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function formatDateTime(dtStr) {
    if (!dtStr) return '-';
    const d = new Date(dtStr.replace(' ', 'T'));
    if (isNaN(d.getTime())) return dtStr;
    return d.toLocaleString('id-ID', {
        day: '2-digit', month: 'short', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
    });
}

async function apiFetch(path, options = {}) {
    const res = await fetch(`${apiBase}${path}`, {
        headers: { 'Content-Type': 'application/json', ...(options.headers || {}) },
        ...options
    });
    if (res.status === 401) {
        window.location.href = 'login.php';
        throw new Error('Unauthorized');
    }
    const json = await res.json();
    return { ok: res.ok, status: res.status, json };
}

async function handleLogout() {
    try {
        await apiFetch('/auth/logout', { method: 'POST' });
    } finally {
        window.location.href = 'login.php';
    }
}

async function loadQueue() {
    const container = document.getElementById('queueList');
    try {
        const { ok, json } = await apiFetch('/visits/queue');
        if (!ok || !json.success) {
            container.innerHTML = `<div class="alert alert-danger mb-0">${escapeHtml(json.message || 'Gagal memuat antrean.')}</div>`;
            return;
        }

        const list = json.data || [];
        document.getElementById('statTotal').textContent = list.length;
        document.getElementById('statDarurat').textContent = list.filter(i => i.urgency === 'darurat').length;
        document.getElementById('statDiperiksa').textContent = list.filter(i => i.status === 'diperiksa').length;
        document.getElementById('statMenunggu').textContent = list.filter(i => i.status === 'menunggu').length;

        if (list.length === 0) {
            container.innerHTML = `<div class="text-center text-muted py-5"><i class="bi bi-check-circle fs-1 d-block mb-2 text-success opacity-50"></i>Tidak ada antrean aktif saat ini.</div>`;
            return;
        }

        container.innerHTML = list.map((item, idx) => {
            const sp = (item.species || '').toLowerCase();
            const speciesEmoji = sp.includes('kucing') ? '🐱'
                : sp.includes('anjing') ? '🐶'
                : sp.includes('kelinci') ? '🐰'
                : sp.includes('burung') ? '🐦'
                : sp.includes('hamster') ? '🐹'
                : '🐾';
            const pulse = item.urgency === 'darurat' ? '<span class="pulse-dot"></span>' : '';
            const urgencyBadge = `<span class="badge badge-urgency-${escapeHtml(item.urgency)} text-uppercase">${pulse}${escapeHtml(item.urgency)}</span>`;
            const statusBadge = item.status === 'diperiksa'
                ? `<span class="badge bg-info text-dark">Diperiksa</span>`
                : `<span class="badge bg-secondary bg-opacity-75">Menunggu</span>`;

            const actionBtns = item.status === 'menunggu'
                ? `<button class="btn btn-sm btn-info text-dark fw-semibold" onclick="changeVisitStatus(${item.id}, 'diperiksa')">
                       <i class="bi bi-stethoscope me-1"></i> Periksa
                   </button>`
                : `<button class="btn btn-sm btn-success fw-semibold" onclick="changeVisitStatus(${item.id}, 'selesai')">
                       <i class="bi bi-check-lg me-1"></i> Selesai
                   </button>`;

            return `
                <div class="card queue-card urgency-${escapeHtml(item.urgency)} shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center">
                                <span class="species-avatar">${speciesEmoji}</span>
                                <div>
                                    <span class="badge bg-light text-dark border me-1">#${idx + 1}</span>
                                    <strong class="fs-6">${escapeHtml(item.pet_name)}</strong>
                                    <span class="text-muted small">(${escapeHtml(item.species)}, ${escapeHtml(item.age)})</span>
                                </div>
                            </div>
                            <div class="d-flex gap-1">
                                ${urgencyBadge}
                                ${statusBadge}
                            </div>
                        </div>

                        <div class="small text-muted mb-2">
                            <i class="bi bi-person me-1"></i> ${escapeHtml(item.owner_name)} (${escapeHtml(item.owner_phone)})
                            &bull; <i class="bi bi-clock ms-1 me-1"></i> ${formatDateTime(item.visit_date)}
                        </div>

                        <div class="bg-light rounded p-2 small mb-2">
                            <div class="fw-semibold text-dark">Ringkasan Keluhan:</div>
                            <div>${escapeHtml(item.complaint_summary || item.complaint_raw)}</div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-1">
                            <button class="btn btn-sm btn-link text-decoration-none px-0" onclick="openHistoryModal(${item.pet_id})">
                                <i class="bi bi-clock-history me-1"></i> Riwayat Pasien
                            </button>
                            <div class="d-flex gap-2">
                                ${actionBtns}
                                <button class="btn btn-sm btn-outline-danger" onclick="confirmCancelVisit(${item.id})">
                                    <i class="bi bi-x-circle me-1"></i> Batal
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    } catch (err) {
        container.innerHTML = `<div class="alert alert-danger mb-0">Gagal terhubung ke server.</div>`;
    }
}

async function changeVisitStatus(visitId, newStatus) {
    try {
        const { ok, json } = await apiFetch(`/visits/${visitId}/status`, {
            method: 'PATCH',
            body: JSON.stringify({ status: newStatus })
        });
        if (!ok || !json.success) {
            showGlobalAlert(json.message || 'Gagal mengubah status.', 'danger');
            return;
        }
        showGlobalAlert(json.message, 'success');
        loadQueue();
    } catch (err) {
        showGlobalAlert('Terjadi kesalahan saat mengubah status.', 'danger');
    }
}

function confirmCancelVisit(visitId) {
    if (confirm('Tandai kunjungan ini sebagai BATAL? Data tidak dihapus dan tetap tersimpan di riwayat.')) {
        changeVisitStatus(visitId, 'batal');
    }
}

async function loadVisitPetSearch(query) {
    const listEl = document.getElementById('visitPetResults');
    try {
        const { ok, json } = await apiFetch(`/pets?q=${encodeURIComponent(query)}`);
        if (!ok || !json.success) return;

        const pets = json.data || [];
        if (pets.length === 0) {
            listEl.innerHTML = `<div class="list-group-item text-muted">Pasien tidak ditemukan. Klik "+ Hewan Baru" untuk mendaftarkan.</div>`;
            return;
        }

        const selectedId = document.getElementById('selectedPetId').value;
        listEl.innerHTML = pets.slice(0, 15).map(p => `
            <button type="button" class="list-group-item list-group-item-action pet-item-btn ${String(p.id) === selectedId ? 'active' : ''}"
                onclick='selectPet(${JSON.stringify(p)})'>
                <div class="d-flex justify-content-between">
                    <strong>${escapeHtml(p.name)} <span class="fw-normal text-muted">(${escapeHtml(p.species)}, ${escapeHtml(p.age)})</span></strong>
                    <span class="text-muted">${escapeHtml(p.owner_phone)}</span>
                </div>
                <div class="text-muted">Pemilik: ${escapeHtml(p.owner_name)}</div>
            </button>
        `).join('');
    } catch (err) {
        // ignore silent search error
    }
}

function selectPet(pet) {
    document.getElementById('selectedPetId').value = pet.id;
    document.getElementById('selectedPetText').textContent = `Terpilih: ${pet.name} (${pet.species}) — Pemilik: ${pet.owner_name} (${pet.owner_phone})`;
    document.getElementById('selectedPetBadge').classList.remove('d-none');
    loadVisitPetSearch(document.getElementById('visitPetSearch').value.trim());
}

function clearSelectedPet() {
    document.getElementById('selectedPetId').value = '';
    document.getElementById('selectedPetBadge').classList.add('d-none');
    loadVisitPetSearch(document.getElementById('visitPetSearch').value.trim());
}

async function handleAiTriage() {
    const complaint = document.getElementById('complaintRaw').value.trim();
    const btn = document.getElementById('aiTriageBtn');
    const feedback = document.getElementById('aiFeedback');

    if (complaint.length < 5) {
        feedback.className = 'alert alert-warning mt-2 mb-0 small';
        feedback.textContent = 'Tuliskan keluhan pemilik terlebih dahulu sebelum meminta bantuan AI.';
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses AI...';
    feedback.classList.add('d-none');

    try {
        const { ok, json } = await apiFetch('/ai/triage', {
            method: 'POST',
            body: JSON.stringify({ complaint })
        });

        if (!ok || !json.success) {
            feedback.className = 'alert alert-warning mt-2 mb-0 small';
            feedback.innerHTML = `<i class="bi bi-exclamation-triangle me-1"></i> ${escapeHtml(json.message || 'AI gagal merespons.')}`;
            document.getElementById('aiUsedFlag').value = '0';
            document.getElementById('aiSuggestedUrgency').value = '';
            return;
        }

        document.getElementById('complaintSummary').value = json.data.summary;
        document.getElementById('urgencySelect').value = json.data.urgency;
        document.getElementById('aiSuggestedUrgency').value = json.data.urgency;
        document.getElementById('aiUsedFlag').value = '1';

        feedback.className = 'alert alert-info mt-2 mb-0 small';
        feedback.innerHTML = `<i class="bi bi-info-circle me-1"></i> <strong>Usulan AI:</strong> Urgensi <strong>${escapeHtml(json.data.urgency.toUpperCase())}</strong>. Silakan periksa dan ubah bila perlu sebelum menyimpan.`;
    } catch (err) {
        feedback.className = 'alert alert-warning mt-2 mb-0 small';
        feedback.textContent = 'Gagal menghubungi layanan AI. Silakan isi ringkasan dan pilih urgensi secara manual.';
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-stars me-1"></i> Ringkas &amp; Usulkan Urgensi (AI OmniRoute)';
    }
}

async function handleCreateVisit(e) {
    e.preventDefault();
    const petId = document.getElementById('selectedPetId').value;
    if (!petId) {
        showGlobalAlert('Silakan pilih pasien hewan terlebih dahulu.', 'warning');
        return;
    }

    const btn = document.getElementById('submitVisitBtn');
    btn.disabled = true;

    try {
        const { ok, json } = await apiFetch('/visits', {
            method: 'POST',
            body: JSON.stringify({
                pet_id: Number(petId),
                complaint_raw: document.getElementById('complaintRaw').value.trim(),
                complaint_summary: document.getElementById('complaintSummary').value.trim(),
                urgency: document.getElementById('urgencySelect').value,
                ai_suggested_urgency: document.getElementById('aiSuggestedUrgency').value || null,
                ai_used: document.getElementById('aiUsedFlag').value === '1'
            })
        });

        if (!ok || !json.success) {
            showGlobalAlert(json.message || 'Gagal mendaftarkan kunjungan.', 'danger');
            return;
        }

        showGlobalAlert(json.message, 'success');
        document.getElementById('visitForm').reset();
        document.getElementById('aiFeedback').classList.add('d-none');
        document.getElementById('aiSuggestedUrgency').value = '';
        document.getElementById('aiUsedFlag').value = '0';
        clearSelectedPet();
        loadQueue();
    } catch (err) {
        showGlobalAlert('Terjadi kesalahan saat menyimpan kunjungan.', 'danger');
    } finally {
        btn.disabled = false;
    }
}

async function handleCreatePet(e) {
    e.preventDefault();
    try {
        const { ok, json } = await apiFetch('/pets', {
            method: 'POST',
            body: JSON.stringify({
                name: document.getElementById('petName').value.trim(),
                species: document.getElementById('petSpecies').value.trim(),
                age: document.getElementById('petAge').value.trim(),
                owner_name: document.getElementById('ownerName').value.trim(),
                owner_phone: document.getElementById('ownerPhone').value.trim()
            })
        });

        if (!ok || !json.success) {
            showGlobalAlert(json.message || 'Gagal menambah data hewan.', 'danger');
            return;
        }

        showGlobalAlert(json.message, 'success');
        document.getElementById('newPetForm').reset();
        newPetModal.hide();
        selectPet(json.data);
        loadPatientsTable(document.getElementById('patientSearchInput').value.trim());
    } catch (err) {
        showGlobalAlert('Terjadi kesalahan saat menyimpan data hewan.', 'danger');
    }
}

async function loadPatientsTable(query) {
    const tbody = document.getElementById('patientsTableBody');
    try {
        const { ok, json } = await apiFetch(`/pets?q=${encodeURIComponent(query)}`);
        if (!ok || !json.success) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-danger text-center">Gagal memuat data pasien.</td></tr>`;
            return;
        }

        const pets = json.data || [];
        if (pets.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-muted text-center py-4">Data pasien tidak ditemukan.</td></tr>`;
            return;
        }

        tbody.innerHTML = pets.map(p => `
            <tr>
                <td class="fw-semibold">${escapeHtml(p.name)}</td>
                <td>${escapeHtml(p.species)}</td>
                <td>${escapeHtml(p.age)}</td>
                <td>${escapeHtml(p.owner_name)}</td>
                <td>${escapeHtml(p.owner_phone)}</td>
                <td class="text-end">
                    <button class="btn btn-sm btn-outline-primary" onclick="openHistoryModal(${p.id})">
                        <i class="bi bi-clock-history me-1"></i> Riwayat
                    </button>
                </td>
            </tr>
        `).join('');
    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-danger text-center">Gagal terhubung ke server.</td></tr>`;
    }
}

async function openHistoryModal(petId) {
    const titleEl = document.getElementById('historyModalTitle');
    const bodyEl = document.getElementById('historyModalBody');
    titleEl.textContent = 'Riwayat Kunjungan';
    bodyEl.innerHTML = '<div class="text-center text-muted py-4">Memuat riwayat...</div>';
    historyModal.show();

    try {
        const { ok, json } = await apiFetch(`/pets/${petId}/visits`);
        if (!ok || !json.success) {
            bodyEl.innerHTML = `<div class="alert alert-danger">${escapeHtml(json.message || 'Gagal memuat riwayat.')}</div>`;
            return;
        }

        const { pet, visits } = json.data;
        titleEl.textContent = `Riwayat Kunjungan — ${pet.name} (${pet.species})`;

        const petHeader = `
            <div class="alert alert-light border small mb-3">
                <strong>Pasien:</strong> ${escapeHtml(pet.name)} (${escapeHtml(pet.species)}, ${escapeHtml(pet.age)})<br>
                <strong>Pemilik:</strong> ${escapeHtml(pet.owner_name)} &bull; <strong>No. HP:</strong> ${escapeHtml(pet.owner_phone)}
            </div>
        `;

        if (!visits || visits.length === 0) {
            bodyEl.innerHTML = petHeader + '<div class="text-muted text-center py-3">Belum ada riwayat kunjungan.</div>';
            return;
        }

        const rows = visits.map(v => {
            const statusClass = {
                menunggu: 'bg-secondary',
                diperiksa: 'bg-info text-dark',
                selesai: 'bg-success',
                batal: 'bg-danger'
            }[v.status] || 'bg-secondary';

            return `
                <tr>
                    <td class="small text-nowrap">${formatDateTime(v.visit_date)}</td>
                    <td class="small">
                        <div class="fw-semibold">${escapeHtml(v.complaint_summary || '-')}</div>
                        <div class="text-muted">${escapeHtml(v.complaint_raw)}</div>
                    </td>
                    <td><span class="badge badge-urgency-${escapeHtml(v.urgency)} text-uppercase">${escapeHtml(v.urgency)}</span></td>
                    <td><span class="badge ${statusClass} text-uppercase">${escapeHtml(v.status)}</span></td>
                </tr>
            `;
        }).join('');

        bodyEl.innerHTML = petHeader + `
            <div class="table-responsive">
                <table class="table table-sm table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Keluhan &amp; Ringkasan</th>
                            <th>Urgensi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
            </div>
        `;
    } catch (err) {
        bodyEl.innerHTML = '<div class="alert alert-danger">Gagal terhubung ke server.</div>';
    }
}
