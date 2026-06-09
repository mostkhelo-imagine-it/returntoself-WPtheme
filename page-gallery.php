<?php
/*
 * Template Name: Gallery
 */
get_header();

// Reuse the sidebar/topbar include pattern
$logo_en = get_theme_mod('rts_logo');
$logo_ar = get_theme_mod('rts_logo_ar', $logo_en);
$mob_logo_en = get_theme_mod('rts_logo_mobile_en') ?: $logo_en;
$mob_logo_ar = get_theme_mod('rts_logo_mobile_ar') ?: $logo_ar;
?>

<div id="rts-app">

<!-- MOBILE TOP BAR -->
<div class="mob-top" id="mobTop">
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
    $ni_en = get_theme_mod("rts_nav_{$ni}_en",''); $ni_ar = get_theme_mod("rts_nav_{$ni}_ar",'');
    $ni_url = get_theme_mod("rts_nav_{$ni}_url",'#');
    if (!$ni_en && !$ni_ar) continue;
  ?>
  <a href="<?php echo esc_url($ni_url); ?>"><span class="en"><?php echo esc_html($ni_en); ?></span><span class="ar"><?php echo esc_html($ni_ar); ?></span></a>
  <?php endfor; ?>
</div>

<div class="page">
  <aside class="sb">
    <div class="sb-logo">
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
    <nav class="sb-nav"><ul>
      <?php
      $current_path = '/' . trim($GLOBALS['wp']->request, '/') . '/';
      if ($current_path === '//') $current_path = '/';
      for ($ni = 1; $ni <= 9; $ni++):
        $ni_en = get_theme_mod("rts_nav_{$ni}_en",''); $ni_ar = get_theme_mod("rts_nav_{$ni}_ar",'');
        $ni_url = get_theme_mod("rts_nav_{$ni}_url",'#');
        if (!$ni_en && !$ni_ar) continue;
        $is_active = (parse_url($ni_url, PHP_URL_PATH) === $current_path);
      ?>
      <li><a href="<?php echo esc_url($ni_url); ?>" <?php if($is_active) echo 'class="active"'; ?>>
        <span class="en"><?php echo esc_html($ni_en); ?></span>
        <span class="ar"><?php echo esc_html($ni_ar); ?></span>
        <?php echo $is_active ? '<span class="dot"></span>' : '<span class="plus">+</span>'; ?>
      </a></li>
      <?php endfor; ?>
    </ul></nav>
    <div class="sb-auth">
      <a class="sb-auth-login" href="<?php echo esc_url(get_theme_mod('rts_login_url','#')); ?>"><span class="en"><?php echo esc_html(get_theme_mod('rts_login_text_en','Login')); ?></span><span class="ar"><?php echo esc_html(get_theme_mod('rts_login_text_ar','تسجيل الدخول')); ?></span></a>
      <a class="sb-auth-signup" href="<?php echo esc_url(get_theme_mod('rts_signup_url','#')); ?>"><span class="en"><?php echo esc_html(get_theme_mod('rts_signup_text_en','Sign Up')); ?></span><span class="ar"><?php echo esc_html(get_theme_mod('rts_signup_text_ar','إنشاء حساب')); ?></span></a>
    </div>
  </aside>

  <div class="main">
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

    <!-- GALLERY PAGE -->
    <div class="gl-page">
      <div class="gl-header">
        <div class="gl-eyebrow"><span class="en">GALLERY</span><span class="ar">المعرض</span></div>
        <h1 class="gl-title">
          <span class="en-b"><?php echo get_theme_mod('rts_gallery_title_en','Gallery'); ?></span>
          <span class="ar-b"><?php echo get_theme_mod('rts_gallery_title_ar','المعرض'); ?></span>
        </h1>
      </div>

      <?php for ($block = 1; $block <= 3; $block++):
        $block_title = get_theme_mod("rts_gallery_block_{$block}_title",'');
        // Check if block has any items
        $has_items = false;
        for ($item = 1; $item <= 9; $item++) {
          if (get_theme_mod("rts_gallery_{$block}_{$item}_img",'')) { $has_items = true; break; }
        }
        if (!$has_items) continue;
      ?>
      <div class="gl-block">
        <?php if ($block_title): ?>
          <h2 class="gl-block-title"><?php echo esc_html($block_title); ?></h2>
        <?php endif; ?>
        <div class="gl-grid">
          <?php for ($item = 1; $item <= 9; $item++):
            $img  = get_theme_mod("rts_gallery_{$block}_{$item}_img",'');
            $url  = get_theme_mod("rts_gallery_{$block}_{$item}_url",'');
            $type = get_theme_mod("rts_gallery_{$block}_{$item}_type",'image');
            if (!$img) continue;
            $is_video = ($type === 'video');
          ?>
          <div class="gl-item">
            <?php if ($url): ?>
              <a href="<?php echo esc_url($url); ?>"
                <?php if ($is_video): ?>
                  data-video="<?php echo esc_url($url); ?>"
                  onclick="openVideo(this);return false;"
                <?php else: ?>
                  target="_blank"
                <?php endif; ?>>
            <?php endif; ?>
            <img src="<?php echo esc_url($img); ?>" alt="" class="gl-img" loading="lazy">
            <?php if ($is_video): ?>
              <div class="gl-play-btn">
                <svg viewBox="0 0 48 48" fill="none" width="48" height="48">
                  <circle cx="24" cy="24" r="24" fill="rgba(0,0,0,0.5)"/>
                  <polygon points="20,16 36,24 20,32" fill="white"/>
                </svg>
              </div>
            <?php endif; ?>
            <?php if ($url): ?></a><?php endif; ?>
          </div>
          <?php endfor; ?>
        </div>
      </div>
      <?php endfor; ?>

    </div>
  </div>
