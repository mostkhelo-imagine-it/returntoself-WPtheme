/* Return to Self — Main JS v3.6 — 69MNKYS */

// ── LANGUAGE SYSTEM ──
// Run immediately — before DOM renders — to prevent flash of wrong language
(function(){
  var saved = '';
  try { saved = localStorage.getItem('rts_lang') || 'en'; } catch(e){ saved = 'en'; }
  var html = document.documentElement;
  html.setAttribute('data-lang', saved);
  html.setAttribute('lang', saved);
  html.setAttribute('dir', saved === 'ar' ? 'rtl' : 'ltr');
})();

function setLang(l) {
  var html = document.documentElement;
  html.setAttribute('data-lang', l);
  html.setAttribute('lang', l);
  html.setAttribute('dir', l === 'ar' ? 'rtl' : 'ltr');
  document.body.style.direction = l === 'ar' ? 'rtl' : 'ltr';

  // Sidebar direction
  var sb = document.querySelector('.sb');
  if (sb) {
    if (l === 'ar') {
      sb.style.left = 'auto'; sb.style.right = '0';
      sb.style.borderRight = 'none';
      sb.style.borderLeft = '1px solid rgba(180,162,140,0.25)';
    } else {
      sb.style.left = '0'; sb.style.right = 'auto';
      sb.style.borderLeft = 'none';
      sb.style.borderRight = '1px solid rgba(180,162,140,0.25)';
    }
  }

  // Update all lang buttons
  document.querySelectorAll('[data-lang-btn]').forEach(function(b) {
    b.classList.toggle('on', b.getAttribute('data-lang-btn') === l);
  });

  // Save
  try { localStorage.setItem('rts_lang', l); } catch(e) {}
}

// ── HAMBURGER MENU ──
var menuOpen = false;
function toggleMenu() {
  menuOpen = !menuOpen;
  var m = document.getElementById('mobMenu');
  var h = document.getElementById('hamBtn');
  if (m) m.style.display = menuOpen ? 'flex' : 'none';
  if (h) {
    var s = h.querySelectorAll('span');
    if (menuOpen) {
      s[0].style.transform = 'rotate(45deg) translate(5px,5px)';
      s[1].style.opacity = '0';
      s[2].style.transform = 'rotate(-45deg) translate(5px,-5px)';
    } else {
      s[0].style.transform = '';
      s[1].style.opacity = '';
      s[2].style.transform = '';
    }
  }
}
function closeMenu() {
  menuOpen = false;
  var m = document.getElementById('mobMenu');
  if (m) m.style.display = 'none';
  var h = document.getElementById('hamBtn');
  if (h) {
    var s = h.querySelectorAll('span');
    s[0].style.transform = '';
    s[1].style.opacity = '';
    s[2].style.transform = '';
  }
}

// ── VIDEO MODAL ──
function openVideo(card) {
  var url  = card.getAttribute('data-video');
  if (!url || url === '' || url === '#') return;
  var m = document.getElementById('videoModal');
  if (!m) return;
  var container = m.querySelector('.vm-inner');
  if (!container) return;

  var isYT    = url.indexOf('youtube') > -1 || url.indexOf('youtu.be') > -1;
  var isVimeo = url.indexOf('vimeo') > -1;

  if (isYT) {
    var ytMatch = url.match(/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/);
    var embedUrl = ytMatch ? 'https://www.youtube.com/embed/' + ytMatch[1] + '?autoplay=1&rel=0' : url;
    container.innerHTML = '<iframe src="' + embedUrl + '" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen style="width:100%;aspect-ratio:16/9;border-radius:6px;display:block"></iframe>';
  } else if (isVimeo) {
    var vmMatch = url.match(/vimeo\.com\/([0-9]+)/);
    var vEmbedUrl = vmMatch ? 'https://player.vimeo.com/video/' + vmMatch[1] + '?autoplay=1' : url;
    container.innerHTML = '<iframe src="' + vEmbedUrl + '" frameborder="0" allow="autoplay; fullscreen" allowfullscreen style="width:100%;aspect-ratio:16/9;border-radius:6px;display:block"></iframe>';
  } else {
    container.innerHTML = '<video controls autoplay playsinline style="width:100%;border-radius:6px;background:#000;display:block;max-height:85vh"><source src="' + url + '" type="video/mp4"></video>';
  }

  m.style.display = 'flex';
  document.documentElement.style.overflow = 'hidden';
}

function closeVideo() {
  var m = document.getElementById('videoModal');
  if (!m) return;
  var container = m.querySelector('.vm-inner');
  if (container) container.innerHTML = '';
  m.style.display = 'none';
  document.documentElement.style.overflow = '';
}

// ── SMOOTH SCROLL ──
document.addEventListener('click', function(e) {
  var a = e.target.closest('a[href^="#"]');
  if (!a) return;
  var href = a.getAttribute('href');
  if (href === '#' || href === '#!') return;
  var target = document.querySelector(href);
  if (target) {
    e.preventDefault();
    closeMenu();
    target.scrollIntoView({ behavior: 'smooth' });
  }
});

// ── DOM READY ──
document.addEventListener('DOMContentLoaded', function() {
  // Apply saved language state to buttons
  var saved = '';
  try { saved = localStorage.getItem('rts_lang') || 'en'; } catch(e) { saved = 'en'; }
  setLang(saved);

  // Close menu on nav link click
  document.querySelectorAll('#mobMenu a').forEach(function(a) {
    a.addEventListener('click', closeMenu);
  });

  // Video modal backdrop click
  var modal = document.getElementById('videoModal');
  if (modal) {
    modal.addEventListener('click', function(e) {
      if (e.target === this) closeVideo();
    });
  }

  // ESC key closes modal
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeVideo();
  });
});
