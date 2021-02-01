<?php
global $wpdb;
$fpvs = $wpdb->get_results("select * from spider_fpv order by create_time DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title></title>
    <script src="https://cdn.bootcss.com/jquery/3.4.1/jquery.js"></script>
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

<table>
    <tr>
        <th>ID</th>
        <th>链接</th>
        <th>日期</th>
        <th>操作</th>
    </tr>
    <?php foreach ($fpvs as $fpv) { ?>
    <tr>
        <td><?php echo $fpv->id; ?></td>
        <td><?php echo $post->url; ?></td>
        <td><?php echo $post->create_time; ?></td>
        <td><a href="/wp-admin/admin.php?page=part-list&ID=<?php echo $post->ID; ?>">编辑</a></td>
    </tr>
    <?php } ?>
</table>


<script type="text/javascript">




</script>
</body>
</html>