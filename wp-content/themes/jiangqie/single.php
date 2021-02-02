<?php

$cat = get_the_category()[0];
if ($cat->slug == 'build'){
    wp_enqueue_style('build', site_url() . "/wp-content/themes/jiangqie/css/lightgallery.css");
    wp_enqueue_style('build', site_url() . "/wp-content/themes/jiangqie/css/lightgallery.css");
    require_once ABSPATH . "/wp-content/themes/jiangqie/single-build.php";
    wp_enqueue_script('build', site_url() . "/wp-content/themes/jiangqie/js/lightgallery.js");
    wp_enqueue_script('build', site_url() . "/wp-content/themes/jiangqie/js/lg-fullscreen.js");
    wp_enqueue_script('build', site_url() . "/wp-content/themes/jiangqie/js/lg-thumbnail.js");
}else{
    require_once ABSPATH . "/wp-content/themes/jiangqie/single.php";
}
