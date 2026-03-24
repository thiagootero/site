<?php
/**
 * Thim_Builder Siteorigin Button widget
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

if ( ! class_exists( 'Thim_Button_Widget' ) ) {
	/**
	 * Class Thim_Button_Widget
	 */
	class Thim_Button_Widget extends Thim_Builder_SO_Widget {

		/**
		 * Thim_Button_Widget constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Button';

			parent::__construct();
		}
	}
}

