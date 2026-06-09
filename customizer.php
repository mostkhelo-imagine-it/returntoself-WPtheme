<?php
// Return to Self — Complete Customizer
// Called from functions.php via customize_register hook

function rts_customizer($wp_customize) {

    // ════════════════════════════════
    // GLOBAL COLORS
    // ════════════════════════════════
    $wp_customize->add_section('rts_colors', array(
        'title' => '🎨 Global Colors', 'priority' => 1,
    ));
    $colors = array(
        'rts_color_cream'   => array('Background (Cream)',   '#F4EFE6'),
        'rts_color_cream2'  => array('Background 2 (Cream2)','#EDE7DA'),
        'rts_color_cream3'  => array('Background 3 (Cream3)','#E8E0D0'),
        'rts_color_text'    => array('Text (Dark)',          '#2C2018'),
        'rts_color_textm'   => array('Text Medium',          '#5A4838'),
        'rts_color_textl'   => array('Text Light',           '#9A8A78'),
        'rts_color_warm'    => array('Warm Accent',          '#8C7A66'),
        'rts_color_rust'    => array('Rust Accent',          '#C87858'),
        'rts_color_sage'    => array('Sage Accent',          '#8A9888'),
        'rts_color_taupe'   => array('Taupe Accent',         '#B4ACA0'),
        'rts_color_white'   => array('Off White',            '#FDFAF5'),
    );
    foreach ($colors as $key => $c) {
        $wp_customize->add_setting($key, array('default'=>$c[1],'transport'=>'refresh','sanitize_callback'=>'sanitize_hex_color'));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, $key, array(
            'label' => $c[0], 'section' => 'rts_colors')));
    }

    // ════════════════════════════════
    // GLOBAL FONTS
    // ════════════════════════════════
    $wp_customize->add_section('rts_fonts', array(
        'title' => '🔤 Global Fonts', 'priority' => 2,
    ));
    $wp_customize->add_setting('rts_font_serif', array('default'=>'Cormorant Garamond','transport'=>'refresh'));
    $wp_customize->add_control('rts_font_serif', array(
        'label'       => 'Serif Font (titles)',
        'section'     => 'rts_fonts',
        'type'        => 'select',
        'choices'     => array(
            'Cormorant Garamond' => 'Cormorant Garamond',
            'Playfair Display'   => 'Playfair Display',
            'Lora'               => 'Lora',
            'Libre Baskerville'  => 'Libre Baskerville',
            'EB Garamond'        => 'EB Garamond',
        ),
    ));
    $wp_customize->add_setting('rts_font_sans', array('default'=>'Jost','transport'=>'refresh'));
    $wp_customize->add_control('rts_font_sans', array(
        'label'   => 'Sans Font (body)',
        'section' => 'rts_fonts',
        'type'    => 'select',
        'choices' => array(
            'Jost'          => 'Jost',
            'Inter'         => 'Inter',
            'DM Sans'       => 'DM Sans',
            'Outfit'        => 'Outfit',
            'Plus Jakarta Sans' => 'Plus Jakarta Sans',
        ),
    ));
    $wp_customize->add_setting('rts_font_size_base', array('default'=>'13.5','transport'=>'refresh'));
    $wp_customize->add_control('rts_font_size_base', array(
        'label'       => 'Base Font Size (px)',
        'section'     => 'rts_fonts',
        'type'        => 'number',
        'input_attrs' => array('min'=>12,'max'=>18,'step'=>0.5),
    ));

    // ════════════════════════════════
    // LOGO & BRANDING
    // ════════════════════════════════
    $wp_customize->add_section('rts_branding', array('title'=>'🖼 Logo & Branding','priority'=>3));
    // Desktop logos
    $wp_customize->add_setting('rts_logo', array('default'=>'','transport'=>'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'rts_logo',array(
        'label'=>'Desktop Logo — English','section'=>'rts_branding')));

    $wp_customize->add_setting('rts_logo_ar', array('default'=>'','transport'=>'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'rts_logo_ar',array(
        'label'=>'Desktop Logo — Arabic','section'=>'rts_branding')));

    $wp_customize->add_setting('rts_logo_desktop_height', array('default'=>'48','transport'=>'refresh'));
    $wp_customize->add_control('rts_logo_desktop_height', array(
        'label'=>'Desktop Logo Height (px)','section'=>'rts_branding','type'=>'number',
        'input_attrs'=>array('min'=>20,'max'=>200,'step'=>2)));

    // Mobile logos
    $wp_customize->add_setting('rts_logo_mobile_en', array('default'=>'','transport'=>'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'rts_logo_mobile_en',array(
        'label'=>'Mobile Logo — English (leave empty to use desktop logo)','section'=>'rts_branding')));

    $wp_customize->add_setting('rts_logo_mobile_ar', array('default'=>'','transport'=>'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'rts_logo_mobile_ar',array(
        'label'=>'Mobile Logo — Arabic (leave empty to use desktop logo)','section'=>'rts_branding')));

    $wp_customize->add_setting('rts_logo_mobile_height', array('default'=>'32','transport'=>'refresh'));
    $wp_customize->add_control('rts_logo_mobile_height', array(
        'label'=>'Mobile Logo Height (px)','section'=>'rts_branding','type'=>'number',
        'input_attrs'=>array('min'=>16,'max'=>100,'step'=>2)));
    $wp_customize->add_setting('rts_brand_name_en', array('default'=>'RETURN TO SELF','transport'=>'refresh'));
    $wp_customize->add_control('rts_brand_name_en', array('label'=>'Brand Name (English)','section'=>'rts_branding','type'=>'text'));
    $wp_customize->add_setting('rts_brand_name_ar', array('default'=>'واقع جديد','transport'=>'refresh'));
    $wp_customize->add_control('rts_brand_name_ar', array('label'=>'Brand Name (Arabic)','section'=>'rts_branding','type'=>'text'));
    $wp_customize->add_setting('rts_brand_sub_en', array('default'=>'THE PRESENCE HOUSE','transport'=>'refresh'));
    $wp_customize->add_control('rts_brand_sub_en', array('label'=>'Brand Subtitle (English)','section'=>'rts_branding','type'=>'text'));
    $wp_customize->add_setting('rts_brand_sub_ar', array('default'=>'دار الحضور','transport'=>'refresh'));
    $wp_customize->add_control('rts_brand_sub_ar', array('label'=>'Brand Subtitle (Arabic)','section'=>'rts_branding','type'=>'text'));

    // ════════════════════════════════
    // SHOW / HIDE SECTIONS
    // ════════════════════════════════
    $wp_customize->add_section('rts_visibility', array('title'=>'👁 Show / Hide Sections','priority'=>4));
    $toggles = array(
        'rts_show_videos'    => 'Show Videos Section (Homepage)',
        'rts_show_offerings' => 'Show Offerings Section (Homepage)',
        'rts_show_footer'    => 'Show Footer',
    );
    foreach ($toggles as $key => $label) {
        $wp_customize->add_setting($key, array('default'=>true,'transport'=>'refresh'));
        $wp_customize->add_control($key, array('label'=>$label,'section'=>'rts_visibility','type'=>'checkbox'));
    }

    // ════════════════════════════════
    // NAVIGATION & TOPBAR
    // ════════════════════════════════
    $wp_customize->add_section('rts_nav', array('title'=>'🔗 Navigation & Topbar','priority'=>5));

    // Topbar
    $topbar_fields = array(
        'rts_topbar_link1_en'  => array('Topbar Link 1 (EN)','Journal','text'),
        'rts_topbar_link1_ar'  => array('Topbar Link 1 (AR)','مذكرات','text'),
        'rts_topbar_link1_url' => array('Topbar Link 1 URL','#','url'),
        'rts_topbar_link2_en'  => array('Topbar Link 2 (EN)','Podcast','text'),
        'rts_topbar_link2_ar'  => array('Topbar Link 2 (AR)','بودكاست','text'),
        'rts_topbar_link2_url' => array('Topbar Link 2 URL','#','url'),
        'rts_topbar_cta_en'    => array('Topbar Button (EN)','Book a Session','text'),
        'rts_topbar_cta_ar'    => array('Topbar Button (AR)','احجز جلسة','text'),
        'rts_topbar_cta_url'   => array('Topbar Button URL','#','url'),
    );
    foreach ($topbar_fields as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_nav','type'=>$f[2]));
    }

    // Sidebar nav (9 items)
    $nav_defaults = array(
        1=>array('Home','الرئيسية','#hero'),
        2=>array('The Presence House','دار الحضور','#'),
        3=>array('دوائر التحول','دوائر التحول','#'),
        4=>array('اكاديمية حضور','اكاديمية حضور','#'),
        5=>array('Retreats','الرحلات','#'),
        6=>array('Life Events','فعاليات الحياة','#'),
        7=>array('Presence for Organizations','الحضور للمؤسسات','#'),
        8=>array('Resources','الموارد','#'),
        9=>array('About','من نحن','#'),
    );
    for ($i = 1; $i <= 9; $i++) {
        $d = $nav_defaults[$i];
        $wp_customize->add_setting("rts_nav_{$i}_en",  array('default'=>$d[0],'transport'=>'refresh'));
        $wp_customize->add_control("rts_nav_{$i}_en",  array('label'=>"Nav Item {$i} (EN)",'section'=>'rts_nav','type'=>'text'));
        $wp_customize->add_setting("rts_nav_{$i}_ar",  array('default'=>$d[1],'transport'=>'refresh'));
        $wp_customize->add_control("rts_nav_{$i}_ar",  array('label'=>"Nav Item {$i} (AR)",'section'=>'rts_nav','type'=>'text'));
        $wp_customize->add_setting("rts_nav_{$i}_url", array('default'=>$d[2],'transport'=>'refresh'));
        $wp_customize->add_control("rts_nav_{$i}_url", array('label'=>"Nav Item {$i} URL",'section'=>'rts_nav','type'=>'url'));
    }
    // Sidebar CTA
    foreach(array(
        'rts_sb_cta_en'  => array('Sidebar CTA (EN)','BEGIN YOUR JOURNEY','text'),
        'rts_sb_cta_ar'  => array('Sidebar CTA (AR)','ابدأ رحلتك','text'),
        'rts_sb_cta_url' => array('Sidebar CTA URL','#','url'),
    ) as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_nav','type'=>$f[2]));
    }

    // ════════════════════════════════
    // HERO SECTION
    // ════════════════════════════════
    $wp_customize->add_section('rts_hero', array('title'=>'🏠 Hero Section','priority'=>10));
    $wp_customize->add_setting('rts_hero_image', array('default'=>'','transport'=>'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'rts_hero_image',array(
        'label'=>'Hero Image','section'=>'rts_hero')));
    $hero_fields = array(
        'rts_hero_title_en' => array('Title (EN)','RETURN<br>TO SELF','text'),
        'rts_hero_title_ar' => array('Title (AR)','واقع جديد','text'),
        'rts_hero_sub_en'   => array('Subtitle (EN)','The Presence House','text'),
        'rts_hero_sub_ar'   => array('Subtitle (AR)','دار الحضور','text'),
        'rts_hero_desc_en'  => array('Description (EN)','A sanctuary for deep transformation, inner alignment, and conscious living.','textarea'),
        'rts_hero_desc_ar'  => array('Description (AR)','مساحة للتحول العميق، والاتساق الداخلي، والعيش الواعي.','textarea'),
        'rts_hero_cta_en'   => array('CTA Button (EN)','Discover the Journey','text'),
        'rts_hero_cta_ar'   => array('CTA Button (AR)','اكتشف الرحلة','text'),
        'rts_hero_cta_url'  => array('CTA Button URL','#videos','url'),
    );
    foreach ($hero_fields as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_hero','type'=>$f[2]));
    }

    // ════════════════════════════════
    // VIDEOS SECTION
    // ════════════════════════════════
    $wp_customize->add_section('rts_videos', array('title'=>'▶ Videos Section','priority'=>15));
    foreach(array(
        'rts_videos_eyebrow_en' => array('Eyebrow (EN)','WATCH & LISTEN','text'),
        'rts_videos_eyebrow_ar' => array('Eyebrow (AR)','شاهد واستمع','text'),
        'rts_videos_title_en'   => array('Title (EN)','Videos','text'),
        'rts_videos_title_ar'   => array('Title (AR)','الفيديوهات','text'),
        'rts_videos_desc_en'    => array('Description (EN)','Insights and reflections to support your journey of transformation.','textarea'),
        'rts_videos_desc_ar'    => array('Description (AR)','رؤى وأفكار لدعم رحلتك نحو التحول.','textarea'),
        'rts_videos_link_en'    => array('Link Text (EN)','EXPLORE ALL VIDEOS','text'),
        'rts_videos_link_ar'    => array('Link Text (AR)','استعرض كل الفيديوهات','text'),
        'rts_videos_link_url'   => array('Link URL','#','url'),
    ) as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_videos','type'=>$f[2]));
    }
    for ($i = 1; $i <= 3; $i++) {
        $wp_customize->add_setting("rts_video_{$i}_thumb", array('default'=>'','transport'=>'refresh'));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,"rts_video_{$i}_thumb",array(
            'label'=>"Video {$i} Thumbnail",'section'=>'rts_videos')));
        $wp_customize->add_setting("rts_video_{$i}_file", array('default'=>'','transport'=>'refresh'));
        $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize,"rts_video_{$i}_file",array(
            'label'=>"Video {$i} — Upload Video File",'section'=>'rts_videos','mime_type'=>'video')));
        $wp_customize->add_setting("rts_video_{$i}_title_en", array('default'=>'','transport'=>'refresh'));
        $wp_customize->add_control("rts_video_{$i}_title_en", array('label'=>"Video {$i} Title (EN)",'section'=>'rts_videos','type'=>'text'));
        $wp_customize->add_setting("rts_video_{$i}_title_ar", array('default'=>'','transport'=>'refresh'));
        $wp_customize->add_control("rts_video_{$i}_title_ar", array('label'=>"Video {$i} Title (AR)",'section'=>'rts_videos','type'=>'text'));
        $wp_customize->add_setting("rts_video_{$i}_duration", array('default'=>'','transport'=>'refresh'));
        $wp_customize->add_control("rts_video_{$i}_duration", array('label'=>"Video {$i} Duration (e.g. 04:32)",'section'=>'rts_videos','type'=>'text'));
    }

    // ════════════════════════════════
    // OFFERINGS
    // ════════════════════════════════
    $wp_customize->add_section('rts_offerings', array('title'=>'🖼 Offering Cards','priority'=>20));
    foreach(array(
        'rts_off_eyebrow_en' => array('Eyebrow (EN)','OUR OFFERINGS','text'),
        'rts_off_eyebrow_ar' => array('Eyebrow (AR)','خدماتنا','text'),
        'rts_off_title_en'   => array('Title (EN)','Spaces to transform.<br>Paths to remember.','textarea'),
        'rts_off_title_ar'   => array('Title (AR)','مساحات للتحول.<br>مسارات للتذكر.','textarea'),
    ) as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_offerings','type'=>$f[2]));
    }
    $offering_items = array(
        'academy'       => array('Academy','اكاديمية حضور','LEARN & TRANSFORM','تعلم وتحول'),
        'retreats'      => array('Retreats','الرحلات','JOURNEYS IN NATURE','رحلات في الطبيعة'),
        'life_events'   => array('Life Events','فعاليات الحياة','CONSCIOUS SUPPORT','دعم واعٍ'),
        'organizations' => array('Presence for Organizations','الحضور للمؤسسات','CONSCIOUS LEADERSHIP','قيادة واعية'),
        'resources'     => array('Resources','الموارد','JOURNAL & PODCASTS','مذكرات وبودكاست'),
        'about'         => array('About','من نحن','THE VISION & FOUNDER','الرؤية والمؤسس'),
    );
    foreach ($offering_items as $slug => $d) {
        $wp_customize->add_setting("rts_offer_{$slug}", array('default'=>'','transport'=>'refresh'));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,"rts_offer_{$slug}",array(
            'label'=>"{$d[0]} Card Image",'section'=>'rts_offerings')));
        foreach(array(
            "rts_offer_{$slug}_name_en" => array("{$d[0]} Name (EN)",$d[0],'text'),
            "rts_offer_{$slug}_name_ar" => array("{$d[0]} Name (AR)",$d[1],'text'),
            "rts_offer_{$slug}_tag_en"  => array("{$d[0]} Tag (EN)" ,$d[2],'text'),
            "rts_offer_{$slug}_tag_ar"  => array("{$d[0]} Tag (AR)" ,$d[3],'text'),
            "rts_offer_{$slug}_url"     => array("{$d[0]} Link URL" ,'#','url'),
        ) as $key => $f) {
            $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
            $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_offerings','type'=>$f[2]));
        }
    }

    // ════════════════════════════════
    // FOOTER
    // ════════════════════════════════
    $wp_customize->add_section('rts_footer', array('title'=>'🦶 Footer','priority'=>25));
    $footer_fields = array(
        'rts_footer_quote_en'    => array('Quote (EN)','"The journey is not to become someone new, but to return to who you have always been."','textarea'),
        'rts_footer_quote_ar'    => array('Quote (AR)','"الرحلة لا تهدف إلى أن تصبح شخصاً جديداً، بل إلى أن تتذكر من كنت دائماً."','textarea'),
        'rts_footer_attr_en'     => array('Attribution (EN)','R T S','text'),
        'rts_footer_attr_ar'     => array('Attribution (AR)','دار الحضور','text'),
        'rts_footer_cta_title_en'=> array('CTA Title (EN)','Begin your return.','text'),
        'rts_footer_cta_title_ar'=> array('CTA Title (AR)','ابدأ عودتك.','text'),
        'rts_footer_cta_sub_en'  => array('CTA Subtitle (EN)','We are here to support your transformation.','text'),
        'rts_footer_cta_sub_ar'  => array('CTA Subtitle (AR)','نحن هنا لدعمك في رحلتك.','text'),
        'rts_footer_cta_btn_en'  => array('CTA Button (EN)','APPLY FOR A SESSION','text'),
        'rts_footer_cta_btn_ar'  => array('CTA Button (AR)','احجز جلسة','text'),
        'rts_apply_link'         => array('CTA Button URL','#contact','url'),
        'rts_footer_copy_en'     => array('Copyright Text (EN)','Return to Self — The Presence House','text'),
        'rts_footer_copy_ar'     => array('Copyright Text (AR)','دار الحضور','text'),
        'rts_footer_privacy_url' => array('Privacy Policy URL','#','url'),
        'rts_footer_terms_url'   => array('Terms & Conditions URL','#','url'),
        'rts_email'              => array('Contact Email','hello@returntoself.com','text'),
    );
    foreach ($footer_fields as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_footer','type'=>$f[2]));
    }

    // ════════════════════════════════
    // ABOUT PAGE
    // ════════════════════════════════
    $wp_customize->add_section('rts_about', array('title'=>'👤 About Page','priority'=>30));
    $wp_customize->add_setting('rts_about_hero_image', array('default'=>'','transport'=>'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'rts_about_hero_image',array(
        'label'=>'Hero Image','section'=>'rts_about')));
    $wp_customize->add_setting('rts_about_pull_image', array('default'=>'','transport'=>'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'rts_about_pull_image',array(
        'label'=>'Pull Quote Image','section'=>'rts_about')));
    $about_fields = array(
        'rts_about_hero_title'   => array('Hero Title','ABOUT<br>ABDULRAHMAN<br>ABDULLAH','text'),
        'rts_about_hero_sub'     => array('Hero Subtitle','Founder of a Presence-based school for Human Transformation.','textarea'),
        'rts_about_tagline'      => array('Tagline','A journey of returning to the self, and awakening to what truly matters.','textarea'),
        'rts_about_bio_left'     => array('Bio Left Column','','textarea'),
        'rts_about_bio_right'    => array('Bio Right Column','','textarea'),
        'rts_about_quote'        => array('Pull Quote','I am one of you...<br>and I am still learning."','textarea'),
        'rts_about_quote_sub'    => array('Quote Subtext','This is not performative humility.','textarea'),
        'rts_about_mission_stmt' => array('Mission Statement','The purpose is not to give people truth, but to help them encounter their own.','textarea'),
        'rts_about_card1_title'  => array('Card 1 Title','Mission & Vision','text'),
        'rts_about_card1_desc'   => array('Card 1 Description','To support human beings in returning to presence, truth, and wholeness.','textarea'),
        'rts_about_card2_title'  => array('Card 2 Title','Philosophy','text'),
        'rts_about_card2_desc'   => array('Card 2 Description','Presence is the foundation. Awareness is the path.','textarea'),
        'rts_about_card3_title'  => array('Card 3 Title','Methodology','text'),
        'rts_about_card3_desc'   => array('Card 3 Description','A lived approach that integrates embodiment and relational presence.','textarea'),
    );
    foreach ($about_fields as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_about','type'=>$f[2]));
    }


    // About page AR fields
    $about_ar = array(
        'rts_about_hero_title_ar'    => array('Hero Title (AR)', 'عن<br>عبدالرحمن<br>عبدالله'),
        'rts_about_hero_sub_ar'      => array('Hero Subtitle (AR)', 'مرشد قائم على الحضور | تحول عالي المستوى للقادة وصانعي القرار.'),
        'rts_about_tagline_ar'       => array('Tagline (AR)', 'رحلة العودة إلى الذات، والصحوة على ما يهم حقاً.'),
        'rts_about_bio_left_ar'      => array('Bio Left Column (AR)', 'عبدالرحمن عبدالله ليس مجرد مدرب أو معلم أو مرشد روحي بالمعنى التقليدي.'),
        'rts_about_bio_right_ar'     => array('Bio Right Column (AR)', 'ما يميز عمله أنه لم ينشأ من النظرية وحدها، بل من تجربة إنسانية حية عميقة.'),
        'rts_about_quote_ar'         => array('Pull Quote (AR)', 'أنا واحد منكم...<br>وما زلت أتعلم."'),
        'rts_about_quote_sub_ar'     => array('Quote Subtext (AR)', 'هذا ليس تواضعاً مصطنعاً. بل هو حماية واعية للمدرسة من نموذج المنقذ.'),
        'rts_about_mission_stmt_ar'  => array('Mission Statement (AR)', 'الهدف ليس إعطاء الناس الحقيقة، بل مساعدتهم على لقاء حقيقتهم.'),
        'rts_about_card1_title_ar'   => array('Card 1 Title (AR)', 'الرسالة والرؤية'),
        'rts_about_card1_desc_ar'    => array('Card 1 Description (AR)', 'دعم البشر في العودة إلى الحضور والحقيقة والكمال.'),
        'rts_about_card2_title_ar'   => array('Card 2 Title (AR)', 'الفلسفة'),
        'rts_about_card2_desc_ar'    => array('Card 2 Description (AR)', 'لا يوجد واقع جديد بدون ذات جديدة. التحول يتحقق برؤية الأشياء بشكل مختلف.'),
        'rts_about_card3_title_ar'   => array('Card 3 Title (AR)', 'المنهجية'),
        'rts_about_card3_desc_ar'    => array('Card 3 Description (AR)', 'منهجية PBT™ تدمج الجسد والعواطف والجهاز العصبي واللاوعي كتجربة إنسانية واحدة.'),
    );
    foreach ($about_ar as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_about','type'=>'textarea'));
    }

    // ════════════════════════════════
    // PHILOSOPHY & METHOD PAGE
    // ════════════════════════════════
    $wp_customize->add_section('rts_pm', array('title'=>'🧠 Philosophy & Method','priority'=>31));
    $wp_customize->add_setting('rts_pm_hero_image', array('default'=>'','transport'=>'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'rts_pm_hero_image',array(
        'label'=>'Hero Image','section'=>'rts_pm')));
    $pm_fields = array(
        'rts_pm_hero_title_en'   => array('Hero Title (EN)','The Journey<br>Back to the Self','text'),
        'rts_pm_hero_title_ar'   => array('Hero Title (AR)','الرحلة<br>إلى الذات','text'),
        'rts_pm_hero_quote_en'   => array('Hero Quote (EN)','I am one of you... and I am still learning.','text'),
        'rts_pm_hero_quote_ar'   => array('Hero Quote (AR)','أنا واحد منكم... ولا أزال أتعلم.','text'),
        'rts_pm_hero_body_en'    => array('Body Text (EN)','My experience, spanning more than twenty years...','textarea'),
        'rts_pm_hero_body_ar'    => array('Body Text (AR)','تجربتي التي امتدت لأكثر من عشرين عاماً...','textarea'),
        'rts_pm_method_intro_en' => array('Method Intro (EN)','From this understanding, I developed the PBT™ methodology.','textarea'),
        'rts_pm_method_intro_ar' => array('Method Intro (AR)','من هذا الفهم، طورت منهجية التحول القائم على الحضور.','textarea'),
        'rts_pm_method_body1_en' => array('Method Body 1 (EN)','This approach does not focus on superficial mindset change alone...','textarea'),
        'rts_pm_method_body1_ar' => array('Method Body 1 (AR)','هذا المنهج لا يركز على تغيير العقلية السطحية...','textarea'),
        'rts_pm_method_body2_en' => array('Method Body 2 (EN)','The work guides you from automatic reactivity...','textarea'),
        'rts_pm_method_body2_ar' => array('Method Body 2 (AR)','يرشدك هذا العمل من ردود الفعل التلقائية...','textarea'),
        'rts_pm_closing_en'      => array('Closing Quote (EN)','This is not about becoming someone new.<br>It is about coming home to who you truly are.','textarea'),
        'rts_pm_closing_ar'      => array('Closing Quote (AR)','هذا ليس عن أن تصبح شخصاً جديداً.','textarea'),
    );
    foreach ($pm_fields as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_pm','type'=>$f[2]));
    }

    // ════════════════════════════════
    // ACADEMY PAGE
    // ════════════════════════════════
    $wp_customize->add_section('rts_ac', array('title'=>'🎓 Academy Page','priority'=>32));
    $wp_customize->add_setting('rts_ac_hero_image', array('default'=>'','transport'=>'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'rts_ac_hero_image',array(
        'label'=>'Hero Image','section'=>'rts_ac')));
    $wp_customize->add_setting('rts_ac_branch1_image', array('default'=>'','transport'=>'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'rts_ac_branch1_image',array(
        'label'=>'Branch 1 Background Image','section'=>'rts_ac')));
    $wp_customize->add_setting('rts_ac_branch2_image', array('default'=>'','transport'=>'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'rts_ac_branch2_image',array(
        'label'=>'Branch 2 Background Image','section'=>'rts_ac')));
    $wp_customize->add_setting('rts_ac_closing_image', array('default'=>'','transport'=>'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'rts_ac_closing_image',array(
        'label'=>'Closing Background Image','section'=>'rts_ac')));
    $ac_fields = array(
        'rts_ac_title_en'         => array('Title (EN)','Hudor<br>Academy','text'),
        'rts_ac_title_ar'         => array('Title (AR)','أكاديمية<br>حضور','text'),
        'rts_ac_hero_body_en'     => array('Hero Body (EN)','I founded "Hudor" Academy...','textarea'),
        'rts_ac_hero_body_ar'     => array('Hero Body (AR)','أسست أكاديمية حضور...','textarea'),
        'rts_ac_divider_text_en'  => array('Divider Text (EN)','Our journey in the Academy is divided into two branches:','text'),
        'rts_ac_divider_text_ar'  => array('Divider Text (AR)','رحلتنا في الأكاديمية مقسمة إلى فرعين:','text'),
        'rts_ac_branch1_title_en' => array('Branch 1 Title (EN)','Presence<br>with the Self','text'),
        'rts_ac_branch1_title_ar' => array('Branch 1 Title (AR)','الحضور<br>مع الذات','text'),
        'rts_ac_branch1_desc_en'  => array('Branch 1 Desc (EN)','We dive together so you can know yourself...','textarea'),
        'rts_ac_branch1_desc_ar'  => array('Branch 1 Desc (AR)','نغوص معاً حتى تعرف نفسك...','textarea'),
        'rts_ac_branch2_title_en' => array('Branch 2 Title (EN)','Presence<br>with Life','text'),
        'rts_ac_branch2_title_ar' => array('Branch 2 Title (AR)','الحضور<br>في الحياة','text'),
        'rts_ac_branch2_desc_en'  => array('Branch 2 Desc (EN)','Allowing this new awareness to manifest...','textarea'),
        'rts_ac_branch2_desc_ar'  => array('Branch 2 Desc (AR)','السماح لهذا الوعي الجديد بأن يتجلى...','textarea'),
        'rts_ac_closing_en'       => array('Closing Quote (EN)','I will teach you here how to make decisions from a place of true presence...','textarea'),
        'rts_ac_closing_ar'       => array('Closing Quote (AR)','سأعلمك هنا كيف تتخذ قراراتك من مكان الحضور الحقيقي...','textarea'),
    );
    foreach ($ac_fields as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_ac','type'=>$f[2]));
    }

    // ════════════════════════════════
    // RETREATS PAGE
    // ════════════════════════════════
    $wp_customize->add_section('rts_rt', array('title'=>'🏕 Retreats Page','priority'=>33));
    $wp_customize->add_setting('rts_rt_hero_image', array('default'=>'','transport'=>'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'rts_rt_hero_image',array(
        'label'=>'Hero Image','section'=>'rts_rt')));
    $wp_customize->add_setting('rts_rt_closing_image', array('default'=>'','transport'=>'refresh'));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'rts_rt_closing_image',array(
        'label'=>'Closing Landscape Image','section'=>'rts_rt')));
    $rt_fields = array(
        'rts_rt_title_en'          => array('Title (EN)','New Reality<br>Experiences<br>& Retreats','text'),
        'rts_rt_title_ar'          => array('Title (AR)','تجارب واقع جديد<br>والخلوات','text'),
        'rts_rt_quote_en'          => array('Quote (EN)','I realize that true transformation happens when you stop running away...','textarea'),
        'rts_rt_quote_ar'          => array('Quote (AR)','أدركت أن التحول الحقيقي يحدث عندما تتوقف عن الهروب...','textarea'),
        'rts_rt_desc_left_en'      => array('Description Left (EN)','These retreats are not tourist trips...','textarea'),
        'rts_rt_desc_left_ar'      => array('Description Left (AR)','هذه الخلوات ليست رحلات سياحية...','textarea'),
        'rts_rt_desc_right1_en'    => array('Description Right Top (EN)','There, I will accompany you through periods of silence...','textarea'),
        'rts_rt_desc_right1_ar'    => array('Description Right Top (AR)','هناك، سأرافقك خلال فترات من الصمت...','textarea'),
        'rts_rt_desc_right2_en'    => array('Description Right Bottom (EN)','allowing your nervous system to rest away from the noise of daily life.','textarea'),
        'rts_rt_desc_right2_ar'    => array('Description Right Bottom (AR)','مما يتيح لجهازك العصبي الراحة بعيداً عن ضجيج الحياة اليومية.','textarea'),
        'rts_rt_includes_title_en' => array('Includes Title (EN)','WHAT THESE RETREATS INCLUDE','text'),
        'rts_rt_includes_title_ar' => array('Includes Title (AR)','ما تتضمنه هذه الخلوات','text'),
    );
    foreach ($rt_fields as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_rt','type'=>$f[2]));
    }

    // ── SIGNUP / LOGIN CTAs ──
    $wp_customize->add_setting('rts_signup_text_en', array('default'=>'Sign Up','transport'=>'refresh'));
    $wp_customize->add_control('rts_signup_text_en', array('label'=>'Sign Up Button (EN)','section'=>'rts_nav','type'=>'text'));
    $wp_customize->add_setting('rts_signup_text_ar', array('default'=>'إنشاء حساب','transport'=>'refresh'));
    $wp_customize->add_control('rts_signup_text_ar', array('label'=>'Sign Up Button (AR)','section'=>'rts_nav','type'=>'text'));
    $wp_customize->add_setting('rts_signup_url', array('default'=>'https://community.abdulrahmanabdullah.me/portal/?fcom_action=auth&form=register','transport'=>'refresh'));
    $wp_customize->add_control('rts_signup_url', array('label'=>'Sign Up URL','section'=>'rts_nav','type'=>'url'));

    $wp_customize->add_setting('rts_login_text_en', array('default'=>'Login','transport'=>'refresh'));
    $wp_customize->add_control('rts_login_text_en', array('label'=>'Login Button (EN)','section'=>'rts_nav','type'=>'text'));
    $wp_customize->add_setting('rts_login_text_ar', array('default'=>'تسجيل الدخول','transport'=>'refresh'));
    $wp_customize->add_control('rts_login_text_ar', array('label'=>'Login Button (AR)','section'=>'rts_nav','type'=>'text'));
    $wp_customize->add_setting('rts_login_url', array('default'=>'https://community.abdulrahmanabdullah.me/portal/?fcom_action=auth','transport'=>'refresh'));
    $wp_customize->add_control('rts_login_url', array('label'=>'Login URL','section'=>'rts_nav','type'=>'url'));

    // Academy page CTA
    $wp_customize->add_setting('rts_ac_cta_text_en', array('default'=>'Join the Academy','transport'=>'refresh'));
    $wp_customize->add_control('rts_ac_cta_text_en', array('label'=>'Academy CTA Text (EN)','section'=>'rts_ac','type'=>'text'));
    $wp_customize->add_setting('rts_ac_cta_text_ar', array('default'=>'انضم إلى الأكاديمية','transport'=>'refresh'));
    $wp_customize->add_control('rts_ac_cta_text_ar', array('label'=>'Academy CTA Text (AR)','section'=>'rts_ac','type'=>'text'));
    $wp_customize->add_setting('rts_ac_cta_url', array('default'=>'https://community.abdulrahmanabdullah.me/portal/?fcom_action=auth&form=register','transport'=>'refresh'));
    $wp_customize->add_control('rts_ac_cta_url', array('label'=>'Academy CTA URL','section'=>'rts_ac','type'=>'url'));

    // About page CTA
    $wp_customize->add_setting('rts_about_cta_text_en', array('default'=>'Begin Your Journey','transport'=>'refresh'));
    $wp_customize->add_control('rts_about_cta_text_en', array('label'=>'About CTA Text (EN)','section'=>'rts_about','type'=>'text'));
    $wp_customize->add_setting('rts_about_cta_text_ar', array('default'=>'ابدأ رحلتك','transport'=>'refresh'));
    $wp_customize->add_control('rts_about_cta_text_ar', array('label'=>'About CTA Text (AR)','section'=>'rts_about','type'=>'text'));
    $wp_customize->add_setting('rts_about_cta_url', array('default'=>'https://community.abdulrahmanabdullah.me/portal/?fcom_action=auth&form=register','transport'=>'refresh'));
    $wp_customize->add_control('rts_about_cta_url', array('label'=>'About CTA URL','section'=>'rts_about','type'=>'url'));


    // ════════════════════════════════
    // TYPOGRAPHY CONTROLS
    // ════════════════════════════════
    $wp_customize->add_section('rts_typography', array('title'=>'✏️ Typography Sizes & Colors','priority'=>2));

    $typo_fields = array(
        // Hero
        'rts_typo_hero_title_size'    => array('Hero Title Size (px)', '72', 'number'),
        'rts_typo_hero_title_color'   => array('Hero Title Color', '#2C2018', 'color'),
        'rts_typo_hero_title_align'   => array('Hero Title Align', 'left', 'select', array('left'=>'Left','center'=>'Center','right'=>'Right')),
        'rts_typo_hero_desc_size'     => array('Hero Description Size (px)', '14', 'number'),
        'rts_typo_hero_desc_color'    => array('Hero Description Color', '#5A4838', 'color'),

        // Section titles
        'rts_typo_section_title_size' => array('Section Title Size (px)', '48', 'number'),
        'rts_typo_section_title_color'=> array('Section Title Color', '#2C2018', 'color'),
        'rts_typo_section_title_align'=> array('Section Title Align', 'left', 'select', array('left'=>'Left','center'=>'Center','right'=>'Right')),

        // Body text
        'rts_typo_body_size'          => array('Body Text Size (px)', '13.5', 'number'),
        'rts_typo_body_color'         => array('Body Text Color', '#5A4838', 'color'),
        'rts_typo_body_align'         => array('Body Text Align', 'left', 'select', array('left'=>'Left','center'=>'Center','right'=>'Right')),

        // Page titles (About, Academy etc)
        'rts_typo_page_title_size'    => array('Page Title Size (px)', '72', 'number'),
        'rts_typo_page_title_color'   => array('Page Title Color', '#2C2018', 'color'),

        // Eyebrows / labels
        'rts_typo_eyebrow_size'       => array('Eyebrow/Label Size (px)', '9', 'number'),
        'rts_typo_eyebrow_color'      => array('Eyebrow/Label Color', '#9A8A78', 'color'),

        // Nav items
        'rts_typo_nav_size'           => array('Sidebar Nav Text Size (px)', '13', 'number'),
        'rts_typo_nav_color'          => array('Sidebar Nav Text Color', '#2C2018', 'color'),
    );

    foreach ($typo_fields as $key => $f) {
        $default = $f[1];
        $wp_customize->add_setting($key, array('default'=>$default,'transport'=>'refresh',
            'sanitize_callback'=> $f[2]==='color' ? 'sanitize_hex_color' : 'sanitize_text_field'));
        if ($f[2] === 'color') {
            $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, $key, array(
                'label'=>$f[0],'section'=>'rts_typography')));
        } elseif ($f[2] === 'select') {
            $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_typography',
                'type'=>'select','choices'=>$f[3]));
        } else {
            $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_typography',
                'type'=>'number','input_attrs'=>array('min'=>8,'max'=>200,'step'=>0.5)));
        }
    }


    // ════════════════════════════════
    // LIVESTREAM PAGE
    // ════════════════════════════════
    $wp_customize->add_section('rts_ls', array('title'=>'📺 Livestream Page','priority'=>40));

    $wp_customize->add_setting('rts_ls_type', array('default'=>'youtube','transport'=>'refresh'));
    $wp_customize->add_control('rts_ls_type', array('label'=>'Video Type','section'=>'rts_ls','type'=>'select','choices'=>array(
        'youtube'=>'YouTube','vimeo'=>'Vimeo','mp4'=>'Direct MP4','iframe'=>'Custom iFrame URL')));

    $ls_fields = array(
        'rts_ls_video_url'     => array('Video URL (YouTube, Vimeo, MP4, or iFrame)','','url'),
        'rts_ls_title_en'      => array('Page Title (EN)','Join the Live Session','text'),
        'rts_ls_title_ar'      => array('Page Title (AR)','انضم إلى الجلسة المباشرة','text'),
        'rts_ls_subtitle_en'   => array('Subtitle (EN)','A space to gather, learn, and be present — together.','text'),
        'rts_ls_subtitle_ar'   => array('Subtitle (AR)','مساحة للتجمع والتعلم والحضور — معاً.','text'),
        'rts_ls_desc_en'       => array('Video Description (EN)','','textarea'),
        'rts_ls_desc_ar'       => array('Video Description (AR)','','textarea'),
        'rts_ls_community_url' => array('Community Chat iFrame URL (optional)','','url'),
        'rts_ls_past_title_en' => array('Past Sessions Title (EN)','Past Sessions','text'),
        'rts_ls_past_title_ar' => array('Past Sessions Title (AR)','الجلسات السابقة','text'),
    );
    foreach ($ls_fields as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array('label'=>$f[0],'section'=>'rts_ls','type'=>$f[2]));
    }

    // Past session cards
    for ($i = 1; $i <= 4; $i++) {
        $wp_customize->add_setting("rts_ls_past_{$i}_thumb", array('default'=>'','transport'=>'refresh'));
        $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,"rts_ls_past_{$i}_thumb",array(
            'label'=>"Past Session {$i} Thumbnail",'section'=>'rts_ls')));
        $wp_customize->add_setting("rts_ls_past_{$i}_title_en", array('default'=>'','transport'=>'refresh'));
        $wp_customize->add_control("rts_ls_past_{$i}_title_en", array('label'=>"Past Session {$i} Title",'section'=>'rts_ls','type'=>'text'));
        $wp_customize->add_setting("rts_ls_past_{$i}_date", array('default'=>'','transport'=>'refresh'));
        $wp_customize->add_control("rts_ls_past_{$i}_date", array('label'=>"Past Session {$i} Date",'section'=>'rts_ls','type'=>'text'));
        $wp_customize->add_setting("rts_ls_past_{$i}_url", array('default'=>'#','transport'=>'refresh'));
        $wp_customize->add_control("rts_ls_past_{$i}_url", array('label'=>"Past Session {$i} Link URL",'section'=>'rts_ls','type'=>'url'));
    }


    // ════════════════════════════════
    // SECTION ORDER (Homepage)
    // ════════════════════════════════
    $wp_customize->add_section('rts_order', array('title'=>'↕️ Section Order (Homepage)','priority'=>6));

    // Section order — drag via number
    $order_fields = array(
        'rts_order_hero'      => array('Hero Section Position', '1'),
        'rts_order_videos'    => array('Videos Section Position', '2'),
        'rts_order_offerings' => array('Offerings Section Position', '3'),
        'rts_order_footer'    => array('Footer Section Position', '4'),
    );
    foreach ($order_fields as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array(
            'label'       => $f[0],
            'description' => 'Enter 1 (top) to 4 (bottom) to reorder',
            'section'     => 'rts_order',
            'type'        => 'number',
            'input_attrs' => array('min'=>1,'max'=>4,'step'=>1),
        ));
    }

    // About page section order
    $wp_customize->add_section('rts_order_about', array('title'=>'↕️ Section Order (About Page)','priority'=>6));
    $about_order = array(
        'rts_order_about_hero'    => array('Hero (Photo + Title) Position', '1'),
        'rts_order_about_tagline' => array('Tagline Position', '2'),
        'rts_order_about_bio'     => array('Bio Text Position', '3'),
        'rts_order_about_quote'   => array('Pull Quote + Image Position', '4'),
        'rts_order_about_mission' => array('Mission Statement Position', '5'),
        'rts_order_about_cards'   => array('Bottom Cards Position', '6'),
    );
    foreach ($about_order as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array(
            'label'       => $f[0],
            'description' => 'Enter 1 (top) to 6 (bottom)',
            'section'     => 'rts_order_about',
            'type'        => 'number',
            'input_attrs' => array('min'=>1,'max'=>6,'step'=>1),
        ));
    }

    // Image minimum heights
    $wp_customize->add_section('rts_image_sizes', array('title'=>'🖼 Image Minimum Heights','priority'=>7));
    $img_heights = array(
        'rts_img_hero_min_h'       => array('Homepage Hero Image Min Height (px)', '500'),
        'rts_img_hero_mobile_h'    => array('Homepage Hero Image Mobile Height (px)', '60'),
        'rts_img_about_hero_h'     => array('About Hero Image Min Height (px)', '500'),
        'rts_img_about_hero_mob_h' => array('About Hero Image Mobile Height (vw)', '85'),
        'rts_img_pm_hero_h'        => array('Philosophy Hero Image Min Height (px)', '500'),
        'rts_img_ac_hero_h'        => array('Academy Hero Image Min Height (px)', '500'),
        'rts_img_rt_hero_h'        => array('Retreats Hero Image Min Height (px)', '500'),
        'rts_img_pull_h'           => array('Pull Quote Image Min Height (px)', '400'),
        'rts_img_branch_h'         => array('Academy Branch Cards Min Height (px)', '440'),
    );
    foreach ($img_heights as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array(
            'label'       => $f[0],
            'section'     => 'rts_image_sizes',
            'type'        => 'number',
            'input_attrs' => array('min'=>100,'max'=>1200,'step'=>10),
        ));
    }


    // ════════════════════════════════
    // PER-SECTION TEXT ALIGNMENT (EN + AR overrides)
    // ════════════════════════════════
    $wp_customize->add_section('rts_align_overrides', array(
        'title'       => '↔️ Text Alignments (Per Section)',
        'description' => 'Override global alignment for specific sections. EN and AR can differ.',
        'priority'    => 3,
    ));

    $align_fields = array(
        // Homepage
        'rts_align_hero_title_en'    => 'Hero Title — English',
        'rts_align_hero_title_ar'    => 'Hero Title — Arabic',
        'rts_align_hero_desc_en'     => 'Hero Description — English',
        'rts_align_hero_desc_ar'     => 'Hero Description — Arabic',
        'rts_align_videos_title_en'  => 'Videos Title — English',
        'rts_align_videos_title_ar'  => 'Videos Title — Arabic',
        'rts_align_off_title_en'     => 'Offerings Title — English',
        'rts_align_off_title_ar'     => 'Offerings Title — Arabic',
        // About
        'rts_align_about_title_en'   => 'About Hero Title — English',
        'rts_align_about_title_ar'   => 'About Hero Title — Arabic',
        'rts_align_about_tagline_en' => 'About Tagline — English',
        'rts_align_about_tagline_ar' => 'About Tagline — Arabic',
        'rts_align_about_bio_en'     => 'About Bio Text — English',
        'rts_align_about_bio_ar'     => 'About Bio Text — Arabic',
        'rts_align_about_quote_en'   => 'About Quote — English',
        'rts_align_about_quote_ar'   => 'About Quote — Arabic',
        'rts_align_about_mission_en' => 'About Mission — English',
        'rts_align_about_mission_ar' => 'About Mission — Arabic',
        // Philosophy
        'rts_align_pm_title_en'      => 'Philosophy Title — English',
        'rts_align_pm_title_ar'      => 'Philosophy Title — Arabic',
        'rts_align_pm_body_en'       => 'Philosophy Body — English',
        'rts_align_pm_body_ar'       => 'Philosophy Body — Arabic',
        // Academy
        'rts_align_ac_title_en'      => 'Academy Title — English',
        'rts_align_ac_title_ar'      => 'Academy Title — Arabic',
        'rts_align_ac_body_en'       => 'Academy Body — English',
        'rts_align_ac_body_ar'       => 'Academy Body — Arabic',
        // Retreats
        'rts_align_rt_title_en'      => 'Retreats Title — English',
        'rts_align_rt_title_ar'      => 'Retreats Title — Arabic',
        'rts_align_rt_body_en'       => 'Retreats Body — English',
        'rts_align_rt_body_ar'       => 'Retreats Body — Arabic',
    );

    $align_choices = array('inherit'=>'— Default —','left'=>'Left','center'=>'Center','right'=>'Right');
    foreach ($align_fields as $key => $label) {
        $wp_customize->add_setting($key, array('default'=>'inherit','transport'=>'refresh'));
        $wp_customize->add_control($key, array(
            'label'   => $label,
            'section' => 'rts_align_overrides',
            'type'    => 'select',
            'choices' => $align_choices,
        ));
    }

    // ════════════════════════════════
    // IMAGE / VIDEO MIN HEIGHTS PER SECTION
    // ════════════════════════════════
    $wp_customize->add_section('rts_min_heights', array(
        'title'    => '📐 Min Heights — Images & Videos',
        'priority' => 7,
        'description' => 'Set minimum height for images and videos in each section. Offerings excluded.',
    ));

    $height_fields = array(
        'rts_h_hero_img_desk'    => array('Homepage Hero Photo — Desktop (px)', '500'),
        'rts_h_hero_img_mob'     => array('Homepage Hero Photo — Mobile (vw)', '80'),
        'rts_h_hero_video_desk'  => array('Homepage Video Cards — Desktop (px)', '200'),
        'rts_h_about_img_desk'   => array('About Hero Photo — Desktop (px)', '500'),
        'rts_h_about_img_mob'    => array('About Hero Photo — Mobile (vw)', '85'),
        'rts_h_about_pull_desk'  => array('About Pull Quote Image — Desktop (px)', '400'),
        'rts_h_pm_img_desk'      => array('Philosophy Photo — Desktop (px)', '500'),
        'rts_h_pm_img_mob'       => array('Philosophy Photo — Mobile (vw)', '70'),
        'rts_h_ac_img_desk'      => array('Academy Hero Photo — Desktop (px)', '500'),
        'rts_h_ac_branch_desk'   => array('Academy Branch Cards — Desktop (px)', '440'),
        'rts_h_rt_img_desk'      => array('Retreats Hero Photo — Desktop (px)', '500'),
        'rts_h_rt_closing_desk'  => array('Retreats Closing Landscape — Desktop (px)', '220'),
        'rts_h_ls_video_desk'    => array('Livestream Video — Desktop (px)', '480'),
    );
    foreach ($height_fields as $key => $f) {
        $wp_customize->add_setting($key, array('default'=>$f[1],'transport'=>'refresh'));
        $wp_customize->add_control($key, array(
            'label'       => $f[0],
            'section'     => 'rts_min_heights',
            'type'        => 'number',
            'input_attrs' => array('min'=>50,'max'=>1200,'step'=>10),
        ));
    }

    // ════════════════════════════════
    // VIDEO EMBED SETTINGS (homepage videos — by URL)
    // ════════════════════════════════
    // Override existing video controls to use URL instead of media upload
    // (keeping existing section 'rts_videos', just adding embed URL fields)
    for ($i = 1; $i <= 3; $i++) {
        $wp_customize->add_setting("rts_video_{$i}_embed_url", array('default'=>'','transport'=>'refresh'));
        $wp_customize->add_control("rts_video_{$i}_embed_url", array(
            'label'       => "Video {$i} — Embed URL (YouTube/Vimeo/MP4)",
            'description' => 'Paste a YouTube, Vimeo, or direct MP4 URL. Overrides uploaded file.',
            'section'     => 'rts_videos',
            'type'        => 'url',
        ));
    }

    // ════════════════════════════════
    // GALLERY PAGE SETTINGS
    // ════════════════════════════════
    $wp_customize->add_section('rts_gallery', array(
        'title'       => '🖼 Gallery Page',
        'priority'    => 41,
        'description' => 'Configure the gallery page (3×3 blocks of photos/videos).',
    ));
    $wp_customize->add_setting('rts_gallery_title_en', array('default'=>'Gallery','transport'=>'refresh'));
    $wp_customize->add_control('rts_gallery_title_en', array('label'=>'Gallery Title (EN)','section'=>'rts_gallery','type'=>'text'));
    $wp_customize->add_setting('rts_gallery_title_ar', array('default'=>'المعرض','transport'=>'refresh'));
    $wp_customize->add_control('rts_gallery_title_ar', array('label'=>'Gallery Title (AR)','section'=>'rts_gallery','type'=>'text'));

    // Up to 3 blocks of 9 items each
    for ($block = 1; $block <= 3; $block++) {
        $wp_customize->add_setting("rts_gallery_block_{$block}_title", array('default'=>"Block {$block}",'transport'=>'refresh'));
        $wp_customize->add_control("rts_gallery_block_{$block}_title", array(
            'label'   => "Block {$block} Title",
            'section' => 'rts_gallery',
            'type'    => 'text',
        ));
        for ($item = 1; $item <= 9; $item++) {
            $wp_customize->add_setting("rts_gallery_{$block}_{$item}_img", array('default'=>'','transport'=>'refresh'));
            $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "rts_gallery_{$block}_{$item}_img", array(
                'label'   => "Block {$block} · Item {$item} — Image/Thumbnail",
                'section' => 'rts_gallery',
            )));
            $wp_customize->add_setting("rts_gallery_{$block}_{$item}_url", array('default'=>'','transport'=>'refresh'));
            $wp_customize->add_control("rts_gallery_{$block}_{$item}_url", array(
                'label'   => "Block {$block} · Item {$item} — Link/Video URL",
                'section' => 'rts_gallery',
                'type'    => 'url',
            ));
            $wp_customize->add_setting("rts_gallery_{$block}_{$item}_type", array('default'=>'image','transport'=>'refresh'));
            $wp_customize->add_control("rts_gallery_{$block}_{$item}_type", array(
                'label'   => "Block {$block} · Item {$item} — Type",
                'section' => 'rts_gallery',
                'type'    => 'select',
                'choices' => array('image'=>'Image','video'=>'Video (plays on click)'),
            ));
        }
    }

    // ════════════════════════════════
    // MEDIA ROW (reusable row for pages)
    // ════════════════════════════════
    $wp_customize->add_section('rts_media_row', array(
        'title'       => '▶ Media Row (for inner pages)',
        'priority'    => 42,
        'description' => 'A reusable 3–4 column row of videos/photos. Insert in any page via [rts_media_row id="1"]',
    ));
    for ($row = 1; $row <= 3; $row++) {
        $wp_customize->add_setting("rts_mr_{$row}_title_en", array('default'=>'','transport'=>'refresh'));
        $wp_customize->add_control("rts_mr_{$row}_title_en", array('label'=>"Row {$row} Title (EN)",'section'=>'rts_media_row','type'=>'text'));
        $wp_customize->add_setting("rts_mr_{$row}_title_ar", array('default'=>'','transport'=>'refresh'));
        $wp_customize->add_control("rts_mr_{$row}_title_ar", array('label'=>"Row {$row} Title (AR)",'section'=>'rts_media_row','type'=>'text'));
        for ($col = 1; $col <= 4; $col++) {
            $wp_customize->add_setting("rts_mr_{$row}_{$col}_thumb", array('default'=>'','transport'=>'refresh'));
            $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, "rts_mr_{$row}_{$col}_thumb", array(
                'label'=>"Row {$row} · Item {$col} Thumbnail",'section'=>'rts_media_row')));
            $wp_customize->add_setting("rts_mr_{$row}_{$col}_url", array('default'=>'','transport'=>'refresh'));
            $wp_customize->add_control("rts_mr_{$row}_{$col}_url", array('label'=>"Row {$row} · Item {$col} URL",'section'=>'rts_media_row','type'=>'url'));
            $wp_customize->add_setting("rts_mr_{$row}_{$col}_title_en", array('default'=>'','transport'=>'refresh'));
            $wp_customize->add_control("rts_mr_{$row}_{$col}_title_en", array('label'=>"Row {$row} · Item {$col} Title (EN)",'section'=>'rts_media_row','type'=>'text'));
            $wp_customize->add_setting("rts_mr_{$row}_{$col}_title_ar", array('default'=>'','transport'=>'refresh'));
            $wp_customize->add_control("rts_mr_{$row}_{$col}_title_ar", array('label'=>"Row {$row} · Item {$col} Title (AR)",'section'=>'rts_media_row','type'=>'text'));
        }
    }

}