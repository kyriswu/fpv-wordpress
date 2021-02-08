
<?php

$id = $_GET['id'];
if( !$id ) redirect_this_site();
get_header();

?>

    <?php
    global $wpdb;
    $part = $wpdb->get_row("select * from parts where id = ".$id);
    var_dump($part);die;
    ?>
    <!--主内容区-->
    <div class="main-body mt-20">
        <div class="container">
            <div class="pure-g">
                <div class="pure-u-md-1-4">
                    <div class="avatar"><img src=""></div>
                </div>
                <div class="pure-u-md-3-4"><p>Thirds</p></div>
            </div>
        </div>

    </div>


    <!--components-->
    <link rel='stylesheet' id='build-css'  href='<?php echo site_url(); ?>/wp-content/themes/jiangqie/css/purecss.css?ver=5.6' type='text/css' media='all' />

    <script type="text/javascript">
        var $ = jQuery.noConflict();//解除wordpress jquery限制


    </script>

<?php get_footer(); ?>