<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="nomor-antrean">
        {{ $current ? str_pad($current->queue_number, 3, '0', STR_PAD_LEFT) : '-' }}/{{ str_pad($queues->count(), 3, '0', STR_PAD_LEFT) }}
    </div>
    <div class="container">
        <div class="card">
            <span class="status-badge {{ $current ? 'status-' . $current->status : 'status-empty' }}">
                {{ $current ? ucfirst($current->status) : 'Kosong' }}
            </span>
            <div class="card-title">
                Antrean Nomor:
            </div>
            <div class="card-antrean">
                @if ($current)
                    {{ $current ? str_pad($current->queue_number, 3, '0', STR_PAD_LEFT) : '-' }}
                @endif
            </div>
            @if (session('info'))
                <div class="alert-info">
                    {{ session('info') }}
                </div>
            @endif
        </div>
    </div>
    <div class="btn">
        <form action="{{ route('admin.prev') }}" method="post">
            @csrf
            <button type="submit" class="btn-prev">
                Prev
            </button>
        </form>
        <form action="{{ route('admin.next') }}" method="post">
            @csrf 
            <button type="submit" class="btn-next">
                Next
            </button>
        </form>
    </div>
    
    <form action="{{ route('logout') }}" method="post">
        @csrf 
        <button type="submit" class="btn-logout">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-out preview-icon"><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/></svg>
        </button>
    </form>
    <button type="button" class="btn-modal" id="btn-open">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-list preview-icon"><path d="M3 5h.01"/><path d="M3 12h.01"/><path d="M3 19h.01"/><path d="M8 5h13"/><path d="M8 12h13"/><path d="M8 19h13"/></svg>
    </button>
    <form action="{{ route('admin.store') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="btn-tambah">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus preview-icon"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
        </button>
    </form>
    <div class="antrean-modal" id="antrean-modal">
        <div class="modal-header">
            <span>DAFTAR ANTREAN</span>
            <button type="button" class="btn-close" id="btn-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-x preview-icon"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
            </button>
        </div>
        <div class="modal-body">
            @forelse ($queues as $q)
                <div class="queue-item {{ $q->status === 'serving' ? 'is-serving' : '' }}">
                    <span class="queue-num">
                        {{ str_pad($q->queue_number, 3, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="badge badge-{{ $q->status }}">
                        {{ $q->status === 'serving' ? 'serving' : ($q->status === 'completed' ? 'completed' : 'waiting') }}
                    </span>
                </div>
            @empty
                <p style="text-align: center; color: #888;">Belum ada data antrean.</p>
            @endforelse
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
    </script>
</body>
</html>