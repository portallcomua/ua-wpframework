<?php
/** Core UA WP Framework features. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function uawpf_defaults() {
 return array(
  'preset'=>'blue-yellow','header_layout'=>'classic','header_sticky'=>1,'header_transparent'=>0,
  'mobile_menu'=>'offcanvas-left','mobile_breakpoint'=>900,'container_width'=>1200,'boxed'=>0,
  'font_body'=>'system','font_headings'=>'system','font_size'=>16,'line_height'=>1.65,
  'blog_layout'=>'list','blog_columns'=>2,'blog_image'=>1,'blog_meta'=>1,
  'back_to_top'=>1,'smooth_scroll'=>1,'lazy_backgrounds'=>1,'custom_css'=>'','custom_js'=>'','head_code'=>'','footer_code'=>'',
  'layout_rows'=>array(), 'mega_menu'=>1,'mega_menu_width'=>900,'mega_menu_columns'=>3,
  'offcanvas_search'=>1,'offcanvas_social'=>0,'preloader'=>0
 );
}
function uawpf_get_options() { return wp_parse_args( get_option('uawpf_options', array()), uawpf_defaults() ); }
function uawpf_sanitize_options( $input ) {
 $d=uawpf_defaults(); $out=$d;
 $bools=array('header_sticky','header_transparent','boxed','blog_image','blog_meta','back_to_top','smooth_scroll','lazy_backgrounds','mega_menu','offcanvas_search','offcanvas_social','preloader');
 foreach($bools as $k){$out[$k]=empty($input[$k])?0:1;}
 $selects=array(
  'preset'=>array('blue-yellow','classic','ocean','forest','dark','minimal','sunset','custom'),
  'header_layout'=>array('classic','centered','split','stacked','minimal','overlay','topbar','fullwidth','compact'),
  'mobile_menu'=>array('dropdown','offcanvas-left','offcanvas-right','fullscreen'),
  'font_body'=>array('system','arial','georgia','inter','roboto','open-sans','lato','montserrat'),
  'font_headings'=>array('system','arial','georgia','inter','roboto','open-sans','lato','montserrat'),
  'blog_layout'=>array('list','grid','masonry','full'),
 );
 foreach($selects as $k=>$allowed){$v=isset($input[$k])?sanitize_key($input[$k]):$d[$k];$out[$k]=in_array($v,$allowed,true)?$v:$d[$k];}
 foreach(array('container_width'=>array(960,1800),'mobile_breakpoint'=>array(600,1200),'font_size'=>array(12,24),'blog_columns'=>array(1,4),'mega_menu_width'=>array(400,1400),'mega_menu_columns'=>array(2,6)) as $k=>$range){$v=isset($input[$k])?absint($input[$k]):$d[$k];$out[$k]=max($range[0],min($range[1],$v));}
 $out['line_height']=isset($input['line_height'])?max(1,min(2.5,(float)$input['line_height'])):$d['line_height'];
 foreach(array('custom_css','custom_js','head_code','footer_code') as $k){$out[$k]=isset($input[$k])?($k==='custom_css'?wp_strip_all_tags($input[$k]):($k==='custom_js'?wp_strip_all_tags($input[$k]):(current_user_can('unfiltered_html')?wp_unslash($input[$k]):wp_kses_post($input[$k])))):'';}
 $raw_rows=isset($input['layout_rows'])?$input['layout_rows']:array();
 $rows=is_string($raw_rows)?json_decode(wp_unslash($raw_rows),true):$raw_rows;
 $out['layout_rows']=array();
 if(is_array($rows)) foreach(array_slice($rows,0,30) as $row){
  if(!is_array($row))continue;
  $loc=isset($row['location'])?sanitize_key($row['location']):'after_header';
  if(!in_array($loc,array('before_header','after_header','before_content','after_content','before_footer'),true))$loc='after_header';
  $cols=array(); if(!empty($row['columns'])&&is_array($row['columns'])) foreach(array_slice($row['columns'],0,6) as $col){
   $width=isset($col['width'])?absint($col['width']):12; $width=max(1,min(12,$width));
   $id=isset($col['id'])?sanitize_key($col['id']):'column';
   $cols[]=array('id'=>$id,'width'=>$width,'hide_mobile'=>empty($col['hide_mobile'])?0:1,'hide_tablet'=>empty($col['hide_tablet'])?0:1,'hide_desktop'=>empty($col['hide_desktop'])?0:1);
  }
  if($cols)$out['layout_rows'][]=array('id'=>isset($row['id'])?sanitize_key($row['id']):wp_generate_password(6,false,false),'location'=>$loc,'full_width'=>empty($row['full_width'])?0:1,'padding'=>isset($row['padding'])?absint($row['padding']):24,'background'=>isset($row['background'])?sanitize_hex_color($row['background']):'','columns'=>$cols);
 }
 return $out;
}
function uawpf_register_dynamic_sidebars(){
 $o=uawpf_get_options(); foreach($o['layout_rows'] as $row)foreach($row['columns'] as $col){$id='uawpf-'.$row['id'].'-'.$col['id'];register_sidebar(array('name'=>'Framework: '.$row['id'].' / '.$col['id'],'id'=>$id,'before_widget'=>'<section id="%1$s" class="widget %2$s">','after_widget'=>'</section>','before_title'=>'<h3 class="widget-title">','after_title'=>'</h3>'));}
}
add_action('widgets_init','uawpf_register_dynamic_sidebars',20);
function uawpf_render_layout_rows($location){$o=uawpf_get_options();foreach($o['layout_rows'] as $row){if($row['location']!==$location)continue;$classes='uawpf-layout-row'.($row['full_width']?' is-full':'');echo '<section class="'.esc_attr($classes).'" style="padding-block:'.absint($row['padding']).'px;'.($row['background']?'background:'.esc_attr($row['background']).';':'').'">';echo '<div class="uaf-container uawpf-layout-columns">';foreach($row['columns'] as $col){$cl='uawpf-layout-column uawpf-col-'.$col['width'];foreach(array('mobile','tablet','desktop') as $device)if(!empty($col['hide_'.$device]))$cl.=' uawpf-hide-'.$device;echo '<div class="'.esc_attr($cl).'">';dynamic_sidebar('uawpf-'.$row['id'].'-'.$col['id']);echo '</div>'; }echo '</div></section>';}}
function uawpf_layout_hooks(){foreach(array('before_header','after_header','before_content','after_content','before_footer') as $loc){add_action('uawpf_'.$loc,function()use($loc){uawpf_render_layout_rows($loc);},10);}}
uawpf_layout_hooks();
function uawpf_admin_menu(){add_theme_page(__('UA WP Framework','ua-wpframework'),__('UA WP Framework','ua-wpframework'),'edit_theme_options','uawpf-settings','uawpf_render_settings_page');}
add_action('admin_menu','uawpf_admin_menu');
function uawpf_admin_assets($hook){if('appearance_page_uawpf-settings'!==$hook)return;wp_enqueue_style('uawpf-admin',UAF_URI.'/assets/css/admin.css',array(),UAF_VERSION);wp_enqueue_script('uawpf-layout-builder',UAF_URI.'/assets/js/layout-builder.js',array(),UAF_VERSION,true);}
add_action('admin_enqueue_scripts','uawpf_admin_assets');
function uawpf_render_settings_page(){if(!current_user_can('edit_theme_options'))return;$o=uawpf_get_options();$tab=isset($_GET['tab'])?sanitize_key($_GET['tab']):'general';$tabs=array('general'=>'General','header'=>'Header & Menu','layout'=>'Layout Builder','style'=>'Presets & Typography','blog'=>'Blog','advanced'=>'Advanced','backup'=>'Import / Export');
 if(isset($_POST['uawpf_save'])&&check_admin_referer('uawpf_save_settings')){$new=uawpf_sanitize_options($_POST['uawpf']??array());update_option('uawpf_options',$new);$o=uawpf_get_options();echo '<div class="notice notice-success is-dismissible"><p>'.esc_html__('Settings saved.','ua-wpframework').'</p></div>';}
 if(isset($_POST['uawpf_import'])&&check_admin_referer('uawpf_import_settings')){$data=json_decode(wp_unslash($_POST['uawpf_import_json']??''),true);if(is_array($data)){update_option('uawpf_options',uawpf_sanitize_options($data));$o=uawpf_get_options();echo '<div class="notice notice-success"><p>'.esc_html__('Settings imported.','ua-wpframework').'</p></div>';}else echo '<div class="notice notice-error"><p>'.esc_html__('Invalid JSON file.','ua-wpframework').'</p></div>';}
 echo '<div class="wrap uawpf-admin"><h1>UA WP Framework <small>v'.esc_html(UAF_VERSION).'</small></h1><p class="description">'.esc_html__('A lightweight site framework — configure your theme without a page builder.','ua-wpframework').'</p><nav class="nav-tab-wrapper">';foreach($tabs as $key=>$label)echo '<a class="nav-tab '.($tab===$key?'nav-tab-active':'').'" href="'.esc_url(add_query_arg(array('page'=>'uawpf-settings','tab'=>$key),admin_url('themes.php'))).'">'.esc_html__($label,'ua-wpframework').'</a>';echo '</nav>';
 if($tab==='backup'){echo '<div class="uawpf-panel"><h2>Export settings</h2><p>Copy this JSON and keep it as a backup or use it on another site.</p><textarea class="large-text code" rows="16" readonly onclick="this.select()">'.esc_textarea(wp_json_encode($o,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)).'</textarea><form method="post">';wp_nonce_field('uawpf_import_settings');echo '<h2>Import settings</h2><textarea name="uawpf_import_json" class="large-text code" rows="8" placeholder="Paste the exported JSON here"></textarea><p><button class="button button-primary" name="uawpf_import" value="1">Import configuration</button></p></form></div></div>';return;}
 echo '<form method="post">';wp_nonce_field('uawpf_save_settings');echo '<input type="hidden" name="uawpf_save" value="1"><div class="uawpf-panel">';
 $field=function($key,$label,$type='text',$choices=array(),$help='')use($o){$v=$o[$key]??'';echo '<div class="uawpf-field"><label for="uawpf-'.esc_attr($key).'">'.esc_html__($label,'ua-wpframework').'</label>';if($type==='select'){echo '<select id="uawpf-'.esc_attr($key).'" name="uawpf['.esc_attr($key).']">';foreach($choices as $k=>$t)echo '<option value="'.esc_attr($k).'" '.selected($v,$k,false).'>'.esc_html($t).'</option>';echo '</select>';}elseif($type==='checkbox'){echo '<label class="uawpf-check"><input type="checkbox" name="uawpf['.esc_attr($key).']" value="1" '.checked($v,1,false).'> '.esc_html($label).'</label>';}elseif($type==='textarea'){echo '<textarea id="uawpf-'.esc_attr($key).'" name="uawpf['.esc_attr($key).']" rows="6" class="large-text code">'.esc_textarea($v).'</textarea>';}else echo '<input id="uawpf-'.esc_attr($key).'" type="'.esc_attr($type).'" name="uawpf['.esc_attr($key).']" value="'.esc_attr($v).'">';if($help)echo '<p class="description">'.esc_html($help).'</p>';echo '</div>';};
 if($tab==='general'){$field('container_width','Container width (px)','number');$field('boxed','Boxed site layout','checkbox');$field('smooth_scroll','Smooth scrolling','checkbox');$field('back_to_top','Back to top button','checkbox');}
 if($tab==='header'){$field('header_layout','Header layout','select',array('classic'=>'Classic','centered'=>'Centered logo','split'=>'Split navigation','stacked'=>'Logo above menu','minimal'=>'Minimal','overlay'=>'Transparent overlay','topbar'=>'Top bar + header','fullwidth'=>'Full width','compact'=>'Compact'));$field('header_sticky','Sticky header','checkbox');$field('header_transparent','Transparent header on front page','checkbox');$field('mobile_menu','Mobile menu type','select',array('dropdown'=>'Dropdown','offcanvas-left'=>'Off-canvas left','offcanvas-right'=>'Off-canvas right','fullscreen'=>'Fullscreen'));$field('mega_menu','Enable Mega Menu options','checkbox');$field('mega_menu_width','Mega menu max width (px)','number');$field('mega_menu_columns','Mega menu default columns','number');}
 if($tab==='layout'){echo '<h2>Visual Layout Builder</h2><p>Create widget rows above or below the header, content and footer. Add columns and assign widgets from Appearance → Widgets.</p><div id="uawpf-layout-builder" data-rows="'.esc_attr(wp_json_encode($o['layout_rows'])).'"></div><input type="hidden" id="uawpf-layout-json" name="uawpf[layout_rows]" value="'.esc_attr(wp_json_encode($o['layout_rows'])).'"><p><button type="button" class="button" id="uawpf-add-row">＋ Add row</button></p><p class="description">Each column width uses a 12-column grid. Responsive hide options are available per column.</p>';}
 if($tab==='style'){$field('preset','Color preset','select',array('blue-yellow'=>'UA Blue & Yellow','classic'=>'Classic','ocean'=>'Ocean','forest'=>'Forest','dark'=>'Dark','minimal'=>'Minimal','sunset'=>'Sunset','custom'=>'Custom'));$field('font_body','Body font','select',array('system'=>'System','arial'=>'Arial','georgia'=>'Georgia','inter'=>'Inter (system fallback)','roboto'=>'Roboto (system fallback)','open-sans'=>'Open Sans (system fallback)','lato'=>'Lato (system fallback)','montserrat'=>'Montserrat (system fallback)'));$field('font_headings','Heading font','select',array('system'=>'System','arial'=>'Arial','georgia'=>'Georgia','inter'=>'Inter','roboto'=>'Roboto','open-sans'=>'Open Sans','lato'=>'Lato','montserrat'=>'Montserrat'));$field('font_size','Base font size (px)','number');$field('line_height','Line height','number');}
 if($tab==='blog'){$field('blog_layout','Blog layout','select',array('list'=>'List','grid'=>'Grid'));$field('blog_columns','Grid columns','number');}
 if($tab==='advanced'){$field('custom_css','Custom CSS','textarea','', 'CSS is output on the front end.');$field('custom_js','Custom JavaScript','textarea','', 'JavaScript is output in the footer. Add code only from trusted sources.');$field('head_code','Code inside HEAD','textarea','', 'Use only trusted verification or analytics snippets.');$field('footer_code','Code before closing BODY','textarea','', 'Use only trusted snippets.');}
 echo '</div><p><button class="button button-primary button-hero" type="submit">Save UA WP Framework settings</button></p></form></div>';
}
function uawpf_output_custom_code(){if(is_admin())return;$o=uawpf_get_options();if($o['custom_css'])echo '<style id="uawpf-custom-css">'.wp_strip_all_tags($o['custom_css']).'</style>';if($o['head_code'])echo $o['head_code'];}
add_action('wp_head','uawpf_output_custom_code',99);
function uawpf_footer_code(){if(is_admin())return;$o=uawpf_get_options();if($o['custom_js'])echo '<script id="uawpf-custom-js">'.wp_strip_all_tags($o['custom_js']).'</script>';if($o['footer_code'])echo $o['footer_code'];}
add_action('wp_footer','uawpf_footer_code',99);
function uawpf_dynamic_styles(){ $o=uawpf_get_options();$presets=array('blue-yellow'=>array('#0057b8','#ffd700','#20252b','#ffffff'),'classic'=>array('#333333','#c59d5f','#202020','#ffffff'),'ocean'=>array('#087e8b','#ff5a5f','#183642','#ffffff'),'forest'=>array('#276749','#d69e2e','#1c3028','#ffffff'),'dark'=>array('#8ab4f8','#fbbc04','#101820','#18222d'),'minimal'=>array('#222222','#888888','#222222','#ffffff'),'sunset'=>array('#c44536','#f7b267','#42213d','#ffffff'),'custom'=>array('#0057b8','#ffd700','#20252b','#ffffff'));$p=$presets[$o['preset']]??$presets['blue-yellow'];$fonts=array('system'=>'system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif','arial'=>'Arial,sans-serif','georgia'=>'Georgia,serif','inter'=>'Inter,system-ui,sans-serif','roboto'=>'Roboto,Arial,sans-serif','open-sans'=>'"Open Sans",Arial,sans-serif','lato'=>'Lato,Arial,sans-serif','montserrat'=>'Montserrat,Arial,sans-serif');$body=$fonts[$o['font_body']]??$fonts['system'];$head=$fonts[$o['font_headings']]??$fonts['system'];$css=':root{--uaf-primary:'.$p[0].';--uaf-accent:'.$p[1].';--uaf-text:'.$p[2].';--uaf-container:'.$o['container_width'].'px;--uaf-font-body:'.$body.';--uaf-font-head:'.$head.';--uaf-font-size:'.$o['font_size'].'px;--uaf-line-height:'.$o['line_height'].';--uawpf-mega-width:'.$o['mega_menu_width'].'px;--uawpf-mega-cols:'.$o['mega_menu_columns'].';--uaf-blog-columns:'.$o['blog_columns'].';}body{font-family:var(--uaf-font-body);font-size:var(--uaf-font-size);line-height:var(--uaf-line-height)}h1,h2,h3,h4,h5,h6,.site-title{font-family:var(--uaf-font-head)}';if('custom'===$o['preset']){$p[0]=sanitize_hex_color(get_theme_mod('uaf_primary_color','#0057b8'))?:'#0057b8';$p[1]=sanitize_hex_color(get_theme_mod('uaf_accent_color','#ffd700'))?:'#ffd700';}if(!$o['smooth_scroll'])$css.='html{scroll-behavior:auto}';if($o['boxed'])$css.='body .site{max-width:calc(var(--uaf-container) + 80px);margin:24px auto;box-shadow:0 8px 30px rgba(0,0,0,.08)}';if($o['header_transparent']&&is_front_page())$css.='.site-header{position:absolute;top:0;left:0;right:0;width:100%;background:rgba(255,255,255,.88);backdrop-filter:blur(12px)}';if($o['header_sticky'])$css.='.site-header{position:sticky;top:0}.admin-bar .site-header{top:32px}';wp_add_inline_style('uaf-main',$css);}
add_action('wp_enqueue_scripts','uawpf_dynamic_styles',30);
function uawpf_body_classes($classes){$o=uawpf_get_options();$classes[]='uawpf-header-'.$o['header_layout'];$classes[]='uawpf-mobile-'.$o['mobile_menu'];$classes[]='uawpf-blog-'.$o['blog_layout'];return $classes;}
add_filter('body_class','uawpf_body_classes',20);
function uawpf_before_main_layout(){uawpf_render_layout_rows('before_content');}
add_action('uaf_before_main_content','uawpf_before_main_layout',5);
function uawpf_after_content_layout(){uawpf_render_layout_rows('after_content');}
add_action('uaf_after_main_content','uawpf_after_content_layout');
function uawpf_back_to_top(){if(!is_admin()&&uawpf_get_options()['back_to_top'])echo '<button class="uawpf-back-top" type="button" aria-label="'.esc_attr__('Back to top','ua-wpframework').'">↑</button>';}
add_action('wp_footer','uawpf_back_to_top',20);

function uawpf_menu_item_fields($item_id,$item){if(!uawpf_get_options()['mega_menu'])return;$mega=get_post_meta($item_id,'_uawpf_mega',true);$cols=get_post_meta($item_id,'_uawpf_mega_cols',true);$badge=get_post_meta($item_id,'_uawpf_badge',true);$icon=get_post_meta($item_id,'_uawpf_icon',true);wp_nonce_field('uawpf_menu_item','uawpf_menu_nonce');echo '<p class="description description-wide"><label><input type="checkbox" name="uawpf_mega['.esc_attr($item_id).']" value="1" '.checked($mega,'1',false).'> Enable Mega Menu for this item</label></p><p class="description description-wide"><label>Submenu columns <select name="uawpf_mega_cols['.esc_attr($item_id).']">';for($i=2;$i<=6;$i++)echo '<option value="'.$i.'" '.selected((int)$cols,$i,false).'>'.$i.'</option>';echo '</select></label></p><p class="description description-wide"><label>Badge <input type="text" name="uawpf_badge['.esc_attr($item_id).']" value="'.esc_attr($badge).'" maxlength="18"></label></p><p class="description description-wide"><label>Icon CSS class <input type="text" name="uawpf_icon['.esc_attr($item_id).']" value="'.esc_attr($icon).'" placeholder="dashicons dashicons-star-filled"></label></p>';}
add_action('wp_nav_menu_item_custom_fields','uawpf_menu_item_fields',10,2);
function uawpf_save_menu_item_fields($menu_id,$menu_item_db_id){if(!isset($_POST['uawpf_menu_nonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['uawpf_menu_nonce'])),'uawpf_menu_item')||!current_user_can('edit_theme_options'))return;update_post_meta($menu_item_db_id,'_uawpf_mega',isset($_POST['uawpf_mega'][$menu_item_db_id])?'1':'0');update_post_meta($menu_item_db_id,'_uawpf_mega_cols',isset($_POST['uawpf_mega_cols'][$menu_item_db_id])?max(2,min(6,absint($_POST['uawpf_mega_cols'][$menu_item_db_id]))):3);update_post_meta($menu_item_db_id,'_uawpf_badge',isset($_POST['uawpf_badge'][$menu_item_db_id])?sanitize_text_field(wp_unslash($_POST['uawpf_badge'][$menu_item_db_id])):'');update_post_meta($menu_item_db_id,'_uawpf_icon',isset($_POST['uawpf_icon'][$menu_item_db_id])?trim(preg_replace('/[^A-Za-z0-9 _-]/','',sanitize_text_field(wp_unslash($_POST['uawpf_icon'][$menu_item_db_id])))):'');}
add_action('wp_update_nav_menu_item','uawpf_save_menu_item_fields',10,2);
function uawpf_menu_classes($classes,$item){if(!uawpf_get_options()['mega_menu'])return $classes;if(get_post_meta($item->ID,'_uawpf_mega',true)==='1'){$classes[]='uawpf-mega-menu';$classes[]='uawpf-mega-cols-'.max(2,min(6,(int)get_post_meta($item->ID,'_uawpf_mega_cols',true)));}return $classes;}
add_filter('nav_menu_css_class','uawpf_menu_classes',10,2);
function uawpf_menu_title_extras($title,$item,$args,$depth){$icon=get_post_meta($item->ID,'_uawpf_icon',true);$badge=get_post_meta($item->ID,'_uawpf_badge',true);if($icon)$title='<span class="uawpf-menu-icon '.esc_attr($icon).'" aria-hidden="true"></span>'.$title;if($badge)$title.='<span class="uawpf-menu-badge">'.esc_html($badge).'</span>';return $title;}
add_filter('nav_menu_item_title','uawpf_menu_title_extras',10,4);
function uawpf_menu_submenu_classes($classes,$args,$depth){$classes[]='uawpf-submenu';return $classes;}
add_filter('nav_menu_submenu_css_class','uawpf_menu_submenu_classes',10,3);
function uawpf_page_layout_metabox(){foreach(array('page','post') as $screen)add_meta_box('uawpf-page-layout','UA WP Framework Layout','uawpf_page_layout_box',$screen,'side','default');}
add_action('add_meta_boxes','uawpf_page_layout_metabox');
function uawpf_page_layout_box($post){wp_nonce_field('uawpf_page_layout','uawpf_page_layout_nonce');$value=get_post_meta($post->ID,'_uawpf_page_layout',true);echo '<p><label for="uawpf-page-layout-select">'.esc_html__('Override default layout for this page/post','ua-wpframework').'</label></p><select name="uawpf_page_layout" id="uawpf-page-layout-select" class="widefat">';foreach(array('inherit'=>'Inherit','full-width'=>'Full width','left-sidebar'=>'Left sidebar','right-sidebar'=>'Right sidebar','two-sidebars'=>'Two sidebars') as $k=>$v)echo '<option value="'.esc_attr($k).'" '.selected($value,$k,false).'>'.esc_html($v).'</option>';echo '</select>';
}
function uawpf_save_page_layout($post_id){if(!isset($_POST['uawpf_page_layout_nonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['uawpf_page_layout_nonce'])),'uawpf_page_layout')||defined('DOING_AUTOSAVE')&&DOING_AUTOSAVE||!current_user_can('edit_post',$post_id))return;$v=isset($_POST['uawpf_page_layout'])?sanitize_key($_POST['uawpf_page_layout']):'inherit';if(!in_array($v,array('inherit','full-width','left-sidebar','right-sidebar','two-sidebars'),true))$v='inherit';update_post_meta($post_id,'_uawpf_page_layout',$v);}
add_action('save_post','uawpf_save_page_layout');
function uawpf_page_layout_class($classes){if(is_singular()){$v=get_post_meta(get_queried_object_id(),'_uawpf_page_layout',true);if($v&&'inherit'!==$v)$classes[]='uaf-layout-'.$v;}return $classes;}
add_filter('body_class','uawpf_page_layout_class',30);

