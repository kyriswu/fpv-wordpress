<?php get_header(); ?>

<div class="main-body mt-20">
	<div class="container">
		<div class="row d-flex flex-wrap">
			<!--主内容区-->
			<article class="column xs-12 sm-12 md-8 mb-10-xs mb-0-md">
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
                                $photos = explode(',', $wpdb->get_row("select photos from spider_fpv where wp_posts_id=" . get_the_ID() )->photos);
                            ?>
                            <div id='lightgallery'>
                                <?php
                                foreach ($photos as $photo) {
                                    ?>
                                    <a href='<?php echo site_url().$photo; ?>'>
                                        <img src='<?php echo site_url().$photo.".tiny.jpg"; ?>' />
                                    </a>
                                <?php } ?>
                            </div>

                            <?php
                            //配置清单
                                global $wpdb;
                                $parts = $wpdb->get_results("select parts.img,parts.origin_name,parts_type.type,parts.name as product_name,parts_type.name as part_name from fpv_parts 
                                                                    left join parts on parts.id=fpv_parts.parts_id
                                                                    left join parts_type on parts_type_id=parts_type.id
                                                                    where fpv_id=108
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
                                                <td class="tag" data-tag="<?php echo $pl->origin_name; ?>"><h4><?php echo $pl->part_name; ?></h4></td>
                                                <td class="name">
                                                    <a href="https://betafpv.com/products/beta95x-frame-kit?sca_ref=264510.QmnhODNHIA" target="_new"><?php echo $pl->product_name; ?></a>
<!--                                                    <span class="matches"><a href="/part/47044">(11 builds)</a></span>-->
<!--                                                    <div class="vendor">Betafpv.com</div>-->
                                                </td>
                                                <td class="price"><span>$9.99</span></td>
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
                                                <svg t="1612504048356" class="icon" viewBox="0 0 1024 1024" version="1.1" xmlns="http://www.w3.org/2000/svg" p-id="3711" width="32" height="32"><path d="M658.285714 512q0-60.571429-42.857143-103.428571t-103.428571-42.857143-103.428571 42.857143-42.857143 103.428571 42.857143 103.428571 103.428571 42.857143 103.428571-42.857143 42.857143-103.428571zm292.571429-62.285714l0 126.857143q0 6.857143-4.571429 13.142857t-11.428571 7.428571l-105.714286 16q-10.857143 30.857143-22.285714 52 20 28.571429 61.142857 78.857143 5.714286 6.857143 5.714286 14.285714t-5.142857 13.142857q-15.428571 21.142857-56.571429 61.714286t-53.714286 40.571429q-6.857143 0-14.857143-5.142857l-78.857143-61.714286q-25.142857 13.142857-52 21.714286-9.142857 77.714286-16.571429 106.285714-4 16-20.571429 16l-126.857143 0q-8 0-14-4.857143t-6.571429-12.285714l-16-105.142857q-28-9.142857-51.428571-21.142857l-80.571429 61.142857q-5.714286 5.142857-14.285714 5.142857-8 0-14.285714-6.285714-72-65.142857-94.285714-96-4-5.714286-4-13.142857 0-6.857143 4.571429-13.142857 8.571429-12 29.142857-38t30.857143-40.285714q-15.428571-28.571429-23.428571-56.571429l-104.571429-15.428571q-7.428571-1.142857-12-7.142857t-4.571429-13.428571l0-126.857143q0-6.857143 4.571429-13.142857t10.857143-7.428571l106.285714-16q8-26.285714 22.285714-52.571429-22.857143-32.571429-61.142857-78.857143-5.714286-6.857143-5.714286-13.714286 0-5.714286 5.142857-13.142857 14.857143-20.571429 56.285714-61.428571t54-40.857143q7.428571 0 14.857143 5.714286l78.857143 61.142857q25.142857-13.142857 52-21.714286 9.142857-77.714286 16.571429-106.285714 4-16 20.571429-16l126.857143 0q8 0 14 4.857143t6.571429 12.285714l16 105.142857q28 9.142857 51.428571 21.142857l81.142857-61.142857q5.142857-5.142857 13.714286-5.142857 7.428571 0 14.285714 5.714286 73.714286 68 94.285714 97.142857 4 4.571429 4 12.571429 0 6.857143-4.571429 13.142857-8.571429 12-29.142857 38t-30.857143 40.285714q14.857143 28.571429 23.428571 56l104.571429 16q7.428571 1.142857 12 7.142857t4.571429 13.428571z" p-id="3712" fill="#8a8a8a"></path></svg>

                                            </section><section style="margin-left:20px;">
                                                <section style="margin-bottom: -7px;margin-left: -7px;border-bottom:solid 2px #c3c7c8;border-right:solid 2px #c3c7c8;width:100%;height:40px;" data-width="100%">
                                                </section><section style="width:14px;height:14px;background-color:#c3c7c8;border-radius:50%;bordeR:solid 3px #fefefe;transform: rotatez(0deg);margin-left:auto;"></section></section></section></section>

                                    <table class="table table-striped table-hover">
                                        <tbody>
                                        <?php foreach ($geal_list as $gl) { ?>
                                            <tr data-type="" class="<?php if($gl->part_name!==''){echo 'first-tag';} ?>">
                                                <td class="tag" data-tag="<?php echo $gl->origin_name; ?>"><h4><?php echo $gl->part_name; ?></h4></td>
                                                <td class="name">
                                                    <a href="https://betafpv.com/products/beta95x-frame-kit?sca_ref=264510.QmnhODNHIA" target="_new"><?php echo $gl->product_name; ?></a>
<!--                                                    <span class="matches"><a href="/part/47044">(11 builds)</a></span>-->
<!--                                                    <div class="vendor">Betafpv.com</div>-->
                                                </td>
                                                <td class="price"><span>$9.99</span></td>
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

<!--							--><?php
//							//上一篇 下一篇
//							$detail_switch_pre_next = jiangqie_option('detail_switch_pre_next');
//							if ($detail_switch_pre_next) : ?>
<!--								<div class="content-nav row d-flex flex-wrap mb-20">-->
<!--									<div class="content-block column md-6">-->
<!--										<h6>-->
<!--											--><?php //if (get_previous_post()) {
//												previous_post_link('%link', '上一篇');
//											} else {
//												echo "没有了";
//											} ?>
<!--										</h6>-->
<!--										<p>-->
<!--											--><?php //if (get_previous_post()) {
//												previous_post_link('%link');
//											} else {
//												echo "没有了";
//											} ?>
<!--										</p>-->
<!--									</div>-->
<!--									<div class="content-block column md-6">-->
<!--										<h6>-->
<!--											--><?php //if (get_next_post()) {
//												next_post_link('%link', '下一篇');
//											} else {
//												echo "没有了";
//											} ?>
<!--										</h6>-->
<!--										<p>-->
<!--											--><?php //if (get_next_post()) {
//												next_post_link('%link');
//											} else {
//												echo "没有了";
//											} ?>
<!--										</p>-->
<!--									</div>-->
<!--								</div>-->
<!--							--><?php //endif; ?>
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
									'posts_per_page' => 3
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
													<img src="<?php echo $thumbnail; ?>" alt="<?php the_title(); ?>">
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
			<?php get_sidebar(); ?>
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

<script type="text/javascript">
    var $ = jQuery.noConflict();
    $(document).ready(function() {
        $("#lightgallery").lightGallery();
    });
</script>

<?php get_footer(); ?>
