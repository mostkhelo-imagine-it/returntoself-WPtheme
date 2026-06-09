<!DOCTYPE html>
<html <?php language_attributes(); ?> data-lang="en" dir="ltr">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>
// Run immediately — set language before any CSS applies
(function(){
  try {
    var l = localStorage.getItem('rts_lang') || 'en';
    var h = document.documentElement;
    h.setAttribute('data-lang', l);
    h.setAttribute('lang', l);
    if (l === 'ar') {
      h.setAttribute('dir', 'rtl');
    }
  } catch(e) {}
})();
</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
