<!-- PWA Web App Manifest -->
<link rel="manifest" href="/manifest.json">

<!-- Common Meta Tags -->
<meta name="theme-color" content="#000000">

<!-- Apple Touch Icon & Meta Tags -->
<link rel="apple-touch-icon" href="/icons/icon-192x192.png">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="TaxiDue Admin">

<style>
    /* PWA Install Toast Styles */
    #pwa-toast {
        position: fixed;
        bottom: 80px; /* Above the bottom navigation */
        left: 50%;
        transform: translateX(-50%) translateY(100px);
        background: #0f172a; /* Custom dark card */
        color: #fff;
        padding: 12px 20px;
        border-radius: 9999px; /* full rounded */
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        min-width: 250px;
        justify-content: space-between;
    }
    
    #pwa-toast.show {
        transform: translateX(-50%) translateY(0);
        opacity: 1;
        visibility: visible;
    }

    #pwa-toast-btn {
        background: #3b82f6; /* Blue 500 */
        color: white;
        border: none;
        padding: 6px 14px;
        border-radius: 9999px;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: background 0.2s;
    }

    #pwa-toast-btn:hover {
        background: #2563eb;
    }

    #pwa-close-btn {
        background: transparent;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        font-size: 1.25rem;
        padding: 0 4px;
        transition: color 0.2s;
    }
    
    #pwa-close-btn:hover {
        color: #fff;
    }
</style>
