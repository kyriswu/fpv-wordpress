<?php

$id = $_GET['id'];
if( !$id ) redirect_this_site();
get_header();

?>
    <style type="text/css">
        .head .avatar img {
            width: 120px;
            border-radius: 100%;
        }
        .details {
            padding-left: 5px;
        }
        .details .part-name h1{
            font-size: 1.8em;
            margin: 5px 25px 0 0;
            color: #222;
            display: inline-block;
        }
        .details ul li{
            border: none;
            margin: 13px 13px 5px 0;
            font-size: 14px;
            display: inline-block;
        }
    </style>

    <?php
    global $wpdb;
    $part = $wpdb->get_row("select img,parts.name as name,parts_type.name as part_name,parts.update_time from parts left join parts_type on parts.parts_type_id = parts_type.id where parts.id = $id");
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
                            <h1><?php echo $part->name; ?></h1>
                        </div>
                        <ul>
                            <li>类型：<a href="/parts/frame"><?php echo $part->part_name; ?></a></li>
                            <li></li>
                            <li>更新日期：<?php echo $part->update_time; ?></li>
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