<?php
/**
 * Thim_Builder Visual Composer Empty Space shortcode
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

if ( ! class_exists( 'Thim_Builder_VC_Empty_Space' ) ) {
	/**
	 * Class Thim_Builder_VC_Empty_Space
	 */
	class Thim_Builder_VC_Empty_Space extends Thim_Builder_VC_Shortcode {

		/**
		 * Thim_Builder_VC_Empty_Space constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Empty_Space';

			parent::__construct();
		}
	}
}

new Thim_Builder_VC_Empty_Space();