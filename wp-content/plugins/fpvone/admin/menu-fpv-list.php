<?php
global $wpdb;
$posts = $wpdb->get_results("select * from wp_posts where post_type='post'");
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
        <th>缩略图</th>
        <th>标题</th>
        <th>日期</th>
        <th>操作</th>
    </tr>
    <?php foreach ($posts as $post) { ?>
    <tr>
        <td></td>
        <td><?php echo $post->post_title; ?></td>
        <td><?php echo $post->date; ?></td>
        <td><a href="/wp-admin/admin.php?page=part-list&ID=<?php echo $post->ID; ?>"></a>编辑</td>
    </tr>
    <?php } ?>
</table>


<script type="text/javascript">




</script>
</body>
</html>