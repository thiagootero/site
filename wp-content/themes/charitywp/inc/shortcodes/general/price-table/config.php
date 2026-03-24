<?php
/**
 * Thim_Builder Price Table config class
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

if ( ! class_exists( 'Thim_Builder_Config_Price_Table' ) ) {
	/**
	 * Class Thim_Builder_Config_Price_Table
	 */
	class Thim_Builder_Config_Price_Table extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Price_Table constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'price-table';
			self::$name = __( 'Thim: Price Table', 'charitywp' );
			self::$desc = __( 'Display Price Table', 'charitywp' );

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
                    'heading'     => esc_html__( 'Level', 'charitywp' ),
                    'param_name'  => 'level',
					'std'     => '',	
				),
				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Background Level', 'charitywp' ),
                    'param_name'  => 'bg_level',
					'std'     => '',	
				),
				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Price', 'charitywp' ),
                    'param_name'  => 'price',
					'std'     => '',	
				),
				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Period', 'charitywp' ),
                    'param_name'  => 'period',
					'std'     => '',	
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
                            'type'       => 'checkbox',
                            'heading'    => esc_html__( 'Include', 'charitywp' ),
                            'param_name' => 'panel_include'
                        ),
					),
                    
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Link Text', 'charitywp' ),
                    'param_name'  => 'link_text',
					'std'     => '',	
				),
				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Link', 'charitywp' ),
                    'param_name'  => 'link',
					'std'     => '#',	
				),

			);
		}
	}
}