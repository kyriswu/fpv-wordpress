<?php

var_dump($_POST);
global $wpdb;
if($_POST['type'] == 1){
    $sql = "select spider_fpv.*,wp_posts.post_title from spider_fpv left join wp_posts on spider_fpv.wp_posts_id = wp_posts.ID where wp_posts_id>0 order by create_time DESC";
    $fpvs = $wpdb->get_results($sql);
    var_dump($fpvs);
}elseif ($_POST['type'] == 1){
    $fpvs = $wpdb->get_results("select * from spider_fpv where wp_posts_id=0 order by create_time DESC");
}

?>
<!DOCTYPE html>
<html>
<head>
    <style type="text/css">
        table{
            border-collapse:collapse;
        }
        table tr th{
            text-align: center;
        }
        table tr th,td{
            border: 1px solid #000;
            padding: 5px;
        }
    </style>
</head>
<body>
<div class="wrap">
    <form name="search" method="POST" action="" enctype="" >
        <select name="type">
            <option value="1">已录入</option>
            <option value="2">未录入</option>
        </select>
        <input type="text" name="keyword" value="">
        <input type="submit" name="submit" value="查询">
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>链接</th>
            <th>日期</th>
            <th>图片数量</th>
            <th>配件数量</th>
            <th>操作</th>
        </tr>
        <?php foreach ($fpvs as $fpv) { ?>
        <tr>
            <td><?php echo $fpv->id; ?></td>
            <td><?php echo $fpv->url; ?></td>
            <td><?php echo $fpv->create_time; ?></td>
            <td><?php echo count(explode(',',$fpv->photos)) ?></td>
            <td><?php echo count(explode('@@@',$fpv->parts)) ?></td>
            <td><a href="/wp-admin/admin.php?page=edit-part&id=<?php echo $fpv->id; ?>">编辑</a></td>
        </tr>
        <?php } ?>
    </table>

    <ul>
        <li></li>
    </ul>
</div>


<script type="text/javascript">




</script>
</body>
</html>