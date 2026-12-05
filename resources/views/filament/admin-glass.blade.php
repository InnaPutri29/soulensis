{{-- Light liquid-glass touch for the Filament admin (light mode only); tables stay crisp and readable. --}}
<style>
    html:not(.dark) body.fi-body {
        background:
            radial-gradient(42vmax 42vmax at 0% 0%, rgba(0, 0, 0, 0.07), transparent 70%),
            radial-gradient(38vmax 38vmax at 100% 100%, rgba(0, 0, 0, 0.06), transparent 70%),
            #f6f6f6;
        background-attachment: fixed;
    }

    html:not(.dark) .fi-topbar {
        background: rgba(255, 255, 255, 0.55) !important;
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        backdrop-filter: blur(20px) saturate(180%);
        box-shadow: inset 0 -1px 0 rgba(255, 255, 255, 0.8);
    }

    /* Sidebar: the aside goes transparent and its nav becomes a floating glass panel. */
    html:not(.dark) .fi-sidebar,
    html:not(.dark) .fi-sidebar-header {
        background: transparent !important;
        box-shadow: none !important;
        border: 0 !important;
    }
    html:not(.dark) .fi-sidebar-nav {
        margin: 0.875rem;
        padding: 0.875rem 0 !important;
        border-radius: 2rem;
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.72), rgba(255, 255, 255, 0.45));
        -webkit-backdrop-filter: blur(24px) saturate(180%);
        backdrop-filter: blur(24px) saturate(180%);
        border: 1px solid rgba(255, 255, 255, 0.8);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.95),
            inset 0 -1px 1px rgba(255, 255, 255, 0.3),
            0 18px 44px -22px rgba(0, 0, 0, 0.25),
            0 0 0 0.5px rgba(0, 0, 0, 0.06);
    }
    html:not(.dark) .fi-sidebar-item-btn {
        border-radius: 9999px !important;
        min-height: 2.75rem;
        transition: background-color 0.25s ease, color 0.25s ease, transform 0.15s ease, box-shadow 0.25s ease;
    }
    html:not(.dark) .fi-sidebar-nav-groups {
        margin-inline: 0.75rem !important;
    }
    html:not(.dark) .fi-sidebar-item-icon {
        transition: transform 0.25s cubic-bezier(0.3, 1.5, 0.5, 1);
    }
    html:not(.dark) .fi-sidebar-item-btn:hover .fi-sidebar-item-icon {
        transform: scale(1.12);
    }
    html:not(.dark) .fi-sidebar-item-btn:hover {
        background: rgba(0, 0, 0, 0.05) !important;
    }
    html:not(.dark) .fi-sidebar-item-btn:active {
        transform: scale(0.98);
    }
    html:not(.dark) .fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
        background: #111 !important;
        box-shadow: 0 8px 20px -10px rgba(0, 0, 0, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.15);
    }
    html:not(.dark) .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-icon,
    html:not(.dark) .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-label {
        color: #fff !important;
    }
    html:not(.dark) .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-badge {
        background: rgba(255, 255, 255, 0.18) !important;
        color: #fff !important;
        --tw-ring-color: rgba(255, 255, 255, 0.25) !important;
    }
    /* Collapsed (icon rail): round icon buttons, centered. */
    @media (min-width: 64rem) {
        html:not(.dark) .fi-sidebar:not(.fi-sidebar-open) .fi-sidebar-nav {
            padding: 0.75rem 0 !important;
        }
        html:not(.dark) .fi-sidebar:not(.fi-sidebar-open) .fi-sidebar-nav-groups {
            margin-inline: 0 !important;
        }
        html:not(.dark) .fi-sidebar:not(.fi-sidebar-open) .fi-sidebar-item-btn {
            width: 2.875rem;
            height: 2.875rem;
            min-height: 0;
            /* The rail's inner column is narrower than the button: overflow equally on both sides. */
            margin-inline: calc((100% - 2.875rem) / 2);
            justify-content: center;
            padding: 0 !important;
        }
    }
    html:not(.dark) .fi-topbar-collapse-sidebar-btn,
    html:not(.dark) .fi-topbar-expand-sidebar-btn,
    html:not(.dark) .fi-sidebar-close-collapse-sidebar-btn,
    html:not(.dark) .fi-sidebar-open-collapse-sidebar-btn {
        border-radius: 9999px !important;
    }
    html:not(.dark) .fi-sidebar-group-label {
        font-size: 0.7rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: rgba(0, 0, 0, 0.45) !important;
    }

    html:not(.dark) .fi-section:not(.fi-section-not-contained),
    html:not(.dark) .fi-wi-stats-overview-stat,
    html:not(.dark) .fi-ta-ctn,
    html:not(.dark) .fi-simple-main {
        background: linear-gradient(160deg, rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 0.68)) !important;
        -webkit-backdrop-filter: blur(24px) saturate(180%);
        backdrop-filter: blur(24px) saturate(180%);
        border: 1px solid rgba(255, 255, 255, 0.8);
        border-radius: 1.25rem;
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.95),
            0 18px 44px -22px rgba(0, 0, 0, 0.22),
            0 0 0 0.5px rgba(0, 0, 0, 0.06) !important;
    }

    html:not(.dark) .fi-modal-window,
    html:not(.dark) .fi-dropdown-panel {
        background: rgba(255, 255, 255, 0.86) !important;
        -webkit-backdrop-filter: blur(24px) saturate(180%);
        backdrop-filter: blur(24px) saturate(180%);
    }

    /* Login page: bigger wordmark. */
    .fi-simple-layout .fi-logo {
        height: 3rem !important;
    }
</style>
