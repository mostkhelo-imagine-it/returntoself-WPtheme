<?php
/*
 * Template Name: About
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
    <section class="ap-hero">
      <div class="ap-hero-l">
        <h1 class="ap-hero-title">
          <span class="en-b"><?php echo get_theme_mod('rts_about_hero_title', 'ABOUT<br>ABDULRAHMAN<br>ABDULLAH'); ?></span>
          <span class="ar-b"><?php echo get_theme_mod('rts_about_hero_title_ar', 'عن<br>عبدالرحمن<br>عبدالله'); ?></span>
        </h1>
        <p class="ap-hero-sub">
          <span class="en"><?php echo get_theme_mod('rts_about_hero_sub', 'Founder of a Presence-based school for Human Transformation.'); ?></span>
          <span class="ar"><?php echo get_theme_mod('rts_about_hero_sub_ar', 'مرشد قائم على الحضور | تحول عالي المستوى للقادة وصانعي القرار.'); ?></span>
        </p>
      </div>
      <div class="ap-hero-r">
        <?php $hero = get_theme_mod('rts_about_hero_image'); ?>
        <?php if ($hero): ?>
          <img src="<?php echo esc_url($hero); ?>" alt="Founder" class="ap-hero-img">
        <?php else: ?>
          <div class="ap-img-ph">
            <span class="en">Upload hero image in Customizer → About Page</span>
            <span class="ar">ارفع صورة الهيرو في المخصص → صفحة من نحن</span>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ══ 2. TAGLINE ══ -->
    <section class="ap-tagline">
      <p class="ap-tagline-text">
        <span class="en-b"><?php echo get_theme_mod('rts_about_tagline', 'A journey of returning to the self,<br>and awakening to what <em>truly</em> matters.'); ?></span>
        <span class="ar-b"><?php echo get_theme_mod('rts_about_tagline_ar', 'رحلة العودة إلى الذات،<br>والصحوة على ما يهم <em>حقاً</em>.'); ?></span>
      </p>
      <div class="ap-divider"></div>
    </section>

    <!-- ══ 3. BIO ══ -->
    <section class="ap-bio">
      <div class="ap-bio-col">
        <div class="en-b"><?php echo wpautop(get_theme_mod('rts_about_bio_left', "Abdul-Rahman Abdullah is not simply a coach, teacher, or spiritual guide in the conventional sense.\n\nHe is a companion in the journey of returning to the self, and the founder of a contemporary school of human transformation rooted in presence, honesty, awareness, and integration.\n\nOver 20+ years and more than 3,000 individuals guided through bespoke transformational processes.")); ?></div>
        <div class="ar-b"><?php echo wpautop(get_theme_mod('rts_about_bio_left_ar', "عبد الرحمن عبدالله ليس مجرد مدرب أو معلم أو مرشد روحي بالمعنى التقليدي.\n\nهو رفيق في رحلة العودة إلى الذات، ومؤسس مدرسة معاصرة للتحول الإنساني مبنية على الحضور والصدق والوعي والتكامل.\n\nأكثر من 20 عاماً وأكثر من 3000 شخص تمت مرافقتهم في مسارات تحول فريدة.")); ?></div>
      </div>
      <div class="ap-bio-col">
        <div class="en-b"><?php echo wpautop(get_theme_mod('rts_about_bio_right', "What distinguishes his work is that it did not emerge from theory alone, but from a deeply lived human journey through fear, searching, fragmentation, knowledge, collapse of identity, and ultimately a different kind of return — one grounded in presence.\n\nHis personal journey became the foundation of the methodology itself. The work is not built from borrowed concepts collected from different schools, but from understanding that has passed through the body, the nervous system, relationships, suffering, awareness, and life experience.")); ?></div>
        <div class="ar-b"><?php echo wpautop(get_theme_mod('rts_about_bio_right_ar', "ما يميز عمله أنه لم ينشأ من النظرية وحدها، بل من تجربة إنسانية حية عميقة مرت بالخوف والتشتت والانقسام الداخلي والبحث المستمر، حتى أدرك الحضور.\n\nرحلته الشخصية أصبحت أساس المنهجية ذاتها. العمل لا يُبنى من مفاهيم مستعارة من مدارس مختلفة، بل من فهم مر عبر الجسد والجهاز العصبي والعلاقات والمعاناة والوعي وتجربة الحياة.")); ?></div>
      </div>
    </section>

    <!-- ══ 4. PULL QUOTE + IMAGE ══ -->
    <section class="ap-pull">
      <div class="ap-pull-l">
        <div class="ap-quote-mark">"</div>
        <blockquote class="ap-quote-text">
          <span class="en-b"><?php echo get_theme_mod('rts_about_quote', 'I am one of you...<br>and I am still learning."'); ?></span>
          <span class="ar-b"><?php echo get_theme_mod('rts_about_quote_ar', 'أنا واحد منكم...<br>وما زلت أتعلم."'); ?></span>
        </blockquote>
        <div class="ap-quote-rule"></div>
        <p class="ap-quote-sub">
          <span class="en"><?php echo get_theme_mod('rts_about_quote_sub', "This is not performative humility.\nIt is a conscious protection of the school from the archetype of the savior, the guru, or the one with final answers."); ?></span>
          <span class="ar"><?php echo get_theme_mod('rts_about_quote_sub_ar', "هذا ليس تواضعاً مصطنعاً.\nبل هو حماية واعية للمدرسة من نموذج المنقذ، أو الغورو، أو من يمتلك الإجابات النهائية."); ?></span>
        </p>
      </div>
      <div class="ap-pull-r">
        <?php $pull_img = get_theme_mod('rts_about_pull_image'); ?>
        <?php if ($pull_img): ?>
          <img src="<?php echo esc_url($pull_img); ?>" alt="" class="ap-pull-img">
        <?php else: ?>
          <div class="ap-img-ph">
            <span class="en">Upload quote image in Customizer → About Page</span>
            <span class="ar">ارفع صورة الاقتباس في المخصص</span>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ══ 5. MISSION ══ -->
    <section class="ap-mission">
      <p class="ap-mission-text">
        <span class="en-b"><?php echo get_theme_mod('rts_about_mission_stmt', 'The purpose is not to give people truth,<br>but to help them encounter <em>their own.</em>'); ?></span>
        <span class="ar-b"><?php echo get_theme_mod('rts_about_mission_stmt_ar', 'الهدف ليس إعطاء الناس الحقيقة،<br>بل مساعدتهم على لقاء <em>حقيقتهم.</em>'); ?></span>
      </p>
      <div class="ap-circles-watermark">
        <svg viewBox="0 0 300 300" fill="none">
          <circle cx="150" cy="150" r="130" stroke="var(--text)" stroke-width="0.5" opacity="0.08"/>
          <circle cx="150" cy="150" r="90" stroke="var(--text)" stroke-width="0.5" opacity="0.08"/>
          <circle cx="150" cy="150" r="50" stroke="var(--text)" stroke-width="0.5" opacity="0.08"/>
        </svg>
      </div>
    </section>

    <!-- ══ 6. CARDS ══ -->
    <section class="ap-cards">
      <?php
      $cards = array(
        array(
          'svg'      => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9,22 9,12 15,12 15,22"/>',
          'title_en' => get_theme_mod('rts_about_card1_title','Mission & Vision'),
          'title_ar' => get_theme_mod('rts_about_card1_title_ar','الرسالة والرؤية'),
          'desc_en'  => get_theme_mod('rts_about_card1_desc','To support human beings in returning to presence, truth, and wholeness — and living in alignment with their essence.'),
          'desc_ar'  => get_theme_mod('rts_about_card1_desc_ar','دعم البشر في العودة إلى الحضور والحقيقة والكمال — والعيش في انسجام مع جوهرهم.'),
        ),
        array(
          'svg'      => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
          'title_en' => get_theme_mod('rts_about_card2_title','Philosophy'),
          'title_ar' => get_theme_mod('rts_about_card2_title_ar','الفلسفة'),
          'desc_en'  => get_theme_mod('rts_about_card2_desc','There is no new reality without a new self. Transformation is achieved through seeing differently — clearly, directly, and without distortion.'),
          'desc_ar'  => get_theme_mod('rts_about_card2_desc_ar','لا يوجد واقع جديد بدون ذات جديدة. التحول يتحقق برؤية الأشياء بشكل مختلف — بوضوح ومباشرة ودون تشويه.'),
        ),
        array(
          'svg'      => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
          'title_en' => get_theme_mod('rts_about_card3_title','Methodology'),
          'title_ar' => get_theme_mod('rts_about_card3_title_ar','المنهجية'),
          'desc_en'  => get_theme_mod('rts_about_card3_desc','The Presence-Based Transformation (PBT™) integrates the body, emotions, nervous system, and subconscious as one connected human experience.'),
          'desc_ar'  => get_theme_mod('rts_about_card3_desc_ar','منهجية التحول القائم على الحضور PBT™ تدمج الجسد والعواطف والجهاز العصبي واللاوعي كتجربة إنسانية واحدة متكاملة.'),
        ),
      );
      foreach ($cards as $c): ?>
      <div class="ap-card">
        <div class="ap-card-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><?php echo $c['svg']; ?></svg>
        </div>
        <h3 class="ap-card-title">
          <span class="en-b"><?php echo $c['title_en']; ?></span>
          <span class="ar-b"><?php echo $c['title_ar']; ?></span>
        </h3>
        <p class="ap-card-desc">
          <span class="en"><?php echo $c['desc_en']; ?></span>
          <span class="ar"><?php echo $c['desc_ar']; ?></span>
        </p>
      </div>
      <?php endforeach; ?>
    </section>

    <!-- ══ CTA SECTION ══ -->
    <section class="page-cta-bar">
      <div class="page-cta-text">
        <span class="en">Ready to begin your journey back to the self?</span>
        <span class="ar">هل أنت مستعد لبدء رحلة العودة إلى ذاتك؟</span>
      </div>
      <div class="page-cta-btns">
        <a class="page-cta-signup" href="<?php echo esc_url(get_theme_mod('rts_about_cta_url','https://community.abdulrahmanabdullah.me/portal/?fcom_action=auth&form=register')); ?>">
          <span class="en"><?php echo esc_html(get_theme_mod('rts_about_cta_text_en','Begin Your Journey')); ?></span>
          <span class="ar"><?php echo esc_html(get_theme_mod('rts_about_cta_text_ar','ابدأ رحلتك')); ?></span>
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
