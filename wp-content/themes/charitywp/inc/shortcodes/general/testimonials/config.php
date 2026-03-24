<?php
/**
 * Thim_Builder Testimonials config class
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

if ( ! class_exists( 'Thim_Builder_Config_Testimonials' ) ) {
	/**
	 * Class Thim_Builder_Config_Testimonials
	 */
	class Thim_Builder_Config_Testimonials extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Testimonials constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'testimonials';
			self::$name = __( 'Thim: Testimonials', 'charitywp' );
			self::$desc = __( 'Display Testimonials', 'charitywp' );

			parent::__construct();
		}

		/**
		 * @return array
		 */
		public function get_options() {

			// options
			return array(
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Template', 'charitywp' ),
                    'param_name'  => 'template',
					'std'         => 'base',
					'value'       => array(
						esc_html__( 'Default', 'charitywp' )    => 'base',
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
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Number', 'charitywp' ),
                    'param_name'  => 'number',
					'std'         => 4
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Item Visible', 'charitywp' ),
					'param_name'  => 'item_visible',
					'std'         => 5,
					'dependency' => array(
						'element' => 'template',
						'value' => array('style3','style5','style7')
					),
				),

				array(
                    'type'        => 'checkbox',
                    'heading'     => esc_html__( 'Mousewheel Scroll', 'charitywp' ),
                    'param_name'  => 'mousewheel',
					'std'         => false,
					'dependency' => array(
						'element' => 'template',
						'value' => array('style3','style5')
					),
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Color ', 'charitywp' ),
                    'param_name'  => 'color',
					'std'         => '#FFFFFF',
					'dependency' => array(
						'element' => 'template',
						'value' => array('style3')
					),
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Border Avatar Color', 'charitywp' ),
                    'param_name'  => 'border_avatar_color',
					'std'         => '#FFFFFF',
					'dependency' => array(
						'element' => 'template',
						'value' => array('style3','style5','style7')
					),
					
				),
			);
		}
	}
}