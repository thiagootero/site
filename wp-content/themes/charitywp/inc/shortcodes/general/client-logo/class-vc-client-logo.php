<?php
/**
 * Thim_Builder Visual Composer Client Logo shortcode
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

if ( ! class_exists( 'Thim_Builder_VC_Client_Logo' ) ) {
	/**
	 * Class Thim_Builder_VC_Client_Logo
	 */
	class Thim_Builder_VC_Client_Logo extends Thim_Builder_VC_Shortcode {

		/**
		 * Thim_Builder_VC_Client_Logo constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Client_Logo';

			parent::__construct();
		}
	}
}

new Thim_Builder_VC_Client_Logo();