<?php
/**
 * Thim_Builder Siteorigin Client Logo widget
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

if ( ! class_exists( 'Thim_Client_Logo_Widget' ) ) {
	/**
	 * Class Thim_Client_Logo_Widget
	 */
	class Thim_Client_Logo_Widget extends Thim_Builder_SO_Widget {

		/**
		 * Thim_Client_Logo_Widget constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Client_Logo';

			parent::__construct();
		}
	}
}

