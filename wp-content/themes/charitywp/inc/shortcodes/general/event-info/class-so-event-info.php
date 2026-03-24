<?php
/**
 * Thim_Builder Siteorigin Event_Info widget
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

if ( ! class_exists( 'Thim_Event_Info_Widget' ) ) {
	/**
	 * Class Thim_Event_Info_Widget
	 */
	class Thim_Event_Info_Widget extends Thim_Builder_SO_Widget {

		/**
		 * Thim_Event_Info_Widget constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Event_Info';

			parent::__construct();
		}
	}
}

