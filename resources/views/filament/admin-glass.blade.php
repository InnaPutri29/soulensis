{{-- Light liquid-glass touch for the Filament admin (light mode only); tables stay crisp and readable. --}}
<style>
    html:not(.dark) body.fi-body {
        background:
            radial-gradient(42vmax 42vmax at 0% 0%, rgba(0, 0, 0, 0.07), transparent 70%),
            radial-gradient(38vmax 38vmax at 100% 100%, rgba(0, 0, 0, 0.06), transparent 70%),
            #f6f6f6;
        background-attachment: fixed;
    }

    html:not(.dark) .fi-topbar,
    html:not(.dark) .fi-sidebar,
    html:not(.dark) .fi-sidebar-header {
        background: rgba(255, 255, 255, 0.55) !important;
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        backdrop-filter: blur(20px) saturate(180%);
        box-shadow: inset 0 -1px 0 rgba(255, 255, 255, 0.8);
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
