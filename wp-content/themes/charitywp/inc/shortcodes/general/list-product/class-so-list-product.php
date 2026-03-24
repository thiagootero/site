<?php
/**
 * Thim_Builder Siteorigin List Product widget
 *
 * @version     1.0.0
 * @author      ThimPress
 * @package     Thim_Builder/Classes
 * @category    Classes
 * @author      Thimpress, leehld
 */

/**
 * Prevent loading this file directly
 */
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Thim_List_Product_Widget' ) ) {
	/**
	 * Class Thim_List_Product_Widget
	 */
	class Thim_List_Product_Widget extends Thim_Builder_SO_Widget {

		/**
		 * Thim_List_Product_Widget constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_List_Product';

			parent::__construct();
		}
	}
}

