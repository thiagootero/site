<?php
/**
 * Thim_Builder Visual Composer Causes Support shortcode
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

if ( ! class_exists( 'Thim_Builder_VC_Causes_Support' ) ) {
	/**
	 * Class Thim_Builder_VC_Causes_Support
	 */
	class Thim_Builder_VC_Causes_Support extends Thim_Builder_VC_Shortcode {

		/**
		 * Thim_Builder_VC_Causes_Support constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Causes_Support';

			parent::__construct();
		}
	}
}

new Thim_Builder_VC_Causes_Support();