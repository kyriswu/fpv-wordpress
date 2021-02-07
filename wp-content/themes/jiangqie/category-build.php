<?php get_header(); ?>
    <!--主内容区-->

    <style>


    </style>

    <div class="main-body mt-20">
        <div class="container">
            <?php
            global $wpdb;
            $posts = $wpdb->get_results("select * from wp_posts");
            ?>


            <div class="pure-g">
                <?php foreach ($posts as $post) { ?>
                <div class="pure-sm-2 pure-u-md-1-3 pure-u-lg-1-4 pure-u-xl-1-5">
                    <div class="grid-image ">
                        <a href="/build/26167" class="grid-link"><span class="act-title">Vader Whoop E010 Starter Build</span>
                            <div class="act-user">by OptimaZe</div>
                        </a>
                        <img src="<?php echo get_the_post_thumbnail_url($post->ID); ?>">
                    </div>

                    <div class="act-footer-left act-age">2 days ago</div>
                    <div class="act-footer">
                        <a href="#" onclick="like(26167,'snippet_id', this); return false;" data-replace="true"><i class="icon-heart" aria-hidden="true"></i>6</a>
                        <a href="#" id="show-statistics" data-snippet_id="26167"><i class="icon-ei-chart" aria-hidden="true"></i>46</a>&nbsp;
                    </div>
                    </div>
                </div>
                <?php } ?>
            </div>

        </div>
    </div>


    <!--components-->
    <link rel='stylesheet' id='build-css'  href='<?php echo site_url(); ?>/wp-content/themes/jiangqie/css/purecss.css?ver=5.6' type='text/css' media='all' />
    <script type="text/javascript">
        var $ = jQuery.noConflict();//解除wordpress jquery限制


    </script>

<?php get_footer(); ?>