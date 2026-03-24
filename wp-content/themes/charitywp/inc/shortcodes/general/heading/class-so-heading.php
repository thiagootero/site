<?php
/**
 * Thim_Builder Siteorigin Heading widget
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

if ( ! class_exists( 'Thim_Heading_Widget' ) ) {
	/**
	 * Class Thim_Heading_Widget
	 */
	class Thim_Heading_Widget extends Thim_Builder_SO_Widget {

		/**
		 * Thim_Heading_Widget constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Heading';

			parent::__construct();
		}
	}
}

