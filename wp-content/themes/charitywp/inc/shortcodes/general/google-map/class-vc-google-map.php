<?php
/**
 * Thim_Builder Visual Composer Google Map shortcode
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

if ( ! class_exists( 'Thim_Builder_VC_Google_Map' ) ) {
	/**
	 * Class Thim_Builder_VC_Google_Map
	 */
	class Thim_Builder_VC_Google_Map extends Thim_Builder_VC_Shortcode {

		/**
		 * Thim_Builder_VC_Google_Map constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Google_Map';

			parent::__construct();
		}
	}
}

new Thim_Builder_VC_Google_Map();