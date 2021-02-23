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


	}

	/**
	 * 获取配置 首页
	 */
	public function get_all_type(){
        global $wpdb;
        $parts_type = $wpdb->get_results("select * from parts_type order by type DESC,sort ASC");

        $data['parts_type'] = $parts_type;

        //预加载数据
        $data['parts_list'] = $this->_list(0, 1);

		return $this->make_success($data);
	}

	//获取指定类型下的零件
    public function get_list(){
        $start = isset($_POST['start']) ? $_POST['start'] : 0;
        $type = isset($_POST['type']) ? $_POST['type'] : 1;

        return $this->make_success($this->_list($start, $type));
    }

    public function _list($start, $type){

        $limit = $start*12 . ",12";

        $sql = "select * from parts where parts_type_id = {$type} order by update_time DESC limit {$limit}";
        global $wpdb;
        $parts = $wpdb->get_results($sql);

        $parts_id_arr = [];
        foreach ($parts as $part){
            $part->info_url = site_url()."/category/parts/info?id=".$part->id;
            if(is_open_cos()){
                $part->img = get_cos_domain().$part->img;
            }else{
                $part->img = site_url().$part->img;
            }

            $parts_id_arr[] = $part->id;
        }

        $parts_id_arr = implode(',',$parts_id_arr);
//加入配置清单数量
        $parts_count = $wpdb->get_results("select parts_id,count(id) as amount from fpv_parts where parts_id in({$parts_id_arr}) group by parts_id");
        $pc_arr = [];
        foreach ($parts_count as $pc){
            $pc_arr[$pc->parts_id] = $pc->amount;
        }
        foreach ($parts as $part){
            if(isset($pc_arr[$part->id])){
                $part->amount = $pc_arr[$part->id];
            }else{
                $part->amount = 0;
            }
        }

        return $parts;
    }
	
}
