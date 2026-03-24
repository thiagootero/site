<?php
/**
 * Thim_Builder Visual Composer Single Post shortcode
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

if ( ! class_exists( 'Thim_Builder_VC_Single_Post' ) ) {
	/**
	 * Class Thim_Builder_VC_Single_Post
	 */
	class Thim_Builder_VC_Single_Post extends Thim_Builder_VC_Shortcode {

		/**
		 * Thim_Builder_VC_Single_Post constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Single_Post';

			parent::__construct();
		}
	}
}

new Thim_Builder_VC_Single_Post();