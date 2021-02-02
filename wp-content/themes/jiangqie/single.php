<?php

$cat = get_the_category()[0];
if ($cat->slug == 'build'){
    require_once "./single-build.php";
}else{
    require_once "./single.php";
}
