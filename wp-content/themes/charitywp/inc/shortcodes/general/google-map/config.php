<?php
/**
 * Thim_Builder Google Map config class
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

if ( ! class_exists( 'Thim_Builder_Config_Google_Map' ) ) {
	/**
	 * Class Thim_Builder_Config_Google_Map
	 */
	class Thim_Builder_Config_Google_Map extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Google_Map constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'google-map';
			self::$name = __( 'Thim: Google Map', 'charitywp' );
			self::$desc = __( 'Display Google Map', 'charitywp' );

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
                    'param_name'  => 'style_gg',
                    'std'         => 'gm_iframe',
					'value'       => array(
						esc_html__( 'Google Map Iframe', 'charitywp' )      => 'gm_iframe',
						esc_html__( 'Google Map API key', 'charitywp' )     => 'gm_api_key',
                    ),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Title', 'charitywp' ),
                    'param_name'  => 'title',
                    'description' => __( 'Enter your title', 'charitywp' )
				),

				array(
                    'type'        => 'textarea_raw_html',
                    'heading'     => esc_html__( 'Iframe', 'charitywp' ),
                    'param_name'  => 'map_iframe',
                    'description' => __( 'The name of a place, town, city, or even a country. Can be an exact address too.', 'charitywp' ),
                    'dependency' => array(
						'element' => 'style_gg',
						'value' => array('gm_iframe')
					),
				),

				array(
                    'type'        => 'textarea',
                    'heading'     => esc_html__( 'Map center', 'charitywp' ),
                    'param_name'  => 'map_center',
                    'description' => __( 'The name of a place, town, city, or even a country. Can be an exact address too.', 'charitywp' ),
                    'dependency' => array(
						'element' => 'style_gg',
						'value' => array('gm_api_key')
					),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Google Map API Key', 'charitywp' ),
                    'param_name'  => 'api_key',
                    'description' => __( 'Enter your Google Map API Key. Refer on https://developers.google.com/maps/documentation/javascript/get-api-key#get-an-api-key', 'charitywp' ),
                    'std'         => 'AIzaSyAJLBZVWXcdMJF3oHiSZH3gKRRdlzp4aTM',
                    'dependency' => array(
						'element' => 'style_gg',
						'value' => array('gm_api_key')
					),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Height', 'charitywp' ),
                    'param_name'  => 'height',
                    'std'         => 480,
                    'dependency' => array(
						'element' => 'style_gg',
						'value' => array('gm_api_key')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Zoom level', 'charitywp' ),
                    'description' => __( 'A value from 0 (the world) to 21 (street level).', 'charitywp' ),
                    'param_name'  => 'zoom',
                    'std'         => 12,
					'value'       => array(
						esc_html__( '0', 'charitywp' )      => '0',
						esc_html__( '1', 'charitywp' )      => '1',
						esc_html__( '2', 'charitywp' )      => '2',
						esc_html__( '3', 'charitywp' )      => '3',
						esc_html__( '4', 'charitywp' )      => '4',
						esc_html__( '5', 'charitywp' )      => '5',
						esc_html__( '6', 'charitywp' )      => '6',
						esc_html__( '7', 'charitywp' )      => '7',
						esc_html__( '8', 'charitywp' )      => '8',
						esc_html__( '9', 'charitywp' )      => '9',
						esc_html__( '10', 'charitywp' )      => '10',
						esc_html__( '11', 'charitywp' )      => '11',
						esc_html__( '12', 'charitywp' )      => '12',
						esc_html__( '13', 'charitywp' )      => '13',
						esc_html__( '14', 'charitywp' )      => '14',
						esc_html__( '15', 'charitywp' )      => '15',
						esc_html__( '16', 'charitywp' )      => '16',
						esc_html__( '17', 'charitywp' )      => '17',
						esc_html__( '18', 'charitywp' )      => '18',
						esc_html__( '19', 'charitywp' )      => '19',
						esc_html__( '20', 'charitywp' )      => '20',
						esc_html__( '21', 'charitywp' )      => '21',
                    ),
                    'dependency' => array(
						'element' => 'style_gg',
						'value' => array('gm_api_key')
					),
				),

				array(
                    'type'        => 'checkbox',
                    'heading'     => esc_html__( 'Scroll to zoom', 'charitywp' ),
                    'param_name'  => 'scroll_zoom',
                    'description' => __( 'Allow scrolling over the map to zoom in or out.', 'charitywp' ),
                    'std'         => true,
					'dependency' => array(
						'element' => 'style_gg',
						'value' => array('gm_api_key')
					),
				),

				array(
                    'type'        => 'checkbox',
                    'heading'     => esc_html__( 'Draggable', 'charitywp' ),
                    'param_name'  => 'draggable',
                    'description' => __( 'Allow dragging the map to move it around.', 'charitywp' ),
                    'std'         => true,
                    'dependency' => array(
						'element' => 'style_gg',
						'value' => array('gm_api_key')
					),
				),

				array(
                    'type'        => 'checkbox',
                    'heading'     => esc_html__( 'Show marker at map center', 'charitywp' ),
                    'param_name'  => 'marker_at_center',
                    'std'         => true,
                    'dependency' => array(
						'element' => 'style_gg',
						'value' => array('gm_api_key')
					),
				),

				array(
					'type'       => 'attach_image',
					'heading'    => esc_html__( 'Marker Icon', 'charitywp' ),
					'description' => __( 'Replaces the default map marker with your own image.', 'charitywp' ),
					'param_name' => 'marker_icon',
					'dependency' => array(
						'element' => 'style_gg',
						'value' => array('gm_api_key')
					),
				),

				array(
					'type'       => 'param_group',
					'value'      => '',
					'heading'    => esc_html__( 'Marker positions', 'charitywp' ),
					'param_name' => 'marker_positions',
					'params'     => array(
						array(
							'type'        => 'textarea',
							'heading'     => esc_html__( 'Place', 'charitywp' ),
							'param_name'  => 'place',
						),
					), 
					'dependency' => array(
						'element' => 'style_gg',
						'value' => array('gm_api_key')
					),
				),
			);
		}

	}
}