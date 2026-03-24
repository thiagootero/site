<?php
/**
 * Thim_Builder Heading config class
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

if ( ! class_exists( 'Thim_Builder_Config_Heading' ) ) {
	/**
	 * Class Thim_Builder_Config_Heading
	 */
	class Thim_Builder_Config_Heading extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Heading constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'heading';
			self::$name = __( 'Thim: Heading', 'charitywp' );
			self::$desc = __( 'Display Heading', 'charitywp' );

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
                    'heading'     => esc_html__( 'Heading Text', 'charitywp' ),
                    'param_name'  => 'title',
					'std'         => ''
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Sub Heading', 'charitywp' ),
                    'param_name'  => 'sub-title',
					'std'         => ''
				),

				array(
                    'type'        => 'checkbox',
                    'heading'     => esc_html__( 'Show Separator', 'charitywp' ),
                    'param_name'  => 'line',
					'std'         => false,
					
				),

				array(
                    'type'        => 'checkbox',
                    'heading'     => esc_html__( 'Show Line', 'charitywp' ),
                    'param_name'  => 'show_line',
					'std'         => false,
					
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Text Heading color', 'charitywp' ),
                    'param_name'  => 'textcolor',
					'std'         => '',
					
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Size Heading', 'charitywp' ),
                    'param_name'  => 'size',
					'std'         => 'h3',
					'value'       => array(
						esc_html__( 'h2', 'charitywp' )    => 'h2',
						esc_html__( 'h3', 'charitywp' )    => 'h3',
						esc_html__( 'h4', 'charitywp' )    => 'h4',
						esc_html__( 'h5', 'charitywp' )    => 'h5',
						esc_html__( 'h6', 'charitywp' )    => 'h6',
						
                    ),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Heading Padding', 'charitywp' ),
                    'param_name'  => 'heading_padding',
					'std'         => '',
					
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Font Heading', 'charitywp' ),
                    'param_name'  => 'font_heading',
					'std'         => 'default',
					'value'       => array(
						esc_html__( 'Default', 'charitywp' )    => 'default',
						esc_html__( 'Custom', 'charitywp' )    => 'custom',
					),
					'description'   => esc_html__( 'Select Font heading.', 'charitywp' ),
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Font Size', 'charitywp' ),
                    'param_name'  => 'custom_font_size',
					'std'         => 14,
					'description' => esc_html__( 'Custom font size', 'charitywp' ),
					'dependency' => array(
						'element' => 'font_heading',
						'value' => array('custom')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Custom Font Weight', 'charitywp' ),
                    'param_name'  => 'custom_font_weight',
					'std'         => 'normal',
					'value'       => array(
						esc_html__( 'Normal', 'charitywp' )    => 'normal',
						esc_html__( 'Bold', 'charitywp' )    => 'bold',
						esc_html__( '100', 'charitywp' )    => '100',
						esc_html__( '200', 'charitywp' )    => '200',
						esc_html__( '300', 'charitywp' )    => '300',
						esc_html__( '400', 'charitywp' )    => '400',
						esc_html__( '500', 'charitywp' )    => '500',
						esc_html__( '600', 'charitywp' )    => '600',
						esc_html__( '700', 'charitywp' )    => '700',
						esc_html__( '800', 'charitywp' )    => '800',
						esc_html__( '900', 'charitywp' )    => '900',
					),
					'description' => esc_html__( 'Select Custom Font Weight', 'charitywp' ),
					'dependency' => array(
						'element' => 'font_heading',
						'value' => array('custom')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Custom Font Style', 'charitywp' ),
                    'param_name'  => 'custom_font_style',
					'std'         => 'inherit',
					'value'       => array(
						esc_html__( 'Inherit', 'charitywp' )    => 'inherit',
						esc_html__( 'Initial', 'charitywp' )    => 'initial',
						esc_html__( 'Italic', 'charitywp' )    => 'italic',
						esc_html__( 'Normal', 'charitywp' )    => 'normal',
						esc_html__( 'Oblique', 'charitywp' )    => 'oblique',
					),
					'description' => esc_html__( 'Select Custom Font Style', 'charitywp' ),
					'dependency' => array(
						'element' => 'font_heading',
						'value' => array('custom')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Text Hover Color', 'charitywp' ),
                    'param_name'  => 'align',
					'value'       => array(
						esc_html__( 'Center', 'charitywp' )    => 'center',
						esc_html__( 'Left', 'charitywp' )    => 'left',
						esc_html__( 'Right', 'charitywp' )    => 'right',
						
					),
				),
			);
		}
	}
}