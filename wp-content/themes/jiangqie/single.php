<?php

$cat = get_the_category()[0];
if ($cat->slug == 'build'){
    wp_dequeue_script('jq-archive-script');
    global $title_suffix;
    $title_suffix = " | 穿越机配置清单 ｜ 穿越机装机教程";
    require_once ABSPATH . "/wp-content/themes/jiangqie/single-build.php";
}else{
    require_once ABSPATH . "/wp-content/themes/jiangqie/single-default.php";
}
