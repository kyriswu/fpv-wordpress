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
        $photos = isset($_POST['photos']) ? $_POST['photos'] : '';
        $parts = isset($_POST['parts']) ? $_POST['parts'] : '';
var_dump($_REQUEST);
        //保存图片
        return $this->make_success(['data'=>[$type,$content,json_decode($photos),json_decode($parts)]]);
    }
	
}
