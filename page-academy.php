<?php
/*
 * Template Name: Academy
 */
get_header(); ?>

<div id="rts-app">

<!-- MOBILE TOP BAR -->
<div class="mob-top" id="mobTop">
  <?php
    $mob_logo_en = get_theme_mod('rts_logo_mobile_en') ?: get_theme_mod('rts_logo');
    $mob_logo_ar = get_theme_mod('rts_logo_mobile_ar') ?: get_theme_mod('rts_logo_ar', $mob_logo_en);
  ?>
  <a href="<?php echo home_url(); ?>" class="mob-logo-link">
    <?php if ($mob_logo_en): ?>
      <img src="<?php echo esc_url($mob_logo_en); ?>" alt="Return to Self" class="mob-logo-img en-b">
    <?php else: ?>
      <span class="mob-brand en"><?php echo esc_html(get_theme_mod('rts_brand_name_en','RETURN TO SELF')); ?></span>
    <?php endif; ?>
    <?php if ($mob_logo_ar): ?>
      <img src="<?php echo esc_url($mob_logo_ar); ?>" alt="واقع جديد" class="mob-logo-img ar-b">
    <?php else: ?>
      <span class="mob-brand ar"><?php echo esc_html(get_theme_mod('rts_brand_name_ar','واقع جديد')); ?></span>
    <?php endif; ?>
  </a>
  <div class="mob-right">
    <div class="mob-lang">
      <button class="mlbtn on" data-lang-btn="en" onclick="setLang('en')">EN</button>
      <span class="mlsep">|</span>
      <button class="mlbtn" data-lang-btn="ar" onclick="setLang('ar')">العربية</button>
    </div>
    <button class="ham" onclick="toggleMenu()" id="hamBtn" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</div>

<!-- MOBILE MENU -->
<div class="mob-menu" id="mobMenu" style="display:none">
  <?php for ($ni = 1; $ni <= 9; $ni++):
    $ni_en  = get_theme_mod("rts_nav_{$ni}_en", '');
    $ni_ar  = get_theme_mod("rts_nav_{$ni}_ar", '');
    $ni_url = get_theme_mod("rts_nav_{$ni}_url", '#');
    if (!$ni_en && !$ni_ar) continue;
  ?>
  <a href="<?php echo esc_url($ni_url); ?>">
    <span class="en"><?php echo esc_html($ni_en); ?></span>
    <span class="ar"><?php echo esc_html($ni_ar); ?></span>
  </a>
  <?php endfor; ?>
  <a href="<?php echo esc_url(get_theme_mod('rts_sb_cta_url','#')); ?>" class="mob-cta-link">
    <span class="en"><?php echo esc_html(get_theme_mod('rts_sb_cta_en','Begin Your Journey')); ?></span>
    <span class="ar"><?php echo esc_html(get_theme_mod('rts_sb_cta_ar','ابدأ رحلتك')); ?></span>
  </a>
</div>

