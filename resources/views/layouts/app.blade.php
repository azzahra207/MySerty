<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MySerti | Create Sertifikat</title>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="icon" type="image/svg" href="{{asset('images/Logo MySerti.png')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 78px;
            --navy: #1e2a3e;
            --navy-soft: #2c3e58;
            --emas: #e5bc62;
            --emas-hover: #d9ab4c;
            --emas-border: #e5cf86;
            --emas-teks: #8a6d1a;
            --krem: #fffaf0;
            --sidebar-bg: #ffffff;
            --sidebar-border: #ede3c8;
            --sidebar-text: #5b6678;
            --sidebar-text-active: #1e2a3e;
            --sidebar-hover-bg: #fffaf0;
            --sidebar-active-bg: #fdf3dc;
            --sidebar-transition: 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            --topbar-height: 68px;
            --emas-tua:#ca8b16;
            --blue-light:rgb(18, 171, 241);
            --yellow:rgb(243, 227, 3);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #faf7f0;
            min-height: 100vh;
            padding-left: var(--sidebar-width);
            transition: padding-left var(--sidebar-transition);
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            height: 100dvh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--sidebar-border);
            display: flex;
            flex-direction: column;
            z-index: 1100;
            transition: width var(--sidebar-transition), transform var(--sidebar-transition);
            overflow: hidden;
        }

        /* Brand */
        .text-brand {
            font-family: 'SF Pro Rounded', 'Nunito', 'Quicksand', 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color:var(--yellow);
            font-weight:bold;
        }
        .text-brand > span {
            color:var(--blue-light);
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 0 16px;
            height: var(--topbar-height);
            flex-shrink: 0;
            border-bottom: 1px solid var(--sidebar-border);
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            text-decoration: none;
            color: #1e2a3e;
            font-weight: 700;
        }
        .sidebar-logo > span {
            font-size:2em;
        }

        .logoNav {
            height: 40px;
            width: 40px;         
            object-fit: contain; 
            flex-shrink: 0;
        }

        .sidebar-collapse-btn,
        .sidebar-close-btn {
            background: var(--krem);
            border: 1px solid var(--sidebar-border);
            color: var(--emas-teks);
            width: 32px;
            height: 32px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
        }
        .sidebar-collapse-btn { display: flex; }
        .sidebar-close-btn    { display: none; font-size: 1rem; }
        .sidebar-collapse-btn:hover,
        .sidebar-close-btn:hover { background: var(--sidebar-active-bg); color: var(--navy); }
        .sidebar-collapse-btn i { font-size: 0.85rem; transition: transform 0.3s; }

        /* Nav */
        .sidebar-nav {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 12px 0;
        }
        .sidebar-nav::-webkit-scrollbar { width: 6px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }

        .sidebar-menu { list-style: none; margin: 0; padding: 0 12px; }
        .sidebar-item { margin-bottom: 4px; }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            text-decoration: none;
            color: var(--sidebar-text);
            font-weight: 500;
            font-size: 0.94rem;
            white-space: nowrap;
            position: relative;
            transition: background 0.2s, color 0.2s;
        }
        .sidebar-link:hover { background: var(--sidebar-hover-bg); color: var(--sidebar-text-active); }

        .sidebar-item.active > .sidebar-link {
            background: var(--sidebar-active-bg);
            color: var(--sidebar-text-active);
            font-weight: 600;
        }
        .sidebar-item.active > .sidebar-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 20%;
            height: 60%;
            width: 3px;
            background: var(--emas);
            border-radius: 0 3px 3px 0;
        }

        .sidebar-link > i:first-child {
            width: 20px;
            text-align: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }
        .sidebar-link span { flex: 1; }

        .submenu-arrow { font-size: 0.7rem; transition: transform 0.3s; }
        .sidebar-item.submenu-open > .sidebar-link .submenu-arrow { transform: rotate(180deg); }

        /* Submenu */
        .sidebar-submenu {
            list-style: none;
            padding: 0;
            margin: 0;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        .sidebar-item.submenu-open .sidebar-submenu { max-height: 300px; padding: 4px 0; }

        .sidebar-submenu li a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 14px 9px 46px;
            text-decoration: none;
            color: #64748b;
            font-size: 0.88rem;
            border-radius: 8px;
            white-space: nowrap;
            transition: background 0.2s, color 0.2s;
        }
        .sidebar-submenu li a:hover { background: var(--sidebar-hover-bg); color: var(--sidebar-text-active); }
        .sidebar-submenu li a i { font-size: 0.4rem; color: #94a3b8; }

        /* Footer */
        .sidebar-footer { padding: 14px 16px; border-top: 1px solid var(--sidebar-border); flex-shrink: 0; }
        .sidebar-user { display: flex; align-items: center; gap: 10px; }
        .sidebar-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(150deg, #1e2a3e, #334663);
            color: var(--emas);
            border: 2px solid var(--emas-border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }
        .sidebar-user-info { overflow: hidden; white-space: nowrap; }
        .sidebar-user-name { font-weight: 600; font-size: 0.9rem; color: #1e2a3e; }
        .sidebar-user-role { font-size: 0.75rem; color: #94a3b8; }

        /* Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            z-index: 1090;
        }

        /* ===== TOPBAR (di dalam area konten) ===== */
        .topbar {
            position: sticky;
            top: 0;
            height: var(--topbar-height);
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--sidebar-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            z-index: 900;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-title {
            font-size: 1.05rem;
            font-weight: 600;
            color: #1e2a3e;
            margin: 0;
        }

        .topbar-breadcrumb {
            font-size: 0.85rem;
            color: #94a3b8;
        }
        .topbar-breadcrumb a { color: #64748b; text-decoration: none; }
        .topbar-breadcrumb a:hover { color: var(--emas-teks); }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .topbar-icon-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: transparent;
            border: 1px solid transparent;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .topbar-icon-btn:hover { background: var(--krem); color: var(--navy); border-color: var(--sidebar-border); }

        .topbar-icon-btn .badge-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ef4444;
            border: 2px solid white;
        }

        .topbar-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 12px 6px 6px;
            border-radius: 40px;
            cursor: pointer;
            transition: background 0.2s;
            border: 1px solid transparent;
        }
        .topbar-profile:hover { background: var(--krem); border-color: var(--sidebar-border); }

        .topbar-profile .sidebar-avatar {
            width: 32px;
            height: 32px;
            font-size: 0.85rem;
        }

        .topbar-profile-info { line-height: 1.2; }
        .topbar-profile-name { font-size: 0.85rem; font-weight: 600; color: #1e2a3e; }
        .topbar-profile-role { font-size: 0.72rem; color: #94a3b8; }

        /* Tombol hamburger (hanya tampil di mobile) */
        .topbar-mobile-toggle {
            display: none;
            background: transparent;
            border: none;
            color: var(--navy);
            font-size: 1.25rem;
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 8px;
        }
        .topbar-mobile-toggle:hover { background: var(--krem); }
        .swal2-container {
    z-index: 99999 !important;
}
        /* ===== MAIN CONTENT ===== */
        .main-wrapper {
            min-height: calc(100vh - var(--topbar-height));
        }

        .main-content {
            max-width: 1400px;
            margin: 0 auto;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(30, 42, 62, 0.04);
            border: 1px solid #ede3c8;
        }

        /* ===== TEMA MYSERTI (NAVY & EMAS) UNTUK HALAMAN SETELAH LOGIN ===== */
        .konten-dalam {
            padding: 24px 28px;
            color: #4b5563;
        }
        .konten-dalam h1,
        .konten-dalam h2,
        .konten-dalam h3,
        .konten-dalam h4,
        .konten-dalam h5,
        .konten-dalam h6 {
            color: var(--navy);
        }
        .konten-dalam .form-control,
        .konten-dalam .form-select,
        .modal-tema .form-control,
        .modal-tema .form-select {
            border-color: var(--emas-border);
        }
        .konten-dalam .form-control:focus,
        .konten-dalam .form-select:focus,
        .modal-tema .form-control:focus,
        .modal-tema .form-select:focus {
            border-color: var(--emas);
            box-shadow: 0 0 0 .2rem rgba(229, 188, 98, .28);
        }
        .konten-dalam .form-label,
        .modal-tema .form-label {
            color: var(--navy);
            font-weight: 600;
        }

        .kartu-tema {
            background: #ffffff;
            border: 1px solid var(--emas-border);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 16px rgba(30, 42, 62, 0.05);
        }
        .kartu-stat {
            background: var(--krem);
            border: 1.5px solid var(--emas-border);
            border-radius: 16px;
            padding: 1.25rem 1.4rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(30, 42, 62, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .kartu-stat:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30, 42, 62, 0.08);
        }
        .kartu-stat-ikon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--navy);
            color: var(--emas);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }
        .kartu-stat-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--emas-teks);
            margin-bottom: 2px;
        }
        .kartu-stat-angka {
            font-size: 1.9rem;
            font-weight: 700;
            color: var(--navy);
            line-height: 1.1;
            margin: 0;
        }

        .btn-emas {
            background: var(--emas);
            color: var(--navy);
            border: 1px solid var(--emas);
            font-weight: 600;
        }
        .btn-emas:hover, .btn-emas:focus {
            background: var(--emas-hover);
            border-color: var(--emas-hover);
            color: var(--navy);
        }
        .btn-navy {
            background: var(--navy);
            color: #ffffff;
            border: 1px solid var(--navy);
            font-weight: 500;
        }
        .btn-navy:hover, .btn-navy:focus {
            background: var(--navy-soft);
            border-color: var(--navy-soft);
            color: #ffffff;
        }
        .btn-outline-emas {
            background: transparent;
            color: var(--emas-teks);
            border: 1px solid var(--emas-border);
            font-weight: 500;
        }
        .btn-outline-emas:hover, .btn-outline-emas:focus {
            background: var(--krem);
            color: var(--navy);
            border-color: var(--emas);
        }

        .tabel-tema {
            margin-bottom: 0;
            border-color: #efe4c6;
        }
        .tabel-tema thead th {
            background: var(--krem);
            color: var(--navy);
            font-weight: 600;
            font-size: 0.86rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border-bottom: 2px solid var(--emas-border);
            padding: 0.85rem 1rem;
            white-space: nowrap;
        }
        .tabel-tema tbody td {
            padding: 0.85rem 1rem;
            vertical-align: middle;
            border-color: #efe4c6;
            color: #4b5563;
        }
        .tabel-tema tbody tr:hover {
            background: #fffdf7;
        }

        .badge-emas {
            background: #fdf3dc;
            color: var(--emas-teks);
            border: 1px solid var(--emas-border);
            font-weight: 600;
        }
        .badge-navy {
            background: var(--navy);
            color: #ffffff;
            font-weight: 600;
        }

        .logo-inisial {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: var(--navy);
            color: var(--emas);
            border: 1.5px solid var(--emas-border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .modal-tema .modal-content {
            border-radius: 16px;
            border: 1.5px solid var(--emas-border);
            overflow: hidden;
        }
        .modal-tema .modal-header {
            background: var(--krem);
            border-bottom: 1px solid var(--emas-border);
            color: var(--navy);
        }
        .modal-tema .modal-title {
            color: var(--navy);
            font-weight: 700;
        }
        .modal-tema .modal-footer {
            background: #fffdf9;
            border-top: 1px solid #efe4c6;
        }

        .nav-tabs-tema {
            border-bottom: 1px solid var(--emas-border);
        }
        .nav-tabs-tema .nav-link {
            color: #6b7280;
            font-weight: 600;
            border: none;
            border-bottom: 2px solid transparent;
            background: transparent;
            padding: 0.65rem 1rem;
        }
        .nav-tabs-tema .nav-link:hover {
            color: var(--navy);
            border-color: transparent;
        }
        .nav-tabs-tema .nav-link.active {
            color: var(--navy);
            border-bottom-color: var(--emas);
            background: transparent;
        }

        .alert-krem {
            background: var(--krem);
            border: 1px solid var(--emas-border);
            color: var(--navy);
        }

        .heading-halaman {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            color: var(--navy);
            margin: 0;
        }
        .heading-halaman::before {
            content: '';
            display: inline-block;
            width: 4px;
            height: 22px;
            border-radius: 2px;
            background: var(--emas);
        }

        .nomor-sertif {
            color: var(--emas-teks);
            font-weight: 600;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.88rem;
        }

        @media (max-width: 992px) {
            .konten-dalam { padding: 16px; }
        }

        /* ===== MODE GELAP / TERANG ===== */
        .theme-switcher-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
            margin: 0;
        }
        .theme-switcher-wrap .form-check-input {
            cursor: pointer;
            margin-top: 0;
            border-color: var(--emas-border);
        }
        .theme-switcher-wrap .form-check-input:checked {
            background-color: var(--emas);
            border-color: var(--emas);
        }
        .theme-switcher-wrap .form-check-label {
            color: var(--navy);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: capitalize;
            cursor: pointer;
            user-select: none;
        }

        [data-bs-theme="dark"] {
            --sidebar-bg: #141e2e;
            --sidebar-border: #2a3952;
            --sidebar-text: #a3b3ca;
            --sidebar-text-active: #e5bc62;
            --sidebar-hover-bg: #1c293f;
            --sidebar-active-bg: #22324c;
        }
        [data-bs-theme="dark"] body {
            background: #0e1623;
            color: #d6deeb;
        }
        [data-bs-theme="dark"] .topbar {
            background: rgba(20, 30, 46, 0.9);
            border-bottom-color: #2a3952;
        }
        [data-bs-theme="dark"] .logoNav {
            filter: invert(1) hue-rotate(180deg) brightness(0.95);
            mix-blend-mode: lighten;
        }
        [data-bs-theme="dark"] .topbar-title,
        [data-bs-theme="dark"] .topbar-profile-name,
        [data-bs-theme="dark"] .sidebar-user-name,
        [data-bs-theme="dark"] .theme-switcher-wrap .form-check-label {
            color: #f1f5f9;
        }
        [data-bs-theme="dark"] .topbar-breadcrumb a {
            color: #9fb0c8;
        }
        [data-bs-theme="dark"] .topbar-breadcrumb a:hover,
        [data-bs-theme="dark"] .topbar-icon-btn:hover,
        [data-bs-theme="dark"] .topbar-profile:hover,
        [data-bs-theme="dark"] .topbar-mobile-toggle {
            color: #e5bc62;
        }
        [data-bs-theme="dark"] .topbar-icon-btn:hover,
        [data-bs-theme="dark"] .topbar-profile:hover,
        [data-bs-theme="dark"] .topbar-mobile-toggle:hover {
            background: #1c293f;
            border-color: #2a3952;
        }
        [data-bs-theme="dark"] .sidebar-collapse-btn,
        [data-bs-theme="dark"] .sidebar-close-btn {
            background: #1c293f;
            border-color: #2a3952;
            color: #e5bc62;
        }
        [data-bs-theme="dark"] .sidebar-collapse-btn:hover,
        [data-bs-theme="dark"] .sidebar-close-btn:hover {
            background: #22324c;
            color: #f8fafc;
        }
        [data-bs-theme="dark"] .sidebar-submenu li a {
            color: #9fb0c8;
        }
        [data-bs-theme="dark"] .card,
        [data-bs-theme="dark"] .kartu-tema {
            background: #162235;
            border-color: rgba(229, 188, 98, 0.35);
            color: #d6deeb;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.25);
        }
        [data-bs-theme="dark"] .kartu-stat {
            background: #1b2a41 !important;
            border-color: rgba(229, 188, 98, 0.4);
        }
        [data-bs-theme="dark"] .kartu-stat-label {
            color: #e5bc62;
        }
        [data-bs-theme="dark"] .kartu-stat-angka,
        [data-bs-theme="dark"] .heading-halaman {
            color: #f8fafc;
        }
        [data-bs-theme="dark"] .kartu-stat-ikon {
            background: rgba(229, 188, 98, 0.16);
            color: #e5bc62;
        }
        [data-bs-theme="dark"] .konten-dalam {
            color: #cbd5e1;
        }
        [data-bs-theme="dark"] .konten-dalam h1,
        [data-bs-theme="dark"] .konten-dalam h2,
        [data-bs-theme="dark"] .konten-dalam h3,
        [data-bs-theme="dark"] .konten-dalam h4,
        [data-bs-theme="dark"] .konten-dalam h5,
        [data-bs-theme="dark"] .konten-dalam h6,
        [data-bs-theme="dark"] .konten-dalam .form-label,
        [data-bs-theme="dark"] .modal-tema .form-label,
        [data-bs-theme="dark"] .modal-tema .modal-title {
            color: #f1f5f9 !important;
        }
        [data-bs-theme="dark"] .konten-dalam [style*="color:#1e2a3e"],
        [data-bs-theme="dark"] .konten-dalam [style*="color: #1e2a3e"],
        [data-bs-theme="dark"] .main-content [style*="color:#1e2a3e"],
        [data-bs-theme="dark"] .main-content [style*="color: #1e2a3e"] {
            color: #f1f5f9 !important;
        }
        [data-bs-theme="dark"] .main-content [style*="color:#4b5563"],
        [data-bs-theme="dark"] .main-content [style*="color: #4b5563"],
        [data-bs-theme="dark"] .main-content [style*="color:#6b7280"],
        [data-bs-theme="dark"] .main-content [style*="color: #6b7280"] {
            color: #cbd5e1 !important;
        }
        [data-bs-theme="dark"] .main-content [style*="color:#8a6d1a"],
        [data-bs-theme="dark"] .main-content [style*="color: #8a6d1a"] {
            color: #e5bc62 !important;
        }
        [data-bs-theme="dark"] .tabel-tema {
            --bs-table-bg: transparent;
            --bs-table-color: #cbd5e1;
            --bs-table-border-color: #2a3952;
            --bs-table-hover-bg: #1c2b42;
            --bs-table-hover-color: #f8fafc;
        }
        [data-bs-theme="dark"] .tabel-tema thead th {
            background: #1c293f;
            color: #e5bc62;
            border-bottom-color: rgba(229, 188, 98, 0.45);
        }
        [data-bs-theme="dark"] .tabel-tema tbody td {
            border-color: #26354d;
            color: #cbd5e1;
        }
        [data-bs-theme="dark"] .tabel-tema tbody tr:hover {
            background: #1c2b42;
        }
        [data-bs-theme="dark"] .nomor-sertif {
            color: #e5bc62;
        }
        [data-bs-theme="dark"] .badge-emas {
            background: rgba(229, 188, 98, 0.16);
            color: #e5bc62;
            border-color: rgba(229, 188, 98, 0.45);
        }
        [data-bs-theme="dark"] .badge-navy {
            background: #253652;
            color: #f8fafc;
            border: 1px solid #3c5174;
        }
        [data-bs-theme="dark"] .btn-navy {
            background: #253652;
            border-color: #3c5174;
            color: #f8fafc;
        }
        [data-bs-theme="dark"] .btn-navy:hover {
            background: #304569;
            border-color: #4a6289;
        }
        [data-bs-theme="dark"] .btn-outline-emas {
            color: #e5bc62;
            border-color: rgba(229, 188, 98, 0.5);
        }
        [data-bs-theme="dark"] .btn-outline-emas:hover {
            background: rgba(229, 188, 98, 0.16);
            color: #f8fafc;
            border-color: #e5bc62;
        }
        [data-bs-theme="dark"] .modal-tema .modal-content {
            background: #162235;
            border-color: rgba(229, 188, 98, 0.45);
            color: #d6deeb;
        }
        [data-bs-theme="dark"] .modal-tema .modal-header {
            background: #1c293f;
            border-bottom-color: #2a3952;
        }
        [data-bs-theme="dark"] .modal-tema .modal-footer {
            background: #141e2e;
            border-top-color: #2a3952;
        }
        [data-bs-theme="dark"] .modal-tema .modal-body[style*="background:#faf7f0"] {
            background: #0e1623 !important;
        }
        [data-bs-theme="dark"] .nav-tabs-tema {
            border-bottom-color: #2a3952;
        }
        [data-bs-theme="dark"] .nav-tabs-tema .nav-link {
            color: #9fb0c8;
        }
        [data-bs-theme="dark"] .nav-tabs-tema .nav-link.active {
            color: #e5bc62;
            border-bottom-color: #e5bc62;
        }
        [data-bs-theme="dark"] .alert-krem {
            background: #1c293f;
            border-color: rgba(229, 188, 98, 0.4);
            color: #e2e8f0;
        }
        [data-bs-theme="dark"] .kotak-rincian {
            background: #162235 !important;
            border-color: rgba(229, 188, 98, 0.45) !important;
        }
        [data-bs-theme="dark"] .hero-home h1.text-black {
            color: #f8fafc !important;
        }
        [data-bs-theme="dark"] .hero-home p.text-secondary,
        [data-bs-theme="dark"] .hero-home small.text-secondary {
            color: #cbd5e1 !important;
        }
        [data-bs-theme="dark"] .main-content [style*="background:#fffaf0"],
        [data-bs-theme="dark"] .main-content [style*="background: #fffaf0"] {
            background: #1b2a41 !important;
            border-color: rgba(229, 188, 98, 0.4) !important;
        }
        [data-bs-theme="dark"] .konten-dalam .form-control,
        [data-bs-theme="dark"] .konten-dalam .form-select,
        [data-bs-theme="dark"] .modal-tema .form-control,
        [data-bs-theme="dark"] .modal-tema .form-select {
            background-color: #0f1724;
            color: #f1f5f9;
            border-color: #324461;
        }
        [data-bs-theme="dark"] .konten-dalam .form-control::placeholder,
        [data-bs-theme="dark"] .modal-tema .form-control::placeholder {
            color: #7c8fa8;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.25rem;
        }

        /* ===== DESKTOP: mode collapsed (hanya >992px) ===== */
        @media (min-width: 993px) {
            body.sidebar-collapsed { padding-left: var(--sidebar-collapsed-width); }
            body.sidebar-collapsed .sidebar { width: var(--sidebar-collapsed-width); }

            /* Brand: logo di atas, tombol di bawah, semua center */
            body.sidebar-collapsed .sidebar-brand {
                flex-direction: column;
                justify-content: center;
                gap: 8px;
                height: auto;
                min-height: var(--topbar-height);
                padding: 12px 0;
            }
            body.sidebar-collapsed .sidebar-logo { justify-content: center; gap: 0; }
            body.sidebar-collapsed .sidebar-logo-text { display: none; }
            body.sidebar-collapsed .sidebar-collapse-btn i { transform: rotate(180deg); }

            /* Menu: ikon center */
            body.sidebar-collapsed .sidebar-menu { padding: 0 10px; }
            body.sidebar-collapsed .sidebar-link {
                justify-content: center;
                gap: 0;
                padding: 11px 0;
            }
            body.sidebar-collapsed .sidebar-link span,
            body.sidebar-collapsed .sidebar-link .submenu-arrow { display: none; }
            body.sidebar-collapsed .sidebar-submenu { display: none; }
            body.sidebar-collapsed .sidebar-item.active > .sidebar-link::before { left: -10px; }

            /* Footer */
            body.sidebar-collapsed .sidebar-footer { padding: 14px 0; }
            body.sidebar-collapsed .sidebar-user { justify-content: center; }
            body.sidebar-collapsed .sidebar-user-info { display: none; }
        }
        /* ===== DROPDOWN PROFILE ===== */
        .topbar-profile-wrapper {
    position: relative;
}

.topbar-profile {
    background: transparent;
    border: 1px solid transparent;
    font-family: inherit;
}

.profile-chevron {
    font-size: 0.7rem;
    color: #94a3b8;
    margin-left: 4px;
    transition: transform 0.2s;
}

.topbar-profile-wrapper.open .profile-chevron {
    transform: rotate(180deg);
}

.profile-dropdown {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    width: 260px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
    padding: 8px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-6px);
    transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s;
    z-index: 1200;
}

.topbar-profile-wrapper.open .profile-dropdown {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.profile-dropdown-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 10px 12px;
}

.profile-dropdown-user {
    min-width: 0;
}

.profile-dropdown-name {
    font-size: 0.9rem;
    font-weight: 600;
    color: #1e2a3e;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.profile-dropdown-email {
    font-size: 0.75rem;
    color: #94a3b8;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.profile-dropdown-divider {
    height: 1px;
    background: #f1f5f9;
    margin: 4px 6px;
}

.profile-dropdown-item {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 10px 12px;
    border: none;
    background: transparent;
    border-radius: 8px;
    font-size: 0.88rem;
    font-weight: 500;
    color: #475569;
    text-align: left;
    text-decoration: none;
    cursor: pointer;
    transition: background 0.15s, color 0.15s;
    font-family: inherit;
}

.profile-dropdown-item:hover {
    background: #f0f9f4;
    color: #1d46ce;
}

.profile-dropdown-item.danger {
    color: #dc2626;
}

.profile-dropdown-item.danger:hover {
    background: #fef2f2;
    color: #b91c1c;
}

.profile-dropdown-item i {
    width: 16px;
    text-align: center;
    font-size: 0.9rem;
}


        /* ===== MOBILE / TABLET (<=992px) ===== */
        @media (max-width: 992px) {
            body,
            body.sidebar-collapsed { padding-left: 0; }

            .sidebar {
                width: min(var(--sidebar-width), 85vw);
                transform: translateX(-100%);
                box-shadow: none;
            }
            body.sidebar-open .sidebar {
                transform: translateX(0);
                box-shadow: 4px 0 24px rgba(0, 0, 0, 0.15);
            }
            body.sidebar-open .sidebar-overlay { display: block; }
            body.sidebar-open { overflow: hidden; }

            .sidebar-collapse-btn { display: none; }
            .sidebar-close-btn { display: flex; }

            .topbar-mobile-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .topbar { padding: 0 16px; }
            .main-content { padding: 16px; }
        }

        @media (max-width: 576px) {
            .topbar-title { font-size: 0.95rem; }
            .topbar-icon-btn { width: 36px; height: 36px; }
            .topbar-profile { padding: 4px; }
            .topbar-profile-info,
            .topbar-profile > .fa-chevron-down { display: none; }
            .topbar-breadcrumb { display: none; }
        }
    </style>

    @stack('styles')
</head>
<body>

    <aside class="sidebar" id="mainSidebar">
        <div class="sidebar-brand">
            <a href="/home" class="sidebar-logo">
                <img class="logoNav rounded-3" src="{{ asset('images/Logo MySerti.png') }}" alt="Logo">
                <span class="text-brand sidebar-logo-text"><span>My</span>Serti</span>
            </a>
            <button class="sidebar-collapse-btn" id="sidebarCollapseBtn" title="Collapse">
                <i class="fas fa-angles-left"></i>
            </button>
            <button class="sidebar-close-btn" id="sidebarCloseBtn" title="Tutup">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="sidebar-nav">
            <ul class="sidebar-menu">
                <li class="sidebar-item {{ request()->is('home') ? 'active' : '' }}">
                    <a href="/home" class="sidebar-link" data-tooltip="Home">
                        <i class="fas fa-home"></i>
                        <span>Home</span>
                    </a>
                </li>
                @if(auth()->check())
                <li class="sidebar-item {{ request()->is('dashboard') ? 'active' : '' }}">
                    <a href="/dashboard" class="sidebar-link" data-tooltip="Dashboard">
                        <i class="fas fa-gauge"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item {{ request()->is('organisasi*') ? 'active' : '' }}">
                    <a href="#" class="sidebar-link has-submenu" data-tooltip="Organisasi">
                        <i class="fas fa-building"></i>
                        <span>Organisasi</span>
                        <i class="fas fa-chevron-down submenu-arrow"></i>
                    </a>
                    <ul class="sidebar-submenu">
                        <li><a href="/organisasi"><i class="far fa-circle"></i> Daftar Organisasi</a></li>
                        <li><a href="/organisasi/member"><i class="far fa-circle"></i> Member</a></li>
                    </ul>
                </li>

                <li class="sidebar-item {{ request()->is('sertifikat*') ? 'active' : '' }}">
                    <a href="#" class="sidebar-link has-submenu" data-tooltip="Sertifikat">
                        <i class="fas fa-certificate"></i>
                        <span>Sertifikat</span>
                        <i class="fas fa-chevron-down submenu-arrow"></i>
                    </a>
                    <ul class="sidebar-submenu">
                        <li><a href="/sertifikat/template"><i class="far fa-circle"></i> Template</a></li>
                        <li><a href="/sertifikat/penerima"><i class="far fa-circle"></i> Penerima</a></li>
                    </ul>
                </li>
                @if(auth()->user()->email == env('MAIL_FROM_ADDRESS'))
                <li class="sidebar-item {{ request()->is('users*') ? 'active' : '' }}">
                    <a href="/users" class="sidebar-link" data-tooltip="Pengguna">
                        <i class="fas fa-users"></i>
                        <span>Pengguna</span>
                    </a>
                </li>
                @endif
                <li class="sidebar-item {{ request()->is('pengaturan*') ? 'active' : '' }}">
                    <a href="/pengaturan" class="sidebar-link" data-tooltip="Pengaturan">
                        <i class="fas fa-cog"></i>
                        <span>Pengaturan</span>
                    </a>
                </li>
                <li class="sidebar-item {{ request()->is('logout*') ? 'active' : '' }}">
                    <a href="/logout" class="sidebar-link" data-tooltip="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
                @else
                <li class="sidebar-item {{ request()->is('login*') ? 'active' : '' }}">
                    <a href="/login" class="sidebar-link" data-tooltip="Login">
                        <i class="fas fa-right-to-bracket"></i>
                        <span>Login</span>
                    </a>
                </li>
                @endif
            </ul>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                @if(auth()->check())
                <div class="sidebar-avatar">
                    @if(auth()->user()->foto)
                    <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="" class="rounded-circle h-100" style="object-fit: cover">
                    @else
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    @endif
                </div>
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name">{{auth()->user()->name}}</div>
                    <div class="sidebar-user-role">{{auth()->user()->username}}</div>
                </div>
                @else
                <div class="sidebar-avatar">U</div>
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name">Your Name</div>
                    <div class="sidebar-user-role">username</div>
                </div>
                @endif
            </div>
        </div>
    </aside>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="main-wrapper">

        <div class="topbar">
            <div class="topbar-left">
                <button class="topbar-mobile-toggle" id="sidebarMobileToggle" aria-label="Buka menu">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h1 class="topbar-title">@yield('page-title', 'Dashboard')</h1>
                    <div class="topbar-breadcrumb">
                        <a href="/home">Home</a> <span>/</span> <span>@yield('breadcrumb', 'Dashboard')</span>
                    </div>
                </div>
            </div>

            <div class="topbar-right">
                <div class="mx-2 form-check form-switch theme-switcher-wrap">
                    <input class="form-check-input" type="checkbox" role="switch" id="themeSwitcher" onchange="updateTheme(this)">
                    <label class="form-check-label" for="themeSwitcher">light</label>
                </div>
                {{-- <button class="topbar-icon-btn" title="Notifikasi">
                    <i class="far fa-bell"></i>
                    <span class="badge-dot"></span>
                </button>
                <button class="topbar-icon-btn" title="Bantuan">
                    <i class="far fa-question-circle"></i>
                </button> --}}
                @if(auth()->check())
                    <div class="topbar-profile-wrapper">
                        <button type="button" class="topbar-profile" id="profileDropdownBtn" aria-haspopup="true" aria-expanded="false">
                            <div class="sidebar-avatar">
                                @auth
                                    @if(auth()->user()->foto)
                                        <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="" class="rounded-circle h-100" style="object-fit: cover">
                                    @else
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    @endif
                                @endauth
                            </div>        
                            <div class="topbar-profile-info">
                                <div class="topbar-profile-name">{{ auth()->user()->name }}</div>
                            </div>
                            <i class="fas fa-chevron-down profile-chevron"></i>
                        </button>
                        <div class="profile-dropdown" id="profileDropdown">
                            <div class="profile-dropdown-header">
                                <div class="sidebar-avatar">
                                    @auth
                                        @if(auth()->user()->foto)
                                            <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="" class="rounded-circle h-100" style="object-fit: cover">
                                        @else
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        @endif
                                    @endauth
                                </div>   
                                @auth         
                                    <div class="profile-dropdown-user">
                                        <div class="profile-dropdown-name">{{ auth()->user()->name }}</div>
                                        <div class="profile-dropdown-email">{{ auth()->user()->username }}</div>
                                    </div>
                                @endauth
                            </div>
                            <div class="profile-dropdown-divider"></div>
                            <a href="{{ url('/pengaturan') }}" class="profile-dropdown-item">
                                <i class="fas fa-user"></i>
                                <span>Profil</span>
                            </a>
                            <form action="{{ url('/logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="profile-dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                            <div class="profile-dropdown-divider"></div>
                            <button type="button" class="profile-dropdown-item danger" id="btnDeleteAccount">
                                <i class="fas fa-trash-alt"></i>
                                <span>Hapus Akun</span>
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <main class="main-content">
            @yield('content')
        </main>
    </div>

   @if(session('success'))
<script>
    Swal.fire({
        title: "Berhasil",
        text: @json(session('success')),
        icon: "success",
        confirmButtonText: "Ok"
    });
</script>
@endif
@if(session('error'))
<script>
    Swal.fire({
        title: "Gagal",
        text: @json(session('error')),
        icon: "error",
        confirmButtonText: "Ok"
    });
</script>
@endif

    <script>
        // ===== SIDEBAR =====
        const bodyEl = document.body;
        const isMobile = () => window.innerWidth <= 992;

        const sidebarCollapseBtn  = document.getElementById('sidebarCollapseBtn');
        const sidebarMobileToggle = document.getElementById('sidebarMobileToggle');
        const sidebarCloseBtn     = document.getElementById('sidebarCloseBtn');
        const sidebarOverlay      = document.getElementById('sidebarOverlay');

        const openSidebar  = () => bodyEl.classList.add('sidebar-open');
        const closeSidebar = () => bodyEl.classList.remove('sidebar-open');

        // Restore collapsed state (hanya berpengaruh di desktop berkat CSS)
        if (localStorage.getItem('sidebarCollapsed') === '1') {
            bodyEl.classList.add('sidebar-collapsed');
        }

        // Tooltip native saat collapsed (tidak terpotong overflow)
        document.querySelectorAll('.sidebar-link[data-tooltip]').forEach(link => {
            link.title = link.dataset.tooltip;
        });

        // Collapse (desktop)
        sidebarCollapseBtn?.addEventListener('click', () => {
            bodyEl.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebarCollapsed',
                bodyEl.classList.contains('sidebar-collapsed') ? '1' : '0');
        });

        // Off-canvas (mobile)
        sidebarMobileToggle?.addEventListener('click', openSidebar);
        sidebarCloseBtn?.addEventListener('click', closeSidebar);
        sidebarOverlay?.addEventListener('click', closeSidebar);
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });
        window.addEventListener('resize', () => { if (!isMobile()) closeSidebar(); });

        // Submenu accordion
        document.querySelectorAll('.sidebar-link.has-submenu').forEach(link => {
            link.addEventListener('click', e => {
                e.preventDefault();

                // Desktop collapsed: expand dulu
                if (!isMobile() && bodyEl.classList.contains('sidebar-collapsed')) {
                    bodyEl.classList.remove('sidebar-collapsed');
                    localStorage.setItem('sidebarCollapsed', '0');
                    return;
                }

                const parent  = link.parentElement;
                const wasOpen = parent.classList.contains('submenu-open');
                document.querySelectorAll('.sidebar-item.submenu-open')
                    .forEach(item => item.classList.remove('submenu-open'));
                if (!wasOpen) parent.classList.add('submenu-open');
            });
        });

        // Auto-open submenu sesuai route aktif
        document.querySelectorAll('.sidebar-item.active').forEach(item => {
            if (item.querySelector('.sidebar-submenu')) item.classList.add('submenu-open');
        });

        // Tutup sidebar mobile setelah klik link biasa
        document.querySelectorAll('.sidebar-link:not(.has-submenu), .sidebar-submenu a').forEach(link => {
            link.addEventListener('click', () => { if (isMobile()) closeSidebar(); });
        });

        // ===== THEME SWITCHER (LIGHT / DARK) =====
        function updateTheme(checkbox) {
            const isChecked = checkbox.checked;
            const htmlElement = document.documentElement;
            const theme = isChecked ? 'dark' : 'light';
            htmlElement.setAttribute('data-bs-theme', theme);
            const label = document.querySelector('label[for="themeSwitcher"]');
            if (label) label.textContent = theme;
            localStorage.setItem('theme', theme);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const savedTheme = localStorage.getItem('theme') || 'light';
            const htmlElement = document.documentElement;
            const checkbox = document.getElementById('themeSwitcher');
            const label = document.querySelector('label[for="themeSwitcher"]');
            htmlElement.setAttribute('data-bs-theme', savedTheme);
            if (checkbox) checkbox.checked = savedTheme === 'dark';
            if (label) label.textContent = savedTheme;
        });

        (function initProfileDropdown() {
    const wrapper = document.querySelector('.topbar-profile-wrapper');
    const btn     = document.getElementById('profileDropdownBtn');
    if (!wrapper || !btn) return;

    const toggle = (open) => {
        wrapper.classList.toggle('open', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        toggle(!wrapper.classList.contains('open'));
    });

    // Klik di luar -> tutup
    document.addEventListener('click', (e) => {
        if (!wrapper.contains(e.target)) toggle(false);
    });

    // Escape -> tutup
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') toggle(false);
    });
})();

