<?php
/**
 * Thim_Builder Box config class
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

if ( ! class_exists( 'Thim_Builder_Config_Box' ) ) {
	/**
	 * Class Thim_Builder_Config_Box
	 */
	class Thim_Builder_Config_Box extends Thim_Builder_Abstract_Config {

		/**
		 * Thim_Builder_Config_Box constructor.
		 */
		public function __construct() {
			// info
			self::$base = 'box';
			self::$name = __( 'Thim: Box', 'charitywp' );
			self::$desc = __( 'Display box', 'charitywp' );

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
                    'heading'     => __( 'Box Style', 'charitywp' ),
                    'param_name'  => 'box_style',
                    
                    'value'            => array(
                        esc_html__( 'Default', 'charitywp' )    => 'base',
                        esc_html__( 'Video Box', 'charitywp' )  => 'video',
                        esc_html__( 'Simple Box', 'charitywp' ) => 'simple',
                        esc_html__( 'Icon Box', 'charitywp' )   => 'iconbox',
						esc_html__( 'Icon Box Style 2', 'charitywp' )   => 'iconbox_style2',
                        esc_html__( 'List Box', 'charitywp' )   => 'list',
                        esc_html__( 'Image Box', 'charitywp' ) => 'image',
						esc_html__( 'Image Box Style 2', 'charitywp' ) => 'image_style2',
                        ),
                    'std'         => 'base',
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Title', 'charitywp' ),
                    'param_name'  => 'title',
					'description' => esc_html__( 'Select type of box.', 'charitywp' ),
					'std'     => 'This is an box.',
					
				),


				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Font Family', 'charitywp' ),
					'param_name'  => 'font_family',
					'value'            => array(
                        esc_html__( 'Default', 'charitywp' )    => 'default',
                        esc_html__( 'Custom', 'charitywp' )  => 'custom',
                        ),
                    'std'         => 'custom',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('base','box','video','list','simple','image')
					),
					
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Text Color', 'charitywp' ),
					'param_name'  => 'text_color',
					
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Font Size', 'charitywp' ),
					'param_name'  => 'font_size',
					'std'         => '24',
					
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Font Weight', 'charitywp' ),
					'param_name'  => 'font_weight',
					'value'            => array(
                        esc_html__( 'Normal', 'charitywp' )    => 'normal',
						esc_html__( 'Bold', 'charitywp' )  => 'bold',
						esc_html__( '100', 'charitywp' )  => '100',
						esc_html__( '200', 'charitywp' )  => '200',
						esc_html__( '300', 'charitywp' )  => '300',
						esc_html__( '400', 'charitywp' )  => '400',
						esc_html__( '500', 'charitywp' )  => '500',
						esc_html__( '600', 'charitywp' )  => '600',
						esc_html__( '700', 'charitywp' )  => '700',
						esc_html__( '800', 'charitywp' )  => '800',
						esc_html__( '900', 'charitywp' )  => '900',
						
                        ),
                    'std'         => '700',
					
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Show Separator', 'charitywp' ),
					'param_name'  => 'line',
					'value'       => array(
                        esc_html__( 'Yes', 'charitywp' )    => 'true',
                        esc_html__( 'No', 'charitywp' )  => 'false',
                        ),
                    'std'         => 'true',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('base','video','simple','iconbox','list')
					),
				),

				array(
                    'type'        => 'textarea',
                    'heading'     => esc_html__( 'Description Content', 'charitywp' ),
                    'param_name'  => 'description_content',
					'description' => esc_html__( 'Add description content', 'charitywp' ),
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('base','video','simple','iconbox','list','iconbox_style2','image_style2')
					),
					
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Description Text Color', 'charitywp' ),
					'param_name'  => 'description_text_color',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('base','video','simple','iconbox','list','iconbox_style2','image_style2')
					),
					
				),

				array(
                    'type'        => 'textarea',
                    'heading'     => esc_html__( 'List Content', 'charitywp' ),
                    'param_name'  => 'list_content',
					'description' => esc_html__( 'Add list content', 'charitywp' ),
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('list')
					),
					
				),
				
				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'List Text Color', 'charitywp' ),
					'param_name'  => 'list_text_color',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('list')
					),
					
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Add Link', 'charitywp' ),
                    'param_name'  => 'link',
					'description' => esc_html__( 'Provide the link that will be applied to this box.', 'charitywp' ),
					
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Apply link to:', 'charitywp' ),
					'param_name'  => 'read_more_apply',
					'value'       => array(
                        esc_html__( 'Complete Box', 'charitywp' )    => 'complete_box',
						esc_html__( 'Title', 'charitywp' )  => 'title',
						esc_html__( 'Read More', 'charitywp' )  => 'more',
						esc_html__( 'Title & Read More', 'charitywp' )  => 'title_more',
                        ),
                    'std'         => 'complete_box',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('base','box','video','list','simple','image')
					),
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Read More Text', 'charitywp' ),
                    'param_name'  => 'read_text',
					'description' => esc_html__( 'It will not show with Apply link to Title', 'charitywp' ),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Button Style:', 'charitywp' ),
					'param_name'  => 'button_style',
					'value'       => array(
                        esc_html__( 'Default', 'charitywp' )    => 'default',
						esc_html__( 'Style 2', 'charitywp' )  => 'style2',
						esc_html__( 'Style 3', 'charitywp' )  => 'style3',
						esc_html__( 'Style 4', 'charitywp' )  => 'style4',
						esc_html__( 'Style 5', 'charitywp' )  => 'style5',
						esc_html__( 'Style 6', 'charitywp' )  => 'style6',
						esc_html__( 'Style 7', 'charitywp' )  => 'style7',
                    ),
					'std'         => 'default',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('base','box','video','list','simple','image')
					),
				),

				array(
                    'type'        => 'attach_image',
                    'heading'     => esc_html__( 'Background Image', 'charitywp' ),
                    'param_name'  => 'background_image',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('base','box','video','list','simple')
					),
 				),
				
				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Overlay', 'charitywp' ),
					'param_name'  => 'overlay_style',
					'value'       => array(
                        esc_html__( 'Yes', 'charitywp' )    => 'overlay',
						esc_html__( 'No', 'charitywp' )  => 'none',
                        ),
                    'std'         => 'none',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('base','video')
					),
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Overlay color', 'charitywp' ),
					'param_name'  => 'overlay_color',
					'std'         => '#000000',
					'dependency' => array(
						'element' => 'overlay_style',
						'value' => array('overlay')
					),	
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Overlay Opacity', 'charitywp' ),
					'param_name'  => 'overlay_opacity',
					'std'         => '0.5',
					'dependency' => array(
						'element' => 'overlay_style',
						'value' => array('overlay')
					),	
				),

				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Video Url', 'charitywp' ),
                    'param_name'  => 'url',
					'description' => esc_html__( 'Support: youtube.com, vimeo.com', 'charitywp' ),
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('video')
					),
				),

				array(
                    'type'        => 'attach_image',
                    'heading'     => esc_html__( 'Image', 'charitywp' ),
                    'param_name'  => 'simple_background_image',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('image','simple','iconbox_style2','image_style2')
					),
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Background Color', 'charitywp' ),
					'param_name'  => 'bg_color',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('iconbox_style2','image_style2')
					),
					
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Layout', 'charitywp' ),
					'param_name'  => 'simple_layout',
					'value'       => array(
						esc_html__( 'Image At Top', 'charitywp' )    => 'image-at-top',
						esc_html__( 'Image At Left', 'charitywp' )    => 'image-at-left',
						esc_html__( 'Box align center', 'charitywp' )  => 'center',
                        ),
                    'std'         => 'image-at-top',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('simple')
					),
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Image Overflow', 'charitywp' ),
					'param_name'  => 'overflow',
					'value'       => array(
						esc_html__( 'Hidden', 'charitywp' )    => 'hidden',
						esc_html__( 'Visible', 'charitywp' )    => 'visible'
                        ),
                    'std'         => 'visible',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('simple')
					),
				),

				array(
                    'type'        => 'iconpicker',
                    'heading'     => esc_html__( 'Select Icon:', 'charitywp' ),
					'param_name'  => 'icon',
                    'description' => esc_html__( 'Select the icon from the list.', 'charitywp' ),
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('iconbox')
					),
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Icon Font Size', 'charitywp' ),
					'param_name'  => 'icon_size',
					'std'         => '14',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('iconbox')
					),	
				),

				array(
                    'type'        => 'colorpicker',
                    'heading'     => esc_html__( 'Icon color', 'charitywp' ),
					'param_name'  => 'icon_color',
					'std'         => '#333333',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('iconbox')
					),	
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Icon Font Line-Height', 'charitywp' ),
					'param_name'  => 'icon_line_height',
					'std'         => '14',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('iconbox')
					),	
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Width Box Icon', 'charitywp' ),
					'param_name'  => 'icon_width',
					'std'         => '100',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('iconbox')
					),	
				),

				array(
                    'type'        => 'number',
                    'heading'     => esc_html__( 'Height Box Icon', 'charitywp' ),
					'param_name'  => 'icon_height',
					'std'         => '100',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('iconbox')
					),	
				),

				array(
                    'type'        => 'dropdown',
                    'heading'     => esc_html__( 'Box Style', 'charitywp' ),
					'param_name'  => 'pos',
					'value'       => array(
						esc_html__( 'Icon at Left', 'charitywp' )    => 'left',
						esc_html__( 'Icon at Right', 'charitywp' )    => 'right',
						esc_html__( 'Icon at Top', 'charitywp' )    => 'top'
                        ),
                    'std'         => 'top',
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('iconbox')
					),
				),
				
				array(
                    'type'        => 'textfield',
                    'heading'     => esc_html__( 'Alphabet Background', 'charitywp' ),
                    'param_name'  => 'box_char_background',
					'description' => esc_html__( 'Add one alphabet background', 'charitywp' ),
					'dependency' => array(
						'element' => 'box_style',
						'value' => array('image')
					),
				),

			);
		}
	}
}