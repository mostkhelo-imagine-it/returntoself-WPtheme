<!DOCTYPE html>
<html <?php language_attributes(); ?> data-lang="en">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title( '|', true, 'right' ); ?></title>
    
    <script>
        (function() {
            var savedLang = localStorage.getItem('rts_lang');
            var lang = savedLang ? savedLang : 'en';
            document.documentElement.setAttribute('data-lang', lang);
            document.documentElement.setAttribute('lang', lang);
            document.documentElement.setAttribute('dir', lang === 'ar' ? 'rtl' : 'ltr');
        })();
    </script>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

    <div class="topbar">
        <a href="/academy/" class="topbar-link">
            <span class="en">Welcome to Presence Academy</span>
            <span class="ar">مرحباً بكم في أكاديمية حضور</span>
        </a>
        <div class="topbar-lang-switch">
            <button onclick="toggleLang()" class="lang-btn">EN / AR</button>
        </div>
    </div>

    <header class="main-header">
        <div class="header-container">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-link">
                <?php 
                $logo_en = get_theme_mod('rts_logo_en');
                $logo_ar = get_theme_mod('rts_logo_ar');
                if ($logo_en) : ?>
                    <img src="<?php echo esc_url($logo_en); ?>" alt="Return to Self" class="logo-img en" style="height: 60px;">
                <?php else: ?>
                    <h1 class="site-title en">Return to Self</h1>
                <?php endif; ?>
                
                <?php if ($logo_ar) : ?>
                    <img src="<?php echo esc_url($logo_ar); ?>" alt="العودة إلى الذات" class="logo-img ar" style="height: 60px;">
                <?php else: ?>
                    <h1 class="site-title ar">العودة إلى الذات</h1>
                <?php endif; ?>
            </a>

            <nav class="desktop-nav">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-item">
                    <span class="en">Home</span><span class="ar">الرئيسية</span>
                </a>
                <a href="/academy/" class="nav-item">
                    <span class="en">Academy</span><span class="ar">الأكاديمية</span>
                </a>
                <a href="/hub/" class="nav-item">
                    <span class="en">Reality Hub</span><span class="ar">مُلتقى الواقع</span>
                </a>
                <a href="/retreats/" class="nav-item">
                    <span class="en">Retreats</span><span class="ar">الخلوات</span>
                </a>
                <a href="/mentorship/" class="nav-item">
                    <span class="en">Mentorship</span><span class="ar">التدريب المؤسسي</span>
                </a>
                <a href="/about/" class="nav-item">
                    <span class="en">About</span><span class="ar">عن عبدالرحمن</span>
                </a>
            </nav>

            <div class="header-actions">
                <a href="https://community.abdulrahmanabdullah.me/portal/?fcom_action=auth&form=register" class="btn-primary cta-btn">
                    <span class="en">Sign Up</span><span class="ar">تسجيل</span>
                </a>
                <a href="https://community.abdulrahmanabdullah.me/portal/?fcom_action=auth" class="btn-outline cta-btn">
                    <span class="en">Login</span><span class="ar">دخول</span>
                </a>
                <button class="hamburger" id="mobile-menu-btn" aria-label="Menu">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>
    </header>