<?php
/**
 * Thim_Builder Search_Box config class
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

if ( ! class_exists( 'Thim_Builder_Config_Search_Box' ) ) {
	/**
	 * Class Thim_Builder_Config_Search_Box
	 */
	class Thim_Builder_Config_Search_Box extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Search_Box constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'search-box';
			self::$name = __( 'Thim: Search Box', 'charitywp' );
			self::$desc = __( 'Add Search Box', 'charitywp' );

			parent::__construct();
		}

		/**
		 * @return array
		 */
		public function get_options() {

			// options
			return array(
				
			);
		}

		
	}
}