<?php
$cats = get_the_category();
if($cats){
    $cat = $cats[0];
    if ($cat->slug == 'build'){
        wp_dequeue_script('jq-archive-script');
        require_once ABSPATH . "/wp-content/themes/jiangqie/single-build.php";

        return;exit(0);
    }
}

require_once ABSPATH . "/wp-content/themes/jiangqie/single-default.php";