// ===== HAPUS AKUN =====
(function initDeleteAccount() {
    const btn = document.getElementById('btnDeleteAccount');
    if (!btn) return;

    btn.addEventListener('click', () => {
        document.querySelector('.topbar-profile-wrapper')?.classList.remove('open');

        Swal.fire({
            title: 'Hapus akun?',
            html: 'Akun <b>tidak dapat dikembalikan</b> setelah dihapus. Semua data terkait akan hilang.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus akun',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            reverseButtons: true,
            focusCancel: true,
        }).then((result) => {
            if (result.isConfirmed) {
                // Buat form dinamis untuk POST ke route hapus akun
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ url('/hapus-akun') }}"; // sesuaikan route Anda

                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';

                form.appendChild(csrf);
                form.appendChild(method);
                document.body.appendChild(form);
                form.submit();
            }
        });
    });
})();

(
    function()
    {
        if(!window.chatbase||window.chatbase("getState")!=="initialized")
        {
            window.chatbase=(...arguments)=>
            {
                if(!window.chatbase.q)
                {
                    window.chatbase.q=[]
                }
                window.chatbase.q.push(arguments)
            };
            window.chatbase=new 
            Proxy(
                window.chatbase,
                {
                    get(target,prop)
                    {
                        if(prop==="q")
                        {
                            return target.q
                        }
                        return(...args)=>target(prop,...args)
                    }
                }
            )
        }
        const onLoad=function(){
            const script=document.createElement("script");
            script.src="https://www.chatbase.co/embed.min.js";
            script.id="8JAV-sSwxrHGcbBH1hTIy";
            script.domain="www.chatbase.co";
            document.body.appendChild(script)};
            if(document.readyState==="complete")
            {
                onLoad()
            } else{
                window.addEventListener("load",onLoad)
            }
        }
    )
    ();

    // ini form kritik saran
