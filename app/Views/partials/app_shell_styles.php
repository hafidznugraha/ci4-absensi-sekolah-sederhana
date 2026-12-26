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

    /* Unified Modal & Form System */
    .modal-content {
        border: 1px solid var(--app-border);
        border-radius: 16px;
        box-shadow: 0 12px 28px rgba(26, 57, 98, 0.14);
        overflow: hidden;
    }

    .modal-header {
        border-bottom: 1px solid #EEF2F8;
        padding: 16px 22px 14px 22px;
        align-items: center;
    }

    .modal-title {
        color: var(--app-brand);
        font-weight: 600;
        font-size: 1.05rem;
    }

    .modal-body {
        padding: 20px 22px;
    }

    .modal-footer {
        border-top: 1px solid #EEF2F8;
        background-color: #FAFBFD;
        padding: 12px 22px;
        gap: 8px;
    }

    .modal-body .form-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }

    .modal-body .form-control,
    .modal-body .form-select {
        border-color: #B1C9EF;
        border-radius: 10px;
        min-height: 44px;
        box-shadow: none;
    }

    .modal-body .input-group .form-control {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }

    .modal-body .input-group-text {
        border-color: #B1C9EF;
        background-color: #F4F7FC;
        color: #475569;
        border-top-right-radius: 10px;
        border-bottom-right-radius: 10px;
    }

    .modal-body .form-control:focus,
    .modal-body .form-select:focus {
        border-color: var(--app-accent);
        box-shadow: 0 0 0 3px rgba(98, 142, 203, 0.16);
    }

    .btn-modal-cancel {
        background-color: #FFFFFF;
        border: 1px solid var(--app-border);
        color: var(--app-brand);
        font-weight: 500;
        min-height: 44px;
        border-radius: 10px;
        padding: 8px 16px;
    }

    .btn-modal-cancel:hover,
    .btn-modal-cancel:focus {
        background-color: #F4F7FC;
        border-color: #B1C9EF;
        color: var(--app-brand);
    }

    .modal-footer .btn {
        min-height: 44px;
        border-radius: 10px;
        padding: 8px 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .modal .btn:focus-visible,
    .modal .btn-close:focus-visible {
        outline: 2px solid var(--app-accent);
        outline-offset: 2px;
        box-shadow: none;
    }

    .modal-icon-badge {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .modal-icon-badge.is-danger {
        background-color: #FDF2F2;
        border: 1px solid #F5C2C7;
        color: #DC3545;
    }

    .modal-icon-badge.is-warning {
        background-color: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #B45309;
    }

    .modal-dialog.modal-confirm-mobile {
        max-width: 400px;
    }

    @media (max-width: 575.98px) {
        .modal-dialog.modal-responsive {
            margin: 0;
            max-width: 100%;
            min-height: 100%;
            display: flex;
            align-items: flex-end;
        }

        .modal-dialog.modal-responsive .modal-content {
            border-radius: 18px 18px 0 0;
            border-left: 0;
            border-right: 0;
            border-bottom: 0;
            padding-bottom: env(safe-area-inset-bottom);
            max-height: 92dvh;
        }

        .modal-dialog.modal-confirm-mobile {
            margin: 16px auto;
            max-width: calc(100% - 32px);
        }

        .modal-header {
            padding: 16px 18px 12px 18px;
        }

        .modal-body {
            padding: 16px 18px;
        }

        .modal-footer {
            padding: 12px 18px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .modal-footer.single-action {
            grid-template-columns: 1fr;
        }

        .modal-footer > * {
            margin: 0;
            width: 100%;
        }
    }
</style>
