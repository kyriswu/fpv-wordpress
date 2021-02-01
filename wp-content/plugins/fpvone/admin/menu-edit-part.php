<?php
if(!isset($_GET['ID'])){
    echo "ID不能为空";
    die;
}

$ID = $_GET['ID'];

global $wpdb;
$posts = $wpdb->get_results("select * from wp_posts where ID=" . $_GET['ID'])[0];

?>

<?php wp_editor( $posts->post_content, 0, $settings = array() ); ?>
