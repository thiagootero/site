<?php
/**
 * Thim_Builder List_Post config class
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

if ( ! class_exists( 'Thim_Builder_Config_List_Post' ) ) {
	/**
	 * Class Thim_Builder_Config_List_Post
	 */
	class Thim_Builder_Config_List_Post extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_List_Post constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'list-post';
			self::$name = __( 'Thim: List Post', 'charitywp' );
			self::$desc = __( 'Display List Post', 'charitywp' );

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
					'std'         => esc_html__( "From Blog", 'charitywp' ),
					'dependency' => array(
						'element' => 'template',
						'value' => array('base','style3','style4')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Select Categories', 'charitywp' ),
					'param_name'  => 'cat_id',
					'value'       => $this->thim_get_categories(),
					'std'         => 'none'
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Number Post', 'charitywp' ),
                    'param_name'  => 'number_posts',
					'std'         => '3',
					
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
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Date', 'charitywp' ),
                    'param_name'  => 'date',
					'std'         => 'show',
					'value'       => array(
						esc_html__( 'Show', 'charitywp' )    => 'show',
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
					),	
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Template', 'charitywp' ),
                    'param_name'  => 'template',
					'std'         => 'base',
					'value'       => array(
						esc_html__( 'Default', 'charitywp' )    => 'base',
						esc_html__( 'Style 2', 'charitywp' )    => 'style2',
						esc_html__( 'Style 3', 'charitywp' )    => 'style3',
						esc_html__( 'Style 4', 'charitywp' )    => 'style4',
						esc_html__( 'Style 5', 'charitywp' )    => 'style5',
						esc_html__( 'Style 6', 'charitywp' )    => 'style6',
						esc_html__( 'Style 7', 'charitywp' )    => 'style7',
						esc_html__( 'Style 8', 'charitywp' )    => 'style8',
						esc_html__( 'Style 9', 'charitywp' )    => 'style9',
						esc_html__( 'Style 10', 'charitywp' )    => 'style10',
						esc_html__( 'Style 11', 'charitywp' )    => 'style11',
					),
					
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Columns', 'charitywp' ),
                    'param_name'  => 'columns',
					'std'         => 3,
					'dependency' => array(
						'element' => 'template',
						'value' => array('style2','style3','style5','style6','style7','style9','style10','style11')
					),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Button Text', 'charitywp' ),
                    'param_name'  => 'button_text',
					'std'         => esc_html__('Button Text','charitywp'),
					'dependency' => array(
						'element' => 'template',
						'value' => array('style2','style3','style6','style7','style9','style10','style11')
					),
				),
			);
		}

		// Get list category
		function thim_get_categories(){
			$args = array(
			  'orderby' 	=> 'id',
			  'parent' 		=> 0
			 );
			$items = array();
			$items['---------'] = 'all';
			$categories = get_categories( $args );
			if (isset($categories)) {
				foreach ($categories as $key => $cat) {
					$items[$cat -> cat_name] = $cat -> cat_ID;
					$childrens = get_term_children($cat->term_id, $cat->taxonomy);
					if ($childrens){
						foreach ($childrens as $key => $children) {
							$child = get_term_by( 'id', $children, $cat->taxonomy);
							$items[$child->name] = '--'.$child->term_id;
	
						}
					}
				}
			}
			return $items;
		}
	}
}