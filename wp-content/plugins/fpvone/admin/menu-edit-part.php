<?php
if(!isset($_GET['id'])){
    echo "ID不能为空";
    die;
}

$id = $_GET['id'];

global $wpdb;
$fpv = $wpdb->get_results("select * from spider_fpv where id=" . $id)[0];

?>

<?php wp_editor( $fpv->content, 0, $settings = array() ); ?>
