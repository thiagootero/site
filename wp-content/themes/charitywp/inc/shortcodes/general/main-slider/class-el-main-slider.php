<?php
/**
 * Thim_Builder Elementor Main Slider widget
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

if ( ! class_exists( 'Thim_Builder_El_Main_Slider' ) ) {
	/**
	 * Class Thim_Builder_El_Main_Slider
	 */
	class Thim_Builder_El_Main_Slider extends Thim_Builder_El_Widget {

		/**
		 * @var string
		 */
		protected $config_class = 'Thim_Builder_Config_Main_Slider';

		/**
		 * Register controls.
		 */
		protected function _register_controls() {
			$this->start_controls_section(
				'el-main-slider', [ 'label' => esc_html__( 'Main Slider', 'charitywp' ) ]
			);

            $option = array_merge(
                
                $this->options()
            );

			$controls = \Thim_Builder_El_Mapping::mapping( $option );

			foreach ( $controls as $key => $control ) {
				$this->add_control( $key, $control );
			}

			$this->end_controls_section();
		}
	}
}