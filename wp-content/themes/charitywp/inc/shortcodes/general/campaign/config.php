<?php
/**
 * Thim_Builder Campaign config class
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

if ( ! class_exists( 'Thim_Builder_Config_Campaign' ) ) {
	/**
	 * Class Thim_Builder_Config_Campaign
	 */
	class Thim_Builder_Config_Campaign extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Campaign constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'campaign';
			self::$name = __( 'Thim: Campaign', 'charitywp' );
			self::$desc = __( 'Display Campaign', 'charitywp' );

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
						esc_html__( 'Carousel', 'charitywp' )    => 'carousel',
						esc_html__( 'Simple List', 'charitywp' )    => 'simple',
						esc_html__( 'Simple Style 1', 'charitywp' )    => 'simple1',
						esc_html__( 'Simple Style 2', 'charitywp' )    => 'simple2',
						esc_html__( 'Simple Style 3', 'charitywp' )    => 'simple3',
						esc_html__( 'Simple Style 4', 'charitywp' )    => 'simple4',
						esc_html__( 'Carousel Style 2', 'charitywp' )    => 'slider',
						esc_html__( 'Carousel Style 3', 'charitywp' )    => 'slider3',
						esc_html__( 'Carousel Style 4', 'charitywp' )    => 'slider4',
						esc_html__( 'Carousel Style 5', 'charitywp' )    => 'slider5',
						esc_html__( 'Carousel Style 6', 'charitywp' )    => 'slider6',
						esc_html__( 'Carousel Style 7', 'charitywp' )    => 'slider7',
                    ),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Title', 'charitywp' ),
                    'param_name'  => 'title',
					'std'         => '',
					'dependency' => array(
						'element' => 'template',
						'value' => array('simple','simple2')
					),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Title ', 'charitywp' ),
                    'param_name'  => 'slider_title',
					'std'         => esc_html__( "LATEST CAMPAIGNS.", 'charitywp' ),
					'dependency' => array(
						'element' => 'template',
						'value' => array('slider')
					),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Show Line', 'charitywp' ),
                    'param_name'  => 'slider_sub_title',
					'std'         => esc_html__( "Our Causes.", 'charitywp' ),
					'dependency' => array(
						'element' => 'template',
						'value' => array('slider')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Show Separator', 'charitywp' ),
					'param_name'  => 'line',
					'value'       => array(
						esc_html__( 'Yes', 'charitywp' )    => 'true',
						esc_html__( 'No', 'charitywp' )    => 'false',
					),
					'std'         => 'false',
					'dependency' => array(
						'element' => 'template',
						'value' => array('slider')
					),
					
				),

				array(
                    'type'        => 'textarea',
                    'heading'     => esc_html__( 'Content', 'charitywp' ),
                    'param_name'  => 'content',
					'std'         =>  esc_html__( "Write a short list, that will describe the title or something informational and useful.", 'charitywp' ),
					"description"           => esc_html__( "Provide the list for this box.", 'charitywp' ),
					'dependency' => array(
						'element' => 'template',
						'value' => array('slider')
					),
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Content color', 'charitywp' ),
                    'param_name'  => 'content_color',
					'std'         =>  '#fff',
					
					'dependency' => array(
						'element' => 'template',
						'value' => array('slider')
					),
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Numbers', 'charitywp' ),
                    'param_name'  => 'number',
					'std'         => 1,
					'dependency' => array(
						'element' => 'template',
						'value' => array('base','carousel','simple','slider','slider3','slider4','slider5','slider6','slider7')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Order by', 'charitywp' ),
                    'param_name'  => 'orderby',
					'value'       => array(
						esc_html__( 'Popular', 'charitywp' )    => 'popular',
						esc_html__( 'Recent', 'charitywp' )    => 'recent',
						esc_html__( 'Title', 'charitywp' )    => 'title',
						esc_html__( 'Random', 'charitywp' )    => 'random',
					),		
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Order', 'charitywp' ),
                    'param_name'  => 'order',
					'value'       => array(
						esc_html__( 'ASC', 'charitywp' )    => 'asc',
						esc_html__( 'DESC', 'charitywp' )    => 'desc',
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Columns', 'charitywp' ),
					'param_name'  => 'columns',
					'std'         => '3',
					'value'       => array(
						esc_html__( '1', 'charitywp' )    => '1',
						esc_html__( '2', 'charitywp' )    => '2',
						esc_html__( '3', 'charitywp' )    => '3',
						esc_html__( '4', 'charitywp' )    => '4',
						esc_html__( '5', 'charitywp' )    => '5',
						esc_html__( '6', 'charitywp' )    => '6',
						esc_html__( '7', 'charitywp' )    => '7',
						esc_html__( '8', 'charitywp' )    => '8',
						esc_html__( '9', 'charitywp' )    => '9',
						esc_html__( '10', 'charitywp' )    => '10',
						esc_html__( '11', 'charitywp' )    => '11',
						esc_html__( '12', 'charitywp' )    => '12',
					),
					'dependency' => array(
						'element' => 'template',
						'value' => array('base')
					),
				),
			);
		}
	}
}