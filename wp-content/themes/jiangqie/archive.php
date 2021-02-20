<?php get_header(); ?>
<!--主内容区-->
<div class="main-body mt-20">
	<div class="container">
		<div class="row d-flex flex-wrap">
			<!--主内容区-->
			<article class="column xs-12 sm-12 md-8 mb-10-xs mb-0-md">

				<div class="base-list article-list search-list mb-20">
					<?php jiangqie_breadcrumbs(); ?>
					<?php if (is_category()): ?>
						<h5 class="mb-10">
							<?php 
							$categories = get_the_category();
							$cat_name = $categories[0]->cat_name;
							$cat_link = get_category_link($categories[0]->cat_ID);
							echo '<a href="' . $cat_link . '">' . $cat_name . '</a>';
							?>
						</h5>
					<?php endif; ?>
					<div class="base-box">
						<!-- 文章列表 -->
					</div>
					
					<div class="spinner">
						<div class="rect1"></div>
						<div class="rect2"></div>
						<div class="rect3"></div>
						<div class="rect4"></div>
						<div class="rect5"></div>
					</div>
				</div>

                <style type="text/css">
                    .pagination{
                        margin: auto;
                        text-align: center;
                    }
                    .pagination ul{
                        display: inline-block;
                    }
                    .pagination ul li{
                        display: block;
                        float: left;
                        min-width: 25px;
                        padding: 0 5px;
                        height: 25px;
                        margin-right: 5px;
                        border: 1px solid #ccc;
                        border-radius: 3px;
                    }
                    .pagination ul li a{
                        display: block;
                        width: 100%;
                        height: 100%;
                        line-height: 25px;
                        color: #ccc;
                        text-align: center;
                    }
                    .pagination ul li:hover{
                        background-color: #f60;
                        cursor: pointer;
                        border: 1px solid #f60;
                    }
                    .pagination ul li:hover a {
                        color: white;
                    }
                </style>
                <div class="pagination">
                    <ul>
                        <?php for($i=8;$i<15;$i++){ ?>
                        <li><a href=""><?php echo $i; ?></a></li>
                        <?php } ?>
                    </ul>
                </div>

			</article>

			<!--侧边栏-->
			<?php get_sidebar(); ?>
		</div>
	</div>
</div>

<script type="text/javascript">
    // 初始化页码,从1开始
    var start = <?php echo isset($_GET['p']) ? $_GET['p'] : 1; ?>;
</script>

<?php get_footer(); ?>