<?php

$cat = get_the_category()[0];
if ($cat->slug == 'build'){
    wp_enqueue_script('build', site_url() . "/wp-content/themes/jiangqie/js/lightgallery.js");
    require_once ABSPATH . "/wp-content/themes/jiangqie/single-build.php";
}else{
    require_once ABSPATH . "/wp-content/themes/jiangqie/single.php";
}
