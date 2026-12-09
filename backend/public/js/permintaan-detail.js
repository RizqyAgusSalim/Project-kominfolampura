(function () {
    const configEl = document.getElementById('detailConfig');
    if (!configEl) return;

    const permintaanId = configEl.dataset.permintaanId;
    const userRole = configEl.dataset.userRole;
    const userId = configEl.dataset.userId;

    async function kirimTransisi(payload) {
        const res = await fetch(`/permintaan/${permintaanId}/transisi`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify(payload),
        });
        const json = await res.json();
        if (!res.ok) {
            throw { status: res.status, ...json };
        }
        return json;
    }

    function renderBadgeAndInfo(data) {
        const statusBadge = document.getElementById('statusBadge');
        if (statusBadge) {
            statusBadge.textContent = data.status_label;
            statusBadge.setAttribute('style', data.status_style);
        }

        const prioBadge = document.getElementById('prioritasBadge');
        if (prioBadge && data.prioritas_label) {
            prioBadge.textContent = data.prioritas_label;
            prioBadge.setAttribute('style', `background-color: ${data.prioritas_color};`);
            prioBadge.classList.remove('d-none');
        }

        const devText = document.getElementById('developerText');
        if (devText && data.developer) {
            devText.textContent = data.developer.name;
            configEl.dataset.developerId = String(data.developer.id);
        }

        const alasanBox = document.getElementById('alasanPenolakanBox');
        const alasanText = document.getElementById('alasanPenolakanText');
        if (alasanBox && alasanText && data.alasan_penolakan) {
            alasanText.textContent = data.alasan_penolakan;
            alasanBox.classList.remove('d-none');
        }
    }

    function renderTimeline(riwayatList) {
        const container = document.getElementById('timelineRiwayat');
        const countBadge = document.getElementById('timelineCountBadge');
        if (!container) return;
        container.textContent = '';

        if (countBadge) {
            countBadge.textContent = `${riwayatList.length} aktivitas`;
        }

        riwayatList.forEach((item) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'timeline-item';

            const dot = document.createElement('span');
            dot.className = 'timeline-dot';
            dot.setAttribute('aria-hidden', 'true');
            wrapper.appendChild(dot);

            const rowTop = document.createElement('div');
            rowTop.className = 'd-flex flex-wrap align-items-center justify-content-between gap-2 mb-1';

            const statusGroup = document.createElement('div');
            statusGroup.className = 'd-flex flex-wrap align-items-center gap-1';

            if (item.dari_label) {
                const dariSpan = document.createElement('span');
                dariSpan.className = 'small text-muted';
                dariSpan.textContent = `${item.dari_label} \u2192`;
                statusGroup.appendChild(dariSpan);
            }

            const keSpan = document.createElement('span');
            keSpan.className = 'badge-status';
            keSpan.setAttribute('style', item.ke_style);
            keSpan.textContent = item.ke_label;
            statusGroup.appendChild(keSpan);

            const timeSpan = document.createElement('span');
            timeSpan.className = 'text-muted';
            timeSpan.style.fontSize = '0.75rem';
            timeSpan.textContent = item.waktu;

            rowTop.appendChild(statusGroup);
            rowTop.appendChild(timeSpan);

            const metaDiv = document.createElement('div');
            metaDiv.className = 'small text-muted mb-1';
            metaDiv.textContent = 'Oleh ';
            const authorStrong = document.createElement('strong');
            authorStrong.className = 'text-dark';
            authorStrong.textContent = item.diubah_oleh;
            metaDiv.appendChild(authorStrong);

            wrapper.appendChild(rowTop);
            wrapper.appendChild(metaDiv);

            if (item.catatan) {
                const catDiv = document.createElement('div');
                catDiv.className = 'small mt-2 bg-white rounded-2 p-2 border text-secondary';
                catDiv.textContent = item.catatan;
                wrapper.appendChild(catDiv);
            }

            container.appendChild(wrapper);
        });
    }

    function renderPanelAksi(status, developerId) {
        const panel = document.getElementById('panelAksi');
        if (!panel) return;
        panel.textContent = '';

        const isAssignedDev = userRole === 'developer' && String(developerId || '') === String(userId);

        if (userRole === 'admin' && status === 'diajukan') {
            const btnVerif = document.createElement('button');
            btnVerif.type = 'button';
            btnVerif.className = 'btn btn-primary btn-touch';
            btnVerif.dataset.action = 'verifikasi';
            btnVerif.textContent = 'Verifikasi';

            const btnTolak = document.createElement('button');
            btnTolak.type = 'button';
            btnTolak.className = 'btn btn-danger btn-touch';
            btnTolak.setAttribute('data-bs-toggle', 'modal');
            btnTolak.setAttribute('data-bs-target', '#modalTolak');
            btnTolak.textContent = 'Tolak';

            panel.appendChild(btnVerif);
            panel.appendChild(btnTolak);
        } else if (userRole === 'admin' && status === 'diverifikasi') {
            const btnSetujui = document.createElement('button');
            btnSetujui.type = 'button';
            btnSetujui.className = 'btn btn-primary btn-touch';
            btnSetujui.setAttribute('data-bs-toggle', 'modal');
            btnSetujui.setAttribute('data-bs-target', '#modalSetujui');
            btnSetujui.textContent = 'Setujui & Tugaskan';

            panel.appendChild(btnSetujui);
        } else if (isAssignedDev && status === 'disetujui') {
            const btnKerjakan = document.createElement('button');
            btnKerjakan.type = 'button';
            btnKerjakan.className = 'btn btn-warning btn-touch';
            btnKerjakan.dataset.action = 'kerjakan';
            btnKerjakan.textContent = 'Mulai Kerjakan';

            panel.appendChild(btnKerjakan);
        } else if (isAssignedDev && status === 'dikerjakan') {
            const btnSelesai = document.createElement('button');
            btnSelesai.type = 'button';
            btnSelesai.className = 'btn btn-success btn-touch';
            btnSelesai.setAttribute('data-bs-toggle', 'modal');
            btnSelesai.setAttribute('data-bs-target', '#modalSelesai');
            btnSelesai.textContent = 'Selesaikan';

            panel.appendChild(btnSelesai);
        } else {
            const emptySpan = document.createElement('span');
            emptySpan.className = 'text-muted small';
            emptySpan.textContent = 'Tidak ada aksi tersedia untuk status dan peran saat ini.';
            panel.appendChild(emptySpan);
        }
    }

    function applySuccess(res) {
        const data = res.data;
        renderBadgeAndInfo(data);
        renderTimeline(data.riwayat || []);
        renderPanelAksi(data.status, data.developer ? data.developer.id : configEl.dataset.developerId);
        window.showSipadToast(res.message || 'Status diperbarui.', false);
    }

    function clearErrors(pairs) {
        pairs.forEach(([inputId, errId]) => {
            const input = document.getElementById(inputId);
            const err = document.getElementById(errId);
            if (input) input.classList.remove('is-invalid');
            if (err) err.textContent = '';
        });
    }

    function setFieldError(inputId, errId, msg) {
        const input = document.getElementById(inputId);
        const err = document.getElementById(errId);
        if (input) input.classList.add('is-invalid');
        if (err) err.textContent = msg;
    }

    // Delegated click for direct actions (Verifikasi, Mulai Kerjakan)
    document.getElementById('panelAksi')?.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-action]');
        if (!btn) return;

        const action = btn.dataset.action;
        const keStatus = action === 'verifikasi' ? 'diverifikasi' : 'dikerjakan';
        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Memproses...';

        try {
            const res = await kirimTransisi({ ke_status: keStatus });
            applySuccess(res);
        } catch (err) {
            window.showSipadToast(err.message || 'Gagal memperbarui status.', true);
            btn.disabled = false;
            btn.textContent = originalText;
        }
    });

    // Modal Tolak
    document.getElementById('formTolak')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearErrors([['alasanTolak', 'errAlasanTolak']]);
        const btn = document.getElementById('btnSubmitTolak');
        btn.disabled = true;

        try {
            const res = await kirimTransisi({
                ke_status: 'ditolak',
                alasan: document.getElementById('alasanTolak').value,
            });
            bootstrap.Modal.getInstance(document.getElementById('modalTolak'))?.hide();
            applySuccess(res);
        } catch (err) {
            if (err.errors?.alasan) {
                setFieldError('alasanTolak', 'errAlasanTolak', err.errors.alasan[0]);
            } else {
                window.showSipadToast(err.message || 'Gagal menolak permintaan.', true);
            }
        } finally {
            btn.disabled = false;
        }
    });

    // Modal Setujui
    document.getElementById('formSetujui')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearErrors([
            ['selectDeveloper', 'errDeveloper'],
            ['selectPrioritas', 'errPrioritas'],
        ]);
        const btn = document.getElementById('btnSubmitSetujui');
        btn.disabled = true;

        try {
            const res = await kirimTransisi({
                ke_status: 'disetujui',
                developer_id: document.getElementById('selectDeveloper').value,
                prioritas: document.getElementById('selectPrioritas').value,
                catatan: document.getElementById('catatanSetujui').value,
            });
            bootstrap.Modal.getInstance(document.getElementById('modalSetujui'))?.hide();
            applySuccess(res);
        } catch (err) {
            if (err.errors?.developer_id) {
                setFieldError('selectDeveloper', 'errDeveloper', err.errors.developer_id[0]);
            }
            if (err.errors?.prioritas) {
                setFieldError('selectPrioritas', 'errPrioritas', err.errors.prioritas[0]);
            }
            if (!err.errors) {
                window.showSipadToast(err.message || 'Gagal menyetujui permintaan.', true);
            }
        } finally {
            btn.disabled = false;
        }
    });

    // Modal Selesai
    document.getElementById('formSelesai')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearErrors([['catatanSelesai', 'errCatatanSelesai']]);
        const btn = document.getElementById('btnSubmitSelesai');
        btn.disabled = true;

        try {
            const res = await kirimTransisi({
                ke_status: 'selesai',
                catatan: document.getElementById('catatanSelesai').value,
            });
            bootstrap.Modal.getInstance(document.getElementById('modalSelesai'))?.hide();
            applySuccess(res);
        } catch (err) {
            if (err.errors?.catatan) {
                setFieldError('catatanSelesai', 'errCatatanSelesai', err.errors.catatan[0]);
            } else {
                window.showSipadToast(err.message || 'Gagal menyelesaikan permintaan.', true);
            }
        } finally {
            btn.disabled = false;
        }
    });
})();
