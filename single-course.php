<?php get_header(); ?>

<div id="rts-app">

<!-- MOBILE TOP BAR -->
<div class="mob-top" id="mobTop">
  <span class="mob-brand">RETURN TO SELF</span>
  <div class="mob-right">
    <button class="ham" onclick="toggleMenu()" id="hamBtn" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</div>

<div class="course-layout">

  <!-- COURSE SIDEBAR -->
  <aside class="course-sb">
    <!-- Logo -->
    <div class="course-sb-logo">
      <?php $logo = get_theme_mod('rts_logo'); ?>
      <?php if ($logo): ?>
        <img src="<?php echo esc_url($logo); ?>" alt="Return to Self" class="sb-logo-img">
      <?php else: ?>
        <div class="sb-brand-en">RETURN<br>TO SELF</div>
        <div class="sb-sub">A JOURNEY BACK TO YOU</div>
      <?php endif; ?>
    </div>

    <?php if (function_exists('tutor_course_sidebar')): ?>
      <!-- TUTOR LMS native sidebar -->
      <?php the_content(); ?>
    <?php else: ?>
      <!-- Fallback sidebar when Tutor LMS not yet active -->
      <nav class="course-nav">
        <div class="course-nav-item active">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
          <span>Welcome</span>
          <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 18l6-6-6-6"/></svg>
        </div>

        <div class="course-nav-group-label">THE MODULES</div>

        <?php
        $modules = array(
          array(1, 'The Survival Self', 'Who did I become in order to survive?'),
          array(2, 'The Nervous System of Survival', 'How the body learned emotional survival.'),
          array(3, 'The Emotional Loop', 'Why the nervous system repeats what hurts it.'),
          array(4, 'The Body Remembers', 'The body stores what the mind suppresses.'),
          array(5, 'Awareness & Return', 'Returning beyond conditioning.'),
        );
        foreach ($modules as $m): ?>
        <div class="course-nav-item">
          <span class="module-num"><?php echo $m[0]; ?></span>
          <div class="module-info">
            <div class="module-title"><?php echo $m[1]; ?></div>
            <div class="module-sub"><?php echo $m[2]; ?></div>
          </div>
          <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 18l6-6-6-6"/></svg>
        </div>
        <?php endforeach; ?>

        <div class="course-nav-group-label">WHO IS THIS COURSE FOR</div>
        <?php
        $for = array(
          array('M', 'If You Feel Disconnected'),
          array('♡', 'If You Carry Stress or Anxiety'),
          array('✦', 'If You\'re on a Healing Journey'),
          array('→', 'If You Want Real Change'),
        );
        foreach ($for as $f): ?>
        <div class="course-nav-item">
          <span class="for-icon"><?php echo $f[0]; ?></span>
          <span class="for-title"><?php echo $f[1]; ?></span>
          <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 18l6-6-6-6"/></svg>
        </div>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>
  </aside>

  <!-- COURSE MAIN CONTENT -->
  <div class="course-main">

    <?php while (have_posts()): the_post(); ?>

    <!-- Course Header -->
    <div class="course-header">
      <h1 class="course-title">
        <?php if (function_exists('tutor_course_title')): ?>
          <?php the_title(); ?>
        <?php else: ?>
          Welcome to Your Course
        <?php endif; ?>
      </h1>
      <p class="course-subtitle">Select a module to begin your journey.</p>
    </div>

    <!-- Video Player -->
    <div class="course-video-wrap">
      <?php
      $course_video = get_post_meta(get_the_ID(), '_tutor_course_video', true);
      $video_url = '';
      if (!empty($course_video['source_video_id'])) {
        $video_url = wp_get_attachment_url($course_video['source_video_id']);
      }
      ?>
      <?php if ($video_url): ?>
        <div class="course-video-player">
          <video controls playsinline style="width:100%;border-radius:8px;background:#1a1008;max-height:520px">
            <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
          </video>
        </div>
      <?php else: ?>
        <!-- Default promo video area -->
        <div class="course-video-promo">
          <div class="promo-overlay">
            <div class="promo-text">
              <div class="promo-eyebrow">BEYOND</div>
              <div class="promo-title">SURVIVAL MODE</div>
              <div class="promo-line"></div>
              <div class="promo-sub">A JOURNEY BACK TO SELF</div>
            </div>
            <?php
            $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'full');
            if ($thumbnail): ?>
              <img src="<?php echo esc_url($thumbnail); ?>" alt="Course" class="promo-founder-img">
            <?php endif; ?>
          </div>
          <!-- Pillars -->
          <div class="promo-pillars">
            <?php $pillars = array('MIND','EMOTIONS','BODY','NERVOUS SYSTEM','AWARENESS'); ?>
            <?php foreach ($pillars as $p): ?>
            <div class="promo-pillar">
              <div class="pillar-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><circle cx="12" cy="12" r="9"/></svg>
              </div>
              <span><?php echo $p; ?></span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Enroll CTA — shows if not enrolled -->
    <?php if (function_exists('tutor_is_enrolled') && !tutor_is_enrolled()): ?>
    <div class="course-enroll-bar">
      <div class="enroll-info">
        <?php
        $price = get_post_meta(get_the_ID(), '_regular_price', true);
        if ($price): ?>
          <span class="enroll-price">EGP <?php echo number_format($price); ?></span>
        <?php else: ?>
          <span class="enroll-free">Free Course</span>
        <?php endif; ?>
      </div>
      <?php if (function_exists('tutor_course_enroll_button')): ?>
        <?php tutor_course_enroll_button(); ?>
      <?php else: ?>
        <a href="#enroll" class="enroll-btn">Enroll Now →</a>
      <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Benefits Section -->
    <div class="course-benefits">
      <h2 class="benefits-title">WHAT YOU WILL BENEFIT FROM THE COURSE</h2>
      <div class="benefits-grid">
        <?php
        $benefits = array(
          array(
            'icon'=>'M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2z M12 8v4l3 3',
            'title'=>'Deep Self-Awareness',
            'desc'=>'Understand your patterns, triggers, and inner world with clarity and compassion.'
          ),
          array(
            'icon'=>'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z',
            'title'=>'Emotional Healing',
            'desc'=>'Release stored emotions and break free from emotional loops.'
          ),
          array(
            'icon'=>'M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5',
            'title'=>'Nervous System Regulation',
            'desc'=>'Calm your body, reduce stress, and feel safe from within.'
          ),
          array(
            'icon'=>'M12 20h9 M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z',
            'title'=>'Real, Lasting Change',
            'desc'=>'Build new habits, mindset, and a life that feels authentic and aligned.'
          ),
        );
        foreach ($benefits as $b): ?>
        <div class="benefit-card">
          <div class="benefit-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
              <path d="<?php echo $b['icon']; ?>"/>
            </svg>
          </div>
          <div class="benefit-text">
            <div class="benefit-title"><?php echo $b['title']; ?></div>
            <div class="benefit-desc"><?php echo $b['desc']; ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <?php endwhile; ?>
  </div><!-- end course-main -->
</div><!-- end course-layout -->
</div><!-- end rts-app -->

<?php get_footer(); ?>
