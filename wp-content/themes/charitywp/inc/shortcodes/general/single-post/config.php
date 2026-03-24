<?php
/**
 * Thim_Builder Single Post config class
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

if ( ! class_exists( 'Thim_Builder_Config_Single_Post' ) ) {
	/**
	 * Class Thim_Builder_Config_Single_Post
	 */
	class Thim_Builder_Config_Single_Post extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Single_Post constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'single-post';
			self::$name = __( 'Thim: Single Post', 'charitywp' );
			self::$desc = __( 'Display Single Post', 'charitywp' );

			parent::__construct();
		}

		/**
		 * @return array
		 */
		public function get_options() {

			// options
			return array(

				//
				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Post ID', 'charitywp' ),
                    'param_name'  => 'post_id',
					
				),
				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Image Width', 'charitywp' ),
                    'param_name'  => 'image_width',
					'std'         => '780'	
				),
				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Image Height', 'charitywp' ),
                    'param_name'  => 'image_height',
					'std'         => '400'	
				),
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Content position', 'charitywp' ),
                    'param_name'  => 'position_content',
					'value'       => array(
						esc_html__( 'Left', 'charitywp' )    => 'left',
						esc_html__( 'Right', 'charitywp' )    => 'right',
						
					),
					'std'         => 'right'
				),
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Show button', 'charitywp' ),
                    'param_name'  => 'show_button',
					'value'       => array(
						esc_html__( 'Yes', 'charitywp' )    => 'yes',
						esc_html__( 'No', 'charitywp' )    => 'no',
						
					),
					'std'         => 'no'
				),
				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Text Link', 'charitywp' ),
                    'param_name'  => 'text_link',
					'dependency'  => array(
						'element' => 'show_button',
						'value'   => 'yes',
					)
					
				),
			);
		}
	}
}