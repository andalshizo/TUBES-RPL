<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'BRZYLE Perfume'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --maroon: #9A3F5F;
            --maroon-dark: #671738;
            --pink: #E97FA1;
            --pink-light: #FFD9E2;
            --pink-tint: #EDDFE2;
            --bg: #F8F9FA;
            --card: #FFFFFF;
            --text: #191C1D;
            --text-muted: #655C5F;
            --text-soft: #544246;
            --border: rgba(217, 192, 197, 0.3);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
        }
        a { text-decoration: none; color: inherit; }
        button { font-family: inherit; cursor: pointer; }

        .app { display: flex; min-height: 100vh; }

        .sidebar {
            width: 260px;
            flex-shrink: 0;
            background: var(--bg);
            box-shadow: 4px 0 20px rgba(0,0,0,0.03);
            display: flex;
            flex-direction: column;
            padding: 32px 0;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .brand { padding: 0 24px 40px; }
        .brand-name { font-size: 28px; font-weight: 700; letter-spacing: 2.8px; color: var(--maroon); line-height: 1; }
        .brand-sub { font-size: 11px; font-weight: 600; letter-spacing: 3px; color: var(--text-muted); margin-top: 6px; }

        .nav { flex: 1; padding: 0 8px; display: flex; flex-direction: column; gap: 4px; }
        .nav-link {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 16px; border-radius: 8px;
            font-size: 15px; color: var(--text-muted); font-weight: 500;
        }
        .nav-link:hover { background: rgba(154,63,95,0.06); }
        .nav-link.active { background: var(--pink-tint); color: var(--maroon); font-weight: 700; }
        .nav-link svg { flex-shrink: 0; }

        .nav-footer { padding: 8px 16px 0; border-top: 1px solid var(--border); margin: 16px 8px 0; padding-top: 16px; }

        .main { flex: 1; min-width: 0; }
        .header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 16px 32px; background: rgba(248,249,250,0.85); backdrop-filter: blur(6px);
            position: sticky; top: 0; z-index: 5; border-bottom: 1px solid var(--border);
        }
        .header-title { font-size: 20px; font-weight: 700; color: var(--maroon); }
        .search-box {
            display: flex; align-items: center; gap: 8px;
            background: #F3F4F5; border-radius: 9999px; padding: 9px 16px;
            width: 320px; max-width: 40vw;
        }
        .search-box input { border: none; background: none; outline: none; font-size: 14px; width: 100%; color: var(--text); }
        .search-box svg { flex-shrink: 0; opacity: 0.6; }

        .header-right { display: flex; align-items: center; gap: 16px; }
        .cart-badge {
            position: relative; width: 40px; height: 40px; border-radius: 9999px;
            display: flex; align-items: center; justify-content: center;
            background: var(--pink-tint);
        }
        .cart-badge .count {
            position: absolute; top: -4px; right: -4px; background: var(--maroon-dark);
            color: #fff; font-size: 10px; font-weight: 700; border-radius: 9999px;
            min-width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;
            border: 2px solid #fff;
        }
        .user-chip { display: flex; align-items: center; gap: 10px; }
        .avatar {
            width: 40px; height: 40px; border-radius: 9999px; background: var(--maroon);
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px; border: 2px solid var(--pink-light);
        }
        .user-meta { line-height: 1.3; }
        .user-name { font-size: 13px; font-weight: 700; color: var(--text); }
        .user-role { font-size: 10px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: var(--text-soft); }

        .content { padding: 32px; }

        .card { background: var(--card); border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); }
        .btn-primary {
            background: var(--maroon); color: #fff; border: none; border-radius: 8px;
            padding: 10px 20px; font-weight: 600; font-size: 14px;
        }
        .btn-primary:hover { background: var(--maroon-dark); }
        .btn-outline {
            background: #fff; color: var(--maroon); border: 1px solid var(--maroon); border-radius: 8px;
            padding: 10px 20px; font-weight: 600; font-size: 14px;
        }
        .flash {
            padding: 10px 16px; border-radius: 8px; font-size: 14px; margin-bottom: 16px;
        }
        .flash-ok { background: #eaf6ec; color: #1e7a34; }
        .flash-err { background: #fdecea; color: #b3261e; }

        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5); z-index: 1000; justify-content: center; align-items: center;
        }
        .modal-overlay.show { display: flex !important; animation: fadeIn 0.3s ease; }
        .modal {
            background: white; border-radius: 16px; width: 90%; max-width: 400px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15); animation: slideUp 0.4s ease; overflow: hidden;
        }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-name">BRZYLE</div>
            <div class="brand-sub">PERFUME</div>
        </div>
        <nav class="nav">
            <a href="<?php echo e(route('kasir.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('kasir.dashboard') ? 'active' : ''); ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10l9-7 9 7v9a2 2 0 0 1-2 2h-4v-6H9v6H5a2 2 0 0 1-2-2z"/></svg>
                Beranda
            </a>
            <a href="<?php echo e(route('kasir.produk.index')); ?>" class="nav-link <?php echo e(request()->routeIs('kasir.produk.*') ? 'active' : ''); ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 7H4a1 1 0 00-1 1v11a2 2 0 002 2h14a2 2 0 002-2V8a1 1 0 00-1-1z"/><path d="M16 7V5a4 4 0 00-8 0v2"/></svg>
                Produk
            </a>
            <a href="<?php echo e(route('kasir.botol.index')); ?>" class="nav-link <?php echo e(request()->routeIs('kasir.botol.*') ? 'active' : ''); ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 2h4M9 22h6a1 1 0 001-1v-8.34a4 4 0 00-1-2.64L14 8V4h1V2H9v2h1v4l-1 2.02a4 4 0 00-1 2.64V21a1 1 0 001 1z"/></svg>
                Botol
            </a>
            <a href="<?php echo e(route('kasir.keranjang.index')); ?>" class="nav-link <?php echo e(request()->routeIs('kasir.keranjang.*') ? 'active' : ''); ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2l1.5 5M6 2H2M6 2l1.5 5m0 0L9 12h9l3-7H7.5zM9 12l-1 5h11M9 17a2 2 0 100 4 2 2 0 000-4zm10 0a2 2 0 100 4 2 2 0 000-4z"/></svg>
                Keranjang
                <?php if($cartCount > 0): ?>
                    <span style="margin-left:auto; background:var(--maroon); color:#fff; font-size:11px; font-weight:700; border-radius:9999px; min-width:20px; height:20px; display:flex; align-items:center; justify-content:center;"><?php echo e($cartCount); ?></span>
                <?php endif; ?>
            </a>
            <a href="<?php echo e(route('kasir.transaksi.index')); ?>" class="nav-link <?php echo e(request()->routeIs('kasir.transaksi.*') || request()->routeIs('kasir.struk.*') ? 'active' : ''); ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/><path d="M9 15h6M9 11h6M9 19h3"/></svg>
                Riwayat Transaksi
            </a>
        </nav>
        <div class="nav-footer">
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="nav-link" style="width:100%; border:none; background:none; text-align:left;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="header">
            <div class="header-title"><?php echo $__env->yieldContent('page_title', 'BRZYLE Perfume'); ?></div>
            <?php if (! empty(trim($__env->yieldContent('search_placeholder')))): ?>
                <form method="GET" class="search-box">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                    <?php $__currentLoopData = request()->except(['search', 'page']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($value); ?>">
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="<?php echo $__env->yieldContent('search_placeholder', 'Cari...'); ?>">
                </form>
            <?php else: ?>
                <div></div>
            <?php endif; ?>
            <div class="header-right">
                <a href="<?php echo e(route('kasir.keranjang.index')); ?>" class="cart-badge">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#9A3F5F" stroke-width="2"><path d="M6 2l1.5 5M6 2H2M6 2l1.5 5m0 0L9 12h9l3-7H7.5zM9 12l-1 5h11M9 17a2 2 0 100 4 2 2 0 000-4zm10 0a2 2 0 100 4 2 2 0 000-4z"/></svg>
                    <?php if($cartCount > 0): ?><span class="count"><?php echo e($cartCount); ?></span><?php endif; ?>
                </a>
                <div class="user-chip">
                    <div class="avatar"><?php echo e(strtoupper(substr(auth('kasir')->user()->nama_kasir, 0, 1))); ?></div>
                    <div class="user-meta">
                        <div class="user-name"><?php echo e(auth('kasir')->user()->nama_kasir); ?></div>
                        <div class="user-role">Kasir</div>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
            <?php if(session('status')): ?>
                <div class="flash flash-ok"><?php echo e(session('status')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="flash flash-err"><?php echo e(session('error')); ?></div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>

<!-- Satu-satunya Modal Popup Berhasil Login -->
<div class="modal-overlay" id="successModal">
    <div class="modal">
        <div class="modal-header" style="background: #4CAF50; padding: 24px; display: flex; align-items: center; gap: 12px;">
            <svg viewBox="0 0 24 24" fill="none" style="width: 24px; height: 24px; stroke: white; stroke-width: 2;">
                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"/>
                <path d="M9 12L11 14L15 10"/>
            </svg>
            <h3 style="color: white; font-size: 18px; font-weight: 700; margin: 0;">Login Berhasil</h3>
        </div>
        <div class="modal-body" style="padding: 32px 24px; text-align: center;">
            <div class="modal-icon" style="width: 64px; height: 64px; background: #E8F5E9; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <svg viewBox="0 0 24 24" fill="none" style="width: 32px; height: 32px; stroke: #4CAF50; stroke-width: 2;">
                    <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"/>
                    <path d="M9 12L11 14L15 10"/>
                </svg>
            </div>
            <h4 class="modal-title" style="font-size: 20px; font-weight: 700; color: #111827; margin-bottom: 8px;">Selamat Datang!</h4>
            <p class="modal-message" style="color: #6B7280; line-height: 1.6; margin-bottom: 24px;">
                Selamat bekerja di sistem BRZYLE Perfume.
            </p>
            <button class="modal-button" onclick="hideSuccessModal()" style="background: #4CAF50; color: white; border: none; border-radius: 10px; padding: 14px 28px; font-size: 15px; font-weight: 600; cursor: pointer; transition: background 0.3s; min-width: 120px;">
                OK, Terima Kasih
            </button>
        </div>
    </div>
</div>

<!-- Modal Popup Notifikasi -->
<div class="modal-overlay" id="notificationModal">
    <div class="modal">
        <div class="modal-header" style="padding: 24px; display: flex; align-items: center; gap: 12px;" id="notificationHeader">
            <!-- Header akan diisi oleh JavaScript -->
        </div>
        <div class="modal-body" style="padding: 32px 24px; text-align: center;">
            <div class="modal-icon" style="width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;" id="notificationIcon">
                <!-- Icon akan diisi oleh JavaScript -->
            </div>
            <h4 class="modal-title" style="font-size: 20px; font-weight: 700; color: #111827; margin-bottom: 8px;" id="notificationTitle">Notifikasi</h4>
            <p class="modal-message" style="color: #6B7280; line-height: 1.6; margin-bottom: 24px;" id="notificationMessage">
                <!-- Pesan akan diisi oleh JavaScript -->
            </p>
            <div style="display: flex; gap: 12px; justify-content: center;" id="notificationButtons">
                <button class="modal-button" onclick="hideNotificationModal()" style="background: #9A3F5F; color: white; border: none; border-radius: 10px; padding: 14px 28px; font-size: 15px; font-weight: 600; cursor: pointer; transition: background 0.3s; min-width: 120px;" id="primaryButton">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // ================================
    // Konfigurasi notifikasi umum (keranjang, botol, dsb)
    // ================================
    const notificationConfigs = {
        'cart_item': {
            headerColor: '#9A3F5F',
            headerIcon: '<svg viewBox="0 0 24 24" fill="none" style="width: 24px; height: 24px; stroke: white; stroke-width: 2;"><path d="M6 2l1.5 5M6 2H2M6 2l1.5 5m0 0L9 12h9l3-7H7.5zM9 12l-1 5h11M9 17a2 2 0 100 4 2 2 0 000-4zm10 0a2 2 0 100 4 2 2 0 000-4z"/></svg>',
            headerText: 'Item Keranjang',
            iconColor: '#EDDFE2',
            iconSvg: '<svg viewBox="0 0 24 24" fill="none" style="width: 32px; height: 32px; stroke: #9A3F5F; stroke-width: 2;"><path d="M9 12L11 14L15 10"/></svg>',
            title: 'Item Berhasil Ditambahkan',
            showSecondaryButton: true,
            secondaryButtonText: 'Lihat Keranjang',
            secondaryButtonUrl: '<?php echo e(route("kasir.keranjang.index")); ?>',
            secondaryButtonColor: '#9A3F5F'
        },
        'botol_selected': {
            headerColor: '#9A3F5F',
            headerIcon: '<svg viewBox="0 0 24 24" fill="none" style="width: 24px; height: 24px; stroke: white; stroke-width: 2;"><path d="M10 2h4M9 22h6a1 1 0 001-1v-8.34a4 4 0 00-1-2.64L14 8V4h1V2H9v2h1v4l-1 2.02a4 4 0 00-1 2.64V21a1 1 0 001 1z"/></svg>',
            headerText: 'Botol Dipilih',
            iconColor: '#EDDFE2',
            iconSvg: '<svg viewBox="0 0 24 24" fill="none" style="width: 32px; height: 32px; stroke: #9A3F5F; stroke-width: 2;"><path d="M9 12L11 14L15 10"/></svg>',
            title: 'Botol Berhasil Dipilih',
            showSecondaryButton: true,
            secondaryButtonText: 'Pilih Parfum',
            secondaryButtonUrl: '<?php echo e(route("kasir.produk.index")); ?>',
            secondaryButtonColor: '#9A3F5F'
        },
        'success': {
            headerColor: '#4CAF50',
            headerIcon: '<svg viewBox="0 0 24 24" fill="none" style="width: 24px; height: 24px; stroke: white; stroke-width: 2;"><path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"/><path d="M9 12L11 14L15 10"/></svg>',
            headerText: 'Berhasil',
            iconColor: '#E8F5E9',
            iconSvg: '<svg viewBox="0 0 24 24" fill="none" style="width: 32px; height: 32px; stroke: #4CAF50; stroke-width: 2;"><path d="M9 12L11 14L15 10"/></svg>',
            title: 'Operasi Berhasil',
            showSecondaryButton: false
        }
    };

    function showNotificationModal(type, message, customTitle) {
        const modal = document.getElementById('notificationModal');
        if (!modal) return;

        const config = notificationConfigs[type] || notificationConfigs['success'];

        const header = document.getElementById('notificationHeader');
        header.style.backgroundColor = config.headerColor;
        header.innerHTML = config.headerIcon + '<h3 style="color: white; font-size: 18px; font-weight: 700; margin: 0;">' + config.headerText + '</h3>';

        const icon = document.getElementById('notificationIcon');
        icon.style.backgroundColor = config.iconColor;
        icon.innerHTML = config.iconSvg;

        const title = document.getElementById('notificationTitle');
        title.textContent = customTitle || config.title;

        const messageEl = document.getElementById('notificationMessage');
        messageEl.innerHTML = message;

        const buttonsContainer = document.getElementById('notificationButtons');
        buttonsContainer.innerHTML = '';

        const primaryButton = document.createElement('button');
        primaryButton.className = 'modal-button';
        primaryButton.onclick = hideNotificationModal;
        primaryButton.style.cssText = 'background: #9A3F5F; color: white; border: none; border-radius: 10px; padding: 14px 28px; font-size: 15px; font-weight: 600; cursor: pointer; transition: background 0.3s; min-width: 120px;';
        primaryButton.textContent = 'OK';
        buttonsContainer.appendChild(primaryButton);

        if (config.showSecondaryButton) {
            const secondaryButton = document.createElement('a');
            secondaryButton.className = 'modal-button';
            secondaryButton.href = config.secondaryButtonUrl;
            secondaryButton.style.cssText = 'background: ' + config.secondaryButtonColor + '; color: white; border: none; border-radius: 10px; padding: 14px 28px; font-size: 15px; font-weight: 600; cursor: pointer; transition: background 0.3s; min-width: 120px; text-decoration: none; display: inline-block;';
            secondaryButton.textContent = config.secondaryButtonText;
            buttonsContainer.appendChild(secondaryButton);
        }

        modal.classList.add('show');
    }

    function hideNotificationModal() {
        const modal = document.getElementById('notificationModal');
        if (modal) modal.classList.remove('show');
    }

    // ================================
    // Modal khusus "Login Berhasil"
    // ================================
    function showSuccessModal() {
        const modal = document.getElementById('successModal');
        if (!modal) return;
        modal.classList.add('show');
    }

    function hideSuccessModal() {
        const modal = document.getElementById('successModal');
        if (modal) modal.classList.remove('show');
    }

    // ================================
    // Event listener umum
    // ================================
    document.addEventListener('DOMContentLoaded', function() {
        // Klik di luar modal notifikasi -> tutup
        const notifModal = document.getElementById('notificationModal');
        if (notifModal) {
            notifModal.addEventListener('click', function(e) {
                if (e.target === this) hideNotificationModal();
            });
        }

        // Klik di luar modal login -> tutup
        const successModal = document.getElementById('successModal');
        if (successModal) {
            successModal.addEventListener('click', function(e) {
                if (e.target === this) hideSuccessModal();
            });
        }

        // Cek session status dari server
        <?php if(session('status')): ?>
            const status = "<?php echo e(session('status')); ?>";

            if (status === 'Berhasil login.' || status.toLowerCase().includes('berhasil login')) {
                // Login berhasil -> tampilkan modal khusus
                setTimeout(function() {
                    showSuccessModal();
                }, 500);
            } else if (status.toLowerCase().includes('ditambahkan ke keranjang')) {
                showNotificationModal('cart_item', '<strong>' + status + '</strong>');
            } else if (status.toLowerCase().includes('dipilih') && status.toLowerCase().includes('botol')) {
                showNotificationModal('botol_selected', '<strong>' + status + '</strong>');
            } else {
                showNotificationModal('success', '<strong>' + status + '</strong>');
            }
        <?php endif; ?>

        <?php if(session('error')): ?>
            const error = "<?php echo e(session('error')); ?>";
            const header = document.getElementById('notificationHeader');
            const icon = document.getElementById('notificationIcon');
            const title = document.getElementById('notificationTitle');
            const message = document.getElementById('notificationMessage');
            const buttonsContainer = document.getElementById('notificationButtons');

            if (header && icon && title && message) {
                header.style.backgroundColor = '#B3261E';
                header.innerHTML = '<svg viewBox="0 0 24 24" fill="none" style="width: 24px; height: 24px; stroke: white; stroke-width: 2;"><path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"/><path d="M12 8V12"/><path d="M12 16H12.01"/></svg><h3 style="color: white; font-size: 18px; font-weight: 700; margin: 0;">Error</h3>';

                icon.style.backgroundColor = '#FDECEA';
                icon.innerHTML = '<svg viewBox="0 0 24 24" fill="none" style="width: 32px; height: 32px; stroke: #B3261E; stroke-width: 2;"><path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"/><path d="M15 9L9 15"/><path d="M9 9L15 15"/></svg>';

                title.textContent = 'Terjadi Kesalahan';
                message.innerHTML = '<strong>' + error + '</strong>';

                if (buttonsContainer) {
                    buttonsContainer.innerHTML = '';
                    const okButton = document.createElement('button');
                    okButton.className = 'modal-button';
                    okButton.onclick = hideNotificationModal;
                    okButton.style.cssText = 'background: #9A3F5F; color: white; border: none; border-radius: 10px; padding: 14px 28px; font-size: 15px; font-weight: 600; cursor: pointer; transition: background 0.3s; min-width: 120px;';
                    okButton.textContent = 'OK';
                    buttonsContainer.appendChild(okButton);
                }

                document.getElementById('notificationModal').classList.add('show');
                setTimeout(function() {
                    hideNotificationModal();
                }, 5000);
            }
        <?php endif; ?>
    });

    // Tombol ESC untuk tutup semua modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            hideNotificationModal();
            hideSuccessModal();
        }
    });
</script>
</body>
</html><?php /**PATH C:\laragon\www\pos-parfum-1.2\resources\views/layouts/kasir.blade.php ENDPATH**/ ?>