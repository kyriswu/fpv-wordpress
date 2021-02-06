<?php
if(!isset($_GET['id'])){
    echo "ID不能为空";
    die;
}
?>

<!DOCTYPE html>
<html>
<head>
    <script src="<?php echo includes_url( '/js/')."jquery-3.5.1.min.js";?>"></script>
    <style type="text/css">
        div#featured_img img{
            width: 100px;
            height: auto;
            float: left;
            margin-right: 10px;
            margin-bottom: 10px;
            border: none;
            opacity: 1;
        }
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
        #save:hover{
            cursor: pointer;
        }

        /*动画加载*/
        .loadEffect{
            width: 30px;
            height: 30px;
            position: relative;
            margin: 0 auto;
            margin-top:100px;
        }
        .loadEffect span{
            display: inline-block;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: lightgreen;
            position: absolute;
            -webkit-animation: load 1.04s ease infinite;
        }
        @-webkit-keyframes load{
            0%{
                opacity: 1;
            }
            100%{
                opacity: 0.2;
            }
        }
        .loadEffect span:nth-child(1){
            left: 0;
            top: 50%;
            margin-top:-8px;
            -webkit-animation-delay:0.13s;
        }
        .loadEffect span:nth-child(2){
            left: 14px;
            top: 14px;
            -webkit-animation-delay:0.26s;
        }
        .loadEffect span:nth-child(3){
            left: 50%;
            top: 0;
            margin-left: -8px;
            -webkit-animation-delay:0.39s;
        }
        .loadEffect span:nth-child(4){
            top: 14px;
            right:14px;
            -webkit-animation-delay:0.52s;
        }
        .loadEffect span:nth-child(5){
            right: 0;
            top: 50%;
            margin-top:-8px;
            -webkit-animation-delay:0.65s;
        }
        .loadEffect span:nth-child(6){
            right: 14px;
            bottom:14px;
            -webkit-animation-delay:0.78s;
        }
        .loadEffect span:nth-child(7){
            bottom: 0;
            left: 50%;
            margin-left: -8px;
            -webkit-animation-delay:0.91s;
        }
        .loadEffect span:nth-child(8){
            bottom: 14px;
            left: 14px;
            -webkit-animation-delay:1.04s;
        }

    </style>
</head>
<body>
<?php
$id = $_GET['id'];

global $wpdb;
$fpv = $wpdb->get_results("select * from spider_fpv where id=" . $id)[0];

$photos = explode(',',$fpv->photos);
$parts = explode('@@@', $fpv->parts);
?>

<div class="wrap">
    <!--    独立的fpv_id   -->
    <input type="hidden" name="fpv_id" id="fpv_id">

    <div id="article">
        <h1 class="wp-heading-inline">缩略图</h1>
        <div id="featured_img">
            <?php foreach ($photos as $photo) { ?>
                <img src="<?php echo $photo.".tiny.jpg"; ?>">
            <?php } ?>
            <div style="clear: both;"></div>
            <input type="text" name="featured_img" style="display: none;">
        </div>
        <h1 class="wp-heading-inline">标题</h1>
        <div id="title"><input type="text" name="title"></div>
        <h1 class="wp-heading-inline">分类</h1>
        <?php
        $terms = get_terms(array(
            'taxonomy' => 'category',
            'hide_empty' => false,
        ));
        ?>
        <div>
            <select id="category">
                <?php foreach ($terms as $term) { ?>
                    <option name="category_id" value="<?php echo $term->term_id; ?>"><?php echo $term->name; ?></option>
                <?php } ?>
            </select>
        </div>
        <h1 class="wp-heading-inline">正文</h1>
        <div>
            <?php wp_editor( $fpv->content, 0, $settings = array() ); ?>
            <button id="save" class="button button-hero">发布文章</button>
        </div>
    </div>

    <h1 class="wp-heading-inline">配件</h1>
    <table id="parts">
        <tr>
            <th>原始类型名</th>
            <th>类型名</th>
            <th>名称</th>
            <th>图片预览</th>
            <th>配置信息</th>
            <th>操作</th>
        </tr>
        <?php foreach ($parts as $part) { ?>
        <?php  $p = explode('|||', $part);   ?>
        <tr>
            <input type="hidden" name="id">

            <td><?php echo $p[0]; ?></td>
            <td>
                <select>
                    <?php
                    global $wpdb;
                    $types = $wpdb->get_results("select id,type,name,origin_name from parts_type");
                    foreach ($types as $type){
                    ?>
                    <option value ="<?php echo $type->id; ?>"><?php echo $type->origin_name." | ".$type->name ?></option>
                    <?php } ?>
                </select>
            </td>
            <td width="600">
                <input type="hidden" name="origin_url" value="<?php echo $p[2]; ?>">
                <a href="https://google.com/search?tbm=isch&q=<?php echo urlencode($p[1]); ?>" target="_blank"><?php echo $p[1]; ?></a>
                <div><input type="text" name="name" placeholder="配件名称"></div>
            </td>
            <td>
                <div><img id="img_preview" src="#" width="100" height="100"></div>
                <div><input type="text" name="img" placeholder="配件图片"></div>
            </td>
            <td>
                <div>链接：<input type="text" name="url" placeholder="（选填）"><a href="https://s.taobao.com/search?search_type=item&q=<?php echo urlencode($p[1]); ?>" target="_blank">搜淘宝</a></div>
                <div>价格：<input type="text" name="price" placeholder="（选填）"></div>
            </td>
            <td><BUTTON id="save-parts" class="button">确定</BUTTON>

                <div class="loadEffect">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

            </td>
        </tr>
        <?php } ?>
    </table>

    <div><button class="button button-hero button-primary" id="save-build-list">保存配置清单</button></div>
