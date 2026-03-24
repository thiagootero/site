<?php
/**
 * Thim_Builder Single Image config class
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

if ( ! class_exists( 'Thim_Builder_Config_Single_Images' ) ) {
	/**
	 * Class Thim_Builder_Config_Single_Images
	 */
	class Thim_Builder_Config_Single_Images extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Single_Images constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'single-images';
			self::$name = __( 'Thim: Single Images', 'charitywp' );
			self::$desc = __( 'Display Single Image', 'charitywp' );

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
                    'heading'     => esc_html__( 'Title', 'charitywp' ),
                    'param_name'  => 'title',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Sub title', 'charitywp' ),
                    'param_name'  => 'subtitle',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Description', 'charitywp' ),
                    'param_name'  => 'description',
				),

				array(
					'type'       => 'attach_image',
					'heading'    => esc_html__( 'Image', 'charitywp' ),
					'description'  => esc_html__( 'Select image from media library.', 'charitywp' ),
					'param_name' => 'image',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Image size', 'charitywp' ),
                    'description'    => esc_html__( 'Enter image size. Example: "thumbnail", "medium", "large", "full" or other sizes defined by current theme. Alternatively enter image size in pixels: 200x100 (Width x Height). Leave empty to use "thumbnail" size.', 'charitywp' ),
                    'param_name'  => 'image_size',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Image Link', 'charitywp' ),
                    'description'    => esc_html__( 'Enter URL if you want this image to have a link.', 'charitywp' ),
                    'param_name'  => 'image_link',
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Link Target', 'charitywp' ),
                    'param_name'  => 'link_target',
					'value'       => array(
						esc_html__( 'Same window', 'charitywp' )    => '_self',
						esc_html__( 'New window', 'charitywp' )    => '_blank',
                    ),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Hover Effect', 'charitywp' ),
                    'param_name'  => 'effect_hover',
					'std'         => 'effect-hover',
					'value'       => array(
						esc_html__( 'Yes', 'charitywp' )      => 'effect-hover',
						esc_html__( 'No', 'charitywp' )    => 'no-effect',
					),	
				),
			);
		}
	}
}