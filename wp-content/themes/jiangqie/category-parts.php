<?php get_header(); ?>
    <!--主内容区-->

    <style>
        .custom-restricted-width {
            /* To limit the menu width to the content of the menu: */
            display: inline-block;
            /* Or set the width explicitly: */
            width: 180px;
        }
    </style>

    <div class="main-body mt-20">
        <div class="container" style="display: flex;">
            <?php
            global $wpdb;
            $parts_type = $wpdb->get_results("select * from parts_type order by type DESC,sort ASC");
            ?>
            <!--      平行菜单      -->
            <div class="pure-menu pure-menu-horizontal pure-menu-scrollable pure-menu-fixed" style="margin-top:70px;background-color: #e7e8ea">
                <ul class="pure-menu-list">
                    <?php foreach ($parts_type as $pt) {
                        if ($pt->type=='part'){ ?>
                            <li class="pure-menu-item">
                                <a href="#" class="pure-menu-link"><?php echo $pt->name; ?></a>
                            </li>
                        <?php }} ?>
                    <?php foreach ($parts_type as $pt) {
                        if ($pt->type=='gear'){ ?>
                            <li class="pure-menu-item">
                                <a href="#" class="pure-menu-link"><?php echo $pt->name; ?></a>
                            </li>
                        <?php }} ?>
                </ul>
            </div>
            <!--      垂直菜单      -->
            <div class="pure-menu custom-restricted-width pure-menu-vertical">
                <ul class="pure-menu-list">
                    <li class="pure-menu-heading"> - 零件 - </li>
                    <?php foreach ($parts_type as $pt) {
                        if ($pt->type=='part'){ ?>
                            <li class="pure-menu-item">
                                <a href="#" class="pure-menu-link"><?php echo $pt->name; ?></a>
                            </li>
                    <?php }} ?>
                    <li class="pure-menu-heading"> - 装备 - </li>
                    <?php foreach ($parts_type as $pt) {
                        if ($pt->type=='gear'){ ?>
                            <li class="pure-menu-item">
                                <a href="#" class="pure-menu-link"><?php echo $pt->name; ?></a>
                            </li>
                    <?php }} ?>
                </ul>
            </div>

<!--            <div style="display: flex;">-->
                <!--      part-list      -->
                <?php
                global $wpdb;
                $parts = $wpdb->get_results("select * from parts");
                ?>
                <div class="pure-g part-list">
                    <?php foreach ($parts as $part){ ?>
                    <div class="pure-u-sm-1-1 pure-u-md-1-3 pure-u-lg-1-4 part-info">
                        <div class="part-image" style="background: url(<?php echo $part->img; ?>) no-repeat center center;background-size: cover !important;padding-bottom: 250px;"></div>
                    </div>
                    <?php } ?>
                </div>
<!--            </div>-->

            <div style="clear: both;"></div>
        </div>
    </div>


    <!--components-->
    <link rel='stylesheet' id='build-css'  href='<?php echo site_url(); ?>/wp-content/themes/jiangqie/css/purecss.css?ver=5.6' type='text/css' media='all' />
    <script type="text/javascript">
        var $ = jQuery.noConflict();//解除wordpress jquery限制

        if ($(window).width() > 768){
            $(".pure-menu-vertical").show();
            $(".pure-menu-horizontal").hide();
            $(".part-list").css("margin-top","0");
        }else{
            $(".pure-menu-vertical").hide();
            $(".pure-menu-horizontal").show();
            $(".part-list").css("margin-top","55px");
        }



        $(window).resize(function () {
            if ($(window).width() > 768){
                $(".pure-menu-vertical").show();
                $(".pure-menu-horizontal").hide();
                $(".part-list").css("margin-top","0");
            }else{
                $(".pure-menu-vertical").hide();
                $(".pure-menu-horizontal").show();
                $(".part-list").css("margin-top","55px");
            }

            _width = $(".part-info").width();
            $(".part-image").css("padding-bottom",_width);
        });
        $(document).ready(function() {
            $(window).resize(function () {
                if ($(window).width() > 768){
                    $(".pure-menu-vertical").show();
                    $(".pure-menu-horizontal").hide();
                }else{
                    $(".pure-menu-vertical").hide();
                    $(".pure-menu-horizontal").show();
                }

                _width = $(".part-info").width();
                $(".part-image").css("padding-bottom",_width);
            });
        });
    </script>

<?php get_footer(); ?>