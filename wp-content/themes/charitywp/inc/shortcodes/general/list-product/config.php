<?php
/**
 * Thim_Builder List Product config class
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

if ( ! class_exists( 'Thim_Builder_Config_List_Product' ) ) {
	/**
	 * Class Thim_Builder_Config_List_Product
	 */
	class Thim_Builder_Config_List_Product extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_List_Product constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'list-product';
			self::$name = __( 'Thim: List Product', 'charitywp' );
			self::$desc = __( 'Display List Product', 'charitywp' );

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
						esc_html__( 'Style 1', 'charitywp' )    => 'style-1',
						esc_html__( 'Style 2', 'charitywp' )    => 'style-2',

					),
					
				),

				array(
					"type"             => "dropdown",
					"heading"          => esc_attr__( "Category", 'charitywp' ),
					"param_name"       => "category",
					"value"            => $this->get_categories(),
					"description"      => esc_attr__( "Select category.", 'charitywp' ),
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Number Product', 'charitywp' ),
                    'param_name'  => 'number_product',
					'std'         => '3',
					
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Columns', 'charitywp' ),
                    'param_name'  => 'columns',
					'std'         => 3,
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
					'type'       => 'checkbox',
					'heading'    => esc_html__( 'Enable Navigation', 'charitywp' ),
					'param_name' => 'navigation',
					'std'        => false,
				),
				array(
					'type'       => 'checkbox',
					'heading'    => esc_html__( 'Enable Pagination', 'charitywp' ),
					'param_name' => 'pagination',
					'std'        => false,
				),	
			);
		}

		// Get list category
		public function get_categories() {
			$args             = array( 'taxonomy' => 'product_cat' );
			$categories       = get_categories( $args );
			$categories_array = array( esc_html__( 'All Category', 'galax' ) => '0' );
			foreach ( $categories as $category ) {
				$categories_array[ html_entity_decode( $category->name ) ] = $category->slug;
			}

			return $categories_array;
		}
	}
}