</div>


<script type="text/javascript">
    function isNull(data) {
        return (data == "" || data == undefined || data == null) ? true : false;
    }

    $("#featured_img img").click(function(){
        _img_url = $(this).attr('src');
        $("input[name='featured_img']").val(_img_url);
        $(this).siblings("img").css({"opacity":"1","border":"1px solid gray"});
        $(this).css({"opacity":"0.5","border":"5px solid red"});
    });

    $("#save").click(function(){
        _img_url = $("input[name='featured_img']").val();
        _title = $("input[name='title']").val();
        _term_id = $("#category").find("option:selected").val();

        var wp_editor_id = $(".wp-editor-area").attr('id');
        var content;
        var editor = tinyMCE.get(wp_editor_id);
        if (editor) {
            _content = editor.getContent();
        } else {
            _content = $('#' + wp_editor_id).val();
        }

        if(isNull(_img_url)){
            alert("[缩略图]不能为空");
            return false;
        }
        if(isNull(_title)){
            alert("[标题]不能为空");
            return false;
        }

        _data = {
            'spider_fpv_id':<?php echo $id; ?>,
            'title':_title,
            'img':_img_url,
            'category_id':_term_id,
            'content':_content
        };

        $.ajax({
            url: "<?php echo site_url(); ?>/wp-json/fpvone/v1/fpv-post",
            type: "POST",
            data: _data,
            dataType: "JSON" ,
            success : function(data) {
                data = JSON.parse(data);
                if(data.code == 1){
                    alert(data.msg)
                    $("#fpv_id").val(data.post_id)
                    $("div#article").css("display","none");
                }else{
                    alert(data.msg)
                }
            }
        });
    });

    //默认匹配type
    function match_all_types() {
        $('#parts tr').each(function () {
            _name = $(this).children("td:first").text();
            // console.log(_name);
            if(!isNull(_name)){

                _option_list = $(this).children("td:first").next().find("option");

                //遍历option值并且匹配
                _option_list.each(function () {
                    if($(this).text().search(_name)>=0){
                        $(this).attr("selected",true);
                        $(this).siblings().attr("selected",false);
                        // console.log(_name+"  匹配  "+$(this).text())
                    }
                });

            }

        })
    }
    $(document).ready(function () {

        match_all_types();

        window.onbeforeunload = function(event) { return confirm("确定离开此页面吗？"); }

        $('[id=save-parts]').on('click',function () {
            _id = $(this).parent().parent().find("input[name='id']").val();
            _type = $(this).parent().parent().find("option:selected").val();
            _name = $(this).parent().parent().find("input[name='name']").val();
            _origin_name = $(this).parent().parent().find("td:first").text();
            _img = $(this).parent().parent().find("input[name='img']").val();
            _origin_url = $(this).parent().parent().find("input[name='origin_url']").val();
            _url = $(this).parent().parent().find("input[name='url']").val();
            _price = $(this).parent().parent().find("input[name='price']").val();
            if(isNull(_type)){
                alert("[类型]不能为空");
                return false;
            }
            if(isNull(_name)){
                alert("[名称]不能为空");
                return false;
            }
            if(isNull(_img)){
                alert("[图片]不能为空");
                return false;
            }
            _data = {
                'id': _id,
                'type': _type,
                'name': _name,
                'origin_name': _origin_name,
                'img': _img,
                'origin_url': _origin_url,
                'url': _url,
                'price': _price,
            };
            console.log(_data);

            _this = $(this);
            $.ajax({
                url: "<?php echo site_url(); ?>/wp-json/fpvone/v1/save-parts",
                type: "POST",
                data: _data,
                dataType: "JSON" ,
                success : function(data) {
                    data = JSON.parse(data);
                    if(data.code == 1){
                        console.log(data);
                        _this.parent().parent().find("input[name='id']").val(data.id);
                        _this.parent().parent().find("#img_preview").attr("src",data.img)
                    }else{
                        alert(data.msg);
                    }
                }
            });
        });

        $("#save-build-list").on('click',function () {

            var _ids = new Array();
            $('#parts tr').each(function () {
                _id = $(this).find("input[name=id]").val();
                if(!isNull(_id)){
                    _ids.push(_id);
                }
            });

            _fpv_id = $("#fpv_id").val();
            if(isNull(_fpv_id)){
                alert("请先发布文章");
                return false;
            }

            _data = {
                'ids': _ids.join(","),
                'fpv_id':_fpv_id
            };

            $.ajax({
                url: "<?php echo site_url(); ?>/wp-json/fpvone/v1/save-build-list",
                type: "POST",
                data: _data,
                dataType: "JSON" ,
                success : function(data) {
                    data = JSON.parse(data);
                    if(data.code == 1){
                        console.log(data);
                        alert(data.msg);
                    }else{
                    }
                }
            });
        });
    });
</script>
</body>
</html>