// Form kritik saran - Versi sederhana (sticky button dengan popup)
document.addEventListener('DOMContentLoaded', function() {
    // Tunggu sebentar untuk memastikan halaman sudah siap
    setTimeout(createFeedbackButton, 1000);
});

function createFeedbackButton() {
    // Cek apakah sudah ada
    if (document.getElementById('feedback-sticky-button')) {
        return;
    }
    
    // Buat tombol sticky
    const feedbackButton = document.createElement('button');
    feedbackButton.id = 'feedback-sticky-button';
    feedbackButton.innerHTML = '<img src="/images/icon-kritik.png" alt="Kritik" style="width: 24px; height: 24px;">';
    feedbackButton.setAttribute('aria-label', 'Kritik dan Saran');
    feedbackButton.title = 'Kritik dan Saran';
    feedbackButton.style.cssText = `
        position: fixed;
        bottom: 80px;
        right: 10px;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        color: white;
        font-size: 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease;
        z-index: 9999;
    `;

    // Buat modal/popup dengan form submit biasa
    const modalHTML = `
        <div class="modal fade" id="feedbackModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 overflow-hidden" style="background: transparent;">
            <!-- Background dengan efek glass -->
            <div class="position-absolute top-0 start-0 w-100 h-100" 
                 style="     
                        backdrop-filter: blur(10px); 
                        -webkit-backdrop-filter: blur(10px);">
            </div>
            
            <!-- Efek dekoratif -->
            <div class="position-absolute top-0 start-0 w-100 h-100 overflow-hidden">
                <div class="position-absolute" style="top: -50px; right: -50px; width: 150px; height: 150px; 
                     background: rgba(255, 255, 255, 0.1); border-radius: 50%;"></div>
                <div class="position-absolute" style="bottom: -30px; left: -30px; width: 100px; height: 100px; 
                     background: rgba(255, 255, 255, 0.08); border-radius: 50%;"></div>
                <div class="position-absolute" style="top: 30%; left: 10%; width: 60px; height: 60px; 
                     background: rgba(255, 255, 255, 0.05); border-radius: 20px; transform: rotate(45deg);"></div>
            </div>
            
            <!-- Konten utama -->
            <div class="modal-body p-0 position-relative">
                <div class="row g-0">
                    <!-- Panel kiri dengan ilustrasi -->
                    <div class="col-md-5 d-none d-md-flex align-items-center justify-content-center p-5"
                         style="background: linear-gradient(135deg, var(--blue-light) 0%, var(--navy) 100%); backdrop-filter: blur(5px);">
                        <div class="text-center">
                            <div class="mb-4 position-relative">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                                     style="width: 100px; height: 100px; background: rgba(255, 255, 255, 0.15);">
                                    <i class="fas fa-comment-alt fa-3x text-white"></i>
                                </div>
                                <div class="position-absolute top-0 end-0 rounded-circle d-inline-flex align-items-center justify-content-center"
                                     style="width: 40px; height: 40px; background: rgba(255, 255, 255, 0.2);">
                                    <i class="fas fa-heart text-white fa-sm"></i>
                                </div>
                            </div>
                            <h4 class="text-white mb-3 fw-bold">Suara Anda Berharga</h4>
                            <p class="text-white-50" style="font-size: 0.9rem;">
                                Kritik dan saran Anda sangat berarti bagi kami untuk pengembangan wesbite agar lebih baik lagi.
                            </p>
                        </div>
                    </div>
                    
                    <!-- Panel kanan dengan form -->
                    <div class="card col-md-7 p-4 p-md-5" 
                         style="">
                        <!-- Header -->
                        <div class="modal-header border-0 pb-3 px-0 pt-0">
                            <div>
                                <h5 class="modal-title fw-bold mb-1" style="font-size: 1.5rem;color:var(--emas)">
                                    Kritik & Saran
                                </h5>
                                <p class="text-muted mb-0" style="font-size: 0.8rem;">
                                    Berikan masukan untuk perbaikan kami
                                </p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                    style="opacity: 0.7;"></button>
                        </div>
                        
                        <!-- Form -->
                        <form method="POST" action="/send-feedback" id="feedbackForm" class="needs-validation" novalidate>
                            @csrf
                            
                            <!-- Nama -->
                            <div class="mb-4">
                                <label for="feedbackName" class="form-label fw-semibold mb-2" 
                                      style="color:var(--emas-tua)" >
                                    <i class="fas fa-user me-2"></i>Nama Lengkap
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0">
                                        <i class="fas fa-user text-warning-emphasis"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0 ps-2" 
                                           id="feedbackName" name="name" required
                                           placeholder="Masukkan nama Anda"
                                           style="background-color: white; border-color: var(--emas);color:#000;">
                                    <div class="invalid-feedback">
                                        Harap masukkan nama lengkap.
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Email -->
                            <div class="mb-4">
                                <label for="feedbackEmail" class="form-label fw-semibold mb-2" 
                                     style="color:var(--emas-tua)"  >
                                    <i class="fas fa-envelope me-2"></i>Email
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0">
                                        <i class="fas fa-envelope text-warning-emphasis"></i>
                                    </span>
                                    <input type="email" class="form-control border-start-0 ps-2" 
                                           id="feedbackEmail" name="email" required
                                           placeholder="email@contoh.com"
                                           style="background-color: white; border-color: var(--emas);color:#000;">
                                    <div class="invalid-feedback">
                                        Harap masukkan alamat email yang valid.
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Pesan -->
                            <div class="mb-5">
                                <label for="feedbackMessage" class="form-label fw-semibold mb-2" 
                                     style="color:var(--emas-tua)"  >
                                    <i class="fas fa-edit me-2"></i>Kritik dan Saran
                                </label>
                                <div class="position-relative">
                                    <textarea class="form-control p-3" id="feedbackMessage" 
                                              name="message" rows="4" required maxlength="200"
                                              oninput="hitungKarakterFeedback()"
                                              placeholder="Tuliskan masukan Anda di sini..."
                                              style="background-color: white; 
                                                     border: 1px solid var(--emas);
                                                     color:#000;
                                                     border-radius: 10px;
                                                     resize: vertical;
                                                     transition: all 0.3s;"></textarea>
                                                     <p id="info">0 / 200</p>
                                    <div class="invalid-feedback">
                                        Harap tuliskan kritik dan saran Anda.
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tombol Submit -->
                            <button type="submit" class="btn w-100 py-3 fw-bold position-relative overflow-hidden"
                                    style="background: linear-gradient(to right, var(--emas-tua), var(--emas-hover)); 
                                           color: white; 
                                           border: none;
                                           border-radius: 12px;
                                           font-size: 1.1rem;
                                           transition: all 0.3s ease;">
                                <span class="position-relative z-2">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Feedback
                                </span>
                                <div class="position-absolute top-0 start-0 w-100 h-100"
                                     style="background: linear-gradient(to right, var(--emas), var(--emas-teks)); 
                                            opacity: 0; 
                                            transition: opacity 0.3s;">
                                </div>
                            </button>
                            
                            <!-- Informasi privasi -->
                            <div class="mt-3 text-center">
                                <small class="text-muted">
                                    <i class="fas fa-lock me-1"></i>
                                    Data Anda akan dijaga kerahasiaannya
                                </small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    `;
    
    // Tambahkan modal ke body
    const modalContainer = document.createElement('div');
    modalContainer.innerHTML = modalHTML;
    document.body.appendChild(modalContainer);
    
    // Tambahkan tombol ke body
    document.body.appendChild(feedbackButton);
    
    // Event listener untuk tombol
    feedbackButton.addEventListener('click', function() {
        const modal = new bootstrap.Modal(document.getElementById('feedbackModal'));
        modal.show();
    });
    
    // Hover effects
    feedbackButton.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.1)';
        this.style.backgroundColor = '#a7d6af';
    });
    
    feedbackButton.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
        this.style.backgroundColor = '#fff';
    });
    
    // Handle form submission - BIARKAN FORM SUBMIT NORMAL
    document.getElementById('feedbackForm').addEventListener('submit', function(e) {
        // BIARKAN form submit normal, jangan preventDefault
        // SweetAlert akan muncul otomatis dari session flash
        
        // Optional: Tampilkan loading sebelum submit
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.textContent = 'Mengirim...';
        submitBtn.disabled = true;
        
        // Form akan redirect, jadi tidak perlu handle response
    });
    
    console.log('Tombol kritik saran berhasil dibuat');
}
    </script>

    @stack('scripts')
</body>
</html>