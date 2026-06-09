<?php get_header(); ?>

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
  <a href="<?php echo esc_url(get_theme_mod('rts_sb_cta_url','#contact')); ?>" class="mob-cta-link">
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
    <header class="topbar">
      <a class="topbar-a en" href="<?php echo esc_url(get_theme_mod('rts_topbar_link1_url','#')); ?>"><?php echo esc_html(get_theme_mod('rts_topbar_link1_en','Journal')); ?></a>
      <a class="topbar-a ar" href="<?php echo esc_url(get_theme_mod('rts_topbar_link1_url','#')); ?>"><?php echo esc_html(get_theme_mod('rts_topbar_link1_ar','مذكرات')); ?></a>
      <a class="topbar-a en" href="<?php echo esc_url(get_theme_mod('rts_topbar_link2_url','#')); ?>"><?php echo esc_html(get_theme_mod('rts_topbar_link2_en','Podcast')); ?></a>
      <a class="topbar-a ar" href="<?php echo esc_url(get_theme_mod('rts_topbar_link2_url','#')); ?>"><?php echo esc_html(get_theme_mod('rts_topbar_link2_ar','بودكاست')); ?></a>
      <a class="topbar-book en" href="<?php echo esc_url(get_theme_mod('rts_topbar_cta_url','#contact')); ?>"><?php echo esc_html(get_theme_mod('rts_topbar_cta_en','Book a Session')); ?></a>
      <a class="topbar-book ar" href="<?php echo esc_url(get_theme_mod('rts_topbar_cta_url','#contact')); ?>"><?php echo esc_html(get_theme_mod('rts_topbar_cta_ar','احجز جلسة')); ?></a>
      <div class="lang-row">
        <button class="lbtn on" data-lang-btn="en" onclick="setLang('en')">EN</button>
        <span class="lsep">|</span>
        <button class="lbtn" data-lang-btn="ar" onclick="setLang('ar')">العربية</button>
      </div>
    </header>

    <!-- HERO -->
    <section class="hero" id="hero">
      <div class="hero-l">
        <h1 class="hero-title">
          <span class="en-b"><?php echo get_theme_mod('rts_hero_title_en', 'RETURN<br>TO SELF'); ?></span>
          <span class="ar-b"><?php echo get_theme_mod('rts_hero_title_ar', 'واقع جديد'); ?></span>
        </h1>
        <div class="hero-sub">
          <span class="en"><?php echo get_theme_mod('rts_hero_sub_en', 'Presence Academy'); ?></span>
          <span class="ar"><?php echo get_theme_mod('rts_hero_sub_ar', 'اكاديمية الحضور'); ?></span>
        </div>
        <p class="hero-desc">
          <span class="en"><?php echo get_theme_mod('rts_hero_desc_en', 'A sanctuary for deep transformation, inner alignment, and conscious living.'); ?></span>
          <span class="ar"><?php echo get_theme_mod('rts_hero_desc_ar', 'مساحة للتحول العميق، والاتساق الداخلي، والعيش الواعي.'); ?></span>
        </p>
        <a href="#videos" class="hero-cta">
          <span class="en"><?php echo esc_html(get_theme_mod("rts_hero_cta_en","Discover the Journey")); ?></span>
          <span class="ar">اكتشف الرحلة</span>
          &nbsp;→
        </a>
      </div>
      <div class="hero-r">
        <?php $hero_img = get_theme_mod('rts_hero_image'); ?>
        <?php if ($hero_img): ?>
          <img src="<?php echo esc_url($hero_img); ?>" alt="Return to Self" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center top;display:block">
        <?php else: ?>
          <div class="img-slot"><div class="img-slot-label"><svg viewBox="0 0 28 28"><rect x="1" y="1" width="26" height="26" rx="2"/><circle cx="9" cy="11" r="3"/><path d="M1 21l7-7 5 5 4-4 10 9"/></svg>HERO IMAGE<br><small>Founder photo</small></div></div>
        <?php endif; ?>
      </div>
    </section>

    <?php if (get_theme_mod('rts_show_videos', true)): ?>
    <!-- VIDEOS SECTION -->
    <section class="videos-section" id="videos">
      <div class="videos-sidebar">
        <div class="sec-eyebrow"><span class="en"><?php echo esc_html(get_theme_mod("rts_videos_eyebrow_en","WATCH & LISTEN")); ?></span><span class="ar"><?php echo esc_html(get_theme_mod("rts_videos_eyebrow_ar","شاهد واستمع")); ?></span></div>
        <h2 class="videos-title"><span class="en"><?php echo esc_html(get_theme_mod("rts_videos_title_en","Videos")); ?></span><span class="ar"><?php echo esc_html(get_theme_mod("rts_videos_title_ar","الفيديوهات")); ?></span></h2>
        <p class="videos-body">
          <span class="en"><?php echo esc_html(get_theme_mod("rts_videos_desc_en","Insights and reflections to support your journey of transformation.")); ?></span>
          <span class="ar">رؤى وأفكار لدعم رحلتك نحو التحول.</span>
        </p>
        <a href="<?php echo esc_url(get_theme_mod('rts_videos_link_url','#')); ?>" class="sec-link"><span class="en"><?php echo esc_html(get_theme_mod("rts_videos_link_en","EXPLORE ALL VIDEOS")); ?></span><span class="ar"><?php echo esc_html(get_theme_mod("rts_videos_link_ar","استعرض كل الفيديوهات")); ?></span> &nbsp;→</a>
      </div>
      <div class="videos-grid">
        <?php for ($i = 1; $i <= 3; $i++):
          $v_file     = get_theme_mod("rts_video_{$i}_file", '');
          $v_thumb    = get_theme_mod("rts_video_{$i}_thumb", '');
          $v_title_en = get_theme_mod("rts_video_{$i}_title_en", '');
          $v_title_ar = get_theme_mod("rts_video_{$i}_title_ar", '');
          $v_duration = get_theme_mod("rts_video_{$i}_duration", '');
          if (!$v_title_en && !$v_title_ar) continue; // only skip if no title at all
          // Handle both attachment ID (from media control) and direct URL
          $v_url = '';
          if ($v_file) {
              if (is_numeric($v_file)) {
                  $v_url = wp_get_attachment_url(intval($v_file));
              } else {
                  $v_url = esc_url($v_file);
              }
          }
        ?>
        <div class="video-card" data-video="<?php echo esc_url($v_url); ?>" data-type="<?php echo ($is_yt||$is_vimeo) ? 'embed' : 'mp4'; ?>" onclick="openVideo(this)">
          <div class="video-thumb">
            <?php if ($v_thumb): ?>
              <img src="<?php echo esc_url($v_thumb); ?>" alt="<?php echo esc_attr($v_title_en); ?>">
            <?php else: ?>
              <div class="video-thumb-ph"></div>
            <?php endif; ?>
            <div class="video-play">
              <svg viewBox="0 0 24 24" fill="white"><polygon points="5,3 19,12 5,21"/></svg>
            </div>
          </div>
          <div class="video-info">
            <div class="video-title">
              <span class="en"><?php echo esc_html($v_title_en); ?></span>
              <span class="ar"><?php echo esc_html($v_title_ar); ?></span>
            </div>
            <?php if ($v_duration): ?>
            <div class="video-duration"><?php echo esc_html($v_duration); ?></div>
            <?php endif; ?>
          </div>
        </div>
        <?php endfor; ?>
      </div>
    </section>
    <?php endif; ?>

    <?php if (get_theme_mod('rts_show_offerings', true)): ?>
    <!-- OFFERINGS -->
    <section class="offerings" id="offerings">
      <div class="off-header">
        <span class="off-eyebrow"><span class="en"><?php echo esc_html(get_theme_mod("rts_off_eyebrow_en","OUR OFFERINGS")); ?></span><span class="ar"><?php echo esc_html(get_theme_mod("rts_off_eyebrow_ar","خدماتنا")); ?></span></span>
        <h2 class="off-title">
          <span class="en-b"><?php echo get_theme_mod("rts_off_title_en","Spaces to transform.<br>Paths to remember."); ?></span>
          <span class="ar-b">مساحات للتحول.<br>مسارات للتذكر.</span>
        </h2>
      </div>
      <div class="off-grid">
        <?php
        $offerings = array(
          array('key'=>'academy',       'name_en'=>get_theme_mod('rts_offer_academy_name_en','Academy'),                   'name_ar'=>get_theme_mod('rts_offer_academy_name_ar','اكاديمية حضور'),       'tag_en'=>get_theme_mod('rts_offer_academy_tag_en','LEARN & TRANSFORM'),                        'tag_ar'=>get_theme_mod('rts_offer_academy_tag_ar','تعلم وتحول'),                   'link'=>get_theme_mod('rts_offer_academy_url','#')),
          array('key'=>'retreats',      'name_en'=>get_theme_mod('rts_offer_retreats_name_en','Retreats'),                 'name_ar'=>get_theme_mod('rts_offer_retreats_name_ar','الخلوات'),             'tag_en'=>get_theme_mod('rts_offer_retreats_tag_en','JOURNEYS IN NATURE AND PRESENCE'),         'tag_ar'=>get_theme_mod('rts_offer_retreats_tag_ar','رحلات في الطبيعة والحضور'),   'link'=>get_theme_mod('rts_offer_retreats_url','#')),
          array('key'=>'life_events',   'name_en'=>get_theme_mod('rts_offer_life_events_name_en','Life Events'),           'name_ar'=>get_theme_mod('rts_offer_life_events_name_ar','فعاليات الحياة'),   'tag_en'=>get_theme_mod('rts_offer_life_events_tag_en','CONSCIOUS SUPPORT FOR TRANSITIONS'),     'tag_ar'=>get_theme_mod('rts_offer_life_events_tag_ar','دعم واعٍ في مراحل الحياة'),'link'=>get_theme_mod('rts_offer_life_events_url','#')),
          array('key'=>'organizations', 'name_en'=>get_theme_mod('rts_offer_organizations_name_en','Presence for Organizations'),'name_ar'=>get_theme_mod('rts_offer_organizations_name_ar','الحضور للمؤسسات'),'tag_en'=>get_theme_mod('rts_offer_organizations_tag_en','CONSCIOUS LEADERSHIP AND CULTURES'),'tag_ar'=>get_theme_mod('rts_offer_organizations_tag_ar','قيادة واعية وثقافات مستدامة'),'link'=>get_theme_mod('rts_offer_organizations_url','#')),
          array('key'=>'resources',     'name_en'=>get_theme_mod('rts_offer_resources_name_en','Resources'),               'name_ar'=>get_theme_mod('rts_offer_resources_name_ar','الموارد'),           'tag_en'=>get_theme_mod('rts_offer_resources_tag_en','JOURNAL, PODCASTS, PRACTICES & MORE'),    'tag_ar'=>get_theme_mod('rts_offer_resources_tag_ar','مذكرات، بودكاست، ممارسات وأكثر'),'link'=>get_theme_mod('rts_offer_resources_url','#')),
          array('key'=>'about',         'name_en'=>get_theme_mod('rts_offer_about_name_en','About'),                       'name_ar'=>get_theme_mod('rts_offer_about_name_ar','من نحن'),                'tag_en'=>get_theme_mod('rts_offer_about_tag_en','THE VISION, METHOD AND THE FOUNDER'),        'tag_ar'=>get_theme_mod('rts_offer_about_tag_ar','الرؤية، المنهج والمؤسس'),        'link'=>get_theme_mod('rts_offer_about_url','#')),
        );
        foreach ($offerings as $o):
          $img = get_theme_mod('rts_offer_' . $o['key']);
        ?>
        <div class="off-card" onclick="window.location='<?php echo esc_url($o['link']); ?>'">
          <?php if ($img): ?>
            <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($o['name_en']); ?>" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block">
          <?php else: ?>
            <div class="off-bg"></div>
          <?php endif; ?>
          <div class="off-grad"></div>
          <div class="off-body">
            <div class="off-name"><span class="ar"><?php echo $o['name_ar']; ?></span><span class="en"><?php echo $o['name_en']; ?></span></div>
            <span class="off-tag"><span class="en"><?php echo $o['tag_en']; ?></span><span class="ar"><?php echo $o['tag_ar']; ?></span></span>
            <div class="off-arr">→</div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php endif; ?>

    <?php if (get_theme_mod('rts_show_footer', true)): ?>
    <!-- FOOTER -->
    <footer class="footer" id="contact">
      <div class="footer-main">
        <div class="footer-quote-wrap">
          <p class="footer-quote">
            <span class="en"><?php echo esc_html(get_theme_mod("rts_footer_quote_en","\"There is no new reality without a new human being.\"")); ?></span>
            <span class="ar">"الرحلة لا تهدف إلى أن تصبح شخصاً جديداً، بل إلى أن تتذكر من كنت دائماً."</span>
          </p>
          <span class="footer-attr">— <span class="en"><?php echo esc_html(get_theme_mod("rts_footer_attr_en","Abdul-Rahman Abdullah")); ?></span><span class="ar"><?php echo esc_html(get_theme_mod("rts_footer_attr_ar","عبد الرحمن عبدالله")); ?></span></span>
        </div>
        <div class="footer-logo">
          <div class="footer-dots">
            <div class="footer-dot"></div>
            <div class="footer-dot"></div>
            <div class="footer-dot"></div>
          </div>
        </div>
        <div class="footer-cta-wrap">
          <div class="footer-cta-title"><span class="en"><?php echo esc_html(get_theme_mod("rts_footer_cta_title_en","Begin your return.")); ?></span><span class="ar"><?php echo esc_html(get_theme_mod("rts_footer_cta_title_ar","ابدأ عودتك.")); ?></span></div>
          <span class="footer-cta-sub">
            <span class="en"><?php echo esc_html(get_theme_mod("rts_footer_cta_sub_en","We are here to support your transformation.")); ?></span>
            <span class="ar">نحن هنا لدعمك في رحلتك.</span>
          </span>
          <a href="<?php echo esc_url(get_theme_mod('rts_apply_link','#contact')); ?>" class="btn-apply">
            <span class="en"><?php echo esc_html(get_theme_mod("rts_footer_cta_btn_en","APPLY FOR A SESSION")); ?></span>
            <span class="ar">احجز جلسة</span>
          </a>
        </div>
      </div>
      <div class="footer-bottom">
        <span class="fcopy">© <?php echo date('Y'); ?> <span class="en"><?php echo esc_html(get_theme_mod("rts_footer_copy_en","Return to Self — Presence Academy")); ?></span><span class="ar"><?php echo esc_html(get_theme_mod("rts_footer_copy_ar","اكاديمية الحضور")); ?></span></span>
        <div class="flinks">
          <a href="#"><span class="en">Privacy Policy</span><span class="ar">سياسة الخصوصية</span></a>
          <a href="#"><span class="en">Terms &amp; Conditions</span><span class="ar">الشروط والأحكام</span></a>
        </div>
        <div class="flang">
          <button class="flbtn on" data-lang-btn="en" onclick="setLang('en')">EN</button>
          <span style="color:var(--taupe);font-size:10px">|</span>
          <button class="flbtn" data-lang-btn="ar" onclick="setLang('ar')">العربية</button>
        </div>
      </div>
    </footer>

    <?php endif; ?>

  </div><!-- end .main -->
