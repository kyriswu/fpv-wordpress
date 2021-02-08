<?php get_header(); ?>
    <!--主内容区-->
    <div class="main-body mt-20">
        <div class="container">
            <?php
                query_posts( 'showposts=12&category_name=build');
            ?>

            <div class="pure-g act-grid">
<!--                --><?php //while ( have_posts() ) { the_post(); ?>
<!--                    <div class="pure-sm-1 pure-u-md-1-2 pure-u-lg-1-3 pure-u-xl-1-4 grid-item">-->
<!--                        <div class="grid-image" style="background: url(--><?php //the_post_thumbnail_url(); ?>/*) no-repeat center center;background-size: cover !important;padding-bottom: 250px;">*/
/*                            <a href="*/<?php //the_permalink(); ?><!--" class="grid-link"><span class="act-title">--><?php //the_title(); ?><!--</span>-->
<!--<!--                                <div class="act-user">by OptimaZe</div>-->-->
<!--                            </a>-->
<!--                        </div>-->
<!---->
<!--                        <div class="act-footer-left act-age">--><?php //echo jiangqie_time_ago(get_gmt_from_date(get_the_time('Y-m-d G:i:s'))); ?><!--</div>-->
<!--                        <div class="act-footer">-->
<!--                            <a href="#"><i class="icon-heart" aria-hidden="true"></i>--><?php //jiangqie_post_detail_view_count(); ?><!--</a>-->
<!--                            <a href="#"><i class="icon-ei-chart" aria-hidden="true"></i>--><?php //jiangqie_post_detail_thumbup_count(); ?><!--</a>&nbsp;-->
<!--                        </div>-->
<!--                    </div>-->
<!--                --><?php //} ?>
            </div>

            <?php
                wp_reset_query();
            ?>
        </div>
        <?php #隐藏计数器 ?>
        <input type="hidden" name="start" value="0">
    </div>


    <!--components-->
    <link rel='stylesheet' id='build-css'  href='<?php echo site_url(); ?>/wp-content/themes/jiangqie/css/purecss.css?ver=5.6' type='text/css' media='all' />
    <link rel='stylesheet' id='build-css'  href='<?php echo site_url(); ?>/wp-content/themes/jiangqie/css/build.css?ver=5.6' type='text/css' media='all' />

    <script type="text/javascript">
        var $ = jQuery.noConflict();//解除wordpress jquery限制
        var start = 0;

        $(document).ready(function () {

        });

        //滑动到底部加载
        // scroll event
        $(window).scroll(function(){
            // scroll at bottom
            if ($(window).scrollTop() + $(window).height() == $(document).height()) {
                $.post("/wp-admin/admin-ajax.php", {
                    action: 'ajax_more_fpv',
                    start: start
                }, function (data, status) {
                    if(data.length > 0){
                        start += 1;
                        for (var i=0;i<data.length;i++) {
                            html = "<div class=\"pure-sm-1 pure-u-md-1-2 pure-u-lg-1-3 pure-u-xl-1-4 grid-item\">\n" +
                                "                        <div class=\"grid-image\" style=\"background: url(<?php the_post_thumbnail_url(); ?>) no-repeat center center;background-size: cover !important;padding-bottom: 250px;\">\n" +
                                "                            <a href=\"<?php the_permalink(); ?>\" class=\"grid-link\"><span class=\"act-title\"><?php the_title(); ?></span>\n" +
                                "<!--                                <div class=\"act-user\">by OptimaZe</div>-->\n" +
                                "                            </a>\n" +
                                "                        </div>\n" +
                                "\n" +
                                "                        <div class=\"act-footer-left act-age\"><?php echo jiangqie_time_ago(get_gmt_from_date(get_the_time('Y-m-d G:i:s'))); ?></div>\n" +
                                "                        <div class=\"act-footer\">\n" +
                                "                            <a href=\"#\"><i class=\"icon-heart\" aria-hidden=\"true\"></i><?php jiangqie_post_detail_view_count(); ?></a>\n" +
                                "                            <a href=\"#\"><i class=\"icon-ei-chart\" aria-hidden=\"true\"></i><?php jiangqie_post_detail_thumbup_count(); ?></a>&nbsp;\n" +
                                "                        </div>\n" +
                                "                    </div>";
                                console.log(data[0]);
                        }
                    }else{
                        console.log("别扯了，我们也是有底线的!");
                    }

                });
            }
        });

    </script>

<?php get_footer(); ?>