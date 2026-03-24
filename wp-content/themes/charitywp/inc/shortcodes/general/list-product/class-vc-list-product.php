<?php
/**
 * Thim_Builder Visual Composer List Product shortcode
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

if ( ! class_exists( 'Thim_Builder_VC_List_Product' ) ) {
	/**
	 * Class Thim_Builder_VC_List_Product
	 */
	class Thim_Builder_VC_List_Product extends Thim_Builder_VC_Shortcode {

		/**
		 * Thim_Builder_VC_List_Product constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_List_Product';

			parent::__construct();
		}
	}
}

new Thim_Builder_VC_List_Product();