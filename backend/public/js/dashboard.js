(function () {
    const btnRefresh = document.getElementById('btnRefreshStats');
    const updatedEl = document.getElementById('lastUpdatedText');

    async function refreshStats() {
        if (btnRefresh) {
            btnRefresh.disabled = true;
        }
        try {
            const res = await fetch('/dashboard/stats', {
                headers: { 'Accept': 'application/json' },
            });
            if (!res.ok) return;
            const json = await res.json();
            const counts = json?.data?.counts || {};

            document.querySelectorAll('[data-stat-key]').forEach((el) => {
                const key = el.getAttribute('data-stat-key');
                if (Object.prototype.hasOwnProperty.call(counts, key)) {
                    el.textContent = String(counts[key]);
                }
            });

            if (updatedEl && json?.data?.updated_at) {
                updatedEl.textContent = json.data.updated_at;
            }
        } catch (err) {
            // Abaikan kegagalan jaringan sementara pada polling latar belakang
        } finally {
            if (btnRefresh) {
                btnRefresh.disabled = false;
            }
        }
    }

    if (btnRefresh) {
        btnRefresh.addEventListener('click', refreshStats);
    }

    setInterval(refreshStats, 30000);
})();
