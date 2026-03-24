<?php
/**
 * Thim_Builder Our_Team config class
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

if ( ! class_exists( 'Thim_Builder_Config_Team' ) ) {
	/**
	 * Class Thim_Builder_Config_Team
	 */
	class Thim_Builder_Config_Team extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Team constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'team';
			self::$name = __( 'Thim: Our Team', 'charitywp' );
			self::$desc = __( 'Display Our Team', 'charitywp' );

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
					'value'       => array(
						esc_html__( 'Default', 'charitywp' )    => 'base',
						esc_html__( 'Carousel', 'charitywp' )    => 'carousel',
						esc_html__( 'Carousel New', 'charitywp' )    => 'carousel-new',
					),	
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Columns', 'charitywp' ),
                    'param_name'  => 'columns',
					'value'       => array(
						esc_html__( '2 Columns', 'charitywp' )    => '2',
						esc_html__( '3 Columns', 'charitywp' )    => '3',
						esc_html__( '4 Columns', 'charitywp' )    => '4',
					),	
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Source', 'charitywp' ),
                    'param_name'  => 'source',
					'value'       => array(
						esc_html__( 'All Members', 'charitywp' )    => 'all',
						esc_html__( 'By ID', 'charitywp' )    => 'id',
						esc_html__( 'By Category', 'charitywp' )    => 'category',		
					),	
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Member IDs', 'charitywp' ),
					'param_name'  => 'member_ids',
					'description' => esc_html__('i.e: 12,13,14,15,2,1,4,5', 'charitywp'),
					'dependency' => array(
						'element' => 'source',
						'value' => array('id')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Select Categories', 'charitywp' ),
					'param_name'  => 'cat_id',
					'value'       => $this->thim_get_categories_team(),
					'std'         => 'none',
					'dependency' => array(
						'element' => 'source',
						'value' => array('category')
					),
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Number Members', 'charitywp' ),
                    'param_name'  => 'number',
					'std'         => 8,
					'dependency' => array(
						'element' => 'source',
						'value' => array('category','all')
					),
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Number member in row', 'charitywp' ),
                    'param_name'  => 'per_row',
					'std'         => 4,
					'dependency' => array(
						'element' => 'template',
						'value' => array('base')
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
                    'heading'     => esc_html__( 'Link To Detail', 'charitywp' ),
                    'param_name'  => 'link',
					'std'         => 'show',
					'value'       => array(
						esc_html__( 'Show', 'charitywp' )    => 'show',
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
                    ),	
				),
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Facebook', 'charitywp' ),
                    'param_name'  => 'facebook',
					'std'         => 'hidden',
					'value'       => array(
						esc_html__( 'Show', 'charitywp' )    => 'show',
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
                    ),	
				),
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Twitter', 'charitywp' ),
                    'param_name'  => 'twitter',
					'std'         => 'hidden',
					'value'       => array(
						esc_html__( 'Show', 'charitywp' )    => 'show',
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
                    ),	
				),
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Skype', 'charitywp' ),
                    'param_name'  => 'skype',
					'std'         => 'hidden',
					'value'       => array(
						esc_html__( 'Show', 'charitywp' )    => 'show',
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
                    ),	
				),
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Dribbble', 'charitywp' ),
                    'param_name'  => 'dribbble',
					'std'         => 'hidden',
					'value'       => array(
						esc_html__( 'Show', 'charitywp' )    => 'show',
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
                    ),	
				),
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Linkedin', 'charitywp' ),
                    'param_name'  => 'linkedin',
					'std'         => 'hidden',
					'value'       => array(
						esc_html__( 'Show', 'charitywp' )    => 'show',
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
                    ),	
				),
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Phone', 'charitywp' ),
                    'param_name'  => 'phone',
					'std'         => 'hidden',
					'value'       => array(
						esc_html__( 'Show', 'charitywp' )    => 'show',
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
                    ),	
				),
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Email', 'charitywp' ),
                    'param_name'  => 'email',
					'std'         => 'hidden',
					'value'       => array(
						esc_html__( 'Show', 'charitywp' )    => 'show',
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
                    ),	
				),
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Content', 'charitywp' ),
                    'param_name'  => 'content',
					'std'         => 'hidden',
					'value'       => array(
						esc_html__( 'Show', 'charitywp' )    => 'show',
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
                    ),	
				),
				
			);
		}
		// Get list category
        function thim_get_categories_team()
        {
            $category_name = array();
            $args = array(
                'taxonomy' => 'our_team_category',
            );
            $categories = get_categories($args);
            foreach ($categories as $category) {
                $category_name[$category->name] = $category->slug;
            }

            return $category_name;
        }
	}
}