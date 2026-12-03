<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrian Online</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="nomor-antrean" id="queue-counter">
        -/000
    </div>

    <div class="container">
        <div class="card">
            <span class="status-badge status-empty" id="current-badge">
                Kosong
            </span>
            <div class="card-title">
                Antrean Nomor:
            </div>
            <div class="card-antrean" id="current-queue"></div>
        </div>
    </div>

    <button type="button" class="btn-modal" id="btn-open" title="Daftar Antrean">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-list preview-icon"><path d="M3 5h.01"/><path d="M3 12h.01"/><path d="M3 19h.01"/><path d="M8 5h13"/><path d="M8 12h13"/><path d="M8 19h13"/></svg>
    </button>

    <div class="antrean-modal" id="antrean-modal">
        <div class="modal-header">
            <span>DAFTAR ANTREAN</span>
            <button type="button" class="btn-close" id="btn-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-x preview-icon"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
            </button>
        </div>
        <div class="modal-body" id="queue-list">
            <p style="text-align: center; color: #888;">Memuat daftar...</p>
        </div>
    </div>

    <script>
        const modal = document.getElementById('antrean-modal');
        const btnOpen = document.getElementById('btn-open');
        const btnClose = document.getElementById('btn-close');

        btnOpen.addEventListener('click', () => {
            modal.classList.add('show');
        });

        btnClose.addEventListener('click', () => {
            modal.classList.remove('show');
        });

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.remove('show');
            }
        });

        function formatNumber(num) {
            return String(num).padStart(3, '0');
        }

        function getStatusLabel(status) {
            if (status === 'serving') return 'serving';
            if (status === 'completed') return 'completed';
            return 'waiting';
        }

        async function fetchQueues() {
            try {
                const response = await fetch('/api/queues');
                const data = await response.json();

                const counterEl = document.getElementById('queue-counter');
                const currentEl = document.getElementById('current-queue');
                const badgeEl = document.getElementById('current-badge');

                const totalFormatted = formatNumber(data.queues.length);

                if (data.current) {
                    const currentFormatted = formatNumber(data.current.queue_number);
                    counterEl.textContent = `${currentFormatted}/${totalFormatted}`;
                    currentEl.textContent = currentFormatted;
                    badgeEl.textContent = data.current.status.charAt(0).toUpperCase() + data.current.status.slice(1);
                    badgeEl.className = `status-badge status-${data.current.status}`;
                } else {
                    counterEl.textContent = `-/${totalFormatted}`;
                    currentEl.innerHTML = '<p style="font-size: 16px; color: #888; margin: 16px 0 0; font-weight: normal;">Belum ada antrean</p>';
                    badgeEl.textContent = '---';
                    badgeEl.className = 'status-badge status-empty';
                }

                const listEl = document.getElementById('queue-list');
                if (data.queues.length === 0) {
                    listEl.innerHTML = '<p style="text-align: center; color: #888;">Belum ada data antrean.</p>';
                    return;
                }

                listEl.innerHTML = data.queues.map(q => `
                    <div class="queue-item ${q.status === 'serving' ? 'is-serving' : ''}">
                        <span class="queue-num">${formatNumber(q.queue_number)}</span>
                        <span class="badge badge-${q.status}">${getStatusLabel(q.status)}</span>
                    </div>
                `).join('');
            } catch (error) {
                console.error('Gagal mengambil data antrian:', error);
            }
        }

        fetchQueues();
        setInterval(fetchQueues, 2000);
    </script>
</body>
</html>
