<?php
/*
 * Template Name: About Page
 */
get_header(); ?>

<div id="rts-app">

<!-- MOBILE MENU OVERLAY -->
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

<div class="about-page">

  <!-- 1. HERO — full bleed, hamburger top left, founder photo right -->
  <section class="ap-hero">
    <!-- Hamburger top left -->
    <button class="ap-ham" onclick="toggleMenu()" id="hamBtn" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>

    <div class="ap-hero-l">
      <h1 class="ap-hero-title">
        <?php echo get_theme_mod('rts_about_hero_title', 'ABOUT<br>ABDULRAHMAN<br>ABDULLAH'); ?>
      </h1>
      <p class="ap-hero-sub">
        <?php echo get_theme_mod('rts_about_hero_sub', 'Founder of a Presence-based school<br>for Human Transformation.'); ?>
      </p>
    </div>

    <div class="ap-hero-r">
      <?php $hero = get_theme_mod('rts_about_hero_image'); ?>
      <?php if ($hero): ?>
        <img src="<?php echo esc_url($hero); ?>" alt="Founder" class="ap-hero-img">
      <?php else: ?>
        <div class="ap-img-ph">Founder Photo<br><small>Upload in Customizer → About Page</small></div>
      <?php endif; ?>
    </div>
  </section>

  <!-- 2. TAGLINE -->
  <section class="ap-tagline">
    <p class="ap-tagline-text">
      <?php echo get_theme_mod('rts_about_tagline', 'A journey of returning to the self,<br>and awakening to what <em>truly</em> matters.'); ?>
    </p>
    <div class="ap-divider"></div>
  </section>

  <!-- 3. BIO — 2 columns -->
  <section class="ap-bio">
    <div class="ap-bio-col">
      <?php echo wpautop(get_theme_mod('rts_about_bio_left', "Abdulrahman Abdullah is not simply a coach, teacher, or spiritual guide in the conventional sense.\n\nHe is a companion in the journey of returning to the self, and the founder of a contemporary school of human transformation rooted in presence, honesty, awareness, and integration.")); ?>
    </div>
    <div class="ap-bio-col">
      <?php echo wpautop(get_theme_mod('rts_about_bio_right', "What distinguishes his work is that it did not emerge from theory alone, but from a deeply lived human journey through fear, searching, fragmentation, knowledge, collapse of identity, and ultimately a different kind of return — one grounded in presence.\n\nHis personal journey became the foundation of the methodology itself. The work is not built from borrowed concepts collected from different schools, but from understanding that has passed through the body, the nervous system, relationships, suffering, awareness, and life experience.")); ?>
    </div>
  </section>

  <!-- 4. PULL QUOTE + IMAGE -->
  <section class="ap-pull">
    <div class="ap-pull-l">
      <div class="ap-quote-mark">"</div>
      <blockquote class="ap-quote-text">
        <?php echo get_theme_mod('rts_about_quote', 'I am one of you...<br>and I am still learning."'); ?>
      </blockquote>
      <div class="ap-quote-rule"></div>
      <p class="ap-quote-sub">
        <?php echo get_theme_mod('rts_about_quote_sub', "This is not performative humility.\nIt is a conscious protection of the school from\nthe archetype of the savior, the guru, or the\none with final answers."); ?>
      </p>
    </div>
    <div class="ap-pull-r">
      <?php $pull_img = get_theme_mod('rts_about_pull_image'); ?>
      <?php if ($pull_img): ?>
        <img src="<?php echo esc_url($pull_img); ?>" alt="" class="ap-pull-img">
      <?php else: ?>
        <div class="ap-img-ph">Quote Image<br><small>Upload in Customizer → About Page</small></div>
      <?php endif; ?>
    </div>
  </section>

  <!-- 5. MISSION STATEMENT -->
  <section class="ap-mission">
    <p class="ap-mission-text">
      <?php echo get_theme_mod('rts_about_mission_stmt', 'The purpose is not to give people truth,<br>but to help them encounter <em>their own.</em>'); ?>
    </p>
    <div class="ap-circles-watermark">
      <svg viewBox="0 0 300 300" fill="none">
        <circle cx="150" cy="150" r="130" stroke="var(--text)" stroke-width="0.5" opacity="0.08"/>
        <circle cx="150" cy="150" r="90"  stroke="var(--text)" stroke-width="0.5" opacity="0.08"/>
        <circle cx="150" cy="150" r="50"  stroke="var(--text)" stroke-width="0.5" opacity="0.08"/>
      </svg>
    </div>
  </section>

  <!-- 6. CARDS -->
  <section class="ap-cards">
    <?php
    $cards = array(
      array(
        'svg'   => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9,22 9,12 15,12 15,22"/>',
        'title' => get_theme_mod('rts_about_card1_title','Mission & Vision'),
        'desc'  => get_theme_mod('rts_about_card1_desc','To support human beings in returning to presence, truth, and wholeness — and living in alignment with their essence.'),
      ),
      array(
        'svg'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'title' => get_theme_mod('rts_about_card2_title','Philosophy'),
        'desc'  => get_theme_mod('rts_about_card2_desc','Presence is the foundation. Awareness is the path. Integration is the embodiment.'),
      ),
      array(
        'svg'   => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
        'title' => get_theme_mod('rts_about_card3_title','Methodology'),
        'desc'  => get_theme_mod('rts_about_card3_desc','A lived approach that integrates embodiment, nervousness, and relational presence to create real transformation.'),
      ),
    );
    foreach ($cards as $c): ?>
    <div class="ap-card">
      <div class="ap-card-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><?php echo $c['svg']; ?></svg>
      </div>
      <h3 class="ap-card-title"><?php echo $c['title']; ?></h3>
      <p class="ap-card-desc"><?php echo $c['desc']; ?></p>
    </div>
    <?php endforeach; ?>
  </section>

</div><!-- end about-page -->
</div><!-- end rts-app -->

<?php get_footer(); ?>
