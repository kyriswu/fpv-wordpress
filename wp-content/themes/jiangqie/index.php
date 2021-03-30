<?php get_header(); ?>
<style>
    .read-more a{
        text-align: center;
        display: block;
        line-height: 50px;
        border: 1px solid #eee;
        background-color: #fb7217;
        color: white;
        font-size: 18px;
        font-family: "Lantinghei SC", "Open Sans", Arial, "Hiragino Sans GB", "Microsoft YaHei", "微软雅黑", "STHeiti", "WenQuanYi Micro Hei", SimSun, sans-serif;
        font-weight: 300;
    }

    #app{
        padding-bottom: 20px;
    }
    .item-title{
        font-size: 15px;
        color: #353535;
        position: absolute;
        left: 10px;
        top: 10px;
    }
    .item-label{
        font-size: 10px;
        color: #525252;
        position: absolute;
        left: 10px;
        top: 32px;
    }
    .item-img{
        width: 60px;
        height: 60px;
        position: absolute;
        right: -5px;
        bottom: 0px
    }
</style>

<!--主内容区-->
<div class="main-body mt-20">
	<div class="container">
		<div class="row d-flex flex-wrap">
			<!--主内容区-->
			<article class="column xs-12 sm-12 md-8 mb-10-xs mb-0-md">
				<!--大图区-->
				<div class="row d-flex flex-wrap mb-20-xs mb-0-md">

					<!--幻灯片-->
					<?php $home_slide = jiangqie_option('home_slide');
					if (is_array($home_slide)) : ?>
						<div class="column xs-12 sm-12 md-12 mb-20-xs mb-0-md">
							<div class="lb-box" id="lb-1">
								<!-- 轮播内容 -->
								<div class="lb-content">
									<?php foreach ($home_slide as $slide) : ?>
										<div class="lb-item active">
											<a href="<?php echo $slide['url'] ?>" target="_blank">
												<img src="<?php echo is_open_cos() ? replace_cos_url($slide['image']['url']) : $slide['image']['url'] ?>" alt="picture loss">
												<div>
													<h2><?php echo $slide['title'] ?></h2>
												</div>
											</a>
										</div>
									<?php endforeach; ?>
								</div>
								<!-- 轮播标志 -->
								<ol class="lb-sign">
									<?php for ($i = 1; $i <= count($home_slide); $i++) :
										if ($i == 1) echo '<li class="active">' . $i . '</li>';
										else echo '<li>' . $i . '</li>';
									endfor; ?>
								</ol>
								<!-- 轮播控件 -->
								<div class="lb-ctrl left">＜</div>
								<div class="lb-ctrl right">＞</div>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<?php $home_post_recommend = home_post_recommend();
				if ($home_post_recommend) : ?>
					<div class="base-list mb-20">
						<h5 class="mb-20">精选文章</h5>
						<div class="row d-flex flex-wrap mb-0-md">
							<!--横向图文列表-->
							<?php foreach ($home_post_recommend as $post) : ?>
								<div class="column md-4 easy-item">
									<figure class="relative">
										<div>
											<a href="<?php echo get_permalink($post['id']) ?>">
												<img alt="" src="<?php echo $post['thumbnail'] ?>" alt="">
											</a>
										</div>
									</figure>
									<figcaption class="title">
										<h3><a href="<?php echo get_permalink($post['id']) ?>"><?php echo $post['title'] ?></a></h3>
									</figcaption>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

                <div id="app">
                    <van-button color="linear-gradient(to right, #bdf9d547, #75b9f5)" style="width: 148px;height: 70px;box-shadow:0 3px 8px grey;">
                        <p class="item-title">我要晒机</p>
                        <p class="item-label">比比谁的机最美</p>
                        <img class="item-img" src="<?php echo get_stylesheet_directory_uri() . '/images/handsup.png'; ?>">
                    </van-button>
                    <van-button color="linear-gradient(to right, #f7def9, #f5757b)" style="width: 148px;height: 70px;box-shadow:0 3px 8px grey;">
                        <p class="item-title">创建清单</p>
                        <p class="item-label">一键生成配置清单</p>
                        <img class="item-img" src="<?php echo get_stylesheet_directory_uri() . '/images/create-list.png'; ?>">
                    </van-button>
                </div>

				<!--列表tab-->
				<div class="article-list mb-20">
					<div class="tab_nav-wraper">
						<h1>文章</h1>

						<ul class="tab_nav">
							<li class="tab-nav-li tabNav_active">
								<text>最新</text>
							</li>
							<?php $categories = jiangqie_nav_catsegories();
							foreach ($categories as $cat) : ?>
								<li class="tab-nav-li" data-catid="<?php echo $cat->term_id; ?>">
									<text><?php echo  $cat->name; ?></text>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>

					<!--列表面板区-->
					<ul class="tab_box">
						<li class="tabBox_active">
							<!-- 文章列表 -->
						</li>
					</ul>

					<div class="spinner">
						<div class="rect1"></div>
						<div class="rect2"></div>
						<div class="rect3"></div>
						<div class="rect4"></div>
						<div class="rect5"></div>
					</div>
				</div>
                <div class="read-more"><a href="<?php site_url(); ?>?cat=7">查看更多👉</a></div>

			</article>

			<!--侧边栏-->
			<?php get_sidebar(); ?>
		</div>
	</div>
</div>
    <!-- 引入样式文件 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vant@2.12/lib/index.css" />

    <!-- 引入 Vue 和 Vant 的 JS 文件 -->
    <script src="https://cdn.jsdelivr.net/npm/vue@2.6/dist/vue.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vant@2.12/lib/vant.min.js"></script>

    <script>
        // 在 #app 标签下渲染一个按钮组件
        new Vue({
            el: '#app',
            // template: '<van-button>按钮</van-button>',
        });

        // 调用函数组件，弹出一个 Toast
        // vant.Toast('提示');

        // 通过 CDN 引入时不会自动注册 Lazyload 组件
        // 可以通过下面的方式手动注册
        // Vue.use(vant.Lazyload);
    </script>

<?php get_footer(); ?>