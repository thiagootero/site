<?php
/**
 * Thim_Builder Social config class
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

if ( ! class_exists( 'Thim_Builder_Config_Social' ) ) {
	/**
	 * Class Thim_Builder_Config_Social
	 */
	class Thim_Builder_Config_Social extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Social constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'social';
			self::$name = __( 'Thim: Social', 'charitywp' );
			self::$desc = __( 'Display Social', 'charitywp' );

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
                    'heading'     => esc_html__( 'Facebook Url', 'charitywp' ),
                    'param_name'  => 'link_face',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Twitter Url', 'charitywp' ),
                    'param_name'  => 'link_twitter',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Google Url', 'charitywp' ),
                    'param_name'  => 'link_google',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Dribble Url', 'charitywp' ),
                    'param_name'  => 'link_dribble',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Linked in Url', 'charitywp' ),
                    'param_name'  => 'link_linkedin',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Pinterest Url', 'charitywp' ),
                    'param_name'  => 'link_pinterest',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Digg Url', 'charitywp' ),
                    'param_name'  => 'link_digg',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Youtube Url', 'charitywp' ),
                    'param_name'  => 'link_youtube',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Instagram Url', 'charitywp' ),
                    'param_name'  => 'link_instagram',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Flickr Url', 'charitywp' ),
                    'param_name'  => 'link_flickr',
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
                    'heading'     => esc_html__( 'Style', 'charitywp' ),
                    'param_name'  => 'style',
					'value'       => array(
						esc_html__( 'Default', 'charitywp' )     => 'default',
						esc_html__( 'Colors', 'charitywp' )    => 'color',
                    ),	
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Align', 'charitywp' ),
                    'param_name'  => 'align',
					'std'         => 'left',
					'value'       => array(
						esc_html__( 'Left', 'charitywp' )   => 'left',
						esc_html__( 'Right', 'charitywp' )    => 'right',
						esc_html__( 'Center', 'charitywp' )    => 'center',
					),	
				),
			);
		}
	}
}