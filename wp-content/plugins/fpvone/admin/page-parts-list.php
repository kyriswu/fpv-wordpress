<?php
global $wpdb;
$rows = $wpdb->get_results("select * from wp_posts");
var_dump($rows);die;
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
    <tr>
        <td>Januddddddddddddary</td>
        <td>测试文章</td>
        <td>2021</td>
        <td><?php echo ABSPATH; ?></td>
    </tr>
</table>


<script type="text/javascript">




</script>
</body>
</html>