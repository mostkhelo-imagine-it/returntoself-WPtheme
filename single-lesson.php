<?php get_header(); ?>

<div id="rts-app">
<div class="course-layout">

  <!-- LESSON SIDEBAR -->
  <aside class="course-sb">
    <div class="course-sb-logo">
      <?php $logo = get_theme_mod('rts_logo'); ?>
      <?php if ($logo): ?>
        <img src="<?php echo esc_url($logo); ?>" alt="Return to Self" class="sb-logo-img">
      <?php else: ?>
        <div class="sb-brand-en">RETURN<br>TO SELF</div>
        <div class="sb-sub">A JOURNEY BACK TO YOU</div>
      <?php endif; ?>
    </div>

    <?php
    // Get course from lesson
    $course_id = tutor_utils()->get_course_id_by_lesson();
    if ($course_id):
      $topics = tutor_utils()->get_topics($course_id);
    ?>
    <nav class="course-nav">
      <div class="course-nav-item">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
        <a href="<?php echo get_permalink($course_id); ?>" style="text-decoration:none;color:var(--textm);flex:1">Back to Course</a>
      </div>

      <div class="course-nav-group-label">THE MODULES</div>

      <?php if ($topics && $topics->have_posts()): $i=1; while($topics->have_posts()): $topics->the_post(); ?>
        <?php $lessons = tutor_utils()->get_lessons_by_topic(get_the_ID()); ?>
        <div class="course-nav-item <?php echo (get_the_ID() == get_the_ID()) ? 'active' : ''; ?>">
          <span class="module-num"><?php echo $i++; ?></span>
          <div class="module-info">
            <div class="module-title"><?php the_title(); ?></div>
            <?php if ($lessons): ?>
            <div class="module-sub"><?php echo count($lessons); ?> lessons</div>
            <?php endif; ?>
          </div>
          <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 18l6-6-6-6"/></svg>
        </div>
      <?php endwhile; wp_reset_postdata(); endif; ?>
    </nav>
    <?php endif; ?>
  </aside>

  <!-- LESSON CONTENT -->
  <div class="course-main">
    <?php while (have_posts()): the_post(); ?>
    <div class="course-header">
      <h1 class="course-title"><?php the_title(); ?></h1>
    </div>
    <?php the_content(); ?>
    <?php endwhile; ?>
  </div>

</div>
</div>

<?php get_footer(); ?>
