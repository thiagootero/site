<?php
/**
 * Thim_Builder Siteorigin Price_Table widget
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

if ( ! class_exists( 'Thim_Accordion_Price_Table' ) ) {
	/**
	 * Class Thim_Accordion_Price_Table
	 */
	class Thim_Accordion_Price_Table extends Thim_Builder_SO_Widget {

		/**
		 * Thim_Accordion_Price_Table constructor.
		 */
		public function __construct() {
			// set config class
			$this->config_class = 'Thim_Builder_Config_Price_Table';

			parent::__construct();
		}
	}
}

