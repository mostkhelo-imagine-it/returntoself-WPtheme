<?php
/*
 * Template Name: Philosophy & Method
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

  <!-- SIDEBAR — identical to homepage -->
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

    <!-- TOPBAR — identical to homepage -->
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

    <!-- ══ SECTION 1: HERO ══ -->
    <section class="pm-hero">
      <div class="pm-hero-l">
        <div class="pm-eyebrow">
          <span class="en">PHILOSOPHY & METHOD</span>
          <span class="ar">الفلسفة والمنهج</span>
        </div>
        <div class="pm-eyebrow-line"></div>
        <h1 class="pm-hero-title">
          <span class="en-b"><?php echo get_theme_mod('rts_pm_hero_title_en', 'The Journey<br>Back to the Self'); ?></span>
          <span class="ar-b"><?php echo get_theme_mod('rts_pm_hero_title_ar', 'الرحلة<br>إلى الذات'); ?></span>
        </h1>
        <blockquote class="pm-hero-quote">
          <span class="en"><?php echo get_theme_mod('rts_pm_hero_quote_en', 'I am one of you... and I am still learning.'); ?></span>
          <span class="ar"><?php echo get_theme_mod('rts_pm_hero_quote_ar', 'أنا واحد منكم... ولا أزال أتعلم.'); ?></span>
        </blockquote>
        <div class="pm-hero-body">
          <div class="en-b"><?php echo wpautop(get_theme_mod('rts_pm_hero_body_en', "My experience, spanning over twenty years, was not built merely from the pages of books, but from a lived human experience and deep contemplation of the human soul.\n\nI realized that we do not need to become someone else to be accepted or successful; we just need to return to ourselves after shedding the layers of fear and old programming.\n\nThis journey became the foundation of my work.")); ?></div>
          <div class="ar-b"><?php echo wpautop(get_theme_mod('rts_pm_hero_body_ar', "خبرتي التي تمتد لأكثر من عشرين عاماً لم تُبنَ من بطون الكتب فقط، بل من تجربة إنسانية حية وتأمل طويل في النفس البشرية.\n\nلقد أدركت أننا لا نحتاج أن نصبح أشخاصاً آخرين لنكون مقبولين أو ناجحين؛ نحن فقط نحتاج أن نعود إلى أنفسنا بعد أن نزيح طبقات الخوف والبرمجة القديمة.\n\nهذه الرحلة أصبحت أساس عملي.")); ?></div>
        </div>
      </div>
      <div class="pm-hero-r">
        <?php $hero = get_theme_mod('rts_pm_hero_image'); ?>
        <?php if ($hero): ?>
          <img src="<?php echo esc_url($hero); ?>" alt="Founder" class="pm-hero-img">
        <?php else: ?>
          <div class="ap-img-ph">
            <span class="en">Founder Photo</span>
            <span class="ar">صورة المؤسس</span>
            <small>Upload in Customizer → Philosophy & Method</small>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ══ SECTION 2: PBT METHOD ══ -->
    <section class="pm-method">
      <div class="pm-method-l">

        <!-- PBT Logo mark -->
        <div class="pm-pbt-mark">
          <span>PBT™</span>
        </div>

        <div class="pm-method-eyebrow">
          <span class="en">PRESENCE-BASED</span>
          <span class="ar">التحول القائم على الحضور</span>
        </div>
        <h2 class="pm-method-title">
          <span class="en">Transformation</span>
          <span class="ar">التحول</span>
        </h2>

        <p class="pm-method-intro">
          <span class="en"><?php echo get_theme_mod('rts_pm_method_intro_en', 'From this understanding, I developed the <strong>Presence-Based Transformation (PBT™) methodology.</strong>'); ?></span>
          <span class="ar"><?php echo get_theme_mod('rts_pm_method_intro_ar', 'من هذا الفهم، طورت منهجية <strong>التحول القائم على الحضور (PBT™)</strong>.'); ?></span>
        </p>

        <p class="pm-method-body">
          <span class="en"><?php echo get_theme_mod('rts_pm_method_body1_en', 'This approach does not focus on superficial mindset change alone. It integrates the body, emotions, nervous system, and subconscious patterns as one connected human experience.'); ?></span>
          <span class="ar"><?php echo get_theme_mod('rts_pm_method_body1_ar', 'هذا المنهج لا يركز على تغيير العقلية السطحية وحدها. بل يدمج الجسد والعواطف والجهاز العصبي والأنماط اللاواعية كتجربة إنسانية واحدة متصلة.'); ?></span>
        </p>

        <div class="pm-method-rule"></div>

        <p class="pm-method-body">
          <span class="en"><?php echo get_theme_mod('rts_pm_method_body2_en', 'The work guides you from automatic reactivity and survival-based living toward conscious awareness, inner safety, and presence. As the nervous system settles, perception expands. Clarity replaces confusion. Stillness replaces resistance. And transformation begins from within.'); ?></span>
          <span class="ar"><?php echo get_theme_mod('rts_pm_method_body2_ar', 'يرشدك هذا العمل من ردود الفعل التلقائية والعيش القائم على البقاء نحو الوعي الواعي والأمان الداخلي والحضور. مع استقرار الجهاز العصبي، يتسع الإدراك. الوضوح يحل محل الارتباك. والتحول يبدأ من الداخل.'); ?></span>
        </p>

      </div>

      <!-- 5 Pillars -->
      <div class="pm-method-r">
        <?php
        $pillars = array(
          array(
            'svg'   => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
            'title_en' => 'Integrative Approach',
            'title_ar' => 'المنهج التكاملي',
            'desc_en'  => 'We work with the body, emotions, nervous system, and subconscious as a unified whole.',
            'desc_ar'  => 'نعمل مع الجسد والعواطف والجهاز العصبي واللاوعي ككل موحد.',
          ),
          array(
            'svg'   => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
            'title_en' => 'Presence Over Reaction',
            'title_ar' => 'الحضور بدلاً من ردة الفعل',
            'desc_en'  => 'We move from automatic patterns and survival mode into awareness, choice, and inner safety.',
            'desc_ar'  => 'ننتقل من الأنماط التلقائية ونمط البقاء إلى الوعي والاختيار والأمان الداخلي.',
          ),
          array(
            'svg'   => '<path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><circle cx="12" cy="17" r=".5"/><circle cx="12" cy="12" r="10"/>',
            'title_en' => 'Nervous System First',
            'title_ar' => 'الجهاز العصبي أولاً',
            'desc_en'  => 'When your nervous system calms, everything changes — your mind, your emotions, your life.',
            'desc_ar'  => 'عندما يهدأ جهازك العصبي، يتغير كل شيء — عقلك وعواطفك وحياتك.',
          ),
          array(
            'svg'   => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>',
            'title_en' => 'Awareness Expands',
            'title_ar' => 'الوعي يتسع',
            'desc_en'  => 'With stillness comes clarity. You begin to see life from a space of depth, not fear.',
            'desc_ar'  => 'مع الهدوء يأتي الوضوح. تبدأ في رؤية الحياة من مساحة العمق لا الخوف.',
          ),
          array(
            'svg'   => '<path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2z"/><path d="M8.56 2.75c4.37 6.03 6.02 9.42 8 17.72m2.54-15.38c-3.72 4.35-8.94 5.66-16.88 5.85m19.5 1.9c-3.5-.93-6.63-.82-8.94 0-2.58.92-5.01 2.86-7.44 6.32"/>',
            'title_en' => 'Transformation Within',
            'title_ar' => 'التحول من الداخل',
            'desc_en'  => 'Real change doesn\'t come from forcing — it comes from returning to who you truly are.',
            'desc_ar'  => 'التغيير الحقيقي لا يأتي من الإجبار — بل يأتي من العودة إلى من أنت حقاً.',
          ),
        );
        foreach ($pillars as $p): ?>
        <div class="pm-pillar">
          <div class="pm-pillar-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
              <?php echo $p['svg']; ?>
            </svg>
          </div>
          <div class="pm-pillar-text">
            <div class="pm-pillar-title">
              <span class="en"><?php echo $p['title_en']; ?></span>
              <span class="ar"><?php echo $p['title_ar']; ?></span>
            </div>
            <div class="pm-pillar-desc">
              <span class="en"><?php echo $p['desc_en']; ?></span>
              <span class="ar"><?php echo $p['desc_ar']; ?></span>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- ══ SECTION 3: CLOSING QUOTE ══ -->
    <section class="pm-closing">
      <p class="pm-closing-text">
        <span class="en-b"><em><?php echo get_theme_mod('rts_pm_closing_en', 'This is not about becoming someone new.<br>It is about coming home to who you truly are.'); ?></em></span>
        <span class="ar-b"><em><?php echo get_theme_mod('rts_pm_closing_ar', 'هذا ليس عن أن تصبح شخصاً جديداً.<br>بل عن العودة إلى بيت من أنت حقاً.'); ?></em></span>
      </p>
      <div class="pm-closing-dot"></div>
    </section>

  </div><!-- end .main -->
</div><!-- end .page -->
</div><!-- end rts-app -->

<?php get_footer(); ?>
