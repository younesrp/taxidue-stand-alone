<!-- PWA Install Toast UI -->
<div id="pwa-toast">
    <div style="display: flex; align-items: center; gap: 8px;">
        <i class="fas fa-download" style="font-size: 1.125rem; color: #60a5fa;"></i>
        <span style="font-size: 0.875rem; font-weight: 600;">Install TaxiDue App</span>
    </div>
    <div style="display: flex; align-items: center; gap: 8px;">
        <button id="pwa-toast-btn">Installer</button>
        <button id="pwa-close-btn">&times;</button>
    </div>
</div>

<script>
// Register Service Worker
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').then(registration => {
            console.log('ServiceWorker registration successful with scope: ', registration.scope);
        }).catch(error => {
            console.log('ServiceWorker registration failed: ', error);
        });
    });
}

// Global overflow-x-hidden for mobile constraints
document.body.classList.add('overflow-x-hidden');

// PWA Install Prompt Logic
let deferredPrompt;
const pwaToast = document.getElementById('pwa-toast');
const installBtn = document.getElementById('pwa-toast-btn');
const closeBtn = document.getElementById('pwa-close-btn');

window.addEventListener('beforeinstallprompt', (e) => {
    // Prevent the mini-infobar from appearing on mobile
    e.preventDefault();
    // Stash the event so it can be triggered later.
    deferredPrompt = e;
    
    // Check if user dismissed previously (optional, but good UX)
    if(localStorage.getItem('pwa_toast_dismissed') !== 'true') {
        setTimeout(() => {
            pwaToast.classList.add('show');
        }, 1500); // Small delay before showing
    }
});

installBtn.addEventListener('click', async () => {
    pwaToast.classList.remove('show');
    if (deferredPrompt) {
        // Show the install prompt
        deferredPrompt.prompt();
        // Wait for the user to respond to the prompt
        const { outcome } = await deferredPrompt.userChoice;
        console.log(`User response to the install prompt: ${outcome}`);
        // We've used the prompt, and can't use it again, throw it away
        deferredPrompt = null;
    }
});

closeBtn.addEventListener('click', () => {
    pwaToast.classList.remove('show');
    localStorage.setItem('pwa_toast_dismissed', 'true');
});
</script>
