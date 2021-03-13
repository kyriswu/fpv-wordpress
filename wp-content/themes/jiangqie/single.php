<?php

var_dump(get_the_category());die;
$cat = get_the_category()[0];
if ($cat->slug == 'build'){
    wp_dequeue_script('jq-archive-script');
    require_once ABSPATH . "/wp-content/themes/jiangqie/single-build.php";
}else{
    require_once ABSPATH . "/wp-content/themes/jiangqie/single-default.php";
}
