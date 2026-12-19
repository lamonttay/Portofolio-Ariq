<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MyPortofolio.')</title>

    <style>
        :root {
            --bg-page: #f8fafc;
            --surface: #ffffff;
            --surface-card: #ffffff;
            --surface-muted: #f1f5f9;

            --text-primary: #0f172a;
            --text-secondary: #334155;
            --text-muted: #64748b;

            --border: #e2e8f0;
            --border-hover: #cbd5e1;
            --border-subtle: #f1f5f9;

            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-text: #ffffff;

            --accent: #2563eb;
            --accent-subtle: #eff6ff;
            --accent-border: #bfdbfe;

            --emerald: #16a34a;
            --emerald-light: #2563eb;
            --emerald-subtle: #f0fdf4;
            --emerald-border: #bbf7d0;

            --radius-xs: 4px;
            --radius-sm: 6px;
            --radius-md: 8px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-secondary);
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        .mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        }

        /* Navbar */
        .navbar-wrapper {
            background: rgba(255, 255, 255, 0.96);
            color: #0f172a;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: none;
        }

        .navbar-container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand-link {
            color: #0f172a;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: -0.01em;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .navbar-center {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav-link {
            color: #475569;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            padding: 6px 4px;
            transition: color 0.15s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #0f172a;
        }

        .nav-link.active {
            border-bottom: 2px solid #2563eb;
            font-weight: 600;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* Profile Dropdown */
        .profile-menu-container {
            position: relative;
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f8fafc;
            color: #0f172a;
            border: 1px solid #e2e8f0;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .profile-trigger:hover {
            background: #f1f5f9;
        }

        .profile-avatar {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #2563eb;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
        }

        .profile-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            background: #ffffff;
            color: #1e293b;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            width: 230px;
            z-index: 100;
            padding: 6px 0;
        }

        .profile-menu-container.active .profile-dropdown {
            display: block;
        }

        .dropdown-header {
            padding: 10px 16px;
            border-bottom: 1px solid #f1f5f9;
        }

        .dropdown-name {
            display: block;
            font-weight: 600;
            font-size: 14px;
            color: #0f172a;
        }

        .dropdown-email {
            display: block;
            font-size: 12px;
            color: #64748b;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .dropdown-item {
            display: block;
            width: 100%;
            padding: 8px 16px;
            text-align: left;
            text-decoration: none;
            color: #334155;
            font-size: 13px;
            background: none;
            border: none;
            cursor: pointer;
            transition: background 0.1s ease;
        }

        .dropdown-item:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .dropdown-item-danger {
            color: #dc2626;
        }

        .dropdown-item-danger:hover {
            background: #fef2f2;
            color: #b91c1c;
        }

        .dropdown-divider {
            height: 1px;
            background: #f1f5f9;
            margin: 4px 0;
        }

        .btn-auth-login {
            color: #ffffff;
            background: #2563eb;
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            transition: background 0.15s ease;
        }

        .btn-auth-login:hover {
            background: #1d4ed8;
        }

        .mobile-toggle {
            display: none;
            background: transparent;
            border: none;
            color: #0f172a;
            cursor: pointer;
            padding: 4px;
        }

        /* Main Container */
        main {
            max-width: 1120px;
            width: 100%;
            margin: 0 auto;
            background: transparent;
            padding: 0 32px 56px;
            flex: 1;
        }

        /* Public portfolio */
        .portfolio-home { max-width: 100%; }
        .home-intro {
            min-height: 360px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
            padding: 64px 0 58px;
            border-bottom: 1px solid var(--border);
        }
        .home-intro-copy { max-width: 700px; }
        .home-location, .page-kicker {
            margin: 0 0 18px;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .11em;
            text-transform: uppercase;
        }
        .home-intro h1 {
            margin: 0;
            font-size: clamp(2.8rem, 7vw, 5.2rem);
            line-height: 1.02;
            letter-spacing: -.055em;
            font-weight: 650;
        }
        .home-summary {
            max-width: 570px;
            margin: 22px 0 0;
            color: var(--text-muted);
            font-size: 18px;
            line-height: 1.65;
        }
        .home-actions { display: flex; align-items: center; gap: 22px; margin-top: 28px; }
        .home-actions .btn { min-height: 44px; padding: 11px 17px; font-size: 14px; }
        .home-index { display: flex; flex-direction: column; gap: 6px; color: #94a3b8; font: 11px/1.4 ui-monospace, monospace; letter-spacing: .12em; }
        .home-section { padding: 48px 0 8px; }
        .section-heading, .page-heading-row { display: flex; align-items: end; justify-content: space-between; gap: 24px; }
        .section-heading { margin-bottom: 22px; }
        .section-heading h2 { margin: 0; font-size: 24px; letter-spacing: -.03em; }
        .section-heading p, .page-heading-row p { margin: 7px 0 0; color: var(--text-muted); font-size: 15px; }
        .text-link { color: var(--primary); font-size: 14px; font-weight: 600; text-decoration: none; }
        .text-link:hover { color: var(--primary-hover); text-decoration: underline; text-underline-offset: 4px; }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible { outline: 3px solid #93c5fd; outline-offset: 3px; }
        .featured-grid, .project-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 28px 24px; }
        .featured-project, .project-card { min-width: 0; }
        .project-image-link, .project-image-placeholder, .project-card-image {
            display: flex;
            width: 100%;
            aspect-ratio: 1.6;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #eef2f7;
            color: #64748b;
            text-decoration: none;
        }
        .project-image-link img, .project-card-image img { width: 100%; height: 100%; object-fit: cover; transition: transform .25s ease; }
        .featured-project:hover img, .project-card:hover img { transform: scale(1.025); }
        .project-image-placeholder span, .project-card-image span { font: 13px ui-monospace, monospace; color: #64748b; }
        .featured-project-copy, .project-card-content { padding-top: 15px; }
        .project-category { margin: 0 0 7px; color: var(--primary); font-size: 12px; font-weight: 650; }
        .featured-project h3, .project-card h2 { margin: 0; font-size: 18px; line-height: 1.35; letter-spacing: -.02em; }
        .featured-project h3 a, .project-card h2 a { color: var(--text-primary); text-decoration: none; }
        .featured-project h3 a:hover, .project-card h2 a:hover { color: var(--primary); }
        .project-summary { margin: 9px 0 0; color: var(--text-muted); font-size: 14px; line-height: 1.65; }
        .skills-section { border-top: 1px solid var(--border); margin-top: 44px; }
        .skills-list { display: flex; flex-wrap: wrap; gap: 9px; }
        .skill-item, .technology-list span { display: inline-flex; align-items: center; gap: 8px; padding: 7px 10px; background: #f1f5f9; color: #334155; font-size: 13px; }
        .skill-item span { color: #64748b; font-size: 11px; }
        .home-more { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); margin-top: 52px; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
        .home-more a { display: flex; justify-content: space-between; padding: 18px 14px 18px 0; color: var(--text-primary); font-size: 14px; font-weight: 550; text-decoration: none; }
        .home-more a + a { padding-left: 18px; border-left: 1px solid var(--border); }
        .home-more a span:last-child { color: var(--primary); }
        .home-more a:hover span:first-child { color: var(--primary); }
        .projects-page { padding-top: 46px; }
        .page-heading { padding-bottom: 25px; border-bottom: 1px solid var(--border); }
        .page-kicker { margin-bottom: 10px; }
        .page-heading-row h1 { margin: 0; font-size: 38px; letter-spacing: -.045em; }
        .results-count { color: var(--text-muted); font-size: 14px; white-space: nowrap; }
        .project-filters { display: grid; grid-template-columns: minmax(200px, 1fr) auto auto; gap: 12px; align-items: center; padding: 20px 0 26px; }
        .filter-selects { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; }
        .project-filters input, .project-filters select { min-width: 0; min-height: 42px; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 4px; background: #fff; color: #1e293b; font: inherit; font-size: 14px; }
        .project-filters input { width: 100%; }
        .project-filters select { width: 100%; max-width: none; }
        .project-filters input:focus, .project-filters select:focus { border-color: var(--primary); outline: 3px solid #dbeafe; }
        .filter-actions { display: flex; align-items: center; gap: 14px; }
        .filter-actions .btn { white-space: nowrap; }
        .visually-hidden { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }
        .project-card { display: flex; flex-direction: column; }
        .project-card-content { display: flex; flex: 1; flex-direction: column; align-items: flex-start; }
        .project-card h2 { font-size: 18px; }
        .technology-list { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 14px; }
        .technology-list span { padding: 5px 8px; font-size: 12px; }
        .project-card-link { margin-top: auto; padding-top: 17px; color: var(--primary); font-size: 13px; font-weight: 650; text-decoration: none; }
        .project-card-link:hover { text-decoration: underline; text-underline-offset: 4px; }
        .projects-pagination { margin-top: 34px; }
        .projects-empty { padding: 52px 20px; text-align: center; background: #f8fafc; }
        .projects-empty h2 { margin: 0; font-size: 20px; }
        .projects-empty p { margin: 8px 0 16px; color: var(--text-muted); }
        .site-footer { margin-top: auto; padding: 0 24px; color: #64748b; font-size: 13px; }
        .site-footer-inner { max-width: 1056px; margin: 0 auto; padding: 20px 0 26px; display: flex; justify-content: space-between; gap: 20px; border-top: 1px solid var(--border); }
        .site-footer a { color: inherit; text-decoration: none; }
        .site-footer a:hover { color: var(--primary); }
        .project-detail { max-width: 900px; margin: 0 auto; padding-top: 34px; }
        .detail-back { display: inline-block; margin-bottom: 34px; color: var(--text-muted); font-size: 14px; text-decoration: none; }
        .detail-back:hover { color: var(--primary); }
        .detail-header { padding-bottom: 28px; }
        .detail-header h1 { max-width: 780px; margin: 0; font-size: clamp(2.3rem, 6vw, 4rem); line-height: 1.08; letter-spacing: -.05em; }
        .detail-lead { max-width: 720px; margin: 16px 0 0; color: var(--text-muted); font-size: 18px; line-height: 1.6; }
        .detail-meta { display: flex; flex-wrap: wrap; gap: 10px 18px; margin-top: 18px; color: #64748b; font-size: 13px; }
        .detail-cover { margin: 0 0 34px; overflow: hidden; background: #eef2f7; }
        .detail-cover img { display: block; width: 100%; max-height: 520px; object-fit: cover; }
        .detail-body { display: grid; grid-template-columns: minmax(0, 1fr) 210px; gap: 48px; padding: 8px 0 38px; }
        .detail-body h2 { margin: 0 0 12px; font-size: 13px; letter-spacing: .04em; text-transform: uppercase; }
        .detail-description p { margin: 0; color: #334155; font-size: 16px; line-height: 1.8; white-space: pre-line; }
        .detail-links { display: flex; flex-direction: column; align-items: flex-start; gap: 12px; }
        .detail-links a { color: var(--primary); font-size: 14px; font-weight: 600; text-decoration: none; }
        .detail-links a:hover { text-decoration: underline; text-underline-offset: 4px; }
        .detail-gallery { padding-top: 28px; border-top: 1px solid var(--border); }
        .gallery-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        .gallery-grid figure { margin: 0; background: #f1f5f9; }
        .gallery-grid img { display: block; width: 100%; aspect-ratio: 1.45; object-fit: cover; }
        .gallery-grid figcaption { padding: 10px 12px; color: var(--text-muted); font-size: 13px; }

        h1 {
            font-size: 1.5rem;
            color: #0f172a;
            margin-bottom: 16px;
            font-weight: 700;
        }

        h2 {
            font-size: 1.25rem;
            color: #0f172a;
            margin-bottom: 12px;
            font-weight: 600;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.15s ease;
            line-height: 1.25;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .btn:hover {
            opacity: 0.95;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-primary {
            background: #2563eb;
            color: #ffffff;
            border-color: #1d4ed8;
        }
        .btn-primary:hover {
            background: #1d4ed8;
            color: #ffffff;
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #334155;
            border-color: #cbd5e1;
        }
        .btn-secondary:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .btn-warning {
            background: #f59e0b;
            color: #ffffff;
            border-color: #d97706;
        }
        .btn-warning:hover {
            background: #d97706;
            color: #ffffff;
        }

        .btn-danger {
            background: #ef4444;
            color: #ffffff;
            border-color: #dc2626;
        }
        .btn-danger:hover {
            background: #dc2626;
            color: #ffffff;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th, td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 14px;
        }

        th {
            background-color: #f8fafc;
            font-weight: 600;
            color: #475569;
        }

        tr:hover {
            background-color: #f8fafc;
        }

        /* Alerts */
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        /* Form elements */
        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            font-size: 14px;
            color: #0f172a;
        }

        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            color: #0f172a;
            background: #ffffff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.12);
        }

        /* Status tags */
        .status-tag {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            background: #f1f5f9;
            color: #475569;
        }

        .status-tag.published {
            background: #dcfce7;
            color: #166534;
        }

        /* Pagination */
        nav[role="navigation"] {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: transparent;
            padding: 14px 0 6px;
            margin-top: 14px;
            border-top: 1px solid #f1f5f9;
        }

        nav[role="navigation"] > div:first-child {
            display: none !important;
        }

        nav[role="navigation"] a,
        nav[role="navigation"] span[aria-current="page"] span,
        nav[role="navigation"] span[aria-disabled="true"] span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            text-decoration: none;
            margin: 0 2px;
            transition: all 0.15s ease-in-out;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        nav[role="navigation"] a:hover {
            background: #f1f5f9;
            color: #0f172a;
            border-color: #94a3b8;
        }

        nav[role="navigation"] span[aria-current="page"] span {
            background: #2563eb;
            color: #ffffff;
            border-color: #2563eb;
            font-weight: 600;
        }

        nav[role="navigation"] span[aria-disabled="true"] span {
            color: #94a3b8;
            background: #f8fafc;
            border-color: #e2e8f0;
            cursor: not-allowed;
            opacity: 0.7;
        }

        nav[role="navigation"] svg {
            width: 16px;
            height: 16px;
            display: inline-block;
            vertical-align: middle;
        }

        @media (max-width: 768px) {
            .navbar-container {
                flex-wrap: wrap;
            }

            .navbar-center {
                order: 3;
                width: 100%;
                display: none;
                flex-direction: column;
                align-items: flex-start;
                padding-top: 12px;
                gap: 8px;
            }

            .navbar-center.show {
                display: flex;
            }

            .mobile-toggle {
                display: block;
            }

            main {
                width: calc(100% - 32px);
                margin: 0 auto;
                padding: 0 0 40px;
            }
            .home-intro { min-height: 0; padding: 48px 0 42px; }
            .home-index { display: none; }
            .home-summary { font-size: 16px; }
            .featured-grid, .project-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px 16px; }
            .project-filters { grid-template-columns: 1fr; }
            .filter-selects { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .project-filters select { max-width: none; width: 100%; }
            .filter-actions { justify-content: flex-start; }
            .projects-page { padding-top: 34px; }
            .detail-body { grid-template-columns: 1fr; gap: 26px; }
            .site-footer { padding: 0 16px; }
        }

        @media (max-width: 520px) {
            .navbar-container { padding: 12px 16px; }
            .featured-grid, .project-grid { grid-template-columns: 1fr; }
            .section-heading, .page-heading-row { align-items: flex-start; }
            .section-heading { flex-direction: column; gap: 12px; }
            .section-heading h2 { font-size: 21px; }
            .home-intro h1 { font-size: clamp(2.6rem, 14vw, 4rem); }
            .home-more { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .home-more a { padding: 15px 10px 15px 0; }
            .home-more a + a { padding-left: 10px; }
            .home-more a:nth-child(3) { padding-left: 0; border-left: 0; border-top: 1px solid var(--border); }
            .home-more a:nth-child(4) { border-top: 1px solid var(--border); }
            .page-heading-row h1 { font-size: 32px; }
            .page-heading-row p { max-width: 270px; }
            .filter-selects { grid-template-columns: 1fr; }
            .home-actions { flex-wrap: wrap; gap: 16px; }
            .gallery-grid { grid-template-columns: 1fr; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script>
        function toggleProfileDropdown(e) {
            e.stopPropagation();
            const container = document.getElementById('profileMenuContainer');
            if (container) {
                container.classList.toggle('active');
            }
        }

        function toggleMobileNav() {
            const menu = document.getElementById('navbarMenu');
            if (menu) {
                menu.classList.toggle('show');
                document.querySelector('.mobile-toggle')?.setAttribute('aria-expanded', menu.classList.contains('show') ? 'true' : 'false');
            }
        }

        window.addEventListener('click', function(e) {
            const container = document.getElementById('profileMenuContainer');
            if (container && !container.contains(e.target)) {
                container.classList.remove('active');
            }
        });
    </script>
</body>
</html>
