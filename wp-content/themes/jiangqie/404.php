<?php
if(strpos($_SERVER['PHP_SELF'],'parts/info')!==false){
    $path = explode('.',explode('/',$_SERVER['PHP_SELF'])[4]);
    $_GET['id'] = $path[0];
    require_once ABSPATH . "/wp-content/themes/jiangqie/category-info.php";
    return;
}
?>
<?php get_header(); ?>
<div class="main-body mt-20">
    <div class="container">
        <div class="row d-flex flex-wrap">
            <!--主内容区-->
            <article class="column xs-12 sm-12 md-8 mb-10-xs mb-0-md">

                <div class="base-list search-list mb-20">
                    <?php jiangqie_breadcrumbs(); ?>
                    <div class="content-wrap">
                        这个页面不存在~


                        <div>
                            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6243451787655828"
                                    crossorigin="anonymous"></script>
                            <ins class="adsbygoogle"
                                 style="display:block"
                                 data-ad-format="autorelaxed"
                                 data-ad-client="ca-pub-6243451787655828"
                                 data-ad-slot="2210502197"></ins>
                            <script>
                                (adsbygoogle = window.adsbygoogle || []).push({});
                            </script>
                        </div>

                    </div>
                </div>

            </article>

            <!--侧边栏-->
            <?php get_sidebar(); ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>