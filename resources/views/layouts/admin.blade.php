<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - Sinema Tegal')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/css/admin.css?v={{ filemtime(public_path('css/admin.css')) }}">
    @yield('styles')
</head>
<body>
    <a href="#adminMainContent" class="skip-to-content">Lewati ke konten admin</a>

    <div class="admin-shell">
        <!-- Mobile Sidebar Backdrop -->
        <div id="adminSidebarBackdrop" class="admin-sidebar-backdrop"></div>

        <!-- Dedicated Backend Sidebar -->
        <aside id="adminSidebar" class="admin-sidebar" aria-label="Menu Admin">
            <div class="admin-sidebar-brand">
                <a href="{{ route('admin.dashboard') }}" class="admin-brand-link">
                    <img decoding="async" src="/images/logo-icon.svg" alt="Sinema Tegal">
                    <div class="admin-brand-text">
                        <span class="admin-brand-name">Sinema Tegal</span>
                        <span class="admin-brand-role">ADMIN BACKEND</span>
                    </div>
                </a>
                <button type="button" id="adminSidebarClose" class="admin-sidebar-close" aria-label="Tutup menu admin">✕</button>
            </div>

            <nav class="admin-sidebar-nav" aria-label="Navigasi panel admin">
                <div class="admin-nav-section">Kelola Konten</div>
                <button type="button" class="admin-nav-item active" data-admin-tab="moviesTab" onclick="window.switchAdminTab?.('moviesTab')">
                    <x-icon name="film" :size="17" />
                    <span>Katalog Film</span>
                </button>
                <button type="button" class="admin-nav-item" data-admin-tab="tracksTab" onclick="window.switchAdminTab?.('tracksTab')">
                    <x-icon name="music" :size="17" />
                    <span>Tembang Musik</span>
                </button>
                <button type="button" class="admin-nav-item" data-admin-tab="formTab" onclick="window.switchAdminTab?.('formTab')">
                    <x-icon name="video" :size="17" />
                    <span>Tambah Konten</span>
                </button>

                <div class="admin-nav-section">Operasional</div>
                <button type="button" class="admin-nav-item" data-admin-tab="ticketsTab" onclick="window.switchAdminTab?.('ticketsTab')">
                    <x-icon name="ticket" :size="17" />
                    <span>Transaksi Tiket</span>
                </button>
                <button type="button" class="admin-nav-item" data-admin-tab="usersTab" onclick="window.switchAdminTab?.('usersTab')">
                    <x-icon name="user" :size="17" />
                    <span>Pengguna &amp; VIP</span>
                </button>

                <div class="admin-nav-section">Tautan Frontend</div>
                <a href="{{ route('home') }}" class="admin-nav-item">
                    <x-icon name="home" :size="17" />
                    <span>Lihat Website Utama</span>
                </a>
            </nav>

            <div class="admin-sidebar-footer">
                @auth
                    <div class="admin-user-card">
                        <img decoding="async" src="{{ Auth::user()->avatar ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100' }}" alt="Avatar {{ Auth::user()->name }}" class="admin-user-avatar">
                        <div style="min-width: 0; flex: 1;">
                            <div class="admin-user-name">{{ Auth::user()->name }}</div>
                            <div class="admin-user-email">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm" style="width: 100%;">
                            Keluar dari Admin
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm" style="width: 100%;">
                        Masuk Akun Admin
                    </a>
                @endauth
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="admin-workspace">
            <header class="admin-topbar">
                <div class="admin-topbar-left">
                    <button type="button" id="adminSidebarToggle" class="admin-menu-toggle" aria-label="Buka menu admin" aria-expanded="false" aria-controls="adminSidebar">
                        <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>
                    <div class="admin-breadcrumb">
                        <span>Backend</span>
                        <span>/</span>
                        <strong>Pusat Kendali</strong>
                    </div>
                </div>

                <div class="admin-topbar-actions">
                    <button type="button" onclick="window.switchAdminTab?.('formTab')" class="btn btn-primary btn-sm hide-sm">
                        + Tambah Konten
                    </button>
                    <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">
                        Lihat Web
                    </a>
                </div>
            </header>

            <main id="adminMainContent" class="admin-main">
                <div class="container" aria-live="polite">
                    @if(session('success'))
                        <div class="flash-message flash-success" role="status">
                            <x-icon name="check-circle" :size="18" />
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="flash-message flash-error" role="alert">
                            <x-icon name="alert-triangle" :size="18" />
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif
                    @if(session('warning') || session('info'))
                        <div class="flash-message flash-warning" role="status">
                            <x-icon name="info" :size="18" />
                            <span>{{ session('warning') ?? session('info') }}</span>
                        </div>
                    @endif
                </div>

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Accessible Confirmation Dialog (Replaces native browser confirm()) -->
    <div id="confirmActionModal" class="modal-backdrop" role="alertdialog" aria-modal="true" aria-labelledby="confirmModalTitle" aria-describedby="confirmModalDesc">
        <div class="modal-box" style="max-width: 440px;">
            <button type="button" class="modal-close" id="confirmModalCloseBtn" aria-label="Tutup dialog konfirmasi">✕</button>
            <div style="display: flex; align-items: flex-start; gap: 0.85rem; margin-bottom: 1.25rem;">
                <div class="confirm-modal-icon" aria-hidden="true">
                    <x-icon name="alert-triangle" :size="20" />
                </div>
                <div>
                    <h3 id="confirmModalTitle" style="font-size: 1.15rem; color: var(--text-main); font-weight: 800; margin: 0 0 0.35rem;">Konfirmasi Tindakan</h3>
                    <p id="confirmModalDesc" style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.55; margin: 0;">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
                </div>
            </div>
            <div class="confirm-modal-actions">
                <button type="button" id="confirmModalCancelBtn" class="btn btn-secondary">Batal</button>
                <button type="button" id="confirmModalProceedBtn" class="btn btn-crimson">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            const toggleBtn = document.getElementById('adminSidebarToggle');
            const closeBtn = document.getElementById('adminSidebarClose');

            const closeSidebar = () => {
                if (sidebar) sidebar.classList.remove('is-open');
                if (backdrop) backdrop.classList.remove('is-open');
                if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
            };

            const openSidebar = () => {
                if (sidebar) sidebar.classList.add('is-open');
                if (backdrop) backdrop.classList.add('is-open');
                if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
            };

            window.closeAdminSidebar = closeSidebar;

            if (toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    if (sidebar?.classList.contains('is-open')) {
                        closeSidebar();
                    } else {
                        openSidebar();
                    }
                });
            }
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (backdrop) backdrop.addEventListener('click', closeSidebar);

            // Password visibility toggle buttons
            document.querySelectorAll('[data-password-toggle]').forEach((toggleBtn) => {
                toggleBtn.addEventListener('click', () => {
                    const targetId = toggleBtn.getAttribute('data-password-toggle');
                    const input = document.getElementById(targetId);
                    if (!input) return;
                    const showing = input.type === 'password';
                    input.type = showing ? 'text' : 'password';
                    toggleBtn.setAttribute('aria-pressed', String(showing));
                    toggleBtn.setAttribute('aria-label', showing ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                    const iconShow = toggleBtn.querySelector('.icon-show');
                    const iconHide = toggleBtn.querySelector('.icon-hide');
                    if (iconShow) iconShow.hidden = showing;
                    if (iconHide) iconHide.hidden = !showing;
                });
            });

            // Confirmation modal handler for destructive forms
            const confirmModal = document.getElementById('confirmActionModal');
            const confirmTitleEl = document.getElementById('confirmModalTitle');
            const confirmDescEl = document.getElementById('confirmModalDesc');
            const confirmProceedBtn = document.getElementById('confirmModalProceedBtn');
            const confirmCancelBtn = document.getElementById('confirmModalCancelBtn');
            const confirmCloseBtn = document.getElementById('confirmModalCloseBtn');
            let pendingConfirmForm = null;

            const closeConfirmModal = () => {
                if (confirmModal) confirmModal.classList.remove('is-open');
                pendingConfirmForm = null;
            };

            if (confirmCancelBtn) confirmCancelBtn.addEventListener('click', closeConfirmModal);
            if (confirmCloseBtn) confirmCloseBtn.addEventListener('click', closeConfirmModal);
            if (confirmModal) {
                confirmModal.addEventListener('click', (e) => {
                    if (e.target === confirmModal) closeConfirmModal();
                });
            }
            if (confirmProceedBtn) {
                confirmProceedBtn.addEventListener('click', () => {
                    if (!pendingConfirmForm) return;
                    const formToSubmit = pendingConfirmForm;
                    formToSubmit.dataset.confirmed = '1';
                    closeConfirmModal();
                    if (typeof formToSubmit.requestSubmit === 'function') {
                        formToSubmit.requestSubmit();
                    } else {
                        formToSubmit.submit();
                    }
                });
            }

            // Close overlay modals on backdrop click or Escape
            document.querySelectorAll('.modal-overlay').forEach((overlay) => {
                overlay.addEventListener('click', (e) => {
                    if (e.target === overlay) overlay.classList.remove('is-active');
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key !== 'Escape') return;
                closeSidebar();
                closeConfirmModal();
                document.querySelectorAll('.modal-overlay.is-active').forEach((m) => m.classList.remove('is-active'));
            });

            // Confirm + double-submit loading guard
            document.addEventListener('submit', (e) => {
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;

                const confirmMsg = form.getAttribute('data-confirm-message');
                if (confirmMsg && form.dataset.confirmed !== '1' && confirmModal) {
                    e.preventDefault();
                    pendingConfirmForm = form;
                    if (confirmTitleEl) confirmTitleEl.textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
                    if (confirmDescEl) confirmDescEl.textContent = confirmMsg;
                    if (confirmProceedBtn) confirmProceedBtn.textContent = form.getAttribute('data-confirm-label') || 'Ya, Lanjutkan';
                    confirmModal.classList.add('is-open');
                    if (confirmCancelBtn) confirmCancelBtn.focus();
                    return;
                }

                const submitBtn = e.submitter || form.querySelector('button[type="submit"][data-loading-text]');
                if (submitBtn && submitBtn.hasAttribute('data-loading-text')) {
                    if (submitBtn.dataset.submitting === '1') {
                        e.preventDefault();
                        return;
                    }
                    submitBtn.dataset.submitting = '1';
                    submitBtn.classList.add('is-loading');
                    submitBtn.disabled = true;
                    submitBtn.textContent = submitBtn.getAttribute('data-loading-text');
                }
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
