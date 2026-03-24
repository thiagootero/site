<?php
/**
 * Thim_Builder Siteorigin Our_Team widget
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

if ( ! class_exists( 'Thim_Team_Widget' ) ) {
	/**
	 * Class Thim_Team_Widget
	 */
	class Thim_Team_Widget extends Thim_Builder_SO_Widget {

		/**
		 * Thim_Team_Widget constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Team';

			parent::__construct();
		}
	}
}