<div class="page">

  <!-- SIDEBAR -->
  <aside class="sb">
    <div class="sb-logo">
      <?php
        $logo_en = get_theme_mod('rts_logo');
        $logo_ar = get_theme_mod('rts_logo_ar', $logo_en);
      ?>
      <?php if ($logo_en || $logo_ar): ?>
        <?php if ($logo_en): ?>
          <img src="<?php echo esc_url($logo_en); ?>" alt="Return to Self" class="sb-logo-img en-b">
        <?php endif; ?>
        <?php if ($logo_ar): ?>
          <img src="<?php echo esc_url($logo_ar); ?>" alt="واقع جديد" class="sb-logo-img ar-b">
        <?php endif; ?>
      <?php else: ?>
        <div class="sb-brand-en en-b"><?php echo get_theme_mod('rts_brand_name_en','RETURN TO SELF'); ?></div>
        <div class="sb-brand-ar ar-b"><?php echo get_theme_mod('rts_brand_name_ar','واقع جديد'); ?></div>
      <?php endif; ?>
      <div class="sb-sub en">Presence Academy</div>
      <div class="sb-sub-ar ar">اكاديمية الحضور</div>
    </div>
    <nav class="sb-nav">
      <ul>
        <?php
        $current_url = home_url(add_query_arg(array(), $GLOBALS['wp']->request));
        $current_path = '/' . trim($GLOBALS['wp']->request, '/') . '/';
        if ($current_path === '//') $current_path = '/';
        for ($ni = 1; $ni <= 9; $ni++):
          $ni_en   = get_theme_mod("rts_nav_{$ni}_en", '');
          $ni_ar   = get_theme_mod("rts_nav_{$ni}_ar", '');
          $ni_url  = get_theme_mod("rts_nav_{$ni}_url", '#');
          if (!$ni_en && !$ni_ar) continue;
          $ni_path = parse_url($ni_url, PHP_URL_PATH) ?: '/';
          $is_active = ($ni_path === $current_path) || ($ni === 1 && $current_path === '/');
        ?>
        <li>
          <a href="<?php echo esc_url($ni_url); ?>" <?php if($is_active) echo 'class="active"'; ?>>
            <span class="en"><?php echo esc_html($ni_en); ?></span>
            <span class="ar"><?php echo esc_html($ni_ar); ?></span>
            <?php if ($is_active): ?>
              <span class="dot"></span>
            <?php else: ?>
              <span class="plus">+</span>
            <?php endif; ?>
          </a>
        </li>
        <?php endfor; ?>
      </ul>
    </nav>
    <div class="sb-auth">
      <a class="sb-auth-login" href="<?php echo esc_url(get_theme_mod('rts_login_url','https://community.abdulrahmanabdullah.me/portal/?fcom_action=auth')); ?>">
        <span class="en"><?php echo esc_html(get_theme_mod('rts_login_text_en','Login')); ?></span>
        <span class="ar"><?php echo esc_html(get_theme_mod('rts_login_text_ar','تسجيل الدخول')); ?></span>
      </a>
      <a class="sb-auth-signup" href="<?php echo esc_url(get_theme_mod('rts_signup_url','https://community.abdulrahmanabdullah.me/portal/?fcom_action=auth&form=register')); ?>">
        <span class="en"><?php echo esc_html(get_theme_mod('rts_signup_text_en','Sign Up')); ?></span>
        <span class="ar"><?php echo esc_html(get_theme_mod('rts_signup_text_ar','إنشاء حساب')); ?></span>
      </a>
    </div>
  </aside>

  <!-- MAIN -->
  <div class="main">

    <!-- TOPBAR -->
    <header class="topbar">
      <a class="topbar-a en" href="<?php echo esc_url(get_theme_mod('rts_topbar_link1_url','#')); ?>"><?php echo esc_html(get_theme_mod('rts_topbar_link1_en','Journal')); ?></a>
      <a class="topbar-a ar" href="<?php echo esc_url(get_theme_mod('rts_topbar_link1_url','#')); ?>"><?php echo esc_html(get_theme_mod('rts_topbar_link1_ar','مذكرات')); ?></a>
      <a class="topbar-a en" href="<?php echo esc_url(get_theme_mod('rts_topbar_link2_url','#')); ?>"><?php echo esc_html(get_theme_mod('rts_topbar_link2_en','Podcast')); ?></a>
      <a class="topbar-a ar" href="<?php echo esc_url(get_theme_mod('rts_topbar_link2_url','#')); ?>"><?php echo esc_html(get_theme_mod('rts_topbar_link2_ar','بودكاست')); ?></a>
      <a class="topbar-book en" href="<?php echo esc_url(get_theme_mod('rts_topbar_cta_url','#')); ?>"><?php echo esc_html(get_theme_mod('rts_topbar_cta_en','Book a Session')); ?></a>
      <a class="topbar-book ar" href="<?php echo esc_url(get_theme_mod('rts_topbar_cta_url','#')); ?>"><?php echo esc_html(get_theme_mod('rts_topbar_cta_ar','احجز جلسة')); ?></a>
      <div class="lang-row">
        <button class="lbtn on" data-lang-btn="en" onclick="setLang('en')">EN</button>
        <span class="lsep">|</span>
        <button class="lbtn" data-lang-btn="ar" onclick="setLang('ar')">العربية</button>
      </div>
    </header>

    <!-- ══ 1. HERO ══ -->
    <section class="ac-hero">
      <div class="ac-hero-l">
        <div class="ac-eyebrow">
          <span class="en">ACADEMY</span>
          <span class="ar">الأكاديمية</span>
        </div>
        <div class="ac-eyebrow-line"></div>
        <h1 class="ac-hero-title">
          <span class="en-b"><?php echo get_theme_mod('rts_ac_title_en', 'Hudor<br>Academy'); ?></span>
          <span class="ar-b"><?php echo get_theme_mod('rts_ac_title_ar', 'أكاديمية<br>حضور'); ?></span>
        </h1>
        <div class="ac-title-rule">
          <div class="ac-rule-line"></div>
          <div class="ac-rule-dot"></div>
          <div class="ac-rule-line"></div>
        </div>
        <div class="ac-hero-body">
          <div class="en-b"><?php echo wpautop(get_theme_mod('rts_ac_hero_body_en', "I founded \"Hudor\" Academy to be the lighthouse illuminating your path toward self-sovereignty.\n\nThis Academy is your main gateway to understanding my philosophy and methodology in a deep and structured way.\n\nThese are not mere courses to be memorized, but educational and practical pathways that take you from unawareness and reactivity, through maturity, then clearing, all the way to manifestation.")); ?></div>
          <div class="ar-b"><?php echo wpautop(get_theme_mod('rts_ac_hero_body_ar', "لقد أسست أكاديمية \"حضور\" لتكون المنارة التي تضيء طريقك نحو السيادة الذاتية.\n\nهذه الأكاديمية هي بوابتك الرئيسية لفهم فلسفتي ومنهجيتي بشكل عميق ومنظم.\n\nهي ليست مجرد كورسات تُحفظ، بل مسارات تعليمية وتطبيقية تأخذك من حالة الغفلة وردود الفعل، إلى النضج، ثم التطهير، وصولاً إلى التجلي.")); ?></div>
        </div>
      </div>
      <div class="ac-hero-r">
        <?php $hero = get_theme_mod('rts_ac_hero_image'); ?>
        <?php if ($hero): ?>
          <img src="<?php echo esc_url($hero); ?>" alt="Academy" class="ac-hero-img">
        <?php else: ?>
          <div class="ap-img-ph">
            <span class="en">Academy Hero Image</span>
            <span class="ar">صورة الأكاديمية</span>
            <small>Upload in Customizer → Academy Page</small>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ══ 2. DIVIDER + TAGLINE ══ -->
    <section class="ac-divider-section">
      <div class="ac-divider-rule"></div>
      <div class="ac-lighthouse-icon">
        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.2" width="48" height="48">
          <circle cx="24" cy="24" r="22"/>
          <!-- Lighthouse -->
          <path d="M24 10 L20 28 L28 28 Z"/>
          <rect x="21" y="28" width="6" height="4" rx="1"/>
          <path d="M22 10 L26 10"/>
          <path d="M18 18 L14 16 M30 18 L34 16"/>
          <path d="M20 28 L28 28"/>
          <line x1="24" y1="32" x2="24" y2="36"/>
          <path d="M20 36 L28 36"/>
        </svg>
      </div>
      <p class="ac-divider-text">
        <span class="en"><?php echo get_theme_mod('rts_ac_divider_text_en', 'Our journey in the Academy is divided into two branches:'); ?></span>
        <span class="ar"><?php echo get_theme_mod('rts_ac_divider_text_ar', 'رحلتنا في الأكاديمية مقسمة إلى فرعين:'); ?></span>
      </p>
    </section>

    <!-- ══ 3. TWO BRANCH CARDS ══ -->
    <section class="ac-branches">

      <!-- Card 1 -->
      <div class="ac-branch-card">
        <?php $img1 = get_theme_mod('rts_ac_branch1_image'); ?>
        <?php if ($img1): ?>
          <img src="<?php echo esc_url($img1); ?>" alt="Branch 1" class="ac-branch-bg">
        <?php else: ?>
          <div class="ac-branch-bg-ph ac-branch-bg-ph-1"></div>
        <?php endif; ?>
        <div class="ac-branch-overlay"></div>
        <div class="ac-branch-content">
          <div class="ac-branch-icon">
            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1" width="48" height="48">
              <circle cx="24" cy="24" r="22"/>
              <circle cx="24" cy="18" r="5"/>
              <path d="M16 36c0-5 3.6-9 8-9s8 4 8 9"/>
              <path d="M20 30 Q24 34 28 30"/>
            </svg>
          </div>
          <div class="ac-branch-num">
            <span class="en">01</span>
            <span class="ar">٠١</span>
          </div>
          <h3 class="ac-branch-title">
            <span class="en-b"><?php echo get_theme_mod('rts_ac_branch1_title_en','Presence<br>with the Self'); ?></span>
            <span class="ar-b"><?php echo get_theme_mod('rts_ac_branch1_title_ar','الحضور<br>مع الذات'); ?></span>
          </h3>
          <div class="ac-branch-rule">
            <div class="ac-rule-line"></div>
            <div class="ac-rule-dot"></div>
            <div class="ac-rule-line"></div>
          </div>
          <p class="ac-branch-desc">
            <span class="en"><?php echo get_theme_mod('rts_ac_branch1_desc_en','We dive together so you can know yourself, dismantle your shadow, and understand your boundaries.'); ?></span>
            <span class="ar"><?php echo get_theme_mod('rts_ac_branch1_desc_ar','نغوص معاً حتى تعرف نفسك، وتفكك ظلك، وتفهم حدودك.'); ?></span>
          </p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="ac-branch-card">
        <?php $img2 = get_theme_mod('rts_ac_branch2_image'); ?>
        <?php if ($img2): ?>
          <img src="<?php echo esc_url($img2); ?>" alt="Branch 2" class="ac-branch-bg">
        <?php else: ?>
          <div class="ac-branch-bg-ph ac-branch-bg-ph-2"></div>
        <?php endif; ?>
        <div class="ac-branch-overlay"></div>
        <div class="ac-branch-content">
          <div class="ac-branch-icon">
            <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1" width="48" height="48">
              <circle cx="24" cy="24" r="22"/>
              <circle cx="24" cy="16" r="4"/>
              <circle cx="14" cy="28" r="3"/>
              <circle cx="34" cy="28" r="3"/>
              <path d="M20 20 L16 25 M28 20 L32 25"/>
              <path d="M17 31 L20 34 M31 31 L28 34"/>
            </svg>
          </div>
          <div class="ac-branch-num">
            <span class="en">02</span>
            <span class="ar">٠٢</span>
          </div>
          <h3 class="ac-branch-title">
            <span class="en-b"><?php echo get_theme_mod('rts_ac_branch2_title_en','Presence<br>with Life'); ?></span>
            <span class="ar-b"><?php echo get_theme_mod('rts_ac_branch2_title_ar','الحضور<br>في الحياة'); ?></span>
          </h3>
          <div class="ac-branch-rule">
            <div class="ac-rule-line"></div>
            <div class="ac-rule-dot"></div>
            <div class="ac-rule-line"></div>
          </div>
          <p class="ac-branch-desc">
            <span class="en"><?php echo get_theme_mod('rts_ac_branch2_desc_en','Allowing this new awareness to manifest in the quality of your relationships, your work, your health, and your approach to money and success.'); ?></span>
            <span class="ar"><?php echo get_theme_mod('rts_ac_branch2_desc_ar','السماح لهذا الوعي الجديد بأن يتجلى في جودة علاقاتك وعملك وصحتك وعلاقتك بالمال والنجاح.'); ?></span>
          </p>
        </div>
      </div>

    </section>

    <!-- ══ 4. CLOSING QUOTE ══ -->
    <section class="ac-closing">
      <div class="ac-divider-rule"></div>
      <div class="ac-quote-icon">
        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.2" width="48" height="48">
          <circle cx="24" cy="24" r="22"/>
          <text x="24" y="31" text-anchor="middle" font-family="Georgia,serif" font-size="22" fill="currentColor" stroke="none">"</text>
        </svg>
      </div>
      <p class="ac-closing-text">
        <span class="en-b"><em><?php echo get_theme_mod('rts_ac_closing_en', 'I will teach you here how to make decisions<br>from a place of true presence, rather than<br>a place of fear or people-pleasing.'); ?></em></span>
        <span class="ar-b"><em><?php echo get_theme_mod('rts_ac_closing_ar', 'سأعلمك هنا كيف تتخذ قراراتك<br>من مكان الحضور الحقيقي، لا من مكان<br>الخوف أو إرضاء الآخرين.'); ?></em></span>
      </p>
      <!-- Botanical ornament -->
      <div class="ac-ornament">
        <svg viewBox="0 0 120 40" fill="none" stroke="currentColor" stroke-width="0.8" width="120" height="40" opacity="0.35">
          <path d="M60 20 Q50 10 35 15 Q25 18 20 25"/>
          <path d="M60 20 Q70 10 85 15 Q95 18 100 25"/>
          <path d="M45 16 Q42 8 48 5"/>
          <path d="M75 16 Q78 8 72 5"/>
          <path d="M35 15 Q30 8 33 3"/>
          <path d="M85 15 Q90 8 87 3"/>
          <circle cx="60" cy="20" r="2" fill="currentColor"/>
        </svg>
      </div>
      <!-- Mountain/landscape bg image -->
      <?php $closing_img = get_theme_mod('rts_ac_closing_image'); ?>
      <?php if ($closing_img): ?>
        <div class="ac-closing-bg" style="background-image:url(<?php echo esc_url($closing_img); ?>)"></div>
      <?php else: ?>
        <div class="ac-closing-bg ac-closing-bg-default"></div>
      <?php endif; ?>
    </section>

    <!-- ══ CTA SECTION ══ -->
    <section class="page-cta-bar">
      <div class="page-cta-text">
        <span class="en">Ready to begin your journey with the Academy?</span>
        <span class="ar">هل أنت مستعد لبدء رحلتك مع الأكاديمية؟</span>
      </div>
      <div class="page-cta-btns">
        <a class="page-cta-signup" href="<?php echo esc_url(get_theme_mod('rts_ac_cta_url','https://community.abdulrahmanabdullah.me/portal/?fcom_action=auth&form=register')); ?>">
          <span class="en"><?php echo esc_html(get_theme_mod('rts_ac_cta_text_en','Join the Academy')); ?></span>
          <span class="ar"><?php echo esc_html(get_theme_mod('rts_ac_cta_text_ar','انضم إلى الأكاديمية')); ?></span>
        </a>
        <a class="page-cta-login" href="<?php echo esc_url(get_theme_mod('rts_login_url','https://community.abdulrahmanabdullah.me/portal/?fcom_action=auth')); ?>">
          <span class="en"><?php echo esc_html(get_theme_mod('rts_login_text_en','Login')); ?></span>
          <span class="ar"><?php echo esc_html(get_theme_mod('rts_login_text_ar','تسجيل الدخول')); ?></span>
        </a>
      </div>
    </section>

  </div><!-- end .main -->
</div><!-- end .page -->
</div><!-- end rts-app -->

<?php get_footer(); ?>
