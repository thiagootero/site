<?php
/**
 * Thim_Builder Causes Support widget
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

if ( ! class_exists( 'Thim_Builder_El_Causes_Support' ) ) {
	/**
	 * Class Thim_Builder_El_Causes_Support
	 */
	class Thim_Builder_El_Causes_Support extends Thim_Builder_El_Widget {

		/**
		 * @var string
		 */
		protected $config_class = 'Thim_Builder_Config_Causes_Support';
		/**
		 * @var string
		 */
		protected $config_base = 'cause-support';
		/**
		 * Register controls.
		 */
		protected function _register_controls() {
			$this->start_controls_section(
				'el-causes-support', [ 'label' => esc_html__( 'Causes Support', 'charitywp' ) ]
			);

			$controls = \Thim_Builder_El_Mapping::mapping( $this->options() );

			foreach ( $controls as $key => $control ) {
				$this->add_control( $key, $control );
			}

			$this->end_controls_section();
		}
	}
}