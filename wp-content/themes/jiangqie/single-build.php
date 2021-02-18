<?php get_header(); ?>
<?php
#定义本页面全局page_site_url函数，用于切换腾讯cos,如果要撤回的话直接删掉此方法，并修改页面中的page_site_url为site_url

    function page_site_url(){
        if(is_open_cos()){return get_cos_domain();}
        else return site_url();
    }
?>
<style type="text/css">
    @media screen and (min-width: 400px) {
        .container-header {
            padding-bottom: calc(350px + 150 * (100vw - 400px) / 1520);
            padding-top: calc(20px + 10 * (100vw - 400px) / 1520);
        }
    }
    .container-header {
        position: relative;
        padding-bottom: 400px;
        padding-top: 20px;
        margin-top: -20px;
        background-size: cover !important;
        background-color: transparent;
        border: none;
        width: 100%;
        z-index: 3;
        background: url(<?php echo  is_open_cos() ? replace_cos_url(get_the_post_thumbnail_url()) : get_the_post_thumbnail_url(); ?>) no-repeat center center;
    }
</style>
<div class="main-body mt-20">
    <div class="container-header"></div>
	<div class="container container-article">
		<div class="row d-flex flex-wrap">
			<!--主内容区-->
			<article class="column xs-12 sm-12 md-12 mb-10-xs mb-0-md">
				<?php if (have_posts()) : the_post();
					jiangqie_update_post_view_count();
				?>

					<div class="base-list search-list mb-20">
						<?php jiangqie_breadcrumbs(); ?>
						<div class="content-wrap">
							<div class="content-author mb-20">
								<h1><?php the_title(); ?></h1>
								<p class="simple-info mb-10-xs">
									<?php
									//作者头像和名称
									$detail_switch_author_avatar = jiangqie_option('detail_switch_author_avatar');
									$detail_switch_author_name = jiangqie_option('detail_switch_author_name');
									if ($detail_switch_author_avatar || $detail_switch_author_name) : ?>
										<a href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>" title="<?php the_author() ?>">
											<?php if ($detail_switch_author_avatar) :
												jiangqie_avatar(get_the_author_meta('ID'));
											endif; ?>
											<?php if ($detail_switch_author_name) : ?>
												<em><?php the_author() ?></em>
											<?php endif; ?>
										</a> ·
									<?php endif; ?>
									<!-- 浏览数 -->
									<?php jiangqie_post_detail_view_count(); ?>
									<!-- 点赞数 -->
									<?php jiangqie_post_detail_thumbup_count(); ?>
									<!-- 评论数 -->
									<?php jiangqie_post_detail_comment_count(); ?>
									<!-- 发布时间 -->
									<cite><?php echo jiangqie_time_ago(get_gmt_from_date(get_the_time('Y-m-d G:i:s'))); ?></cite>
								</p>
							</div>
							<div class="content-view mb-20">
								<?php the_content(); ?>
							</div>


                            <?php
                            //图片信息
                                global $wpdb;
                                $photos = $wpdb->get_row("select photos from spider_fpv where wp_posts_id=" . get_the_ID() )->photos;
                                $photos = empty($photos) ? [] : explode(',', $photos);

                            ?>
                            <div id='lightgallery'>
                                <?php
                                foreach ($photos as $photo) {
                                    ?>
                                    <a href='<?php echo page_site_url().$photo; ?>'>
                                        <img src="<?php echo site_url()."/wp-content/themes/jiangqie/images/image-loading.gif"; ?>" class="lazy" data-original='<?php echo page_site_url().$photo.".tiny.jpg"; ?>' />
                                    </a>
                                <?php } ?>
                            </div>

                            <?php
                            //配置清单
                                global $wpdb;
                                $parts = $wpdb->get_results("select parts.id,parts.img,parts.url,parts.price,parts_type.type,parts.name as product_name,parts_type.name as part_name from fpv_parts 
                                                                    left join parts on parts.id=fpv_parts.parts_id
                                                                    left join parts_type on parts_type_id=parts_type.id
                                                                    where fpv_id=".get_the_ID()."
                                                                    order by sort ASC");

                                $geal_list = [];
                                $part_list = [];
                                foreach ($parts as $p){
                                    if($p->type=='part'){

                                        if(count($part_list)>=1){
                                            if ($part_list[count($part_list)-1]->part_name == $p->part_name){
                                                $p->part_name = "";
                                            }
                                        }
                                        $part_list[] = $p;
                                    }
                                    if($p->type=='gear'){
                                        if(count($geal_list)>=1){
                                            if ($geal_list[count($geal_list)-1]->part_name == $p->part_name){
                                                $p->part_name = "";
                                            }
                                        }
                                        $geal_list[] = $p;
                                    }
                                }
                            ?>
                            <?php if ($part_list) { ?>
                                <div id="components">
<!--                                    <h1>配置清单</h1>-->
                                    <section style="text-align: center;margin:10px 0;line-height: 32px;"><section style="display:inline-block;"><section style="margin-right:20px;"><section style="width:14px;height:14px;background-color:#c3c7c8;border-radius:50%;bordeR:solid 3px #fefefe;transform: rotatez(0deg);"></section><section style="margin-top:-7px;margin-left:7px;border-top:solid 2px #c3c7c8;border-left:solid 2px #c3c7c8;width:100%;height:40px;" data-width="100%"></section></section><section style="margin:-33px 25px;"><p style="letter-spacing: 2px;">配置清单</p></section><section style="margin-left:20px;"><section style="margin-bottom: -7px;margin-left: -7px;border-bottom:solid 2px #c3c7c8;border-right:solid 2px #c3c7c8;width:100%;height:40px;" data-width="100%"></section><section style="width:14px;height:14px;background-color:#c3c7c8;border-radius:50%;bordeR:solid 3px #fefefe;transform: rotatez(0deg);margin-left:auto;"></section></section></section></section>
                                    <table class="table table-striped table-hover">
                                        <tbody>
                                        <?php foreach ($part_list as $pl) { ?>
                                            <tr data-type="" class="<?php if($pl->part_name){echo 'first-tag';} ?>">
                                                <td class="tag"><h4><?php echo $pl->part_name; ?></h4></td>
                                                <td class="name">
                                                    <a href="<?php echo site_url()."/category/parts/info?id=".$pl->id; ?>" target="_new"><?php echo $pl->product_name; ?></a>
<!--                                                    <span class="matches"><a href="/part/47044">(11 builds)</a></span>-->
<!--                                                    <div class="vendor">Betafpv.com</div>-->
                                                </td>
                                                <td class="price">
                                                    <?php if(empty($pl->url)){ ?>
                                                        <a href="<?php echo site_url()."/category/parts/info?id=".$pl->id; ?>" target="_new">详情</a>
                                                    <?php }else{ ?>
                                                        <span>¥<?php echo $pl->price; ?></span>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
<!--                                    <a href="#" class="total_vendors">Show stores (9)</a>-->
<!--                                    <div class="prices">-->
<!--                                        <div class="base_price">$298.96</div>-->
<!--                                        <div class="help" data-toggle="tooltip" data-placement="top" title="" data-original-title="Base price excludes batteries, props, receivers and misc parts."><i class="icon-help1"></i></div>-->
<!--                                        <div class="total_price">$396.42</div>-->
<!--                                    </div>-->
                                </div>
                            <?php } ?>

                            <?php if($geal_list){ ?>
                                <div id="components">
<!--                                    <h1>配置清单</h1>-->
                                    <section style="text-align: center;margin:10px 0;line-height: 32px;">
                                        <section style="display:inline-block;">
                                            <section style="margin-right:20px;"><section style="width:14px;height:14px;background-color:#c3c7c8;border-radius:50%;bordeR:solid 3px #fefefe;transform: rotatez(0deg);"></section><section style="margin-top:-7px;margin-left:7px;border-top:solid 2px #c3c7c8;border-left:solid 2px #c3c7c8;width:100%;height:40px;" data-width="100%"></section></section><section style="margin:-33px 25px;">
                                                <p style="letter-spacing: 2px;">装备推荐</p>
                                            </section><section style="margin-left:20px;">
                                                <section style="margin-bottom: -7px;margin-left: -7px;border-bottom:solid 2px #c3c7c8;border-right:solid 2px #c3c7c8;width:100%;height:40px;" data-width="100%">
                                                </section><section style="width:14px;height:14px;background-color:#c3c7c8;border-radius:50%;bordeR:solid 3px #fefefe;transform: rotatez(0deg);margin-left:auto;"></section></section></section></section>

                                    <table class="table table-striped table-hover">
                                        <tbody>
                                        <?php foreach ($geal_list as $gl) { ?>
                                            <tr data-type="" class="<?php if($gl->part_name!==''){echo 'first-tag';} ?>">
                                                <td class="tag"><h4><?php echo $gl->part_name; ?></h4></td>
                                                <td class="name">
                                                    <a href="<?php echo site_url()."/category/parts/info?id=".$gl->id; ?>" target="_new"><?php echo $gl->product_name; ?></a>
<!--                                                    <span class="matches"><a href="/part/47044">(11 builds)</a></span>-->
<!--                                                    <div class="vendor">Betafpv.com</div>-->
                                                </td>
                                                <td class="price">
                                                    <?php if(empty($gl->url)){ ?>
                                                        <a href="<?php echo site_url()."/category/parts/info?id=".$gl->id; ?>" target="_new">详情</a>
                                                    <?php }else{ ?>
                                                        <span>¥<?php echo $gl->price; ?></span>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
<!--                                    <a href="#" class="total_vendors">Show stores (9)</a>-->
<!--                                    <div class="prices">-->
<!--                                        <div class="base_price">$298.96</div>-->
<!--                                        <div class="help" data-toggle="tooltip" data-placement="top" title="" data-original-title="Base price excludes batteries, props, receivers and misc parts."><i class="icon-help1"></i></div>-->
<!--                                        <div class="total_price">$396.42</div>-->
<!--                                    </div>-->
                                </div>
                            <?php } ?>

							<?php
							//标签信息
							$detail_switch_tag = jiangqie_option('detail_switch_tag');
							if ($detail_switch_tag) : ?>
								<div class="content-tag mb-20">
									<div class="tag-list">
										<?php the_tags('', '', '') ?>
									</div>
								</div>
							<?php endif; ?>

							<?php
							//版权信息
							$detail_switch_copyright = jiangqie_option('detail_switch_copyright');
							if ($detail_switch_copyright) : ?>
								<div class="content-copy mb-20">
									<p><?php echo jiangqie_option('detail_copyright'); ?></p>
								</div>
							<?php endif; ?>

							<?php
							//点赞和打赏
							$detail_switch_thumbup = jiangqie_option('detail_switch_thumbup');
							$detail_switch_reward = jiangqie_option('detail_switch_reward');
							if ($detail_switch_thumbup || $detail_switch_reward) : ?>
								<div class="content-opt mb-20">
									<div class="content-opt-wap">
										<?php if ($detail_switch_thumbup) : ?>
											<div>
												<a href="javascript:;" data-action="jaingqie_thumbup" data-id="<?php the_ID(); ?>" class="btn-thumbup <?php if (isset($_COOKIE['jaingqie_thumbup_' . $post->ID])) echo ' done'; ?>">
													<img alt="" src="<?php echo get_stylesheet_directory_uri() . '/images/zan.png'; ?>" alt="">
													<?php $thumbup = get_post_meta($post->ID, 'jaingqie_thumbup', true); ?>
													<p>已有<cite class="count"><?php echo $thumbup ? $thumbup : '0'; ?></cite>人点赞</p>
												</a>
											</div>
										<?php endif; ?>
										<?php if ($detail_switch_reward) : ?>
											<div>
												<a href="javascript:;" class="btn-reward">
													<img alt="" src="<?php echo get_stylesheet_directory_uri() . '/images/shang.png'; ?>" alt="">
													<p>打赏一下作者</p>
												</a>
											</div>
										<?php endif; ?>
									</div>
								</div>
								<div id="reward-div" style="display: none;">
									<?php jiangqie_reward_image() ?>
								</div>
							<?php endif; ?>

						</div>

						<?php
						//猜你喜欢
						$detail_switch_recommend = jiangqie_option('detail_switch_recommend');
						if ($detail_switch_recommend) : ?>
							<h5 class="mb-20">猜你喜欢</h5>
							<div class="row d-flex flex-wrap mb-20">
								<?php
								$args = array(
									'post_status' => 'publish',
									'post__not_in' => [$post->ID],
									'ignore_sticky_posts' => 1,
									'orderby' => 'comment_date',
									'posts_per_page' => 8
								);
								$posttags = get_the_tags();
								if ($posttags) {
									$tags = '';
									foreach ($posttags as $tag) {
										$tags .= $tag->term_id . ',';
									}
									$args['tag__in'] = explode(',', $tags);
								}
								query_posts($args);
								while (have_posts()) {
									the_post();
									$thumbnail = jiangqie_thumbnail_src();
									if (empty($thumbnail)) {
										$thumbnail = get_stylesheet_directory_uri() . '/images/jiangqie.png';
									}
								?>
									<div class="column md-4 easy-item">
										<figure class="relative">
											<div>
												<a href="<?php the_permalink(); ?>">
													<img src="<?php echo site_url()."/wp-content/themes/jiangqie/images/image-loading.gif"; ?>" class="lazy" data-original='<?php echo $thumbnail; ?>' alt="<?php the_title(); ?>">
												</a>
											</div>
										</figure>
										<figcaption class="title">
											<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
										</figcaption>
									</div>
								<?php
								}
								wp_reset_query();
								?>
							</div>
						<?php endif; ?>

						<!-- 评论 -->
						<?php comments_template(); ?>

					</div>

				<?php else : ?>
					<div class="base-list search-list mb-20">
						<?php jiangqie_breadcrumbs(); ?>
						<div class="content-wrap">
							<div class="content-view mb-20">
								没有找到文章！
							</div>
						</div>
					</div>
				<?php endif; ?>

			</article>

			<!--侧边栏-->
			<?php //get_sidebar(); ?>
		</div>
	</div>
</div>

<!--components-->
<link rel='stylesheet' id='build-css'  href='<?php echo site_url(); ?>/wp-content/themes/jiangqie/css/mycomponents.css?ver=5.6' type='text/css' media='all' />
<!--lightGallery.js-->
<link rel='stylesheet' id='build-css'  href='<?php echo site_url(); ?>/wp-content/themes/jiangqie/css/mygallery.css?ver=5.6' type='text/css' media='all' />
<link rel='stylesheet' id='build-css'  href='<?php echo site_url(); ?>/wp-content/themes/jiangqie/css/lightgallery.css?ver=5.6' type='text/css' media='all' />
<script type='text/javascript' src='<?php echo site_url(); ?>/wp-content/themes/jiangqie/js/lightgallery.js?ver=0.3' id='lg-js'></script>
<script type='text/javascript' src='<?php echo site_url(); ?>/wp-content/themes/jiangqie/js/lg-thumbnail.js?ver=0.3' id='lg-thumbnail-js'></script>
<script type='text/javascript' src='<?php echo site_url(); ?>/wp-content/themes/jiangqie/js/lg-fullscreen.js?ver=0.3' id='lg-fullscreen-js'></script>
<!--lazyload.js-->
<script type='text/javascript' src='<?php echo site_url(); ?>/wp-content/themes/jiangqie/js/jquery.lazyload.min.js'></script>

<script type="text/javascript">
    var $ = jQuery.noConflict();//解除wordpress jquery限制

    $(document).ready(function() {
        //设置标题头偏移
        _offset1 = $("article").offset().top;
        _offset2 = $(".content-view").offset().top;
        _margin_top = _offset1 - _offset2;
        $("div.container-article").css("z-index", 10);
        $("div.container-article").css("margin-top", _margin_top + 20);
        $("#lightgallery").lightGallery();

        $('img.lazy').lazyload();
    });
</script>

<!-- test -->
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
<style type="text/css">
	#capture image{

	}
</style>
<img id="share">
<div id="capture" style="display: none;">
	<div class="image" style="opacity: 1; background-image: url(http://121.4.161.254/wp-content/uploads/2021/02/f_5145_MMjBflJrXknUEAsw54FRlr6HX.jpg);"><a href="http://1.15.100.180/kiss-apex-4s%e7%a9%bf%e8%b6%8a%e6%9c%ba.html" class="grid-link"><span class="act-title">KISS Apex 4s穿越机</span></a></div>
    <h4 style="color: #000; ">Hello world!</h4>

</div>

<script type="text/javascript">
	
$(document).ready(function(){
	html2canvas(document.querySelector("#capture"),{
		scale: 1,//缩放比例,默认为1
        allowTaint: true,//是否允许跨域图像污染画布
        useCORS: true,//是否尝试使用CORS从服务器加载图像
        width: '500',//画布的宽度
        height: '500',//画布的高度
        backgroundColor: '#000000',//画布的背景色，默认为透明
	}).then(canvas => {
	    // $("#share").attr("src", canvas.toDataURL());
	    //将canvas转为base64格式
        var imgUri = canvas.toDataURL("image/png");
        $("#share").attr("src", imgUri);
	});
});

</script>
<!-- test -->

<?php get_footer(); ?>