</div><!-- end .page -->
</div><!-- end #rts-app -->

<!-- VIDEO MODAL — native HTML5 player -->


<!-- VIDEO MODAL — outside #rts-app so it overlays correctly -->
<div id="videoModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.92);z-index:9999999;align-items:center;justify-content:center;">
  <button onclick="closeVideo()" style="position:absolute;top:20px;right:28px;background:none;border:none;color:white;font-size:40px;cursor:pointer;line-height:1;z-index:2;opacity:0.8">×</button>
  <div style="width:92%;max-width:1000px;">
    <div class="vm-inner"></div>
  </div>
</div>

<script>
function openVideo(card){
  var url = card.getAttribute('data-video');
  if(!url || url==='' || url==='#') return;
  var vid = document.getElementById('nativeVideo');
  var m = document.getElementById('videoModal');
  vid.src = url;
  vid.load();
  m.style.display = 'flex';
  document.documentElement.style.overflow = 'hidden';
  setTimeout(function(){ vid.play().catch(function(){}); }, 300);
}
function closeVideo(){
  var m = document.getElementById('videoModal');
  if(!m) return;
  var container = m.querySelector('.vm-inner');
  if(container) container.innerHTML = '';
  m.style.display = 'none';
  document.documentElement.style.overflow = '';
}
document.addEventListener('DOMContentLoaded', function(){
  var m = document.getElementById('videoModal');
  if(m) m.addEventListener('click', function(e){ if(e.target===this) closeVideo(); });
});
document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeVideo(); });
</script>

<?php get_footer(); ?>
