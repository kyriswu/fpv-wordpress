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
				'callback' => [$this, 'post_add'],
			]
		]);

	}

	public function post_add(){
	    //  '内容类型ID（1我要晒机2配置清单3闲聊灌水）',
	    $type = isset($_POST['type']) ? $_POST['type'] : 0;
        $content = isset($_POST['content']) ? $_POST['content'] : '';
        $photos = isset($_POST['photos']) ? $_POST['photos'] : '';
        $parts = isset($_POST['parts']) ? $_POST['parts'] : '';

        //保存图片
        return $this->make_success(['data'=>[$type,$content,json_decode($photos),json_decode($parts)]]);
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
        $name = isset($_GET['name']) ? trim($_GET['name']) : '';

        return $this->make_success($this->_list($start, $type, $name));
    }

    public function _list($start, $type, $name){

        $limit = $start*12 . ",12";

        $sql = "select * from parts where parts_type_id = {$type} and name like '%{$name}%' order by update_time DESC limit {$limit}";
        global $wpdb;
        $parts = $wpdb->get_results($sql);

        foreach ($parts as $part){
            $part->info_url = site_url()."/category/parts/info/".$part->id.".html";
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
            'post__in' => $posts
        ]);

        $posts = apply_filters('jiangqie_post_for_list', $result);

        foreach ($posts as &$post) {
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
