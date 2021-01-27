<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       http://example.com
 * @since      1.0.0
 *
 * @package    Plugin_Name
 * @subpackage Plugin_Name/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.

 * @package    Plugin_Name
 * @subpackage Plugin_Name/admin
 * @author     Your Name <email@example.com>
 */
class Fpv_One_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Plugin_Name_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Plugin_Name_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/plugin-name-admin.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Plugin_Name_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Plugin_Name_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/plugin-name-admin.js', array( 'jquery' ), $this->version, false );

	}


    // my_add_pages() 为 'admin_menu' 钩子的回调函数
    public function my_add_menu() {
        // 第一个参数'Help page'为菜单名称，第二个参数'使用帮助'为菜单标题
        // 'manage_options' 参数为用户权限
        // 'my_toplevel_page' 参数用于调用my_toplevel_page()函数，来显示菜单内容
        add_menu_page('FPV配置', 'FPV配置', 'manage_options', "fpv-build", 'my_menu_page');
    }
}

// my_toplevel_page() 用于显示菜单的内容，填写菜单页面的HTML代码即可
function my_menu_page()
{
    echo '
        <!DOCTYPE html>
<html>
<head>
	<title></title>
	<script src="https://cdn.bootcss.com/jquery/3.4.1/jquery.js"></script>
	<style type="text/css">
		table{
  			border-collapse:collapse;
  		}
  		table tr th{
  			text-align: center;
  		}
		table tr th,td{
			border: 1px solid #000;
			padding: 5px;

		}
	</style>
</head>
<body>

<table>
	<tr>
		<th>缩略图</th>
		<th>标题</th>
		<th>日期</th>
		<th>操作</th>
	</tr>
	<tr>
		<td>Januddddddddddddary</td>
		<td>$100</td>
		<td><td>
		<td></td>
	</tr>
</table>


<script type="text/javascript">
	


	
</script>
</body>
</html>
    ';
}