(function () {
    const input = document.getElementById('lampiran');
    const previewList = document.getElementById('lampiranPreviewList');
    const clientError = document.getElementById('lampiranClientError');
    const submitBtn = document.getElementById('btnSubmitForm');
    if (!input || !previewList || !submitBtn) return;

    const MAX_FILES = parseInt(input.dataset.maxFiles || '5', 10);
    const MAX_SIZE_BYTES = 2 * 1024 * 1024;
    const ALLOWED_EXT = ['pdf', 'jpg', 'jpeg', 'png'];
    const ALLOWED_MIMES = ['application/pdf', 'image/jpeg', 'image/png'];

    let queue = []; // { file: File, status: 'reading' | 'ready' }

    function syncInputFiles() {
        const dt = new DataTransfer();
        queue.forEach((entry) => dt.items.add(entry.file));
        input.files = dt.files;
    }

    function updateSubmitState() {
        const isReading = queue.some((entry) => entry.status === 'reading');
        submitBtn.disabled = isReading;
        if (isReading) {
            submitBtn.dataset.originalText = submitBtn.dataset.originalText || submitBtn.textContent;
            submitBtn.textContent = 'Memproses berkas...';
        } else if (submitBtn.dataset.originalText) {
            submitBtn.textContent = submitBtn.dataset.originalText;
        }
    }

    function showError(msg) {
        if (!clientError) return;
        clientError.textContent = msg;
        clientError.classList.toggle('d-none', !msg);
        input.classList.toggle('is-invalid', Boolean(msg));
    }

    function renderQueue() {
        previewList.textContent = '';
        queue.forEach((entry, index) => {
            const li = document.createElement('li');
            li.className = 'list-group-item d-flex justify-content-between align-items-center gap-2 py-2';

            const left = document.createElement('div');
            left.className = 'small text-truncate';

            const nameSpan = document.createElement('span');
            nameSpan.className = 'fw-semibold me-1';
            nameSpan.textContent = entry.file.name;

            const sizeSpan = document.createElement('span');
            sizeSpan.className = 'text-muted me-2';
            sizeSpan.textContent = `(${(entry.file.size / 1024).toFixed(1)} KB)`;

            const stateBadge = document.createElement('span');
            if (entry.status === 'reading') {
                stateBadge.className = 'badge bg-warning-subtle text-warning-emphasis';
                stateBadge.textContent = 'Memuat berkas...';
            } else {
                stateBadge.className = 'badge bg-success-subtle text-success';
                stateBadge.textContent = 'Siap dikirim';
            }

            left.appendChild(nameSpan);
            left.appendChild(sizeSpan);
            left.appendChild(stateBadge);

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'btn btn-sm btn-outline-danger flex-shrink-0';
            delBtn.textContent = 'Hapus';
            delBtn.disabled = entry.status === 'reading';
            delBtn.addEventListener('click', () => {
                queue.splice(index, 1);
                syncInputFiles();
                showError('');
                renderQueue();
                updateSubmitState();
            });

            li.appendChild(left);
            li.appendChild(delBtn);
            previewList.appendChild(li);
        });
    }

    input.addEventListener('change', () => {
        const picked = Array.from(input.files || []);
        const rejectedMessages = [];

        picked.forEach((file) => {
            const ext = (file.name.split('.').pop() || '').toLowerCase();
            const mimeOk = !file.type || ALLOWED_MIMES.includes(file.type);
            if (!ALLOWED_EXT.includes(ext) || !mimeOk) {
                rejectedMessages.push(`"${file.name}" ditolak (hanya PDF, JPG, atau PNG).`);
                return;
            }
            if (file.size > MAX_SIZE_BYTES) {
                rejectedMessages.push(`"${file.name}" melebihi batas maksimal 2 MB.`);
                return;
            }
            if (queue.length >= MAX_FILES) {
                rejectedMessages.push(`Maksimal ${MAX_FILES} berkas lampiran yang dapat diunggah.`);
                return;
            }

            const entry = { file, status: 'reading' };
            queue.push(entry);

            const reader = new FileReader();
            reader.onload = () => {
                entry.status = 'ready';
                renderQueue();
                updateSubmitState();
            };
            reader.onerror = () => {
                queue = queue.filter((q) => q !== entry);
                syncInputFiles();
                showError(`Gagal membaca berkas "${file.name}".`);
                renderQueue();
                updateSubmitState();
            };
            reader.readAsArrayBuffer(file);
        });

        syncInputFiles();
        showError(rejectedMessages.join(' '));
        renderQueue();
        updateSubmitState();
    });
})();
