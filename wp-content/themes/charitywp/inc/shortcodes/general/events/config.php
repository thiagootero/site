<?php
/**
 * Thim_Builder Events config class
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

if ( ! class_exists( 'Thim_Builder_Config_Events' ) ) {
	/**
	 * Class Thim_Builder_Config_Events
	 */
	class Thim_Builder_Config_Events extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Events constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'events';
			self::$name = __( 'Thim: Events', 'charitywp' );
			self::$desc = __( 'Display Event', 'charitywp' );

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
					'std'         => '',
					'dependency' => array(
						'element' => 'template',
						'value' => array('style3')
					),
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Numbers', 'charitywp' ),
					'param_name'  => 'number',
					'std'         => 3,
					'dependency' => array(
						'element' => 'template',
						'value' => array('base','style1','style2','style3','style4','style5','style6','style7','style8','style10')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Status', 'charitywp' ),
                    'param_name'  => 'status',
					'std'         => 'tp-event-happenning',
					'value'       => array(
						esc_html__( 'Happening', 'charitywp' )    => 'tp-event-happenning',
						esc_html__( 'Upcoming', 'charitywp' )    => 'tp-event-upcoming',
						esc_html__( 'Expired', 'charitywp' )    => 'tp-event-expired',
                    ),		
					'dependency' => array(
						'element' => 'template',
						'value' => array('base','style1','style2','style3','style4','style5','style7','style8','style9','style10')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Time Format', 'charitywp' ),
                    'param_name'  => 'time_format',
					'value'       => array(
						esc_html__( '24H', 'charitywp' )    => '24h',
						esc_html__( '12H', 'charitywp' )    => '12h',
                    ),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Order by', 'charitywp' ),
                    'param_name'  => 'orderby',
					'value'       => array(
						esc_html__( 'Recent', 'charitywp' )    => 'recent',
						esc_html__( 'Title', 'charitywp' )    => 'title',
						esc_html__( 'Random', 'charitywp' )    => 'random',
						esc_html__( 'Date Start', 'charitywp' )    => 'tp_event_date_start',
						esc_html__( 'Date End', 'charitywp' )    => 'tp_event_date_end',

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
                    'heading'     => esc_html__( 'Template', 'charitywp' ),
                    'param_name'  => 'template',
					'std'         => 'base',
					'value'       => array(
						esc_html__( 'Default', 'charitywp' )    => 'base',
						esc_html__( 'Style 2', 'charitywp' )    => 'style2',
						esc_html__( 'Style 3 - Simple List', 'charitywp' )    => 'style3',
						esc_html__( 'Style 4 - Slider', 'charitywp' )    => 'style4',
						esc_html__( 'Style 5 - Slider ', 'charitywp' )    => 'style5',
						esc_html__( 'Style 6 ', 'charitywp' )    => 'style6',
						esc_html__( 'Style 7 -Slider ', 'charitywp' )    => 'style7',
						esc_html__( 'Style 8 -Slider ', 'charitywp' )    => 'style8',
						esc_html__( 'Style 9', 'charitywp' )    => 'style9',
						esc_html__( 'Style 10', 'charitywp' )    => 'style10',
					),
					
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Thumbnail size', 'charitywp' ),
                    'param_name'  => 'thumbnail_size',
					'std'         => '475x276',
					'dependency' => array(
						'element' => 'template',
						'value' => array('style4')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Columns', 'charitywp' ),
					'param_name'  => 'columns',
					'std'         => '2',
					'value'       => array(
						esc_html__( '1', 'charitywp' )    => '1',
						esc_html__( '2', 'charitywp' )    => '2',
						esc_html__( '3', 'charitywp' )    => '3',
						esc_html__( '4', 'charitywp' )    => '4',
					),
					'dependency' => array(
						'element' => 'template',
						'value' => array('style2','style5','style7')
					),
				),
				array(
					'type'             => 'attach_image',
					'heading'          => esc_html__( ' Icon Image', 'charitywp' ),
					'param_name'       => 'icon_img',
					'dependency' => array(
						'element' => 'template',
						'value' => array('style5')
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