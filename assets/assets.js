/**
 * RTS Theme JavaScript - Iframe Integration Version
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // --- Mobile Menu Toggle ---
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const closeBtn = document.getElementById('close-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileBtn && closeBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => {
            mobileMenu.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
        closeBtn.addEventListener('click', () => {
            mobileMenu.classList.remove('active');
            document.body.style.overflow = 'auto';
        });
    }

    // --- Iframe Video Modal Logic ---
    const modal = document.getElementById('videoModal');
    const modalIframe = document.getElementById('modalIframe');
    const closeVideoBtn = document.getElementById('closeVideoBtn');
    const playButtons = document.querySelectorAll('.play-btn');

    if (modal && modalIframe && playButtons.length > 0) {
        playButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const videoUrl = this.getAttribute('data-video');
                if (videoUrl) {
                    // Append autoplay parameter safely
                    const separator = videoUrl.includes('?') ? '&' : '?';
                    modalIframe.src = videoUrl + separator + 'autoplay=1';
                    modal.classList.add('active');
                }
            });
        });

        function closeVideo() {
            modal.classList.remove('active');
            modalIframe.src = ''; // Crucial: Removing src stops the iframe audio
        }

        if(closeVideoBtn) closeVideoBtn.addEventListener('click', closeVideo);
        
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeVideo();
        });
    }
});

// --- Language Toggle System ---
function toggleLang() {
    const currentLang = document.documentElement.getAttribute('data-lang');
    const newLang = currentLang === 'en' ? 'ar' : 'en';

    document.documentElement.setAttribute('data-lang', newLang);
    document.documentElement.setAttribute('lang', newLang);
    document.documentElement.setAttribute('dir', newLang === 'ar' ? 'rtl' : 'ltr');
    
    localStorage.setItem('rts_lang', newLang);
}