<?php
/**
 * Thim_Builder Siteorigin Causes Support widget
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

if ( ! class_exists( 'Thim_Causes_Support_Widget' ) ) {
	/**
	 * Class Thim_Causes_Support_Widget
	 */
	class Thim_Causes_Support_Widget extends Thim_Builder_SO_Widget {

		/**
		 * Thim_Causes_Support_Widget constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Causes_Support';

			parent::__construct();
		}
	}
}

