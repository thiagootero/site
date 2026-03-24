<?php
/**
 * Thim_Builder Visual Composer Gallery shortcode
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

if ( ! class_exists( 'Thim_Builder_VC_Gallery' ) ) {
	/**
	 * Class Thim_Builder_VC_Gallery
	 */
	class Thim_Builder_VC_Gallery extends Thim_Builder_VC_Shortcode {

		/**
		 * Thim_Builder_VC_Gallery constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Gallery';

			parent::__construct();
		}
	}
}

new Thim_Builder_VC_Gallery();