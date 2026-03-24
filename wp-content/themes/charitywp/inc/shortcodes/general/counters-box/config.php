<?php
/**
 * Thim_Builder Counters Box config class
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

if ( ! class_exists( 'Thim_Builder_Config_Counters_Box' ) ) {
	/**
	 * Class Thim_Builder_Config_Counters_Box
	 */
	class Thim_Builder_Config_Counters_Box extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Counters_Box constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'counters-box';
			self::$name = __( 'Thim: Counters Box', 'charitywp' );
			self::$desc = __( 'Display Counters Box', 'charitywp' );

			parent::__construct();
		}

		/**
		 * @return array
		 */
		public function get_options() {

			// options
			return array(
				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Counters label', 'charitywp' ),
                    'param_name'  => 'counters_label',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Text Before Counters Value', 'charitywp' ),
                    'param_name'  => 'before_counters_value',
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Counters Value', 'charitywp' ),
					'param_name'  => 'counters_value',
					'std'         => 20
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Length Of Number', 'charitywp' ),
					'param_name'  => 'display_number',
					'std'         => 2
				),

				array(
                    'type'        => 'iconpicker',
                    'heading'     => esc_html__( 'Icon', 'charitywp' ),
					'param_name'  => 'icon',
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Border Color Icon', 'charitywp' ),
					'param_name'  => 'border_color',
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Counters Box Icon', 'charitywp' ),
					'param_name'  => 'counter_color',
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Show Line', 'charitywp' ),
                    'param_name'  => 'show_line',
					'value'       => array(
						esc_html__( 'No', 'charitywp' )    				=> 'no-line',
						esc_html__( 'Line in Right', 'charitywp' )    	=> 'line-in-right',
						esc_html__( 'Line in Bottom', 'charitywp' )    	=> 'line-in-bottom',
                    ),		
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Padding', 'charitywp' ),
                    'param_name'  => 'padding',
                    'std'         => 'has-padding',
					'value'       => array(
						esc_html__( 'No Padding', 'charitywp' )    => 'no-padding',
						esc_html__( 'Has Padding', 'charitywp' )    => 'has-padding',
                    ),
				),

			);
		}
	}
}