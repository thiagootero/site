<?php
/**
 * Thim_Builder Portfolio config class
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

if ( ! class_exists( 'Thim_Builder_Config_Portfolio' ) ) {
	/**
	 * Class Thim_Builder_Config_Portfolio
	 */
	class Thim_Builder_Config_Portfolio extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Portfolio constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'portfolio';
			self::$name = __( 'Thim: Portfolio', 'charitywp' );
			self::$desc = __( 'Display Portfolio', 'charitywp' );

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
                    'heading'     => esc_html__( 'Select Category', 'charitywp' ),
                    'param_name'  => 'category',
                    'std'         => 'all',
					'value'       => $this->portfolio_category(),	
				),

				array(
                    'type'        => 'checkbox',
                    'heading'     => esc_html__( 'Enable Filter', 'charitywp' ),
                    'param_name'  => 'filter',
                    'std'         => true,
                    'description' => esc_html__( 'Turn on/off filter portfolio', 'charitywp' )	
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Portfolio Style', 'charitywp' ),
					'param_name'  => 'portfolio_style',
					'description' => esc_html__( 'Select portfolio style', 'charitywp' ),
					'value'       => array(
						esc_html__( 'Same size', 'charitywp' ) => 'same_size',
						esc_html__( 'Multi Grid', 'charitywp' ) => 'multi_grid',
						esc_html__( 'Masonry', 'charitywp' ) => 'masonry'
					),
					'std'         => 'masonry',
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Gutter', 'charitywp' ),
                    'param_name'  => 'gutter',
					'std'         => 20,
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Columns', 'charitywp' ),
                    'param_name'  => 'columns',
					'std'         => 3,
					'value'       => array(
						esc_html__( '1 column', 'charitywp' ) => '1',
						esc_html__( '2 columns', 'charitywp' ) => '2',
						esc_html__( '3 columns', 'charitywp' ) => '3',
						esc_html__( '4 columns', 'charitywp' ) => '4',
						esc_html__( '5 columns', 'charitywp' ) => '5'

					),
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Number Posts ', 'charitywp' ),
                    'param_name'  => 'number_posts',
					'std'         => 16,
				),	
			);
		}

		function portfolio_category() {
			$category_name['All'] = esc_html__( 'all', 'charitywp' );
			$args        = array(
				'taxonomy'      => 'portfolio_category',
			);
			$categories = get_categories( $args );
			foreach($categories as $category) {
				$category_name[$category->name] = $category->slug;
			}
			return $category_name;
		}
	}
}