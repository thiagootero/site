<?php
/**
 * Thim_Builder Visual Composer Event_Info shortcode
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

if ( ! class_exists( 'Thim_Builder_VC_Event_Info' ) ) {
	/**
	 * Class Thim_Builder_VC_Event_Info
	 */
	class Thim_Builder_VC_Event_Info extends Thim_Builder_VC_Shortcode {

		/**
		 * Thim_Builder_VC_Event_Info constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Event_Info';

			parent::__construct();
		}
	}
}

new Thim_Builder_VC_Event_Info();