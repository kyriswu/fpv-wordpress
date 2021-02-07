<?php get_header(); ?>
    <!--主内容区-->

    <style>
        .custom-restricted-width {
            /* To limit the menu width to the content of the menu: */
            display: inline-block;
            /* Or set the width explicitly: */
            width: 220px;
        }
    </style>

    <div class="main-body mt-20">
        <div class="container">
            <!--      平行菜单      -->
            <div class="pure-menu pure-menu-horizontal pure-menu-scrollable pure-menu-fixed" style="margin-top:70px;background-color: #e7e8ea">
                <a href="#" class="pure-menu-link pure-menu-heading">Yahoo</a>
                <ul class="pure-menu-list">
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Home</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Flickr</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Messenger</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Sports</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Finance</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Autos</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Beauty</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Movies</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Small Business</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Cricket</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Tech</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">World</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">News</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Support</a>
                    </li>
                </ul>
            </div>
            <!--      垂直菜单      -->
            <div class="pure-menu custom-restricted-width pure-menu-vertical">
                <span class="pure-menu-heading">Yahoo Sites</span>
                <ul class="pure-menu-list">
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Flickr</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Messenger</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Sports</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Finance</a>
                    </li>
                    <li class="pure-menu-heading">More Sites</li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">Games</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">News</a>
                    </li>
                    <li class="pure-menu-item">
                        <a href="#" class="pure-menu-link">OMG!</a>
                    </li>
                </ul>
            </div>

            <div style="display: flex">
                <!--      part-list      -->
                <div class="pure-g part-list">
                    <div class="pure-u-sm-1-2 pure-u-md-1-3 pure-u-lg-1-4 pure-u-xl-1-5">
                        <div class="part-info">
                            <div class="part-image">
                                <img src="http://121.4.161.254/wp-content/uploads/2021/02/f_12892_zMSH3bVJXDEolAB8a3eDMl2Y6.jpg.tiny.jpg">
                            </div>
                        </div>
                    </div>
                    <div class="pure-u-sm-1-2 pure-u-md-1-3 pure-u-lg-1-4 pure-u-xl-1-5">
                        <div class="part-info">
                            <div class="part-image">
                                <img src="http://121.4.161.254/wp-content/uploads/2021/02/f_12892_zMSH3bVJXDEolAB8a3eDMl2Y6.jpg.tiny.jpg">
                            </div>
                        </div>
                    </div>
                    <div class="pure-u-sm-1-2 pure-u-md-1-3 pure-u-lg-1-4 pure-u-xl-1-5">
                        <div class="part-info">
                            <div class="part-image">
                                <img src="http://121.4.161.254/wp-content/uploads/2021/02/f_12892_zMSH3bVJXDEolAB8a3eDMl2Y6.jpg.tiny.jpg">
                            </div>
                        </div>
                    </div>
                    <div class="pure-u-sm-1-2 pure-u-md-1-3 pure-u-lg-1-4 pure-u-xl-1-5">
                        <div class="part-info">
                            <div class="part-image">
                                <img src="http://121.4.161.254/wp-content/uploads/2021/02/f_12892_zMSH3bVJXDEolAB8a3eDMl2Y6.jpg.tiny.jpg">
                            </div>
                        </div>
                    </div>
                    <div class="pure-u-sm-1-2 pure-u-md-1-3 pure-u-lg-1-4 pure-u-xl-1-5">
                        <div class="part-info">
                            <div class="part-image">
                                <img src="http://121.4.161.254/wp-content/uploads/2021/02/f_12892_zMSH3bVJXDEolAB8a3eDMl2Y6.jpg.tiny.jpg">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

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
        });
        // $(document).ready(function() {
        //     $(window).resize(function () {
        //         if ($(window).width() > 768){
        //             $(".pure-menu-vertical").show();
        //             $(".pure-menu-horizontal").hide();
        //         }else{
        //             $(".pure-menu-vertical").hide();
        //             $(".pure-menu-horizontal").show();
        //         }
        //     });
        // });
    </script>

<?php get_footer(); ?>