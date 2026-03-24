<?php
/**
 * Thim_Builder Visual Composer Price_Table shortcode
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

if ( ! class_exists( 'Thim_Builder_VC_Price_Table' ) ) {
	/**
	 * Class Thim_Builder_VC_Price_Table
	 */
	class Thim_Builder_VC_Price_Table extends Thim_Builder_VC_Shortcode {

		/**
		 * Thim_Builder_VC_Price_Table constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Price_Table';

			parent::__construct();
		}
	}
}

new Thim_Builder_VC_Price_Table();