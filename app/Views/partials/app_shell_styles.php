<style>
    :root {
        --app-bg: #F0F3FA;
        --app-surface: #FFFFFF;
        --app-border: #D5DEEF;
        --app-brand: #1A3962;
        --app-accent: #628ECB;
        --app-accent-hover: #395886;
        --app-muted: #5A6A85;
    }

    body {
        background-color: var(--app-bg);
        font-family: 'Segoe UI', sans-serif;
        color: #1E293B;
        margin: 0;
        padding: 0 0 calc(84px + env(safe-area-inset-bottom)) 0;
    }

    @media (min-width: 768px) {
        body {
            padding: 82px 0 32px 0;
        }
    }

    /* Desktop Navbar */
    .desktop-navbar {
        background-color: var(--app-surface);
        border-bottom: 1px solid var(--app-border);
        z-index: 1030;
    }

    .desktop-navbar .brand-title {
        color: var(--app-brand);
        font-weight: 600;
        font-size: 1rem;
        letter-spacing: 0.2px;
    }

    .desktop-navbar .nav-link {
        color: #334155;
        padding: 6px 10px;
        border-radius: 10px;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .desktop-navbar .nav-link:hover {
        color: var(--app-brand);
        background-color: #F4F7FC;
    }

    .desktop-navbar .nav-link.active {
        color: var(--app-brand);
        background-color: #EBF1FA;
        font-weight: 600;
    }

    /* Mobile Sticky Topbar */
    .mobile-topbar {
        position: sticky;
        top: 0;
        z-index: 1020;
        width: 100%;
        background-color: var(--app-surface);
        border-bottom: 1px solid var(--app-border);
        padding: 10px 16px;
    }

    .mobile-topbar .brand-text {
        color: var(--app-brand);
        font-weight: 600;
        font-size: 0.92rem;
        letter-spacing: 0.2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Mobile Bottom Navigation */
    .mobile-bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 1030;
        background-color: var(--app-surface);
        border-top: 1px solid var(--app-border);
        padding: 6px 8px calc(6px + env(safe-area-inset-bottom)) 8px;
    }

    .mobile-nav-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2px;
        min-width: 52px;
        min-height: 44px;
        padding: 4px 10px;
        border-radius: 10px;
        border: 0;
        background: transparent;
        text-decoration: none;
        color: #475569;
        font-size: 0.72rem;
        font-weight: 500;
        line-height: 1.2;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .mobile-nav-item i {
        font-size: 1.1rem;
    }

    .mobile-nav-item.active {
        color: var(--app-brand);
        background-color: #EBF1FA;
        font-weight: 600;
    }

    .mobile-nav-item:focus-visible,
    .desktop-navbar .nav-link:focus-visible {
        outline: 2px solid var(--app-accent);
        outline-offset: 2px;
    }

    /* Unified Cards & Buttons */
    .app-card {
        background: var(--app-surface);
        border: 1px solid var(--app-border);
        border-radius: 16px;
        padding: 20px;
    }

    @media (max-width: 767px) {
        .app-card {
            padding: 16px;
            border-radius: 14px;
        }
    }

    .mobile-data-card {
        background: var(--app-surface);
        border: 1px solid var(--app-border);
        border-radius: 14px;
        padding: 14px 16px;
    }

    .btn-primary {
        background-color: var(--app-accent);
        border-color: var(--app-accent);
    }

    .btn-primary:hover,
    .btn-primary:focus {
        background-color: var(--app-accent-hover);
        border-color: var(--app-accent-hover);
    }

    .page-title {
        color: var(--app-brand);
        font-weight: 600;
    }

    .page-subtitle {
        color: var(--app-muted);
        font-size: 0.9rem;
    }
</style>
