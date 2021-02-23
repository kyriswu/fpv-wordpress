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
	
}
