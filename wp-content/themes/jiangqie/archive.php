<?php get_header(); wp_dequeue_script("jq-index-script"); ?>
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

<script type="javascript">
    jQuery(document).ready(function ($) {

        var gCatId = '';
        var start = 1;//从第一页开始
        var loading = false;
        var nomore = false;

        function loadPosts() {
            if (nomore) {
                return;
            }

            if (loading) {
                return;
            }
            loading = true;
            $('.spinner').show();

            $.post("/wp-admin/admin-ajax.php",
                {
                    action: 'ajax_load_posts',
                    cat: gCatId,
                    start: start
                },
                function (posts, status) {
                console.log(posts);
                    nomore = posts.length < 10;

                    // console.log(posts);
                    // console.log($('.post-div').length);
                    // alert("Data: " + data + "\nStatus: " + status);
                    let tabbox = $('.tabBox_active');

                    for (let i = 0; i < posts.length; i++) {
                        let post = posts[i];
                        let element = '';
                        if (post.thumbnail ) {
                            element += '<div class="post-div simple-item simple-left-side">'
                            element += '<div class="simple-img simple-left-img">'
                            element += '<a href="' + post.link + '" title="' + post.cat_name + '">'
                            element += '<strong>' + post.cat_name + '</strong>'
                            element += '<img alt="" src="' + post.thumbnail + '" />'
                            element += '</a>'
                            element += '</div>'
                            element += '<div class="simple-content">'
                            element += '<h2>'

                            if (post.stick) {
                                element += '<strong>置顶</strong>'
                            }

                            element += '<a href="' + post.link + '" title="">' + post.title + '</a>'
                            element += '</h2>'
                            element += '<p><a href="' + post.link + '" title="">' + post.excerpt + '</a></p>'
                            element += '<p class="simple-info">'

                            if (post.author_avatar != '' || post.author_name != '') {
                                element += '<a href="' + post.author_link + '" title="' + post.author_name + '">'

                                if (post.author_avatar != '') {
                                    element += post.author_avatar
                                }

                                if (post.author_name != '') {
                                    element += '<em>' + post.author_name + '</em>'
                                }

                                element += '</a> · '
                            }

                            if (post.views_count != '') {
                                element += '<cite>浏览 ' + post.views_count + '</cite> · '
                            }

                            if (post.thumbup_count != '') {
                                element += '<cite>点赞 ' + post.thumbup_count + '</cite> · '
                            }

                            if (post.comment_count != '') {
                                element += '<cite>评论 ' + post.comment_count + '</cite> · '
                            }

                            element += '<cite>' + post.time + '</cite>'

                            element += '</p></div></div>'
                        } else {
                            element += '<div class="post-div simple-item">'
                            element += '<div class="simple-content">'
                            element += '<h2>'

                            if (post.stick) {
                                element += '<strong>置顶</strong>'
                            }

                            element += '<a href="' + post.link + '" title="">' + post.title + '</a>'
                            element += '</h2>'
                            element += '<p><a href="' + post.link + '" title="">' + post.excerpt + '</a></p>'
                            element += '<p class="simple-info">'

                            if (post.author_avatar != '' || post.author_name != '') {
                                element += '<a href="' + post.author_link + '" title="' + post.author_name + '">'

                                if (post.author_avatar != '') {
                                    element += post.author_avatar
                                }

                                if (post.author_name != '') {
                                    element += '<em>' + post.author_name + '</em>'
                                }

                                element += '</a> · '
                            }

                            if (post.views_count != '') {
                                element += '<cite>浏览 ' + post.views_count + '</cite> · '
                            }

                            if (post.thumbup_count != '') {
                                element += '<cite>点赞 ' + post.thumbup_count + '</cite> · '
                            }

                            if (post.comment_count != '') {
                                element += '<cite>评论 ' + post.comment_count + '</cite> · '
                            }

                            element += '<cite>' + post.time + '</cite>'

                            element += '</p></div></div>'
                        }

                        tabbox.append(element);
                    }

                    loading = false;
                    $('.spinner').hide();
                });
        }

        loadPosts();

        let tabNavs = $('.tab_nav>li');
        let tabActive = $(".tabNav_active");
        tabNavs.mouseenter(function () {
            $(".tabNav_active").removeClass('tabNav_active');
            $(this).addClass('tabNav_active');
        });

        tabNavs.mouseleave(function () {
            $(this).removeClass('tabNav_active');
            tabActive.addClass('tabNav_active');
        });

        tabNavs.click(function () {
            $(".tabNav_active").removeClass('tabNav_active');
            $(this).addClass('tabNav_active');
            tabActive = $(this);

            nomore = false;
            $('.tabBox_active').empty();
            gCatId = $(this).data('catid');
            loadPosts();
        });

        $(window).scroll(function (event) {
            if ($(this).scrollTop() + $(window).height() + 200 > $(document).height()) {
                // load data
                //loadPosts();//暂时禁用（首页）下拉加载，然后提示查看更多
            }
        });

    });
</script>

<?php get_footer(); ?>