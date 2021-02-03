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
    <h1 class="wp-heading-inline">缩略图</h1>
    <div id="featured_img">
        <?php foreach ($photos as $photo) { ?>
            <img src="<?php echo $photo; ?>">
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
        <button id="save" class="button-primary">发布文章</button>
    </div>
    <h1 class="wp-heading-inline">配件</h1>
    <table id="parts">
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
        <?php foreach ($parts as $part) { ?>
        <?php  $p = explode('|||', $part);   ?>
        <tr>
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
            <td width="600"><a href="<?php echo $p[2]; ?>" target="_blank"><?php echo $p[1]; ?></a></td>
            <td><input type="text" name="name"></td>
            <td><input type="text" name="img"></td>
            <td><input type="text" name="url" placeholder="（选填）"></td>
            <td width="100"><input type="text" name="price" placeholder="（选填）"></td>
            <td width="120"><BUTTON>确定</BUTTON></td>
        </tr>
        <?php } ?>
    </table>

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
                }else{
                    alert(data.msg)
                }
            }
        });
    });

    //字符串模糊匹配
    function fuzzyMatch(str, key){
        let index = -1, flag = false;
        for(var i = 0, arr = key.split(""); i < arr.length; i++ ){
            //有一个关键字都没匹配到，则没有匹配到数据
            if(str.indexOf(arr[i]) < 0){
                break;
            }else{
                let match = str.matchAll(arr[i]);
                let next = match.next();
                while (!next.done){
                    if(next.value.index > index){
                        index = next.value.index;
                        if(i === arr.length - 1){
                            flag = true
                        }
                        break;
                    }
                    next = match.next();
                }

            }
        }
        return flag
    }

    //默认匹配type
    function match_all_types(types) {
        $('#parts tr').each(function () {
            _name = $(this).children("td:first").text();
            console.log(_name);
            if(!isNull(_name)){

                _option_list = $(this).children("td:first").next().find("option");

                //遍历option值并且匹配
                _option_list.each(function () {
                    if(fuzzyMatch($(this).text(),_name)){
                        $(this).attr("selected",true);
                        $(this).siblings().attr("selected",false);
                        console.log(_name+"  匹配  "+$(this).text())
                    }
                });

            }

        })
    }
    $(document).ready(function () {
        $.ajax({
            url: "<?php echo site_url(); ?>/wp-json/fpvone/v1/get-types",
            type: "POST",
            data: {},
            dataType: "JSON" ,
            success : function(data) {
                data = JSON.parse(data);
                if(data.code == 1){
                    types = data.data;
                    match_all_types(types);
                }
            }
        });
    });
</script>
</body>
</html>

