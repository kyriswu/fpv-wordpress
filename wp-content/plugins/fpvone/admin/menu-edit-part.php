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

<div class="wrap">
    <h1 class="wp-heading-inline">缩略图</h1>
    <div id="featured_img">
        <?php foreach ($photos as $photo) { ?>
<!--            <img src="--><?php //echo $photo; ?><!--">-->
        <?php } ?>
        <div style="clear: both"></div>
    </div>
    <h1 class="wp-heading-inline">正文</h1>
    <?php wp_editor( $fpv->content, 0, $settings = array() ); ?>
    <h1 class="wp-heading-inline">配件</h1>

</div>


<script type="text/javascript">

</script>
</body>
</html>










<html>
<head>
    <title></title>
    <script src="https://cdn.bootcss.com/jquery/3.4.1/jquery.js"></script>
    <script src="lightgallery.js"></script>
    <script src="lg-fullscreen.js"></script>
    <script src="lg-thumbnail.js"></script>
    <link rel="stylesheet" type="text/css" href="lightgallery.css">
    <style type="text/css">
        *{
            -webkit-box-sizing: border-box;
        }
        table{
            border-collapse:collapse;
        }
        table tr th{
            text-align: center;
        }
        table tr th,td{
            border: 1px solid #000;
            padding: 3px;

        }


        div#lightgallery{
            overflow:hidden;
            display: -webkit-box;
            display: -webkit-flex;
            display: -moz-flex;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-direction: normal;
            -webkit-box-orient: horizontal;
            -webkit-flex-direction: row;
            -moz-flex-direction: row;
            -ms-flex-direction: row;
            flex-direction: row;
            -webkit-flex-wrap: wrap;
            -moz-flex-wrap: wrap;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
            -webkit-box-pack: start;
            -ms-flex-pack: start;
            -webkit-justify-content: flex-start;
            -moz-justify-content: flex-start;
            justify-content: flex-start;
        }

        div#lightgallery a{
            -webkit-box-flex: 0;
            -webkit-flex: 0 0 33.3%;
            -moz-box-flex: 0;
            -moz-flex: 0 0 33.3%;
            -ms-flex: 0 0 33.3%;
            flex: 0 0 33.3%;
            max-width: 33.3%;
            padding: 0px 10px 0 0;
            margin-bottom: 10px;
            position: relative;
        }

        div#lightgallery a:hover{
            opacity: 1
        }

        div#lightgallery a:hover:after{
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            right: 10px;
            left: 0px;
            background-color: rgba(0, 0, 0, 0.3);
            z-index: 2
        }


        div#lightgallery a img{
            width: 100%;
            height: auto
        }

        @media (max-width: 700px) {
            div#lightgallery a{
                -webkit-box-flex: 0;
                -webkit-flex: 0 0 50%;
                -moz-box-flex: 0;
                -moz-flex: 0 0 50%;
                -ms-flex: 0 0 50%;
                flex: 0 0 50%;
                max-width: 50%
            }
        }

        @media (max-width: 450px) {
            div#lightgallery a{
                -webkit-box-flex: 0;
                -webkit-flex: 0 0 100%;
                -moz-box-flex: 0;
                -moz-flex: 0 0 100%;
                -ms-flex: 0 0 100%;
                flex: 0 0 100%;
                max-width: 100%
            }
        }

        @media screen and (max-width: 650px) {
            div#lightgallery a img{
                width: 100%
            }
        }
    </style>
