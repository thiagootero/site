<?php
/**
 * Thim_Builder Siteorigin Campaign widget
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

if ( ! class_exists( 'Thim_Campaign_Widget' ) ) {
	/**
	 * Class Thim_Campaign_Widget
	 */
	class Thim_Campaign_Widget extends Thim_Builder_SO_Widget {

		/**
		 * Thim_Campaign_Widget constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Campaign';

			parent::__construct();
		}
	}
}

