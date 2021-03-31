<?php

class JiangQie_API_UserPost_Controller extends JiangQie_API_Base_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->module = 'userpost';
	}

	public function register_routes()
	{

		register_rest_route($this->namespace, '/' . $this->module . '/post-add', [
			[
                'methods' => 'POST',
				'callback' => [$this, 'post_add'],
			]
		]);

	}
	public function post_add(){

	    header("Access-Control-Allow-Credentials: true");
        header("Access-Control-Allow-Origin: *");
        //CORS
        header("Access-Control-Request-Methods:GET, POST, PUT, DELETE, OPTIONS");
        header('Access-Control-Allow-Headers:x-requested-with,content-type,test-token,test-sessid');//注意头部自定义参数不要用下划线

	    //  '内容类型ID（1我要晒机2配置清单3闲聊灌水）',
	    $type = isset($_POST['type']) ? $_POST['type'] : 0;
        $content = isset($_POST['content']) ? $_POST['content'] : '';
        $photos = isset($_POST['photos']) ? $_POST['photos'] : [];
        $parts = isset($_POST['parts']) ? $_POST['parts'] : [];

        if(!$type || !$content || !$photos || !$parts){
            return $this->make_error("内容缺失不符合要求");
        }

        //先保存到数据库

        //根据图片数量生成对应数量的md5文件名
        $photos_fileinfo = [];
        foreach($photos as $photo){
            $path = "/wp-content/uploads/".date("Y/m",time());
            $name = uniqid("userphotos_")."_".uniqid(rand(),true).".jpg";
            $path_name = "/wp-content/uploads/".date("Y/m",time())."/".uniqid("userphotos_")."_".uniqid(rand(),true).".jpg";
            $photos_fileinfo[] = [
                'path' => $path,
                'name' => $name,
                'path_name' => $path_name
            ];
        }

        //生成保存数据库的photos路径信息
        $photo_paths = [];
        foreach ($photos_fileinfo as $f){
            $photo_paths[] = $f['path_name'];
        }
        //先插入数据
        global $wpdb;

        var_dump([
            'type' => $type,
            'content' => $content,
            'photos' => implode(',',$photo_paths),
            'parts' => implode(',', $parts),
            'create_time' => date("Y-m-d H:i:s",time()),
            'update_time' => date("Y-m-d H:i:s",time())
        ]);die;
        //添加
        $wpdb->insert('fpv_parts',[
            'type' => $type,
            'content' => $content,
            'photos' => implode(',',$photo_paths),
            'parts' => implode(',', $parts),
            'create_time' => date("Y-m-d H:i:s",time()),
            'update_time' => date("Y-m-d H:i:s",time())
        ]);



        //保存图片
        //接收base64数据
        $image= $_POST['imegse'];
        //设置图片名称
        $imageName = "25220_".date("His",time())."_".rand(1111,9999).'.png';
        //判断是否有逗号 如果有就截取后半部分
        if (strstr($image,",")){
            $image = explode(',',$image);
            $image = $image[1];
        }
        //设置图片保存路径
        $path = "./".date("Ymd",time());

        //判断目录是否存在 不存在就创建
        if (!is_dir($path)){
            mkdir($path,0777,true);
        }

        //图片路径
        $imageSrc= $path."/". $imageName;

        //生成文件夹和图片
        //接收base64数据
        $image= $_POST['imegse'];
        //设置图片名称
        $imageName = "25220_".date("His",time())."_".rand(1111,9999).'.png';
        //判断是否有逗号 如果有就截取后半部分
        if (strstr($image,",")){
            $image = explode(',',$image);
            $image = $image[1];
        }
        //设置图片保存路径
        $path = "./".date("Ymd",time());

        //判断目录是否存在 不存在就创建
        if (!is_dir($path)){
            mkdir($path,0777,true);
        }

        //图片路径
        $imageSrc= $path."/". $imageName;

        //生成文件夹和图片
        $r = file_put_contents($imageSrc, base64_decode($image));
        if (!$r) {
            return json(['code'=>0,'message'=>'图片生成失败']);
        }else {
            return json(['code'=>1,'message'=>'图片生成成功']);
        }

        return $this->make_success(['data'=>[$type,$content,json_decode($photos),json_decode($parts)]]);
    }
	
}
