<?php
class FPVController extends WP_REST_Controller {

    public function __construct(){
        $this->namespace = 'fpvone/v1';
        $this->module = 'parts';


        //json头
        header("Content-type: application/json");
        //跨域
        header("Access-Control-Allow-Credentials: true");
        header("Access-Control-Allow-Origin: *");
        //CORS
        header("Access-Control-Request-Methods:GET, POST, PUT, DELETE, OPTIONS");
        header('Access-Control-Allow-Headers:x-requested-with,content-type,test-token,test-sessid');//注意头部自定义参数不要用下划线
    }
    public function register_routes()
    {
        //发布FPV配置
        register_rest_route($this->namespace, '/fpv-post', [
            [
                'callback' => [$this, 'fpv_post'],
                'methods' => 'POST'
            ]
        ]);
    }

    public function fpv_post(){
        $title = isset($_POST['title']) ? $_POST['title'] : '';

        return json_encode([
            'code' => 1,
            'title' => $title,
            'data' => 'success'
        ]);

    }

}