<button type="button" class="logout-trigger" onclick="openEduLogout()">
    <x-lucide-log-out style="width: 16px; height: 16px;" />
    <span>Logout</span>
</button>

<form id="edu-logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<div class="edu-logout-overlay" id="eduLogoutModal">
    <div class="edu-logout-modal">

        <div class="edu-logout-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10 17l5-5-5-5M15 12H3"/>
                <path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/>
            </svg>
        </div>

        <h2>Keluar dari akun?</h2>
        <p>Apakah Anda yakin ingin keluar dari akun ini?</p>

        <div class="edu-logout-actions">
            <button type="button" class="edu-cancel-btn" onclick="closeEduLogout()">
                Batal
            </button>

            <button type="button" class="edu-confirm-btn" onclick="confirmEduLogout()">
                Logout
            </button>
        </div>

    </div>
</div>

<style>
    .logout-trigger {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        border: 0;
        background: transparent;
        color: white;
        font-size: 14px;
        cursor: pointer;
        padding: 0;
    }

    .edu-logout-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .edu-logout-overlay.show {
        display: flex;
    }

    .edu-logout-modal {
        width: 100%;
        max-width: 380px;
        background: white;
        border-radius: 14px;
        padding: 32px 24px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        animation: scaleIn 0.2s ease-in-out;
    }

    @keyframes scaleIn {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .edu-logout-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: #e0f2fe;
        color: #0284c7;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .edu-logout-icon svg {
        width: 32px;
        height: 32px;
    }

    .edu-logout-modal h2 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 6px;
        color: #111;
    }

    .edu-logout-modal p {
        font-size: 13px;
        color: #666;
        margin-bottom: 24px;
    }

    .edu-logout-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
    }

    .edu-logout-actions button {
        flex: 1;
        height: 38px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: .2s;
    }

    .edu-cancel-btn {
        background: white;
        border: 1px solid #cbd5e1;
        color: #334155;
    }

    .edu-cancel-btn:hover {
        background: #f8fafc;
    }

    .edu-confirm-btn {
        background: #1264f5;
        border: 1px solid #1264f5;
        color: white;
        box-shadow: 0 2px 4px rgba(18, 100, 245, 0.2);
    }

    .edu-confirm-btn:hover {
        background: #0753d8;
    }

    .edu-confirm-btn:disabled {
        opacity: .6;
        cursor: wait;
    }
</style>

<script>
    function openEduLogout() {
        document.getElementById('eduLogoutModal').classList.add('show');
    }

    function closeEduLogout() {
        document.getElementById('eduLogoutModal').classList.remove('show');
    }

    function confirmEduLogout() {
        const button = document.querySelector('.edu-confirm-btn');
        button.disabled = true;
        button.textContent = 'Memproses...';

        document.getElementById('edu-logout-form').submit();
    }

    document.getElementById('eduLogoutModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeEduLogout();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeEduLogout();
        }
    });
</script>