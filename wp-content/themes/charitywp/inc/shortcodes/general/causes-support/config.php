<?php
/**
 * Thim_Builder Causes Support config class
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

if ( ! class_exists( 'Thim_Builder_Config_Causes_Support' ) ) {
	/**
	 * Class Thim_Builder_Config_Causes_Support
	 */
	class Thim_Builder_Config_Causes_Support extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Causes_Support constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'causes-support';
			self::$name = __( 'Thim: Causes Support', 'charitywp' );
			self::$desc = __( 'Display Causes Support', 'charitywp' );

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
                    'heading'     => esc_html__( 'Style', 'charitywp' ),
                    'param_name'  => 'style',
					'value'       => array(
						esc_html__( 'Default', 'charitywp' )     => 'base',
						esc_html__( 'Layout 2', 'charitywp' )    => 'list',
						esc_html__( 'Layout 3', 'charitywp' )    => 'layout-3',
                    ),
                    'std'         => 'base'		
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Title', 'charitywp' ),
                    'param_name'  => 'title',
                    'dependency' => array(
						'element' => 'style',
						'value' => array('base','layout-3')
					),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Sub Heading', 'charitywp' ),
                    'param_name'  => 'sub-title',
                    'dependency' => array(
						'element' => 'style',
						'value' => array('base','layout-3')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__('Desktop Column', 'charitywp' ),
                    'param_name'  => 'des_column',
					'value'       => array(
						esc_html__( '1 Columns', 'charitywp' )     => '1',
						esc_html__( '2 Columns', 'charitywp' )    => '2',
						esc_html__( '3 Columns', 'charitywp' )    => '3',
                    ),
                    'std'         => '3',
					'dependency' => array(
						'element' => 'style',
						'value' => array('layout-3')
					),		
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__('Table Column', 'charitywp' ),
                    'param_name'  => 'tab_column',
					'value'       => array(
						esc_html__( '1 Columns', 'charitywp' )     => '1',
						esc_html__( '2 Columns', 'charitywp' )    => '2',
						esc_html__( '3 Columns', 'charitywp' )    => '3',
                    ),
                    'std'         => '3',
					'dependency' => array(
						'element' => 'style',
						'value' => array('layout-3')
					),		
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__('Mobile Column', 'charitywp' ),
                    'param_name'  => 'mobi_column',
					'value'       => array(
						esc_html__( '1 Columns', 'charitywp' )     => '1',
						esc_html__( '2 Columns', 'charitywp' )    => '2',
						esc_html__( '3 Columns', 'charitywp' )    => '3',
                    ),
                    'std'         => '1',
					'dependency' => array(
						'element' => 'style',
						'value' => array('layout-3')
					),		
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Image Width', 'charitywp' ),
                    'param_name'  => 'img-w',
                    'dependency' => array(
						'element' => 'style',
						'value' => array('layout-3')
					),
				),
				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Image Height', 'charitywp' ),
                    'param_name'  => 'img-h',
                    'dependency' => array(
						'element' => 'style',
						'value' => array('layout-3')
					),
				),

				array(
					'type'       => 'param_group',
					'value'      => '',
					'heading'    => esc_html__( 'Panel List', 'charitywp' ),
					'param_name' => 'panel',
					'params'     => array(
						array(
							'type'        => 'textfield',
							'heading'     => esc_html__( 'Panel Title', 'charitywp' ),
							'param_name'  => 'panel_title',
							'admin_label' => true,
						),
						array(
							'type'        => 'textfield',
							'heading'     => esc_html__( 'Panel Sub Title', 'charitywp' ),
							'param_name'  => 'panel_sub_title',
							'admin_label' => true,
							"description" => esc_html__( "Only available in default style.", 'charitywp' ),
						),
						array(
							'type'       => 'attach_image',
							'heading'    => esc_html__( 'Background Image', 'charitywp' ),
							'param_name' => 'panel_image',
						),
						array(
		                    'type'        => 'colorpicker',
		                    'heading'     => esc_html__( 'Background color', 'charitywp' ),
							'param_name'  => 'panel_color',
						),
						array(
							'type'       => 'textfield',
							'heading'    => esc_html__( 'Panel Link', 'charitywp' ),
							'param_name' => 'panel_link',
							'std'        => '#'
						),
					)
				),

			);
		}
	}
}