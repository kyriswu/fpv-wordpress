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


    public function my_add_menu() {
	    // =======add_menu_page========
        // 第一个参数为菜单名称，第二个参数为菜单标题，第三个参数为默认manage_options，第四个参数为菜单UniqueName
        // =======add_submenu_page========
        // 最开头的参数为主菜单的UniqueName,接着，第一个参数为菜单名称，第二个参数为菜单标题，第三个参数为默认manage_options，第四个参数为菜单UniqueName'my_toplevel_page' 第五个参数用于调用回调()函数，来显示菜单内容
        add_menu_page('FPV配置', 'FPV配置', 'manage_options', "fpv-config",'menu_fpv_list');
        add_submenu_page("fpv-config",'FPV配置菜单', 'FPV配置菜单', 'manage_options', "fpv-list",'menu_fpv_list');
        add_submenu_page("fpv-config",'零件配置', '零件配置', 'manage_options', "part-list",'menu_part_list');
    }
}

// menu_fpv_build() 用于显示菜单的内容，填写菜单页面的HTML代码即可
/*  必须要放在最外面，否则调用不到 */
function menu_fpv_list()
{
    //返回菜单页
    require_once "menu-fpv-list.php";
}

function menu_part_list()
{
    //返回菜单页
    require_once "menu-part-list.php";
}