<?php get_header(); ?>

<div class="main-body mt-20">
	<div class="container">
		<div class="row d-flex flex-wrap">
			<!--主内容区-->
			<article class="column xs-12 sm-12 md-8 mb-10-xs mb-0-md">

				<div class="base-list search-list mb-20">
					<?php jiangqie_breadcrumbs(); ?>

					<?php if (have_posts()) : the_post();
						jiangqie_update_post_view_count();
					?>
						<div class="content-wrap">
							<div class="content-author mb-20">
								<h1><?php the_title(); ?></h1>
							</div>
							<div class="content-view mb-20">
                                <div class="mb-20">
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
								<?php the_content(); ?>
							</div>
						</div>
					<?php else : ?>
						<div class="content-wrap">
							<div class="content-view mb-20">
								没有找到文章！
							</div>
						</div>
					<?php endif; ?>

				</div>

			</article>

			<!--侧边栏-->
			<?php get_sidebar(); ?>
		</div>
	</div>
</div>

<!--markdown.css-->
<link rel='stylesheet' href='<?php echo site_url(); ?>/wp-content/themes/jiangqie/css/markdown.css?ver=5.6' type='text/css' media='all' />

<?php get_footer(); ?>