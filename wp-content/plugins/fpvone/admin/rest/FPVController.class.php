<?php
class FPVController extends WP_REST_Controller {

    public function __construct(){
        $this->namespace = 'fpvone/v1';
        $this->module = 'parts';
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
        var_dump($_REQUEST);
    }

}