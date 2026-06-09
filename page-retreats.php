<?php
/*
 * Template Name: Retreats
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
    <section class="rt-hero">
      <div class="rt-hero-l">
        <div class="rt-eyebrow">
          <span class="en">RETREAT EXPERIENCES</span>
          <span class="ar">تجارب الخلوات</span>
        </div>
        <div class="rt-eyebrow-line"></div>
        <h1 class="rt-hero-title">
          <span class="en-b"><?php echo get_theme_mod('rts_rt_title_en','New Reality<br>Experiences<br>&amp; Retreats'); ?></span>
          <span class="ar-b"><?php echo get_theme_mod('rts_rt_title_ar','تجارب واقع جديد<br>والخلوات'); ?></span>
        </h1>
        <div class="rt-quote-wrap">
          <div class="rt-quote-marks">"</div>
          <blockquote class="rt-quote">
            <span class="en"><em><?php echo get_theme_mod('rts_rt_quote_en','I realize that true transformation happens when you stop running away... and choose to return to yourself.'); ?></em></span>
            <span class="ar"><em><?php echo get_theme_mod('rts_rt_quote_ar','أدركت أن التحول الحقيقي يحدث عندما تتوقف عن الهروب... وتختار العودة إلى نفسك.'); ?></em></span>
          </blockquote>
        </div>
      </div>
      <div class="rt-hero-r">
        <?php $hero = get_theme_mod('rts_rt_hero_image'); ?>
        <?php if ($hero): ?>
          <img src="<?php echo esc_url($hero); ?>" alt="Retreats" class="rt-hero-img">
        <?php else: ?>
          <div class="ap-img-ph">
            <span class="en">Retreat Hero Image</span>
            <span class="ar">صورة الخلوات</span>
            <small>Upload in Customizer → Retreats Page</small>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ══ 2. DESCRIPTION ══ -->
    <section class="rt-desc">
      <div class="rt-desc-col">
        <div class="rt-desc-icon">
          <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.2" width="44" height="44">
            <circle cx="24" cy="24" r="20"/>
            <rect x="14" y="16" width="20" height="16" rx="2"/>
            <line x1="14" y1="22" x2="34" y2="22"/>
            <line x1="18" y1="16" x2="18" y2="13"/>
            <line x1="30" y1="16" x2="30" y2="13"/>
          </svg>
        </div>
        <div class="rt-desc-text">
          <div class="en-b"><?php echo wpautop(get_theme_mod('rts_rt_desc_left_en','These retreats are not tourist trips for recreation or an escape from reality; they are an honest, quiet, and compassionate confrontation with yourself.\n\nI will accompany you there through periods of silence, somatic work, and meditation, so your nervous system can rest away from the noise of the world.')); ?></div>
          <div class="ar-b"><?php echo wpautop(get_theme_mod('rts_rt_desc_left_ar','هذه التجارب ليست رحلات للسياحة أو للترفيه أو للهروب من الواقع، بل هي مواجهة صادقة، هادئة، ورحيمة مع ذاتك.\n\nسأرافقك هناك في فترات من الصمت، والعمل الجسدي، والتأمل، ليرتاح جهازك العصبي بعيداً عن ضجيج العالم.')); ?></div>
        </div>
      </div>
      <div class="rt-desc-divider"></div>
      <div class="rt-desc-col">
        <div class="rt-desc-icon">
          <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.2" width="44" height="44">
            <circle cx="24" cy="16" r="5"/>
            <path d="M16 32c0-4.4 3.6-8 8-8s8 3.6 8 8"/>
            <path d="M20 28 Q24 32 28 28"/>
          </svg>
        </div>
        <div class="rt-desc-text">
          <div class="en-b"><?php echo wpautop(get_theme_mod('rts_rt_desc_right1_en','You will then return to your life with a new internal reference; one that is more expansive, inclusive, authentic, and present.')); ?></div>
          <div class="ar-b"><?php echo wpautop(get_theme_mod('rts_rt_desc_right1_ar','لتعود بعدها إلى حياتك بمرجعية داخلية جديدة، أكثر اتساعاً، وشمولاً، وصدقاً، وحضوراً.')); ?></div>
        </div>
        <div class="rt-desc-icon" style="margin-top:16px">
          <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.2" width="44" height="44">
            <path d="M24 38s-14-8-14-18a14 14 0 0 1 28 0c0 10-14 18-14 18z"/>
          </svg>
        </div>
        <div class="rt-desc-text">
          <div class="en-b"><?php echo wpautop(get_theme_mod('rts_rt_desc_right2_en','I prepared for you the Retreat Experiences and transformational journeys inside and outside of Egypt to be your deepest and most impactful station.')); ?></div>
          <div class="ar-b"><?php echo wpautop(get_theme_mod('rts_rt_desc_right2_ar','أعددت لك تجارب الواقع الجديد والرحلات التحولية داخل مصر وخارجها لتكون محطتك الأعمق والأكثر تأثيراً.')); ?></div>
        </div>
      </div>
    </section>

    <!-- ══ 3. WHAT RETREATS INCLUDE ══ -->
    <section class="rt-includes">
      <div class="rt-includes-header">
        <h2 class="rt-includes-title">
          <span class="en"><?php echo get_theme_mod('rts_rt_includes_title_en','WHAT THESE RETREATS INCLUDE'); ?></span>
          <span class="ar"><?php echo get_theme_mod('rts_rt_includes_title_ar','ما تتضمنه هذه الخلوات'); ?></span>
        </h2>
        <div class="rt-includes-dot"></div>
      </div>

      <?php
      $features = array(
        array(
          'svg'      => '<circle cx="24" cy="24" r="20"/><line x1="16" y1="24" x2="32" y2="24"/><line x1="16" y1="18" x2="32" y2="18"/><line x1="24" y1="24" x2="24" y2="32"/><line x1="16" y1="24" x2="14" y2="28"/><line x1="32" y1="24" x2="34" y2="28"/>',
          'title_en' => 'CONSCIOUS SILENCE',
          'title_ar' => 'الصمت الواعي',
          'desc_en'  => 'Moments of silence that help you listen clearly to your inner voice.',
          'desc_ar'  => 'لحظات من الصمت تساعدك على الاستماع بوضوح لصوتك الداخلي.',
        ),
        array(
          'svg'      => '<circle cx="24" cy="24" r="20"/><circle cx="24" cy="16" r="4"/><line x1="24" y1="20" x2="24" y2="34"/><line x1="18" y1="26" x2="30" y2="26"/>',
          'title_en' => 'SOMATIC WORK',
          'title_ar' => 'العمل الجسدي',
          'desc_en'  => 'Releasing stored tension in the body and restoring a sense of safety.',
          'desc_ar'  => 'تحرير التوتر المخزن في الجسد واستعادة الشعور بالأمان.',
        ),
        array(
          'svg'      => '<circle cx="24" cy="24" r="20"/><path d="M17 28 Q19 20 24 18 Q29 20 31 28"/><path d="M20 28 Q22 24 24 23 Q26 24 28 28"/><line x1="24" y1="14" x2="24" y2="12"/>',
          'title_en' => 'MEDITATION & PRESENCE',
          'title_ar' => 'التأمل والحضور',
          'desc_en'  => 'Deepening awareness and reconnecting with the present moment instead of mental noise.',
          'desc_ar'  => 'تعميق الوعي والتواصل مع اللحظة الحاضرة بدلاً من الضجيج الذهني.',
        ),
        array(
          'svg'      => '<circle cx="24" cy="24" r="20"/><path d="M14 28 Q18 20 24 22 Q30 20 34 28"/><path d="M10 32 Q12 26 14 28"/><path d="M38 32 Q36 26 34 28"/><circle cx="24" cy="16" r="3"/>',
          'title_en' => 'NATURE & CONNECTION',
          'title_ar' => 'الطبيعة والتواصل',
          'desc_en'  => 'Nature as a mirror for stillness, grounding, and inner renewal.',
          'desc_ar'  => 'الطبيعة كمرآة للهدوء والتجذر والتجديد الداخلي.',
        ),
        array(
          'svg'      => '<circle cx="24" cy="24" r="20"/><path d="M16 30 Q18 24 24 22 Q30 24 32 30"/><path d="M14 34 Q16 30 16 30"/><path d="M34 34 Q32 30 32 30"/><path d="M20 22 Q22 18 24 17 Q26 18 28 22"/><path d="M24 17 L24 14"/>',
          'title_en' => 'SUPPORT & GUIDANCE',
          'title_ar' => 'الدعم والإرشاد',
          'desc_en'  => 'Personal guidance and compassionate support throughout every stage of the journey.',
          'desc_ar'  => 'إرشاد شخصي ودعم متعاطف في كل مرحلة من مراحل الرحلة.',
        ),
      );
      foreach ($features as $f): ?>
      <div class="rt-feature">
        <div class="rt-feature-icon">
          <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.2" width="52" height="52">
            <?php echo $f['svg']; ?>
          </svg>
        </div>
        <div class="rt-feature-divider"></div>
        <div class="rt-feature-text">
          <div class="rt-feature-title">
            <span class="en"><?php echo $f['title_en']; ?></span>
            <span class="ar"><?php echo $f['title_ar']; ?></span>
          </div>
          <p class="rt-feature-desc">
            <span class="en"><?php echo $f['desc_en']; ?></span>
            <span class="ar"><?php echo $f['desc_ar']; ?></span>
          </p>
        </div>
      </div>
      <?php endforeach; ?>

    </section>

    <!-- ══ 4. CLOSING LANDSCAPE ══ -->
    <section class="rt-closing">
      <?php $closing = get_theme_mod('rts_rt_closing_image'); ?>
      <?php if ($closing): ?>
        <img src="<?php echo esc_url($closing); ?>" alt="" class="rt-closing-img">
      <?php else: ?>
        <div class="rt-closing-bg-default"></div>
      <?php endif; ?>
    </section>

  </div><!-- end .main -->
</div><!-- end .page -->
</div><!-- end rts-app -->

<?php get_footer(); ?>
