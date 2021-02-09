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
                    <li class="pure-menu-heading" style="background-color: #ef6f2d;color: white;font-weight: 600;"> — 零件 — </li>
                    <?php foreach ($parts_type as $pt) {
                        if ($pt->type=='part'){ ?>
                            <li class="pure-menu-item">
                                <a href="#" class="pure-menu-link" style="font-weight: 500;"><?php echo $pt->name; ?></a>
                            </li>
                    <?php }} ?>
                    <li class="pure-menu-heading" style="background-color: #ef6f2d;color: white;font-weight: 600;"> — 装备 — </li>
                    <?php foreach ($parts_type as $pt) {
                        if ($pt->type=='gear'){ ?>
                            <li class="pure-menu-item">
                                <a href="#" class="pure-menu-link" style="font-weight: 500;"><?php echo $pt->name; ?></a>
                            </li>
                    <?php }} ?>
                </ul>
            </div>

<!--            <div style="display: flex;">-->
                <!--      part-list      -->
                <?php

                $type = isset($_POST['type']) ? $_POST['type'] : 0;
                global $wpdb;
                if($type){
                    $parts = $wpdb->get_results("select * from parts where parts_type_id = {$type} order by update_time DESC limit 12");
                }else{
                    $parts = $wpdb->get_results("select * from parts order by update_time DESC limit 12");
                }
                ?>
            <div class="pure-g part-list">
                <?php foreach ($parts as $part){ ?>
                <div class="pure-u-sm-1-1 pure-u-md-1-2 pure-u-lg-1-3 part-info">
                    <a target="_blank" href="<?php echo site_url()."/category/parts/info?id=$part->id"; ?>">
                        <div class="part-image nl-image" data-background="<?php echo $part->img; ?>"></div>
                        <div class="build-num"><img src="<?php echo get_stylesheet_directory_uri() . '/images/drone.png'; ?>">&nbsp;5套配置</div>
                        <div class="part-name"><?php echo $part->name; ?></div>
                    </a>
                </div>
                <?php } ?>


                <div class="spinner">
                    <div class="rect1"></div>
                    <div class="rect2"></div>
                    <div class="rect3"></div>
                    <div class="rect4"></div>
                    <div class="rect5"></div>
                </div>

                <p class="under-line"> - 别扯了，我们也是有底线的 - </p>

            </div>

        </div>

        <div style="clear: both;"></div>

    </div>


    <!--components-->
    <link rel='stylesheet' id='build-css'  href='<?php echo site_url(); ?>/wp-content/themes/jiangqie/css/purecss.css?ver=5.6' type='text/css' media='all' />
    <!--nolazy.js-->
    <script type='text/javascript' src='<?php echo site_url(); ?>/wp-content/themes/jiangqie/js/nLazy.js?ver=0.3'></script>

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


        // 异步加载配件清单
        // ======================

        var start = 0;
        var loadable = true;
        var current_type = 0;

        $(".spinner").show();
        $(".under-line").hide();
        $(document).ready(function () {
            load_part(1);
        });

        //滑动到底部加载
        // scroll event
        $(window).scroll(function(){
            // scroll at bottom
            at_bottom_ajax();
        });

        function at_bottom_ajax() {
            //滚动条所在位置的高度
            totalheight = parseFloat($(window).height()) + parseFloat($(window).scrollTop());
            //当前文档高度   小于或等于   滚动条所在位置高度  则是页面底部
            if(($(document).height()) <= totalheight+300) {
                load_part();
            }
        }

        function load_part(type) {
            if(!loadable) return false;
            loadable = false;//同一时间只能一个在执行
            $(".spinner").show();
            $.post("/wp-admin/admin-ajax.php", {
                action: 'ajax_more_part',
                start: start,
                type: type
            }, function (data, status) {
                console.log(data);
                if(data.length > 0){
                    $(".spinner").hide();
                    $(".under-line").hide();
                    start += 1;
                    for (var i=0;i<data.length;i++) {
                        html = '<div class="pure-sm-1 pure-u-md-1-2 pure-u-lg-1-3 pure-u-xl-1-4 grid-item">' +
                            '<div class="grid-image" style="background: url('+data[i].thumbnail+') no-repeat center center;background-size: cover !important;padding-bottom: 250px;">' +
                            '<a href="'+data[i].link+'" class="grid-link"><span class="act-title">'+data[i].title+'</span>' +
                            '<div class="act-user">by OptimaZe</div>' +
                            '</a>' +
                            '</div>' +

                            '<div class="act-footer-left act-age">'+data[i].time+'</div>' +
                            '<div class="act-footer">' +
                            '<a href="#">浏览<cite>'+data[i].view+'</cite>·</a>' +
                            '<a href="#">点赞<cite>'+data[i].thumbup+'</cite></a>&nbsp;' +
                            '</div>' +
                            '</div>' +
                            '</div>';
                        $(".act-grid").append(html);
                    }
                    loadable = true;
                }else{
                    $(".spinner").hide();
                    $(".under-line").show();
                    loadable = false;
                }

            });
        }
    </script>

<?php get_footer(); ?>