</div>
</div>

<!-- VIDEO MODAL -->
<div id="videoModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.92);z-index:9999999;align-items:center;justify-content:center;">
  <button onclick="closeVideo()" style="position:absolute;top:20px;right:28px;background:none;border:none;color:white;font-size:40px;cursor:pointer;z-index:2">×</button>
  <div style="width:92%;max-width:1000px;"><div class="vm-inner"></div></div>
</div>
<script>
function openVideo(card){
  var url=card.getAttribute('data-video');
  if(!url) return;
  var m=document.getElementById('videoModal');
  var container=m.querySelector('.vm-inner');
  var isYT=url.indexOf('youtube')>-1||url.indexOf('youtu.be')>-1;
  var isVimeo=url.indexOf('vimeo')>-1;
  if(isYT){var ytId=url.match(/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/);if(ytId)url='https://www.youtube.com/embed/'+ytId[1]+'?autoplay=1&rel=0';}
  if(isVimeo){var vmId=url.match(/vimeo\.com\/([0-9]+)/);if(vmId)url='https://player.vimeo.com/video/'+vmId[1]+'?autoplay=1';}
  if(isYT||isVimeo){container.innerHTML='<iframe src="'+url+'" frameborder="0" allow="autoplay;fullscreen" allowfullscreen style="width:100%;aspect-ratio:16/9;border-radius:6px"></iframe>';}
  else{container.innerHTML='<video controls autoplay playsinline style="width:100%;border-radius:6px;background:#000"><source src="'+url+'" type="video/mp4"></video>';}
  m.style.display='flex';document.documentElement.style.overflow='hidden';
}
function closeVideo(){
  var m=document.getElementById('videoModal');
  m.querySelector('.vm-inner').innerHTML='';
  m.style.display='none';document.documentElement.style.overflow='';
}
document.addEventListener('DOMContentLoaded',function(){
  document.getElementById('videoModal').addEventListener('click',function(e){if(e.target===this)closeVideo();});
  document.addEventListener('keydown',function(e){if(e.key==='Escape')closeVideo();});
});
</script>

<?php get_footer(); ?>
