<?php get_header(); ?>
    <!--主内容区-->
    <div class="main-body mt-20">
        <div class="container">
            <?php
            global $wpdb;
            $posts = $wpdb->get_results("select * from wp_posts where ID IN(78,92,95,97,101,104,108,111,113,115,120,122,128)");
            ?>


            <div class="pure-g act-grid">
                <?php foreach ($posts as $post) { ?>
                    <div class="pure-sm-1 pure-u-md-1-3 pure-u-lg-1-4 pure-u-xl-1-5 grid-item">
                        <div class="grid-image ">
                            <a href="/build/26167" class="grid-link"><span class="act-title"><?php echo $post->post_title; ?></span>
    <!--                            <div class="act-user">by OptimaZe</div>-->
                            </a>
                            <img src="<?php echo get_the_post_thumbnail_url($post->ID); ?>">
                        </div>

                        <div class="act-footer-left act-age">2 days ago</div>
                        <div class="act-footer">
                            <a href="#" onclick="like(26167,'snippet_id', this); return false;" data-replace="true"><i class="icon-heart" aria-hidden="true"></i>6</a>
                            <a href="#" id="show-statistics" data-snippet_id="26167"><i class="icon-ei-chart" aria-hidden="true"></i>46</a>&nbsp;
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

    </div>


    <!--components-->
    <link rel='stylesheet' id='build-css'  href='<?php echo site_url(); ?>/wp-content/themes/jiangqie/css/purecss.css?ver=5.6' type='text/css' media='all' />
    <style>
        .act-grid .grid-item {
            margin-right: -4px;
        }
        .act-grid .grid-item .grid-image {
            margin-bottom: 0px;
            z-index: 0;
            position: relative;
            padding: 0 10px 10px 0;
        }

        .act-grid .grid-item .grid-image img {
            width: 100%;
            display: block;
            z-index: 9
        }

        .act-grid .grid-item .grid-image.promoted {
        }

        .act-grid .grid-item .grid-image.promoted:before {
            position: absolute;
            left: auto;
            text-align: center;
            text-transform: uppercase;
            z-index: 20;
            height: 33px;
            content: "Promoted";
            color: #FFF;
            font-weight: 500;
            opacity: 1 !important;
            -webkit-transition: opacity 0.5s ease-in-out;
            -moz-transition: opacity 0.5s ease-in-out;
            -o-transition: opacity 0.5s ease-in-out;
            transition: opacity 0.5s ease-in-out;
            -webkit-transform: translateZ(0px);
            -webkit-transform: rotate(45deg);
            -moz-transform: rotate(45deg);
            -o-transform: rotate(45deg);
            -ms-transform: rotate(45deg);
            border-bottom: 30px solid #EC4A3D;
            border-left: 30px solid transparent;
            border-right: 30px solid transparent;
            width: 130px;
            top: 15px;
            right: -22px;
            line-height: 35px;
            padding: 3px 0px;
            font-size: 13px;
        }

        .act-grid .grid-item .grid-link {
            opacity: 0;
            -webkit-transition: all 0.2s ease-in-out;
            -moz-transition: all 0.2s ease-in-out;
            -o-transition: all 0.2s ease-in-out;
            transition: all 0.2s ease-in-out;
            -webkit-transform: translateZ(0px);
            color: #FFF;
            display: block;
            position: absolute;
            line-height: 26px;
            line-height: 1.2em;
            top: 0px;
            left: 0px;
            bottom: 10px;
            right: 10px;
            z-index: 12;
            padding: 0px 15px;
            font-weight: 100;
            font-family: "Open Sans";
            text-decoration: none;
            font-size: 22px;
        }

        .act-grid .grid-item .grid-link {
            font-size: 18px;
        }

        @media screen and (min-width: 400px) {
            .act-grid .grid-item .grid-link {
                font-size: calc(18px + 2 * (100vw - 400px) / 1520)
            }
        }

        @media screen and (min-width: 1920px) {
            .act-grid .grid-item .grid-link {
                font-size: 20px
            }
        }

        .act-grid .grid-item .grid-link:after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1
        }

        .act-grid .grid-item .grid-link .act-user {
            font-size: 15px
        }

        .act-grid .grid-item .grid-link .act-user {
            font-size: 13px
        }

        @media screen and (min-width: 400px) {
            .act-grid .grid-item .grid-link .act-user {
                font-size: calc(13px + 2 * (100vw - 400px) / 1520)
            }
        }

        @media screen and (min-width: 1920px) {
            .act-grid .grid-item .grid-link .act-user {
                font-size: 15px
            }
        }

        .act-grid .grid-item .act-footer, .act-grid .grid-item .act-footer-left {
            position: absolute;
            bottom: 20px;
            right: 25px;
            font-size: 15px;
            z-index: 7;
            opacity: 0;
            -webkit-transition: all 0.2s ease-in-out;
            -moz-transition: all 0.2s ease-in-out;
            -o-transition: all 0.2s ease-in-out;
            transition: all 0.2s ease-in-out;
            -webkit-transform: translateZ(0px);
            color: #FFF;
        }

        .act-grid .grid-item .act-footer, .act-grid .grid-item .act-footer-left {
            font-size: 13px
        }

        @media screen and (min-width: 400px) {
            .act-grid .grid-item .act-footer, .act-grid .grid-item .act-footer-left {
                font-size: calc(13px + 2 * (100vw - 400px) / 1520)
            }
        }

        @media screen and (min-width: 1920px) {
            .act-grid .grid-item .act-footer, .act-grid .grid-item .act-footer-left {
                font-size: 15px
            }
        }

        .act-grid .grid-item .act-footer a, .act-grid .grid-item .act-footer [class*=icon-]:before, .act-grid .grid-item .act-footer-left a, .act-grid .grid-item .act-footer-left [class*=icon-]:before {
            color: #FFF;
            font-weight: 300
        }

        .act-grid .grid-item .act-footer [class*=icon-]:before, .act-grid .grid-item .act-footer-left [class*=icon-]:before {
            font-size: 21px;
            margin: 0
            0px 0 1px
        }

        .act-grid .grid-item .act-footer-left {
            left: 15px
        }

        .act-grid .grid-item:hover .act-footer, .act-grid .grid-item:hover .act-footer-left, .act-grid .grid-item:focus .act-footer, .act-grid .grid-item:focus .act-footer-left {
            opacity: 1
        }

        .act-grid .grid-item.unloaded {
            margin-top: 8px;
            opacity: 0
        }

        .act-grid .grid-item.unloaded .grid-image.promoted:before {
            opacity: 0
        }

        .act-grid .grid-item:hover .grid-link:after, .act-grid .grid-item:focus .grid-link:after {
            opacity: 1;
            background-color: rgba(0, 0, 0, 0.3);
            z-index: -1
        }

        .act-grid .grid-item:hover .grid-link, .act-grid .grid-item:focus .grid-link {
            padding-top: 15px;
            opacity: 1;
            outline: none
        }

        @media (max-width: 900px) {
            .act-grid .grid-item .grid-link:after {
                opacity: 1;
                background-color: rgba(0, 0, 0, 0.3);
                z-index: -1
            }

            .act-grid .grid-item .grid-link {
                padding-top: 15px;
                opacity: 1;
                outline: none
            }
        }
        @media (min-width: 360px) {
            .act-grid .grid-item {
                /*float: left;*/
                max-width: 100%;
                flex: 0 0 50%;
                -ms-flex: 0 0 50%;
                -webkit-flex: 0 0 50%;
                -webkit-box-flex: 0;
            }
        }

        /*@media (max-width: 1430px) {*/
            /*.act-grid .grid-item {*/
                /*-webkit-flex-basis: 25%;*/
                /*-moz-flex-basis: 25%;*/
                /*-ms-flex-preferred-size: 25%;*/
                /*flex-basis: 25%;*/
                /*max-width: 25%*/
            /*}*/
        /*}*/

        /*@media (max-width: 1200px) {*/
            /*.act-grid .grid-item {*/
                /*-webkit-flex-basis: 33.33333%;*/
                /*-moz-flex-basis: 33.33333%;*/
                /*-ms-flex-preferred-size: 33.33333%;*/
                /*flex-basis: 33.33333%;*/
                /*max-width: 33.33333%*/
            /*}*/
        /*}*/

        /*@media (max-width: 900px) {*/
            /*.act-grid .grid-item {*/
                /*-webkit-flex-basis: 50%;*/
                /*-moz-flex-basis: 50%;*/
                /*-ms-flex-preferred-size: 50%;*/
                /*flex-basis: 50%;*/
                /*max-width: 50%*/
            /*}*/

            /*.act-grid .grid-item .act-footer, .act-grid .grid-item .act-footer-left {*/
                /*opacity: 1*/
            /*}*/
        /*}*/

        /*@media (max-width: 550px) {*/
            /*.act-grid .grid-item {*/
                /*-webkit-flex-basis: 100%;*/
                /*-moz-flex-basis: 100%;*/
                /*-ms-flex-preferred-size: 100%;*/
                /*flex-basis: 100%;*/
                /*max-width: 100%*/
            /*}*/
        /*}*/
    </style>
    <script type="text/javascript">
        var $ = jQuery.noConflict();//解除wordpress jquery限制


    </script>

<?php get_footer(); ?>