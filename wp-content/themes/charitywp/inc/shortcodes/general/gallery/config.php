<?php
/**
 * Thim_Builder Gallery config class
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

if ( ! class_exists( 'Thim_Builder_Config_Gallery' ) ) {
	/**
	 * Class Thim_Builder_Config_Gallery
	 */
	class Thim_Builder_Config_Gallery extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Gallery constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'gallery';
			self::$name = __( 'Thim: Gallery', 'charitywp' );
			self::$desc = __( 'Display Gallery', 'charitywp' );

			parent::__construct();
		}

		/**
		 * @return array
		 */
		public function get_options() {

			$categories = get_terms( 'category', array( 'hide_empty' => 0, 'orderby' => 'ASC' ) );
			$cate       = array();
			if ( is_array( $categories ) ) {
				foreach ( $categories as $cat ) {
					$cate[ $cat->name ] = $cat->term_id;
				}
			}

			// options
			return array(
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Source', 'charitywp' ),
                    'param_name'  => 'source',
                    'std'         => 'images',
					'value'       => array(
						esc_html__( 'Images', 'charitywp' )      => 'images',
						esc_html__( 'Posts', 'charitywp' )       => 'posts',
						esc_html__( 'Images 2', 'charitywp' )    => 'image-order',
                    ),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Title', 'charitywp' ),
                    'param_name'  => 'title',
                    'dependency' => array(
						'element' => 'source',
						'value' => array('image-order')
					),
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Number item per page', 'charitywp' ),
                    'param_name'  => 'per_page',
                    'min'		=> '1',
					'max'		=> '500',
                    'std'		  =>'9',
                    'dependency' => array(
						'element' => 'source',
						'value' => array('images')
					),
				),

				array(
                    'type'        => 'checkbox',
                    'heading'     => esc_html__( 'No padding columns', 'charitywp' ),
                    'param_name'  => 'gutter',
                    'std'         => false,
                    'dependency' => array(
						'element' => 'source',
						'value' => array('images')
					),
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Column number', 'charitywp' ),
                    'param_name'  => 'column',
                    'min'		=> '1',
					'max'		=> '12',
                    'std'		  =>'3',
                    'dependency' => array(
						'element' => 'source',
						'value' => array('images','posts')
					),
				),

				array(
					'type'       => 'attach_images',
					'heading'    => esc_html__( 'Image', 'charitywp' ),
					'description'  => esc_html__( 'Select image from media library.', 'charitywp' ),
					'param_name' => 'image',
					'dependency' => array(
						'element' => 'source',
						'value' => array('images','image-order')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Select Category', 'charitywp' ),
                    'param_name'  => 'cat',
					'value'       => $cate,
					'dependency' => array(
						'element' => 'source',
						'value' => array('posts')
					),
				),

				array(
					'type'       => 'param_group',
					'value'      => '',
					'heading'    => esc_html__( 'Info List', 'charitywp' ),
					'param_name' => 'info_group',
					'params'     => array(
						array(
							'type'        => 'textfield',
							'heading'     => esc_html__( 'Title', 'charitywp' ),
							'param_name'  => 'panel_title',
							'std' 		  => esc_html__( "This is an box.", 'charitywp' ),
							"description" => esc_html__( "Provide the title for this box.", 'charitywp' ),
						),
						array(
							'type'        => 'textarea',
							'heading'     => esc_html__( 'Add description', 'charitywp' ),
							'param_name'  => 'panel_content',
							'std'         => esc_html__( "Write a short description, that will describe the title or something informational and useful.", 'charitywp' ),
							'description' => esc_html__( "Provide the description for this box.", 'charitywp' ),
						),
					), 
					'dependency' => array(
						'element' => 'source',
						'value' => array('image-order')
					),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Add Link', 'charitywp' ),
                    'param_name'  => 'link',
                    'description' => esc_html__( "Provide the link that will be applied to this box.", 'charitywp' ),
                    'dependency' => array(
						'element' => 'source',
						'value' => array('image-order')
					),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Read More Text', 'charitywp' ),
                    'param_name'  => 'read_text',
                    'std'         => 'Read More',
                    'description' => esc_html__( "Customize the read more text.", 'charitywp' ),
                    'dependency' => array(
						'element' => 'source',
						'value' => array('image-order')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Button Style', 'charitywp' ),
                    'param_name'  => 'button_style',
                    'std'         => 'default',
					'value'       => array(
						esc_html__( 'Default', 'charitywp' )    => 'default',
						esc_html__( 'Style 2', 'charitywp' )    => 'style2',
						esc_html__( 'Style 3', 'charitywp' )    => 'style3',
						esc_html__( 'Style 4', 'charitywp' )    => 'style4',
						esc_html__( 'Style 5', 'charitywp' )    => 'style5',
						esc_html__( 'Style 6', 'charitywp' )    => 'style6',
						esc_html__( 'Style 7', 'charitywp' )    => 'style7',
                    ),
                    'dependency' => array(
						'element' => 'source',
						'value' => array('image-order')
					),
				),
			);
		}
	}
}