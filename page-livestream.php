<?php
/*
 * Template Name: Livestream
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
    <?php if ($mob_logo_en): ?><img src="<?php echo esc_url($mob_logo_en); ?>" alt="" class="mob-logo-img en-b"><?php else: ?><span class="mob-brand en"><?php echo esc_html(get_theme_mod('rts_brand_name_en','RETURN TO SELF')); ?></span><?php endif; ?>
    <?php if ($mob_logo_ar): ?><img src="<?php echo esc_url($mob_logo_ar); ?>" alt="" class="mob-logo-img ar-b"><?php else: ?><span class="mob-brand ar"><?php echo esc_html(get_theme_mod('rts_brand_name_ar','واقع جديد')); ?></span><?php endif; ?>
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
    $ni_en = get_theme_mod("rts_nav_{$ni}_en",'');
    $ni_ar = get_theme_mod("rts_nav_{$ni}_ar",'');
    $ni_url = get_theme_mod("rts_nav_{$ni}_url",'#');
    if (!$ni_en && !$ni_ar) continue;
  ?>
  <a href="<?php echo esc_url($ni_url); ?>">
    <span class="en"><?php echo esc_html($ni_en); ?></span>
    <span class="ar"><?php echo esc_html($ni_ar); ?></span>
  </a>
  <?php endfor; ?>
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
        <?php if ($logo_en): ?><img src="<?php echo esc_url($logo_en); ?>" alt="" class="sb-logo-img en-b"><?php endif; ?>
        <?php if ($logo_ar): ?><img src="<?php echo esc_url($logo_ar); ?>" alt="" class="sb-logo-img ar-b"><?php endif; ?>
      <?php else: ?>
        <div class="sb-brand-en en-b"><?php echo get_theme_mod('rts_brand_name_en','RETURN TO SELF'); ?></div>
        <div class="sb-brand-ar ar-b"><?php echo get_theme_mod('rts_brand_name_ar','واقع جديد'); ?></div>
      <?php endif; ?>
      <div class="sb-sub en"><?php echo esc_html(get_theme_mod('rts_brand_sub_en','Presence Academy')); ?></div>
      <div class="sb-sub-ar ar"><?php echo esc_html(get_theme_mod('rts_brand_sub_ar','اكاديمية الحضور')); ?></div>
    </div>
    <nav class="sb-nav">
      <ul>
        <?php
        $current_path = '/' . trim($GLOBALS['wp']->request, '/') . '/';
        if ($current_path === '//') $current_path = '/';
        for ($ni = 1; $ni <= 9; $ni++):
          $ni_en   = get_theme_mod("rts_nav_{$ni}_en",'');
          $ni_ar   = get_theme_mod("rts_nav_{$ni}_ar",'');
          $ni_url  = get_theme_mod("rts_nav_{$ni}_url",'#');
          if (!$ni_en && !$ni_ar) continue;
          $ni_path = parse_url($ni_url, PHP_URL_PATH) ?: '/';
          $is_active = ($ni_path === $current_path);
        ?>
        <li>
          <a href="<?php echo esc_url($ni_url); ?>" <?php if($is_active) echo 'class="active"'; ?>>
            <span class="en"><?php echo esc_html($ni_en); ?></span>
            <span class="ar"><?php echo esc_html($ni_ar); ?></span>
            <?php if ($is_active): ?><span class="dot"></span><?php else: ?><span class="plus">+</span><?php endif; ?>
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

    <!-- ══ LIVESTREAM PAGE ══ -->
    <div class="ls-page">

      <!-- Header -->
      <div class="ls-header">
        <div class="ls-eyebrow">
          <span class="ls-live-badge">● LIVE</span>
          <span class="en">Livestream</span>
          <span class="ar">البث المباشر</span>
        </div>
        <h1 class="ls-title">
          <span class="en-b"><?php echo get_theme_mod('rts_ls_title_en', 'Join the Live Session'); ?></span>
          <span class="ar-b"><?php echo get_theme_mod('rts_ls_title_ar', 'انضم إلى الجلسة المباشرة'); ?></span>
        </h1>
        <p class="ls-subtitle">
          <span class="en"><?php echo get_theme_mod('rts_ls_subtitle_en', 'A space to gather, learn, and be present — together.'); ?></span>
          <span class="ar"><?php echo get_theme_mod('rts_ls_subtitle_ar', 'مساحة للتجمع والتعلم والحضور — معاً.'); ?></span>
        </p>
      </div>

      <!-- Main layout: video + chat -->
      <div class="ls-layout">

        <!-- Video Player -->
        <div class="ls-video-wrap">
          <?php
          $ls_type = get_theme_mod('rts_ls_type', 'youtube'); // youtube, vimeo, mp4, iframe
          $ls_url  = get_theme_mod('rts_ls_video_url', '');
          ?>

          <?php if ($ls_url): ?>
            <?php if ($ls_type === 'youtube'): ?>
              <?php
              // Extract YouTube ID
              preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $ls_url, $matches);
              $yt_id = $matches[1] ?? $ls_url;
              ?>
              <div class="ls-video-container">
                <iframe src="https://www.youtube.com/embed/<?php echo esc_attr($yt_id); ?>?autoplay=0&rel=0"
                  frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                  allowfullscreen></iframe>
              </div>
            <?php elseif ($ls_type === 'vimeo'): ?>
              <?php preg_match('/vimeo\.com\/([0-9]+)/', $ls_url, $matches); $vm_id = $matches[1] ?? ''; ?>
              <div class="ls-video-container">
                <iframe src="https://player.vimeo.com/video/<?php echo esc_attr($vm_id); ?>"
                  frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
              </div>
            <?php elseif ($ls_type === 'mp4'): ?>
              <video class="ls-video-native" controls playsinline>
                <source src="<?php echo esc_url($ls_url); ?>" type="video/mp4">
              </video>
            <?php else: ?>
              <div class="ls-video-container">
                <iframe src="<?php echo esc_url($ls_url); ?>" frameborder="0" allowfullscreen></iframe>
              </div>
            <?php endif; ?>
          <?php else: ?>
            <!-- Placeholder when no video is set -->
            <div class="ls-video-placeholder">
              <div class="ls-placeholder-inner">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" width="48" height="48">
                  <circle cx="12" cy="12" r="10"/>
                  <polygon points="10,8 16,12 10,16"/>
                </svg>
                <p class="en">No livestream active. Add a video URL in Customizer → Livestream Page.</p>
                <p class="ar">لا يوجد بث مباشر نشط. أضف رابط الفيديو في المخصص → صفحة البث المباشر.</p>
              </div>
            </div>
          <?php endif; ?>

          <!-- Video description -->
          <?php $ls_desc = get_theme_mod('rts_ls_desc_en', ''); ?>
          <?php if ($ls_desc): ?>
          <div class="ls-video-desc">
            <p class="en"><?php echo esc_html($ls_desc); ?></p>
            <p class="ar"><?php echo esc_html(get_theme_mod('rts_ls_desc_ar', '')); ?></p>
          </div>
          <?php endif; ?>
        </div>

        <!-- Comments / Community embed -->
        <div class="ls-sidebar">

          <div class="ls-sidebar-header">
            <span class="en">Live Chat & Comments</span>
            <span class="ar">الدردشة والتعليقات المباشرة</span>
          </div>

          <?php $community_url = get_theme_mod('rts_ls_community_url', ''); ?>
          <?php if ($community_url): ?>
            <iframe class="ls-community-frame" src="<?php echo esc_url($community_url); ?>"
              frameborder="0" allow="microphone; camera"></iframe>
          <?php else: ?>
            <!-- Fluent Community embed -->
            <div class="ls-comments-wrap">
              <?php if (function_exists('fcom_render')): ?>
                <?php echo do_shortcode('[fluent_community_portal]'); ?>
              <?php else: ?>
                <div class="ls-comments-placeholder">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" width="32" height="32">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                  </svg>
                  <p class="en">Add a community chat URL in Customizer → Livestream Page to embed live comments.</p>
                  <p class="ar">أضف رابط مجتمع الدردشة في المخصص → صفحة البث المباشر لتضمين التعليقات المباشرة.</p>
                  <a href="<?php echo esc_url(get_theme_mod('rts_signup_url','#')); ?>" class="ls-join-btn">
                    <span class="en">Join the Community</span>
                    <span class="ar">انضم إلى المجتمع</span>
                  </a>
                </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>

        </div>
      </div>

      <!-- Past sessions -->
      <?php $past_title_en = get_theme_mod('rts_ls_past_title_en', 'Past Sessions'); ?>
      <div class="ls-past">
        <h2 class="ls-past-title">
          <span class="en-b"><?php echo esc_html($past_title_en); ?></span>
          <span class="ar-b"><?php echo esc_html(get_theme_mod('rts_ls_past_title_ar', 'الجلسات السابقة')); ?></span>
        </h2>
        <div class="ls-past-grid">
          <?php for ($i = 1; $i <= 4; $i++):
            $pt_title = get_theme_mod("rts_ls_past_{$i}_title_en",'');
            $pt_thumb = get_theme_mod("rts_ls_past_{$i}_thumb",'');
            $pt_url   = get_theme_mod("rts_ls_past_{$i}_url",'#');
            $pt_date  = get_theme_mod("rts_ls_past_{$i}_date",'');
            if (!$pt_title && !$pt_thumb) continue;
          ?>
          <a class="ls-past-card" href="<?php echo esc_url($pt_url); ?>">
            <?php if ($pt_thumb): ?>
              <img src="<?php echo esc_url($pt_thumb); ?>" alt="" class="ls-past-thumb">
            <?php else: ?>
              <div class="ls-past-thumb-ph"></div>
            <?php endif; ?>
            <div class="ls-past-info">
              <div class="ls-past-card-title"><?php echo esc_html($pt_title); ?></div>
              <?php if ($pt_date): ?><div class="ls-past-date"><?php echo esc_html($pt_date); ?></div><?php endif; ?>
            </div>
          </a>
          <?php endfor; ?>
        </div>
      </div>

    </div><!-- end ls-page -->
  </div><!-- end .main -->
</div><!-- end .page -->
</div><!-- end rts-app -->

<?php get_footer(); ?>
