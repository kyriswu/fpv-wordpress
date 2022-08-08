<!--页脚-->
<footer>
	<!--页脚图标链接-->
	<div class="container ta-c pb-30 main-footer-links">
		<?php $footer_icons = jiangqie_option('footer_icons');
		foreach ($footer_icons as $icon) : ?>
			<a style="color: white;" href="<?php echo $icon['url'] ?>" title="" target="_blank">
				<img src="<?php echo is_open_cos() ? replace_cos_url($icon['image']['url']) : $icon['image']['url'] ?>" width="50" height="50" />
			</a>
		<?php endforeach; ?>
	</div>
	<div class="container ta-c main-footer">
		<!--页脚分栏-->
		<div class="row d-flex flex-wrap">
			<!--关于我们-->
			<div class="column xs-12 sm-6 md-4 pt-30 pb-30">
				<h3 class="mb-30">关于我们</h3>
				<?php echo jiangqie_option('footer_about'); ?>
			</div>
			<!--页脚导航-->
			<div class="column xs-12 sm-6 md-4 pt-30 pb-30 footer-nav">
				<h3 class="mb-30">快速导航</h3>
				<?php $footer_nav = jiangqie_option('footer_nav');
				if (is_array($footer_nav)) :
					foreach ($footer_nav as $nav) :
						echo '<p><a href="' . $nav['url'] . '" title="' . $nav['title'] . '">' . $nav['title'] . '</a></p>';
					endforeach;
				endif; ?>
			</div>
			<!--页脚资讯列表-->
			<div class="column xs-12 md-4 hidden-mdw pt-30 pb-30">
				<h3 class="mb-30">热门推荐</h3>
				<?php $footer_hot_recommend = footer_hot_recommend();
				if ($footer_hot_recommend) :
					foreach ($footer_hot_recommend as $post) : ?>
						<p><a href="<?php echo get_permalink($post['id']) ?>" title="<?php echo $post['title'] ?>"><?php echo $post['title'] ?></a></p>
					<?php endforeach;
				endif;
				?>
			</div>
		</div>
	</div>
	<!--页脚版权-->
	<div class="container ta-c pt-40 main-footer-copyinfo">
		<?php echo jiangqie_option('footer_copyright'); ?>
	</div>
</footer>

<?php wp_footer(); ?>

<!--<div id="toTop">-->
<!--    <img src="--><?php //echo get_stylesheet_directory_uri() . '/images/toTop.png'; ?><!--">-->
<!--</div>-->

<!--百度统计-->
<script>
    var _hmt = _hmt || [];
    (function() {
        var hm = document.createElement("script");
        hm.src = "https://hm.baidu.com/hm.js?e759b911ced86c2f246010de7ebbc706";
        var s = document.getElementsByTagName("script")[0];
        s.parentNode.insertBefore(hm, s);
    })();
</script>

<!-- google统计 Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-8L1HRY0BD5"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-8L1HRY0BD5');
</script>

<!-- 站长统计 -->
<script>
    (function(){
        var bp = document.createElement('script');
        var curProtocol = window.location.protocol.split(':')[0];
        if (curProtocol === 'https') {
            bp.src = 'https://zz.bdstatic.com/linksubmit/push.js';
        }
        else {
            bp.src = 'http://push.zhanzhang.baidu.com/push.js';
        }
        var s = document.getElementsByTagName("script")[0];
        s.parentNode.insertBefore(bp, s);
    })();
</script>


</body>

</html>