</head>
<body>

    <div id='lightgallery'><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_PlnujklRJtbuKxurvWByvRXVB.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_PlnujklRJtbuKxurvWByvRXVB.jpg' /></a><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_fK9iSUdGb6ZdVfS9q60KgUuEf.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_fK9iSUdGb6ZdVfS9q60KgUuEf.jpg' /></a><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_2E8gVvgEivyBPboP4qQ8JbfD6.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_2E8gVvgEivyBPboP4qQ8JbfD6.jpg' /></a><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_bTKdztXKUZGci7br2USzPFuAj.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_bTKdztXKUZGci7br2USzPFuAj.jpg' /></a><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_GjsZVBXSyDgJCDknws138N9wQ.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_GjsZVBXSyDgJCDknws138N9wQ.jpg' /></a><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_f2gIRPvWHJQ85KDTQ74SewksV.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_f2gIRPvWHJQ85KDTQ74SewksV.jpg' /></a><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_xJ9BVvE7sBZuACiBHXReOrlzH.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_xJ9BVvE7sBZuACiBHXReOrlzH.jpg' /></a><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_mclQrjaWrsG1zwbDMuBjDoDPB.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_mclQrjaWrsG1zwbDMuBjDoDPB.jpg' /></a><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_Ec4rohkx0UDIcrhdLrXyaaXLp.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_Ec4rohkx0UDIcrhdLrXyaaXLp.jpg' /></a><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_6udn9CRRCK1pPkup4Gps8XL6d.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_6udn9CRRCK1pPkup4Gps8XL6d.jpg' /></a><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_Zpi4f07JHF3MC43JtYGXUBuAc.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_Zpi4f07JHF3MC43JtYGXUBuAc.jpg' /></a><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_WDhy8GgngfP40IYYeOfVoap4w.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_WDhy8GgngfP40IYYeOfVoap4w.jpg' /></a><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_AOAkagSV1hlKUEPAMMVC0WAtG.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_AOAkagSV1hlKUEPAMMVC0WAtG.jpg' /></a><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_ayBXdo2pO97VFhgv6AjR9wyOS.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_ayBXdo2pO97VFhgv6AjR9wyOS.jpg' /></a><a href='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_5U9fouqhG6DrXJyWEjmX6yorK.jpg'><img src='https://rotorbuilds.com/image.php?w=3000&url=/pictures/f_1_5U9fouqhG6DrXJyWEjmX6yorK.jpg' /></a></div>

<h3>封面图</h3>
<input id="thumbnail" type="text" name="thumbnail"><button id="thumbnail-btn">确定</button>

<h3>配置清单</h3>
<table>
    <tr>
        <th>原始类型名</th>
        <th>类型名</th>
        <th>原始名称</th>
        <th>名称</th>
        <th>图片链接</th>
        <th>淘宝链接</th>
        <th>价格</th>
        <th>操作</th>
    </tr>
    <tr>
        <td>Frame</td>
        <td>
            <select>
               <option value ="volvo">Volvo</option>
               <option value ="saab">Saab</option>
               <option value="opel">Opel</option>
               <option value="audi">Audi</option>
            </select>
        </td>
        <td><a href="https://betafpv.com/products/beta95x-v2-pusher-kit?sca_ref=264510.QmnhODNHIA" target="_blank">BETAFPV Upgraded F405 V2 FC 4S Brushless Flight Controller and BLHeli_32 16A ESC OSD Smart Audio No Receiver with XT30 Cable for</a></td>
        <td><input type="text" name="name"></td>
        <td><input type="text" name="img"></td>
        <td><input type="text" name="url" placeholder="（选填）"></td>
        <td><input type="text" name="price" placeholder="（选填）"></td>
        <td><BUTTON>确定</BUTTON></td>
    </tr>
</table>


<script type="text/javascript">

    $(document).ready(function(){

        $("#lightgallery").lightGallery(); 


        $("#thumbnail-btn").click(function(){
            $.ajax({
                url:"http://121.4.161.254/wp-json/wp/v2/media",
                type:"post",
                dataType:'json',
                beforeSend: function(xhr) { 
                    xhr.setRequestHeader("Authorization", "Basic YWRtaW46MT0tZGlCUXNQMTA3");  
                },
                success: function(data) {
                    console.log(data);    
                },
                error: function(data) {
                    alert(data)
                },

            })
        });
    });

</script>
</body>
</html>