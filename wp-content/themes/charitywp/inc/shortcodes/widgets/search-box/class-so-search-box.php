<?php
/**
 * Thim_Builder Siteorigin Search_Box widget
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

if ( ! class_exists( 'Thim_Search_Box_Widget' ) ) {
	/**
	 * Class Thim_Search_Box_Widget
	 */
	class Thim_Search_Box_Widget extends Thim_Builder_SO_Widget {

		/**
		 * Thim_Search_Box_Widget constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Search_Box';

			parent::__construct();
		}
	}
}

