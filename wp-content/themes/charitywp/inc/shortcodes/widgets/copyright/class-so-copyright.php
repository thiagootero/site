<?php
/**
 * Thim_Builder Siteorigin Copyright widget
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

if ( ! class_exists( 'Thim_Copyright_Widget' ) ) {
	/**
	 * Class Thim_Copyright_Widget
	 */
	class Thim_Copyright_Widget extends Thim_Builder_SO_Widget {

		/**
		 * Thim_Copyright_Widget constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Copyright';

			parent::__construct();
		}
	}
}

