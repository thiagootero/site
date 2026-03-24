<?php
/**
 * Thim_Builder Button config class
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

if ( ! class_exists( 'Thim_Builder_Config_Button' ) ) {
	/**
	 * Class Thim_Builder_Config_Button
	 */
	class Thim_Builder_Config_Button extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Button constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'button';
			self::$name = __( 'Thim: Button', 'charitywp' );
			self::$desc = __( 'Display Button', 'charitywp' );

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
                    'heading'     => esc_html__( 'Text', 'charitywp' ),
                    'param_name'  => 'text',
					'std'         => esc_html__('Button Text','charitywp')
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Show  Icon', 'charitywp' ),
                    'param_name'  => 'show_icon',
					'std'         => 'no',
					'value'       => array(
						esc_html__( 'Yes', 'charitywp' )    => 'yes',
						esc_html__( 'No', 'charitywp' )    => 'no',
						
                    ),
				),
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Icon position', 'charitywp' ),
                    'param_name'  => 'icon_position',
					'std'         => 'before',
					'value'       => array(
						esc_html__( 'Before Text', 'charitywp' )    => 'before',
						esc_html__( 'After Text', 'charitywp' )    => 'after',
                    ),
					'dependency' => array(
						'element' => 'show_icon',
						'value' => array('yes')
					),
				),
				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Enter Class icon', 'charitywp' ),
                    'param_name'  => 'class_icon',
					'std'         => 'la-hand-holding-heart',
					'description' => esc_html__( 'Support with Line Awesome : https://icons8.com/line-awesome', 'charitywp' ),
					'dependency' => array(
						'element' => 'show_icon',
						'value' => array('yes')
					),
				),
				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Font Size', 'charitywp' ),
                    'param_name'  => 'icon_size',
					'std'         => 22,
					'dependency' => array(
						'element' => 'show_icon',
						'value' => array('yes')
					),
				),
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Enable donte form ', 'charitywp' ),
                    'param_name'  => 'enable_donate_form',
					'std'         => 'no',
					'value'       => array(
						esc_html__( 'Yes', 'charitywp' )    => 'yes',
						esc_html__( 'No', 'charitywp' )    => 'no',
                    ),
				),
				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Link', 'charitywp' ),
                    'param_name'  => 'link',
					'std'         => esc_html__('#','charitywp'),
					'dependency' => array(
						'element' => 'enable_donate_form',
						'value' => array('no')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Link Target', 'charitywp' ),
                    'param_name'  => 'link_target',
					'std'         => '_self',
					'value'       => array(
						esc_html__( 'New Window', 'charitywp' )    => '_blank',
						esc_html__( 'Same Window', 'charitywp' )    => '_self',
                    ),
					'dependency' => array(
						'element' => 'enable_donate_form',
						'value' => array('no')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Align', 'charitywp' ),
                    'param_name'  => 'align',
					'std'         => 'left',
					'value'       => array(
						esc_html__( 'Left', 'charitywp' )    => 'left',
						esc_html__( 'Right', 'charitywp' )    => 'right',
						esc_html__( 'Center', 'charitywp' )    => 'center',
                    ),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Style', 'charitywp' ),
                    'param_name'  => 'style',
					'std'         => 'default',
					'value'       => array(
						esc_html__( 'Default', 'charitywp' )    => 'default',
						esc_html__( 'Style 2', 'charitywp' )    => 'style2',
						esc_html__( 'Style 3', 'charitywp' )    => 'style3',
						esc_html__( 'Style 4', 'charitywp' )    => 'style4',
						esc_html__( 'Style 5', 'charitywp' )    => 'style5',
						esc_html__( 'Style 6', 'charitywp' )    => 'style6',
						esc_html__( 'Style 7', 'charitywp' )    => 'style7',
						esc_html__( 'Style 8', 'charitywp' )    => 'style8',
                    ),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Sizes', 'charitywp' ),
                    'param_name'  => 'size',
					'std'         => 'default',
					'value'       => array(
						esc_html__( 'Default button', 'charitywp' )    => 'default',
						esc_html__( 'Large button', 'charitywp' )    => 'large',
                    ),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Custom Style', 'charitywp' ),
                    'param_name'  => 'custom',
					'std'         => 'no',
					'value'       => array(
						esc_html__( 'Yes', 'charitywp' )    => 'yes',
						esc_html__( 'No', 'charitywp' )    => 'no',
                    ),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Text  Transform', 'charitywp' ),
                    'param_name'  => 'text_transform',
					'std'         => 'capitalize',
					'value'       => array(
						esc_html__( 'Uppercase', 'charitywp' )    => 'uppercase',
						esc_html__( 'Lowercase', 'charitywp' )    => 'lowercase',
						esc_html__( 'Capitalize', 'charitywp' )    => 'capitalize',
						esc_html__( 'Inherit', 'charitywp' )    => 'inherit',
						
                    ),
					'dependency' => array(
						'element' => 'custom',
						'value' => array('yes')
					),
				),
				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Font Size', 'charitywp' ),
                    'param_name'  => 'font_size',
					'std'         => 18,
					'dependency' => array(
						'element' => 'custom',
						'value' => array('yes')
					),
				),
				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Border Radius', 'charitywp' ),
                    'param_name'  => 'border_radius',
					'std'         => 30,
					'dependency' => array(
						'element' => 'custom',
						'value' => array('yes')
					),
				),
				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Button Color', 'charitywp' ),
                    'param_name'  => 'button_color',
					'std'         => '#333',
					'dependency' => array(
						'element' => 'custom',
						'value' => array('yes')
					),
				),
				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Border Color', 'charitywp' ),
                    'param_name'  => 'border_color',
					'std'         => '#333',
					'dependency' => array(
						'element' => 'custom',
						'value' => array('yes')
					),
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Text Color', 'charitywp' ),
                    'param_name'  => 'text_color',
					'std'         => '#FFF',
					'dependency' => array(
						'element' => 'custom',
						'value' => array('yes')
					),
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Button Hover Color', 'charitywp' ),
                    'param_name'  => 'button_hover_color',
					'std'         => '#999',
					'dependency' => array(
						'element' => 'custom',
						'value' => array('yes')
					),
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Border Color Hover', 'charitywp' ),
                    'param_name'  => 'border_color_hover',
					'std'         => '#333',
					'dependency' => array(
						'element' => 'custom',
						'value' => array('yes')
					),
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Text Hover Color', 'charitywp' ),
                    'param_name'  => 'text_hover_color',
					'std'         => '#FFF',
					'dependency' => array(
						'element' => 'custom',
						'value' => array('yes')
					),
				),
			);
		}
	}
}