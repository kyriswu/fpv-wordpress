<?php
if(!isset($_GET['id'])){
    echo "ID不能为空";
    die;
}
?>

<!DOCTYPE html>
<html>
<head>
    <style type="text/css">
        div#featured_img img{
            width: 100px;
            height: auto;
            float: left;
            margin-right: 10px;
        }
    </style>
</head>
<body>
<?php
$id = $_GET['id'];

global $wpdb;
$fpv = $wpdb->get_results("select * from spider_fpv where id=" . $id)[0];

$photos = explode(',',$fpv->photos);
?>

<div id="featured_img">
    <?php foreach ($photos as $photo) { ?>
    <img src="<?php echo $photo; ?>">
    <?php } ?>
    <span style="clear: both"></span>
</div>

<?php wp_editor( $fpv->content, 0, $settings = array() ); ?>


<script type="text/javascript">




</script>
</body>
</html>
