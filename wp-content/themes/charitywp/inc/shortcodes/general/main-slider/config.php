<?php
/**
 * Thim_Builder Main Slider config class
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

if ( ! class_exists( 'Thim_Builder_Config_Main_Slider' ) ) {
	/**
	 * Class Thim_Builder_Config_Main_Slider
	 */
	class Thim_Builder_Config_Main_Slider extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Main_Slider constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'main-slider';
			self::$name = esc_html__( 'Thim: Main Slider', 'charitywp' );
			self::$desc = esc_html__( 'Display Main Slider', 'charitywp' );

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
                    'heading'     => esc_html__( 'Choose Layout', 'charitywp' ),
                    'param_name'  => 'slider_style',
					'std'         => 'style-1',
					'value'       => array(
						esc_html__( 'Style 1', 'charitywp' )    => 'style-1',
						esc_html__( 'Style 2', 'charitywp' )    => 'style-2',
						esc_html__( 'Style 3', 'charitywp' )    => 'style-3',
						esc_html__( 'Style 4', 'charitywp' )    => 'style-4',
					),
					
				),
				array(
					'type'             => 'attach_images',
					'heading'          => esc_html__( 'Background Image', 'charitywp' ),
					'param_name'       => 'background_image',
					'dependency' => array(
						'element' => 'slider_style',
						'value' => array('style-1','style-2','style-3')
					), 
					
				),
				array(
					'type'             => 'attach_image',
					'heading'          => esc_html__( 'Small Image', 'charitywp' ),
					'param_name'       => 'small_image',
					'dependency' => array(
						'element' => 'slider_style',
						'value' => array('style-1','style-2','style-3')
					),
					
				),
				array(
					'type'       => 'checkbox',
					'heading'    => esc_html__( 'Enable Icon Image', 'charitywp' ),
					'param_name' => 'enable_icon_img',
					'std'        => false,
					'dependency' => array(
						'element' => 'slider_style',
						'value' => array('style-1')
					), 
				),
				array(
					'type'             => 'attach_image',
					'heading'          => esc_html__( 'Icon Image', 'charitywp' ),
					'param_name'       => 'icon_image',
					'dependency'  => array(
						'element' => 'enable_icon_img',
						'value'   => array('yes','true')
					)
					
				),
				array(
					'type'        => 'textfield',
					'heading'     => esc_html__( 'Title', 'charitywp' ),
					'param_name'  => 'title',
					'std'         => esc_html__('Title','charitywp'),
					'dependency' => array(
						'element' => 'slider_style',
						'value' => array('style-1','style-2','style-3')
					),
				),
				array(
					'type'        => 'textfield',
					'heading'     => esc_html__( ' Sub Title', 'charitywp' ),
					'param_name'  => 'sub_title',
					'std'         => esc_html__('Sub Title','charitywp'),
					'dependency' => array(
						'element' => 'slider_style',
						'value' => array('style-1','style-3')
					),
				),
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Choose Layout', 'charitywp' ),
                    'param_name'  => 'sub_title_position',
					'std'         => 'before',
					'value'       => array(
						esc_html__( 'Before Title ', 'charitywp' )    => 'before',
						esc_html__( 'After Title', 'charitywp' )    => 'after',
					),
					'dependency' => array(
						'element' => 'slider_style',
						'value' => array('style-1','style-3')
					),
					
				),
				array(
					'type'        => 'textfield',
					'heading'     => esc_html__( 'Text Link', 'charitywp' ),
					'param_name'  => 'text_link',
					'std'         => esc_html__('Donate Now','charitywp'),
					'dependency' => array(
						'element' => 'slider_style',
						'value' => array('style-1','style-2','style-3')
					),
				),
				array(
					'type'        => 'textfield',
					'heading'     => esc_html__( ' Link', 'charitywp' ),
					'param_name'  => 'link',
					'std'         => esc_html__('#','charitywp'),
					'dependency' => array(
						'element' => 'slider_style',
						'value' => array('style-1','style-2','style-3')
					),
				),
				array(
					'type'       => 'textarea',
					'heading'    => esc_html__( 'Description', 'charitywp' ),
					'param_name' => 'description',
					'std'         => esc_html__('Get the best prices on 20,000+ properties','charitywp'),
					'dependency' => array(
						'element' => 'slider_style',
						'value' => array('style-2','style-3')
					),
				),
				array(
					'type'       => 'checkbox',
					'heading'    => esc_html__( 'Enable Navigation', 'charitywp' ),
					'param_name' => 'navigation',
					'std'        => false,
					'dependency' => array(
						'element' => 'slider_style',
						'value' => array('style-1','style-2','style-3')
					),
				),
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Navigation position', 'charitywp' ),
                    'param_name'  => 'nav_position',
					'std'         => 'right',
					'value'       => array(
						esc_html__( 'Right ', 'charitywp' )    => 'right',
						esc_html__( 'Left', 'charitywp' )    => 'left',
					),
					'dependency' => array(
						'element' => 'slider_style',
						'value' => array('style-3')
					),
					
				),
				array(
					'type'       => 'checkbox',
					'heading'    => esc_html__( 'Enable Pagination', 'charitywp' ),
					'param_name' => 'pagination',
					'std'        => false,
					'dependency' => array(
						'element' => 'slider_style',
						'value' => array('style-3')
					),
				),
				array(
					'type'       => 'param_group',
					'value'      => '',
					'heading'    => esc_html__( 'Gallery', 'luxhotel' ),
					'param_name' => 'list_images',
					'params'     => array(
						array(
							'type'       => 'attach_image',
							'heading'    => esc_html__( 'Background Image', 'luxhotel' ),
							'param_name' => 'bgr_image',
						),
						array(
							'type'        => 'textfield',
							'heading'     => esc_html__( 'Number text', 'luxhotel' ),
							'param_name'  => 'number_text',
							
						),
						array(
							'type'        => 'textfield',
							'heading'     => esc_html__( 'Title', 'luxhotel' ),
							'param_name'  => 'title',
							
						),
						array(
							'type'        => 'textarea',
							'heading'     => esc_html__( 'Content', 'luxhotel' ),
							'param_name'  => 'content',
							
						),
						array(
							'type'        => 'textfield',
							'heading'     => esc_html__( 'Link Text', 'luxhotel' ),
							'param_name'  => 'link_text',
						),
						array(
							'type'       => 'textfield',
							'heading'    => esc_html__( 'Link Url', 'luxhotel' ),
							'param_name' => 'link_url',
						),
					),
					'dependency' => array(
						'element' => 'slider_style',
						'value'   => array('style-4'),
					)
				),
                array(
					'type'       => 'checkbox',
					'heading'    => esc_html__( 'Enable Autoplay', 'charitywp' ),
					'param_name' => 'enable_autoplay',
					'std'        => false, 
				),
				array(
					'type'        => 'number',
					'heading'     => esc_html__( 'Autoplay Speed', 'charitywp' ),
					'param_name'  => 'autoplay_speed',
					'std'         => '3000',
					'dependency'  => array(
						'element' => 'enable_autoplay',
						'value'   => array('yes','true')
					)
				),
			);
		}
		/**
		 * @return array|mixed
		 */
		// public function get_scripts() {
		// 	return array(
		// 		'slider' => array(
		// 			'src'  => 'slider.js',
		// 			'deps' => array(
		// 				'jquery',
		// 				'slick'
		// 			)
		// 		)
		// 	);
		// }
	}
}