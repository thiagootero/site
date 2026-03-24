<?php
/**
 * Thim_Builder Siteorigin Gallery widget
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

if ( ! class_exists( 'Thim_Gallery_Widget' ) ) {
	/**
	 * Class Thim_Gallery_Widget
	 */
	class Thim_Gallery_Widget extends Thim_Builder_SO_Widget {

		/**
		 * Thim_Gallery_Widget constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Gallery';

			parent::__construct();
		}
	}
}

