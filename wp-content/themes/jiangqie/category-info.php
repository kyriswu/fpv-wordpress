<?php

$id = $_GET['id'];
if( !$id ) redirect_this_site();
get_header();

?>
    <style type="text/css">
        .head .avatar img {
            width: 130px;
            border-radius: 100%;
        }
        .details .part-name h1{
            font-size: 1.8em;
            margin: 0 25px 0 0;
            color: #222;
            display: inline-block;
        }
        .details ul li{
            border: none;
            margin: 0 13px 5px 0;
            font-size: 14px;
            display: inline-block;
        }
    </style>

    <?php
    global $wpdb;
    $part = $wpdb->get_row("select * from parts where id = ".$id);
    ?>
    <!--主内容区-->
    <div class="main-body mt-20">
        <div class="container">
            <div class=" pure-g row d-flex flex-wrap">
<!--                <div class="pure-g">-->
                    <div class="pure-u-lg-1-4 pure-u-md-1-3 pure-u-sm-1-3 head">
                        <div class="avatar"><img src="<?php echo $part->img; ?>"></div>
                    </div>
                    <div class="pure-u-lg-3-4 pure-u-md-2-3 pure-u-sm-2-3 details">
                        <div class="part-name">
                            <h1>TBS Source One V4 5inch</h1>
                        </div>
                        <ul class="stats">
                            <li class="complete-status"><strong>121</strong> complete builds</li>
                            <li class="mockup-status"><strong>264</strong> mockups</li>
                        </ul>
                        <ul>
                            <li><i class="icon-ei-plugin" rel="tooltip" title="" data-placement="bottom" data-original-title="Part type"></i> <a href="/parts/frame">Frame</a></li>
                            <li><i class="icon-ei-ticket" rel="tooltip" title="" data-placement="bottom" data-original-title="Price"></i> $24.99
                                to $32.83
                            </li><li><i class="icon-ei-calendar" rel="tooltip" title="" data-placement="bottom" data-original-title="First seen"></i> Jun 01, 2018
                            </li>
                        </ul>
                    </div>
<!--                </div>-->
            </div>
        </div>

    </div>


    <!--components-->
    <link rel='stylesheet' id='build-css'  href='<?php echo site_url(); ?>/wp-content/themes/jiangqie/css/purecss.css?ver=5.6' type='text/css' media='all' />
    <link rel='stylesheet' id='build-css'  href='<?php echo site_url(); ?>/wp-content/themes/jiangqie/css/build.css?ver=5.6' type='text/css' media='all' />

    <script type="text/javascript">
        var $ = jQuery.noConflict();//解除wordpress jquery限制


    </script>

<?php get_footer(); ?>