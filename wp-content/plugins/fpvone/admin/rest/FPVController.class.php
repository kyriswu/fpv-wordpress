<?php
class FPVController extends WP_REST_Controller {

    public function __construct(){
        $this->namespace = 'fpvone/v1';
        $this->module = 'parts';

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
        $img = isset($_POST['img']) ? $_POST['img'] : '';
        $category_id = isset($_POST['category_id']) ? $_POST['category_id'] : '';
        $content = isset($_POST['content']) ? $_POST['content'] : '';

        //先生成缩略图
        $filetype = wp_check_filetype($img, null);
        $attachment = [
            'post_mime_type' => $filetype['type'],
            'post_title' => sanitize_file_name(basename($img)),
            'post_content' => '',
            'post_status' => 'inherit'
        ];
        var_dump($attachment);

        return json_encode([
            'code' => 1,
            'msg' => 'success',
            'post_id' => 0
        ]);

    }

    public function _create_thumbnail($img){

    }

}