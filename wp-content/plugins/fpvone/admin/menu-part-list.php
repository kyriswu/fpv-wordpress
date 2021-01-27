详细配置页
<?php
global $wpdb;
$posts = $wpdb->get_results("select * from wp_posts where ID=" + $_GET['ID'])[0];
var_dump($posts);die;
?>

<?php wp_editor( $posts->post_content, 1, $settings = array() ); ?>
