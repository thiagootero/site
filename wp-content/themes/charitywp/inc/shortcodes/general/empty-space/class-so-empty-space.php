<?php
/**
 * Thim_Builder Siteorigin Empty Space widget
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

if ( ! class_exists( 'Thim_Empty_Space_Widget' ) ) {
	/**
	 * Class Thim_Empty_Space_Widget
	 */
	class Thim_Empty_Space_Widget extends Thim_Builder_SO_Widget {

		/**
		 * Thim_Empty_Space_Widget constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Empty_Space';

			parent::__construct();
		}
	}
}

