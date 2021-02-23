<?php

class JiangQie_API_Part_Controller extends JiangQie_API_Base_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->module = 'part';
	}

	public function register_routes()
	{

		register_rest_route($this->namespace, '/' . $this->module . '/alltype', [
			[
				'callback' => [$this, 'get_all_type'],
			]
		]);
        register_rest_route($this->namespace, '/' . $this->module . '/list', [
            [
                'callback' => [$this, 'get_list'],
            ]
        ]);
        register_rest_route($this->namespace, '/' . $this->module . '/partsdetail', [
            [
                'callback' => [$this, 'get_partsdetail'],
            ]
        ]);

	}

	/**
	 * 获取配置 首页
	 */
	public function get_all_type(){
        global $wpdb;
        $parts_type = $wpdb->get_results("select * from parts_type order by type DESC,sort ASC");

        $data['parts_type'] = $parts_type;

		return $this->make_success($data);
	}

	//获取指定类型下的零件
    public function get_list(){
        $start = isset($_GET['start']) ? $_GET['start'] : 0;
        $type = isset($_GET['type']) ? $_GET['type'] : 1;

        return $this->make_success($this->_list($start, $type));
    }

    public function _list($start, $type){

        $limit = $start*12 . ",12";

        $sql = "select * from parts where parts_type_id = {$type} order by update_time DESC limit {$limit}";
        global $wpdb;
        $parts = $wpdb->get_results($sql);

        foreach ($parts as $part){
            $part->info_url = site_url()."/category/parts/info?id=".$part->id;
            if(is_open_cos()){
                $part->img = get_cos_domain().$part->img;
            }else{
                $part->img = site_url().$part->img;
            }
        }

        return $parts;
    }

    public function get_partsdetail(){
	    $id = $_GET['id'];
        global $wpdb;
        $fpv_ids = $wpdb->get_results("select distinct(fpv_id) from fpv_parts where parts_id = {$id} order by update_time DESC");

        $posts = [];

        foreach ($fpv_ids as $fi) {
            $posts[] = $fi->fpv_id;
        }

        $query = new WP_Query();
        $result = $query->query([
            'post_type' => ['post'],
            'posts__in' => $posts
        ]);

        $posts = apply_filters('jiangqie_post_for_list', $result);
        var_dump($posts);die;

        foreach ($fpv_ids as $fi) {
            $postId = $fi->fpv_id;

            var_dump(get_post($postId));die;
            //查询tag
            $tags = get_the_tags($post['id']);
            if (!$tags) {
                $post['tags'] = [];
            } else {
                $post['tags'] = apply_filters('jiangqie_tag_for_list', $tags);
            }

            //美化时间
            $post['time'] = $this->time_beautify($post['time']);

            $post['views'] = (int)get_post_meta($post['id'], 'views', true);

            //如果开启了缓存服务，把图片的url替换成cos
            if(is_open_cos()){
                $post['thumbnail'] = replace_cos_url($post['thumbnail']);
            }
        }

        return $this->make_success($posts);
    }
	
}
