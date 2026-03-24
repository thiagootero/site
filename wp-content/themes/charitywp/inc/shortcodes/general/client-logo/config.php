<?php
/**
 * Thim_Builder Client Logo config class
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

if ( ! class_exists( 'Thim_Builder_Config_Client_Logo' ) ) {
	/**
	 * Class Thim_Builder_Config_Client_Logo
	 */
	class Thim_Builder_Config_Client_Logo extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Client_Logo constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'client-logo';
			self::$name = __( 'Thim: Client Logo', 'charitywp' );
			self::$desc = __( 'Display Client Logo', 'charitywp' );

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
                    'param_name'  => 'template',
					'value'       => array(
						esc_html__( 'Slider', 'charitywp' )     => 'base',
						esc_html__( 'Grid', 'charitywp' )    => 'grid',
                    ),
                    'std'         => 'base'		
				),
				array(
					'type'       => 'checkbox',
					'heading'    => esc_html__( 'Has Margin', 'charitywp' ),
					'param_name' => 'has_margin',
					'dependency' => array(
						'element' => 'template',
						'value' => array('base')
					),
				),
				array(
					'type'       => 'attach_images',
					'heading'    => esc_html__( 'Logo', 'charitywp' ),
					'description' => esc_html__( 'Select image from media library.', 'charitywp' ),
					'param_name' => 'image',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Logo size', 'charitywp' ),
                    'param_name'  => 'image_size',
                    'description' => esc_html__( 'Enter image size. Example: "thumbnail", "medium", "large", "full"', 'charitywp' ),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Logo Link', 'charitywp' ),
                    'description' => esc_html__( 'Enter URL if you want this image to have a link. These links are separated by comma (Ex: #,#,#,#)', 'charitywp' ),
                    'param_name'  => 'image_link',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Logo Title', 'charitywp' ),
                    'description' => esc_html__( 'Enter title if you want this image to have a title. (Ex: john,anna)', 'charitywp' ),
                    'param_name'  => 'logo_title',
					'dependency' => array(
						'element' => 'template',
						'value' => array('base')
					),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Logo Sub Title', 'charitywp' ),
                    'description' => esc_html__( 'Enter sub title if you want this image to have. (Ex: Family slogan,Family slogan)', 'charitywp' ),
                    'param_name'  => 'logo_sub_title',
					'dependency' => array(
						'element' => 'template',
						'value' => array('base')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Link Target', 'charitywp' ),
                    'param_name'  => 'link_target',
					'value'       => array(
						esc_html__( 'Same window', 'charitywp' )     => '_self',
						esc_html__( 'New window', 'charitywp' )    => '_blank',
                    ),
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Items', 'charitywp' ),
                    'param_name'  => 'items',
                    'description' => esc_html__('This variable allows you to set the maximum amount of items displayed at a time with the widest browser width', 'charitywp'),
                    'std'		  => '5',
					'dependency' => array(
						'element' => 'template',
						'value' => array('base')
					),
				),

				array(
					'type'       => 'dropdown',
					'heading'    => esc_html__( 'Show Navigation', 'charitywp' ),
					'param_name' => 'show_nav',
					'value'       => array(
						esc_html__( 'False', 'charitywp' )     => 'false',
						esc_html__( 'True', 'charitywp' )    => 'true',
                    ),
					'std'        => 'false',
					'dependency' => array(
						'element' => 'template',
						'value' => array('base')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Auto Play', 'charitywp' ),
                    'param_name'  => 'autoPlay',
					'value'       => array(
						esc_html__( 'False', 'charitywp' )     => 'false',
						esc_html__( 'True', 'charitywp' )    => 'true',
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