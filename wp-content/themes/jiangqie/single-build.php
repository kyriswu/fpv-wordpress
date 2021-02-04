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
                                $photos = explode(',', $wpdb->get_row("select photos from spider_fpv where wp_posts_id=" . get_the_ID() )->photos);
                            ?>
                            <div id="components">
                                <h1>配置清单</h1>
                                <table class="table table-striped table-hover">
                                    <tbody><tr data-type="" class="first-tag">
                                        <td class="tag" data-tag="frame"><h4>Frame</h4></td>
                                        <td class="name"><a href="https://betafpv.com/products/beta95x-frame-kit?sca_ref=264510.QmnhODNHIA" target="_new">Beta95X Frame Kit</a>
                                            <span class="matches"><a href="/part/47044">(11 builds)</a></span>
                                            <div class="vendor">Betafpv.com</div>
                                        </td>
                                        <td class="price"><span>$9.99</span></td>
                                    </tr>
                                    <tr data-type="">
                                        <td class="tag" data-tag="frame"><h4 style="display: none;">Frame</h4></td>
                                        <td class="name"><a href="https://betafpv.com/products/beta95x-v2-pusher-kit?sca_ref=264510.QmnhODNHIA" target="_new">Beta95X V2 Pusher Kit</a>
                                            <div class="vendor">Betafpv.com</div>
                                        </td>
                                        <td class="price"><span>$14.99</span></td>
                                    </tr>
                                    <!-- <tr data-type="" class="first-tag">
                                        <td class="tag" data-tag="fc"><h4>Flight Controller</h4></td>
                                        <td class="name"><a href="http://www.amazon.com/gp/product/B07MYZT48D?tag=rotor-builds-20" target="_new">BETAFPV Upgraded F405 V2 FC 4S Brushless Flight Controller and BLHeli_32 16A ESC OSD Smart Audio No Receiver with XT30 Cable for</a>
                                        <div class="vendor">Amazon.com</div>
                                        </td>
                                        <td class="price"><span>$69.99</span></td>
                                    </tr> -->
                                    <tr data-type="" class="first-tag">
                                        <td class="tag" data-tag="motor"><h4>Motors</h4></td>
                                        <td class="name"><a href="https://www.getfpv.com/betafpv-1106-4500kv-brushless-motors-4pcs.html?cmid=eHZ3Y2tBWGYrQWM9&amp;afid=SFc4Rjd5cy94UVE9&amp;ats=MHdCRmxYZDBCeHc9" target="_new">BETAFPV 1106 4500KV Brushless Motors (4pcs）</a>
                                            <div class="vendor">Getfpv.com</div>
                                        </td>
                                        <td class="price"><span>$44.99</span></td>
                                    </tr>
                                    <tr data-type="" class="first-tag">
                                        <td class="tag" data-tag="prop"><h4>Propellers</h4></td>
                                        <td class="name"><a href="https://betafpv.com/products/gemfan-d63-3-blade-propellers-1-5mm-shaft?sca_ref=264510.QmnhODNHIA" target="_new">Gemfan D63 3-Blade Propellers 1.5mm Shaft</a>
                                            <div class="vendor">Betafpv.com</div>
                                        </td>
                                        <td class="price"><span>$2.50</span></td>
                                    </tr>
                                    <tr data-type="" class="first-tag">
                                        <td class="tag" data-tag="fpvcamera"><h4>FPV Camera</h4></td>
                                        <td class="name"><a href="https://betafpv.com/products/caddx-vista-compatible-with-dji-digital-fpv-system?sca_ref=264510.QmnhODNHIA" target="_new">Caddx Vista Digital HD System for DJI HD FPV</a>
                                            <span class="matches"><a href="/part/52777">(2 builds)</a></span>
                                            <div class="vendor">Betafpv.com</div>
                                        </td>
                                        <td class="price"><span>$159.00</span></td>
                                    </tr>
                                    <tr data-type="" class="first-tag">
                                        <td class="tag" data-tag="rx"><h4>Receiver</h4></td>
                                        <td class="name"><a href="https://www.airbladeuav.com/products/team-blacksheep-tbs-crossfire-nano-receiver-se?ref=6" target="_new">Team BlackSheep TBS Crossfire Nano Receiver (SE)</a>
                                            <span class="matches"><a href="/part/23299">(382 builds)</a></span>
                                            <div class="vendor">Airbladeuav.com</div>
                                        </td>
                                        <td class="price"><span>$29.99</span></td>
                                    </tr>
                                    <tr data-type="" class="first-tag">
                                        <td class="tag" data-tag="battery"><h4>Batteries</h4></td>
                                        <td class="name"><a href="https://betafpv.com/products/450mah-4s-75c-lipo-battery?sca_ref=264510.QmnhODNHIA" target="_new">450mAh 4S 75C Lipo Battery (2PCS)</a>
                                            <span class="matches"><a href="/part/45577">(5 builds)</a></span>
                                            <div class="vendor">Betafpv.com</div>
                                        </td>
                                        <td class="price"><span>$29.99</span></td>
                                    </tr>
                                    <tr data-type="">
                                        <td class="tag" data-tag="battery"><h4 style="display: none;">Batteries</h4></td>
                                        <td class="name"><a href="https://www.airbladeuav.com/products/gnb-550mah-4s-14-8v-80c-160c-xt30?ref=6" target="_new">GNB 550 mAh 4S 14.8V 80C/160C XT30</a>
                                            <span class="matches"><a href="/part/44774">(4 builds)</a></span>
                                            <div class="vendor">Airbladeuav.com</div>
                                        </td>
                                        <td class="price"><span>$15.49</span></td>
                                    </tr>


                                    <tr data-type="" class="first-tag">
                                        <td class="tag" data-tag="3d"><h4>3D Printed</h4></td>
                                        <td class="name"><a href="https://themakerboyz.com/products/beta95x-3d-printed-parts" target="_new">BETA95X 3D printed parts</a>
                                            <div class="vendor">Themakerboyz.com</div>
                                        </td>
                                        <td class="price"><span>$16.00</span></td>
                                    </tr>
                                    <tr data-type="">
                                        <td class="tag" data-tag="3d"><h4 style="display: none;">3D Printed</h4></td>
                                        <td class="name"><a href="https://pyrodrone.com/products/lens-protector-for-dji-fpv-camera-black" target="_new">Lens Protector for DJI FPV Camera (Black)</a>
                                            <div class="vendor">Pyrodrone.com</div>
                                        </td>
                                        <td class="price"><span>$1.99</span></td>
                                    </tr>
                                    <tr data-type="">
                                        <td class="tag" data-tag="3d"><h4 style="display: none;">3D Printed</h4></td>
                                        <td class="name"><a href="https://themakerboyz.com/products/betafpv-95x-3d-parts" target="_new">BETAFPV  95X V2  3D parts</a>
                                            <div class="vendor">Themakerboyz.com</div>
                                        </td>
                                        <td class="price"><span>$1.50</span></td>
                                    </tr>
                                    <tr data-type="">
                                        <td class="tag" data-tag="3d"><h4 style="display: none;">3D Printed</h4></td>
                                        <td class="name"><a href="https://www.thingiverse.com/thing:4204677" target="_new">DJI HD FPV Camera Lens Protector by Painless360</a>
                                            <div class="vendor">Thingiverse.com</div>
                                        </td>
                                        <td class="price"><span>See Site</span></td>
                                    </tr>
                                    <tr data-type="">
                                        <td class="tag" data-tag="3d"><h4 style="display: none;">3D Printed</h4></td>
                                        <td class="name"><a href="https://www.thingiverse.com/thing:4612921" target="_new">Beta95X V2 Bottom Plate by marcnetic</a>
                                            <div class="vendor">Thingiverse.com</div>
                                        </td>
                                        <td class="price"><span>See Site</span></td>
                                    </tr>
                                    </tbody></table>
                                <a href="#" class="total_vendors">Show stores (9)</a>
                                <div class="prices">
                                    <div class="base_price">$298.96</div>
                                    <div class="help" data-toggle="tooltip" data-placement="top" title="" data-original-title="Base price excludes batteries, props, receivers and misc parts."><i class="icon-help1"></i></div>
                                    <div class="total_price">$396.42</div>
                                </div>
                            </div>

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
