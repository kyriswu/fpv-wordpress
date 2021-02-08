<?php get_header(); ?>
    <!--主内容区-->
    <div class="main-body mt-20">
        <div class="container d-flex">

            <?php
            global $wpdb;
            $parts_type = $wpdb->get_results("select * from parts_type order by type DESC,sort ASC");
            ?>
            <!--      平行菜单      -->
            <div class="pure-menu pure-menu-horizontal pure-menu-scrollable pure-menu-fixed" style="display:none;margin-top:70px;background-color: #e7e8ea">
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
            <div class="pure-menu custom-restricted-width pure-menu-vertical" style="display: none;">
                <ul class="pure-menu-list" style="padding-right:5px;">
                    <li class="pure-menu-heading" style="background-color: #ef6f2d;color: white;"> — 零件 — </li>
                    <?php foreach ($parts_type as $pt) {
                        if ($pt->type=='part'){ ?>
                            <li class="pure-menu-item">
                                <a href="#" class="pure-menu-link" style="font-weight: 600;"><?php echo $pt->name; ?></a>
                            </li>
                    <?php }} ?>
                    <li class="pure-menu-heading" style="background-color: #ef6f2d;color: white;"> — 装备 — </li>
                    <?php foreach ($parts_type as $pt) {
                        if ($pt->type=='gear'){ ?>
                            <li class="pure-menu-item">
                                <a href="#" class="pure-menu-link" style="font-weight: 600;"><?php echo $pt->name; ?></a>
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
                <div class="pure-u-sm-1-1 pure-u-md-1-2 pure-u-lg-1-3 part-info">
                    <a target="_blank" href="<?php echo site_url()."/category/parts/info?id=$part->id"; ?>">
                        <div class="part-image" style="background: url(<?php echo $part->img; ?>) no-repeat center center;background-size: cover !important;padding-bottom: 250px;"></div>
                        <div class="build-num"><img src="<?php echo get_stylesheet_directory_uri() . '/images/drone.png'; ?>">&nbsp;5套配置</div>
                        <div class="part-name"><?php echo $part->name; ?></div>
                    </a>
                </div>
                <?php } ?>
            </div>
        </div>

        <div style="clear: both;"></div>

    </div>


    <!--components-->
    <link rel='stylesheet' id='build-css'  href='<?php echo site_url(); ?>/wp-content/themes/jiangqie/css/purecss.css?ver=5.6' type='text/css' media='all' />
    <script type="text/javascript">
        var $ = jQuery.noConflict();//解除wordpress jquery限制

        base_resize_func();

        $(document).ready(function() {
            resize_func();

            if (window.innerWidth) winWidth = window.innerWidth;
            else if ((document.body) && (document.body.clientWidth)) winWidth = document.body.clientWidth;
            if(winWidth <= 773){
                $(".pure-menu-horizontal").show();
            }else{
                $(".pure-menu-vertical").show();
            }
        });

        function resize_func() {
            $(window).resize(function () {
               base_resize_func();
            });
        }

        function base_resize_func() {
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
        }
    </script>

<?php get_footer(); ?>