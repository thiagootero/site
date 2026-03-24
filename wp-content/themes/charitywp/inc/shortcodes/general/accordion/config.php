<?php
/**
 * Thim_Builder Accordion config class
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

if ( ! class_exists( 'Thim_Builder_Config_Accordion' ) ) {
	/**
	 * Class Thim_Builder_Config_Accordion
	 */
	class Thim_Builder_Config_Accordion extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Accordion constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'accordion';
			self::$name = __( 'Thim: Accordion', 'charitywp' );
			self::$desc = __( 'Display Accordion', 'charitywp' );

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
					'std'         => 'style-1',
					'value'       => array(
						esc_html__( 'Style 1', 'charitywp' )    => 'style-1',
						esc_html__( 'Style 2', 'charitywp' )    => 'style-2',						
                    ),
				),
				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Title', 'charitywp' ),
                    'param_name'  => 'title',
					'std'     => '',
					'dependency' => array(
						'element' => 'template',
						'value'   => array('style-1')
					)
					
				),

				array(
					'type'       => 'param_group',
					'heading'    => __( 'Panel List', 'charitywp' ),
					'param_name' => 'panel',
					'params'     => array(	
                        array(
                            'type'       => 'textfield',
                            'heading'    => esc_html__( 'Panel Title', 'charitywp' ),
                            'param_name' => 'panel_title'
                        ),
                        array(
                            'type'       => 'textarea',
                            'heading'    => esc_html__( 'Panel Body', 'charitywp' ),
                            'param_name' => 'panel_body'
                        ),
					),
                    
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Expand First Item', 'charitywp' ),
                    'param_name'  => 'expand_first',
					'value'       => array(
						esc_html__( 'Yes', 'charitywp' )    => 'true',
						esc_html__( 'No', 'charitywp' )    => 'false',
					),
					'std'         => 'true',
					
				),

			);
		}
	}
}