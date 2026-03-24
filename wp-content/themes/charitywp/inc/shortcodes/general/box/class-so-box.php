<?php
/**
 * Thim_Builder Siteorigin Box widget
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

if ( ! class_exists( 'Thim_Box_Widget' ) ) {
	/**
	 * Class Thim_Builder_SO_Box
	 */
	class Thim_Box_Widget extends Thim_Builder_SO_Widget {

		/**
		 * Thim_Builder_SO_Box constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Box';

			parent::__construct();
		}
	}
}

